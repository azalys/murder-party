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
    return $row;
}

function build_code_email(array $row): array
{
    $url = site_url('/organisateur/');
    $code = $row['code'];
    $name = $row['scenario'] ? scenarios()[$row['scenario']]['name'] : null;
    if ($row['party_id'] !== null && $name) {
        $text = "Merci pour ton achat !\n\nTa murder party « $name » est prête dans ton espace organisateur : $url\n\n"
            . "1. Ajoute la date, l’heure et le lieu.\n2. Partage le lien d’inscription à tes invités.\n3. Attribue les rôles et envoie les fiches.\n\nRéférence de ton achat : $code\n\nBonne enquête !";
        $html = '<div style="font-family:Georgia,serif;max-width:520px;margin:auto;color:#2a211c">'
            . '<h1 style="font-size:22px">Merci pour ton achat !</h1>'
            . '<p>Ta murder party <strong>« ' . h($name) . ' »</strong> est prête dans ton espace organisateur.</p>'
            . '<p><a href="' . h($url) . '" style="display:inline-block;background:#8e2236;color:#fff;padding:12px 18px;border-radius:8px;text-decoration:none">Ouvrir ma soirée</a></p>'
            . '<ol><li>Ajoute la date, l’heure et le lieu.</li><li>Partage le lien d’inscription à tes invités.</li><li>Attribue les rôles et envoie les fiches.</li></ol>'
            . '<p style="color:#777">Référence de ton achat : ' . h($code) . '</p><p>Bonne enquête !</p></div>';
        return ['to' => $row['email'], 'subject' => "Ta murder party « $name » est prête", 'html' => $html, 'text' => $text];
    }
    $text = "Merci pour ton achat !\n\nTon code d’accès : $code\n\nIl permet de créer 1 murder party.\n"
        . ($name ? "Il permet de créer la murder party « $name ».\n" : '')
        . "1. Connecte-toi (ou crée ton compte) : $url\n2. Saisis le code dans « Codes d’accès ».\n3. Ta soirée est créée.\n\nBonne enquête !";
    $html = '<div style="font-family:Georgia,serif;max-width:520px;margin:auto;color:#2a211c">'
        . '<h1 style="font-size:22px">Merci pour ton achat !</h1>'
        . '<p>Ton code d’accès, valable pour ' . ($name ? 'la murder party <strong>« ' . h($name) . ' »</strong>' : '1 murder party') . ' :</p>'
        . '<p style="font-size:26px;font-weight:bold;letter-spacing:2px;background:#f3e6cc;padding:14px;text-align:center;border-radius:8px">' . h($code) . '</p>'
        . '<ol><li>Connecte-toi ou crée ton compte : <a href="' . h($url) . '">' . h($url) . '</a></li>'
        . '<li>Saisis le code dans « Codes d’accès ».</li><li>Ta soirée est créée.</li></ol>'
        . '<p>Bonne enquête !</p></div>';
    return ['to' => $row['email'], 'subject' => "Ton code d’accès Murder party : $code", 'html' => $html, 'text' => $text];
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
