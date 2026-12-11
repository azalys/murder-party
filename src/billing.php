<?php
declare(strict_types=1);

/*
 * Codes d'accès payants : 1 code = 1 murder party.
 * Achat par Stripe Checkout (page /acheter.php), code remis sur /merci.php et par e-mail,
 * et confirmé par le webhook /stripe-webhook.php si l'acheteur ferme la page trop tôt.
 */

const NO_CREDIT_MESSAGE = 'Il te faut un code d’accès pour créer une murder party : achète-en un ou saisis celui que tu as reçu.';
const CODE_ALPHABET = '23456789ABCDEFGHJKMNPQRSTUVWXYZ'; // sans 0/O, 1/I/L

function party_price_cents(): int
{
    return max(50, (int) env('PARTY_PRICE_CENTS', '990'));
}

function format_price(int $cents): string
{
    return number_format($cents / 100, 2, ',', ' ') . ' €';
}

function new_access_code(): string
{
    $chars = '';
    for ($i = 0; $i < 8; $i++) {
        $chars .= CODE_ALPHABET[random_int(0, strlen(CODE_ALPHABET) - 1)];
    }
    return 'MP-' . substr($chars, 0, 4) . '-' . substr($chars, 4);
}

/** Remet un code saisi à la main au format MP-XXXX-XXXX (espaces, tirets, minuscules tolérés). */
function normalize_access_code(string $input): string
{
    $raw = preg_replace('/[^A-Z0-9]/', '', strtoupper($input)) ?? '';
    if (str_starts_with($raw, 'MP') && strlen($raw) === 10) {
        $raw = substr($raw, 2);
    }
    return strlen($raw) === 8 ? 'MP-' . substr($raw, 0, 4) . '-' . substr($raw, 4) : '';
}

/** Crée un code offert (sans paiement). */
function create_free_code(?string $email = null, ?string $scenario = null): string
{
    for ($try = 0; ; $try++) {
        $code = new_access_code();
        try {
            q('INSERT INTO access_codes (code, email, scenario) VALUES (?, ?, ?)', [$code, $email, $scenario]);
            return $code;
        } catch (PDOException $e) {
            if (!is_unique_violation($e) || $try > 5) {
                throw $e;
            }
        }
    }
}

/** Nombre de soirées que l'organisateur peut encore créer (null = illimité). */
function party_credits(array $organizer): ?int
{
    if (!empty($organizer['unlimited'])) {
        return null;
    }
    return (int) q('SELECT count(*) FROM access_codes WHERE redeemed_by = ? AND used_at IS NULL AND scenario IS NULL', [$organizer['id']])->fetchColumn();
}

/**
 * Ajoute un code au compte. Un code acheté pour un scénario crée aussitôt la soirée.
 * Retourne ['error' => message] ou ['party_id' => id|null].
 */
function redeem_access_code(array $organizer, string $input): array
{
    $bucket = 'redeem:' . $organizer['id'];
    if (throttled($bucket, 10, 900)) {
        return ['error' => 'Trop d’essais. Réessaie dans un quart d’heure.'];
    }
    $code = normalize_access_code($input);
    $row = $code === '' ? false : q('SELECT * FROM access_codes WHERE code = ?', [$code])->fetch();
    if (!$row) {
        record_attempt($bucket);
        return ['error' => 'Ce code n’existe pas. Vérifie-le dans l’e-mail reçu après ton paiement.'];
    }
    if ($row['redeemed_by'] !== null) {
        return ['error' => (int) $row['redeemed_by'] === (int) $organizer['id']
            ? 'Ce code est déjà sur ton compte.'
            : 'Ce code a déjà été utilisé.'];
    }
    $partyId = claim_access_code((int) $organizer['id'], (int) $row['id']);
    return $partyId === false ? ['error' => 'Ce code a déjà été utilisé.'] : ['party_id' => $partyId];
}

/**
 * Rattache le code au compte ; s'il est lié à un scénario, crée la soirée et consomme le code.
 * Retourne l'id de la soirée créée, null (code libre ajouté) ou false (code déjà pris).
 */
function claim_access_code(int $organizerId, int $codeId): int|null|false
{
    return transaction(function () use ($organizerId, $codeId) {
        $row = q('SELECT * FROM access_codes WHERE id = ? AND redeemed_by IS NULL FOR UPDATE', [$codeId])->fetch();
        if (!$row) {
            return false;
        }
        q('UPDATE access_codes SET redeemed_by = ?, redeemed_at = now() WHERE id = ?', [$organizerId, $codeId]);
        if ($row['scenario'] === null || !isset(scenarios()[$row['scenario']])) {
            return null;
        }
        $partyId = create_party_from_scenario($organizerId, $row['scenario']);
        q('UPDATE access_codes SET used_at = now(), party_id = ? WHERE id = ?', [$partyId, $codeId]);
        return $partyId;
    });
}

/**
 * Crée une soirée en consommant un code du compte (sauf compte illimité).
 * $create reçoit rien et retourne l'id de la soirée ; null si aucun code disponible.
 */
function with_party_credit(array $organizer, callable $create): ?int
{
    return transaction(function () use ($organizer, $create) {
        $codeId = null;
        if (empty($organizer['unlimited'])) {
            $codeId = q(
                'SELECT id FROM access_codes WHERE redeemed_by = ? AND used_at IS NULL AND scenario IS NULL ORDER BY id LIMIT 1 FOR UPDATE SKIP LOCKED',
                [$organizer['id']]
            )->fetchColumn();
            if ($codeId === false) {
                return null;
            }
        }
        $partyId = (int) $create();
        if ($codeId !== null) {
            q('UPDATE access_codes SET used_at = now(), party_id = ? WHERE id = ?', [$partyId, $codeId]);
        }
        return $partyId;
    });
}

/** Page où revenir après connexion ou création de compte (seulement l'achat d'un scénario). */
function remember_after_login(string $path): void
{
    start_session();
    $_SESSION['after_login'] = $path;
}

function after_login_path(): string
{
    start_session();
    $path = $_SESSION['after_login'] ?? '';
    unset($_SESSION['after_login']);
    return is_string($path) && preg_match('#^/acheter\.php\?scenario=[a-z-]+$#', $path) ? $path : '/organisateur/';
}

// ---------------------------------------------------------------- Stripe

function stripe_enabled(): bool
{
    return env('STRIPE_SECRET_KEY') !== '';
}

/** Appel à l'API Stripe (formulaire en entrée, JSON en sortie). */
function stripe_request(string $method, string $path, array $params = []): array
{
    $url = rtrim(env('STRIPE_API_BASE', 'https://api.stripe.com'), '/') . $path;
    $ch = curl_init($method === 'GET' && $params ? $url . '?' . http_build_query($params) : $url);
    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_USERPWD        => env('STRIPE_SECRET_KEY') . ':',
        CURLOPT_HTTPHEADER     => ['Stripe-Version: 2024-06-20'],
    ];
    if ($method === 'POST') {
        $options[CURLOPT_POST] = true;
        $options[CURLOPT_POSTFIELDS] = http_build_query($params);
    }
    curl_setopt_array($ch, $options);
    $response = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    if ($response === false) {
        throw new RuntimeException('Stripe injoignable : ' . curl_error($ch));
    }
    $data = json_decode((string) $response, true);
    if ($status < 200 || $status >= 300 || !is_array($data)) {
        $message = is_array($data) ? (string) ($data['error']['message'] ?? '') : mb_substr((string) $response, 0, 200);
        throw new RuntimeException("Stripe a refusé la demande (HTTP $status) : $message");
    }
    return $data;
}

/** Ouvre une page de paiement Stripe Checkout et retourne son adresse. */
function stripe_checkout_url(array $organizer, string $scenarioKey): string
{
    $scenario = scenarios()[$scenarioKey];
    $params = [
        'mode' => 'payment',
        'locale' => 'fr',
        'line_items' => [[
            'quantity' => 1,
            'price_data' => [
                'currency' => 'eur',
                'unit_amount' => party_price_cents(),
                'product_data' => [
                    'name' => 'Murder party : ' . $scenario['name'],
                    'description' => $scenario['theme'] . ', ' . $scenario['players'] . '. Scénario complet, 10 fiches personnages illustrées, inscriptions et envoi par e-mail.',
                ],
            ],
        ]],
        'success_url' => site_url('/merci.php') . '?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => site_url('/acheter.php') . '?annule=1',
    ];
    $params['customer_email'] = $organizer['email'];
    $params['metadata'] = ['organizer_id' => (string) $organizer['id'], 'scenario' => $scenarioKey];
    $session = stripe_request('POST', '/v1/checkout/sessions', $params);
    return (string) $session['url'];
}

/**
 * Remet le code d'une session Stripe payée (une seule fois par session, même si appelée plusieurs fois).
 * Retourne la ligne du code, ou null si la session n'est pas payée.
 */
function fulfill_checkout_session(array $session): ?array
{
    if (($session['payment_status'] ?? '') !== 'paid' || !is_string($session['id'] ?? null)) {
        return null;
    }
    $email = (string) ($session['customer_details']['email'] ?? $session['customer_email'] ?? '');
    $scenario = (string) ($session['metadata']['scenario'] ?? '');
    $scenario = isset(scenarios()[$scenario]) ? $scenario : null;
    $created = false;
    for ($try = 0; !$created && $try < 5; $try++) {
        try {
            $created = q(
                'INSERT INTO access_codes (code, email, stripe_session_id, amount_cents, scenario) VALUES (?, ?, ?, ?, ?) ON CONFLICT (stripe_session_id) DO NOTHING',
                [new_access_code(), $email ?: null, $session['id'], (int) ($session['amount_total'] ?? 0), $scenario]
            )->rowCount() === 1;
            break;
        } catch (PDOException $e) {
            if (!is_unique_violation($e)) {
                throw $e;
            }
        }
    }
    $row = q('SELECT * FROM access_codes WHERE stripe_session_id = ?', [$session['id']])->fetch() ?: null;
    // Payé depuis un compte : la soirée du scénario acheté est créée tout de suite.
    $organizerId = (int) ($session['metadata']['organizer_id'] ?? 0);
    if ($row && $row['redeemed_by'] === null && $organizerId > 0
        && q('SELECT 1 FROM organizers WHERE id = ?', [$organizerId])->fetchColumn()) {
        claim_access_code($organizerId, (int) $row['id']);
        $row = q('SELECT * FROM access_codes WHERE id = ?', [$row['id']])->fetch();
    }
    if ($created && $row && filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
        try {
            send_email(build_code_email($row));
        } catch (Throwable $e) {
            error_log('E-mail du code ' . $row['id'] . ' non envoyé : ' . $e->getMessage());
        }
    }
    $notify = env('SALES_NOTIFY_EMAIL');
    if ($created && $row && filter_var($notify, FILTER_VALIDATE_EMAIL)) {
        try {
            send_email(build_sale_notification($row, $notify));
        } catch (Throwable $e) {
            error_log('Alerte de vente ' . $row['id'] . ' non envoyée : ' . $e->getMessage());
        }
    }
    return $row;
}

/** Alerte envoyée au vendeur à chaque achat (adresse : SALES_NOTIFY_EMAIL dans .env). */
function build_sale_notification(array $row, string $to): array
{
    $key = $row['scenario'] && isset(scenarios()[$row['scenario']]) ? $row['scenario'] : null;
    $name = $key ? scenarios()[$key]['name'] : 'Code d’accès sans scénario';
    $price = format_price((int) $row['amount_cents']);
    $buyer = $row['email'] ?: 'adresse inconnue';
    $when = (new DateTimeImmutable('now', new DateTimeZone(env('APP_TIMEZONE', 'Europe/Paris'))))->format('d/m/Y à H:i');
    $party = $row['party_id'] !== null ? 'soirée créée automatiquement' : 'code à saisir par l’acheteur';
    $lines = [
        'Scénario' => $name,
        'Montant' => $price,
        'Acheteur' => $buyer,
        'Code' => $row['code'],
        'Statut' => $party,
        'Date' => $when,
    ];
    $text = "Nouvelle vente sur Murder party\n\n";
    $rows = '';
    foreach ($lines as $label => $value) {
        $text .= "$label : $value\n";
        $rows .= '<tr><td style="padding:6px 14px 6px 0;color:#6b5f52">' . h($label) . '</td><td style="padding:6px 0;color:#1a1410"><strong>' . h($value) . '</strong></td></tr>';
    }
    $text .= "\nTableau de bord Stripe : https://dashboard.stripe.com/payments\n";
    $html = '<!doctype html><html lang="fr"><body style="margin:0;padding:24px;background:#efe4cf;font:15px/1.5 Georgia,serif">'
        . '<h1 style="margin:0 0 6px;font:24px Georgia,serif;color:#b3262f">Nouvelle vente : ' . h($price) . '</h1>'
        . '<p style="margin:0 0 16px;color:#1a1410">' . h($name) . '</p>'
        . '<table role="presentation" cellpadding="0" cellspacing="0">' . $rows . '</table>'
        . '<p style="margin:18px 0 0"><a href="https://dashboard.stripe.com/payments" style="color:#b3262f">Voir dans Stripe →</a></p>'
        . '</body></html>';
    return ['to' => $to, 'subject' => "Vente : $name — $price", 'html' => $html, 'text' => $text];
}

/** Début du pitch, coupé à la fin d'une phrase. */
function email_teaser(string $pitch, int $max = 260): string
{
    if (mb_strlen($pitch) <= $max) {
        return $pitch;
    }
    $cut = mb_substr($pitch, 0, $max);
    $end = max((int) mb_strrpos($cut, '. '), (int) mb_strrpos($cut, ' : '));
    return $end > 80 ? mb_substr($cut, 0, $end + 1) . ' …' : rtrim($cut) . '…';
}

function build_code_email(array $row): array
{
    $code = $row['code'];
    $key = $row['scenario'] && isset(scenarios()[$row['scenario']]) ? $row['scenario'] : null;
    $scenario = $key ? scenarios()[$key] : null;
    $ready = $row['party_id'] !== null && $scenario;
    $button = $ready ? site_url(party_url('reglages.php', ['id' => $row['party_id']])) : site_url('/organisateur/');
    $cover = $key && is_file(ROOT_DIR . "/public/covers/$key.jpg") ? site_url("/covers/$key.jpg") : site_url('/covers/annees-folles.jpg');

    if ($ready) {
        $subject = 'Ta murder party « ' . $scenario['name'] . ' » est prête';
        $title = 'Ta murder party est prête !';
        $steps = ['Ajoute la date, l’heure et le lieu.', 'Partage le lien d’inscription à tes invités.', 'Attribue les rôles et envoie les fiches : chacun reçoit son personnage et son costume.'];
        $cta = 'Ouvrir ma soirée';
    } else {
        $subject = 'Ton code d’accès Murder party : ' . $code;
        $title = 'Merci pour ton achat !';
        $steps = ['Connecte-toi ou crée ton compte organisateur.', 'Saisis ton code dans « Codes d’accès ».', 'Ta soirée est créée : il ne reste qu’à inviter tes amis.'];
        $cta = 'Utiliser mon code';
    }

    $text = "$title\n\n"
        . ($scenario ? $scenario['name'] . ' — ' . $scenario['theme'] . ', ' . $scenario['players'] . "\n\n" : '')
        . ($ready ? '' : "Ton code d’accès : $code\n\n")
        . implode("\n", array_map(static fn ($n, $s) => ($n + 1) . ". $s", array_keys($steps), $steps))
        . "\n\n$cta : $button\n\n" . ($ready ? "Référence de ton achat : $code\n\n" : '') . "Bonne enquête !\nLes murder parties de la Tanière Geek";

    $serif = "'Bodoni 72',Didot,'Bodoni MT',Georgia,serif";
    $type = "'American Typewriter','Courier New',Courier,monospace";
    $sans = "-apple-system,BlinkMacSystemFont,'Segoe UI',Helvetica,Arial,sans-serif";
    $stepsHtml = '';
    foreach ($steps as $n => $step) {
        $stepsHtml .= '<tr><td width="44" valign="top" style="padding:0 0 16px">'
            . '<div style="width:34px;height:34px;line-height:34px;background:#b3262f;color:#efe4cf;text-align:center;font:italic 20px/34px ' . $serif . '">' . ['I', 'II', 'III'][$n] . '</div></td>'
            . '<td valign="middle" style="padding:0 0 16px 8px;color:#e8dccb;font:18px/1.5 ' . $sans . '">' . h($step) . '</td></tr>';
    }
    $html = '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<meta name="color-scheme" content="dark light"><title>' . h($subject) . '</title></head>'
        . '<body style="margin:0;padding:0;background:#141110">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#141110"><tr><td align="center" style="padding:24px 12px">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px">'
        . '<tr><td style="padding:0 4px 18px"><p style="margin:0;color:#efe4cf;font:italic 28px/1 ' . $serif . '">Les murder parties</p>'
        . '<p style="margin:6px 0 0;color:#b3262f;font:11px ' . $type . ';letter-spacing:4px;text-transform:uppercase">de la Tanière Geek</p></td></tr>'
        . '<tr><td style="background:#171311;border:1px solid #3b302b">'
        . '<img src="' . h($cover) . '" width="620" alt="' . h($scenario['name'] ?? 'Murder party') . '" style="display:block;width:100%;max-width:620px;height:auto;border:0;border-bottom:4px solid #efe4cf">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td style="padding:30px 32px 34px">'
        . ($scenario ? '<p style="margin:0 0 10px;color:#d9505a;font:12px ' . $type . ';letter-spacing:3px;text-transform:uppercase">' . h($scenario['theme'] . ' · ' . $scenario['players']) . '</p>' : '')
        . '<h1 style="margin:0 0 6px;color:#f3e6cc;font:normal 34px/1.2 ' . $serif . '">' . h($title) . '</h1>'
        . ($scenario ? '<p style="margin:0 0 18px;color:#f3e6cc;font:italic 24px/1.3 ' . $serif . '">« ' . h($scenario['name']) . ' »</p>'
            . '<p style="margin:0 0 26px;color:#cdbfae;font:italic 17px/1.6 ' . $serif . '">' . h(email_teaser($scenario['pitch'])) . '</p>' : '')
        . ($ready ? '' : '<p style="margin:0 0 8px;color:#cdbfae;font:17px ' . $sans . '">Ton code d’accès :</p>'
            . '<p style="margin:0 0 26px;padding:18px;background:#141110;border:3px double #b3262f;text-align:center;color:#efe4cf;font:bold 26px ' . $type . ';letter-spacing:2px;white-space:nowrap">' . h($code) . '</p>')
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 10px">' . $stepsHtml . '</table>'
        . '<table role="presentation" cellpadding="0" cellspacing="0" style="margin:6px 0 24px"><tr><td style="background:#b3262f">'
        . '<a href="' . h($button) . '" style="display:inline-block;padding:17px 30px;color:#efe4cf;font:17px ' . $type . ';letter-spacing:3px;text-transform:uppercase;text-decoration:none">' . h($cta) . ' →</a></td></tr></table>'
        . '<p style="margin:0;color:#e8dccb;font:italic 20px ' . $serif . '">Bonne enquête !</p>'
        . '</td></tr></table></td></tr>'
        . '<tr><td align="center" style="padding:18px 10px 0;color:#8a7d70;font:13px/1.6 ' . $sans . '">'
        . ($ready ? 'Référence de ton achat : ' . h($code) . '<br>' : '')
        . '<a href="' . h(site_url('/')) . '" style="color:#8a7d70">' . h(parse_url(site_url('/'), PHP_URL_HOST)) . '</a></td></tr>'
        . '</table></td></tr></table></body></html>';
    return ['to' => $row['email'], 'subject' => $subject, 'html' => $html, 'text' => $text];
}

/** Vérifie la signature d'un webhook Stripe (en-tête Stripe-Signature). */
function stripe_signature_valid(string $payload, string $header, string $secret, int $tolerance = 300): bool
{
    $timestamp = null;
    $signatures = [];
    foreach (explode(',', $header) as $part) {
        [$k, $v] = array_pad(explode('=', trim($part), 2), 2, '');
        if ($k === 't') {
            $timestamp = (int) $v;
        } elseif ($k === 'v1') {
            $signatures[] = $v;
        }
    }
    if (!$timestamp || !$signatures || abs(time() - $timestamp) > $tolerance) {
        return false;
    }
    $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);
    foreach ($signatures as $signature) {
        if (hash_equals($expected, $signature)) {
            return true;
        }
    }
    return false;
}
