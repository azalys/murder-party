<?php
declare(strict_types=1);

/*
 * E-mail de fiche personnage : contenu (HTML + texte) et envoi.
 *
 * MAIL_TRANSPORT :
 *   resend : envoi réel par l'API Resend (RESEND_API_KEY, MAIL_FROM)
 *   outbox : écrit chaque e-mail dans un fichier JSON (MAIL_OUTBOX_DIR), pour les tests
 */

final class MailError extends RuntimeException
{
}

/**
 * Construit l'e-mail d'un participant à partir de SA fiche uniquement.
 * @return array{to:string, subject:string, html:string, text:string}
 */
function build_character_email(array $event, array $participant, array $character): array
{
    $partyName = $event['name'];
    $firstName = $participant['first_name'];
    $subject = 'Ta fiche personnage pour ' . $partyName;
    $greeting = 'Salut ' . $firstName . ', tu joueras ' . $character['name'] . ' !';
    $when = format_event_date($event['event_date']) . ' à ' . format_event_time($event['event_time']);
    $closing = 'Garde cette fiche pour toi jusqu’à la soirée.';

    $sections = [];
    foreach (CHARACTER_FIELDS as $column => [, , , $label]) {
        if (in_array($column, OUTFIT_FIELDS, true)) {
            continue;
        }
        if (trim($character[$column]) !== '') {
            $sections[] = [$label, $character[$column]];
        }
    }
    $outfit = [];
    foreach (OUTFIT_FIELDS as $column) {
        if (trim($character[$column]) !== '') {
            $outfit[] = [CHARACTER_FIELDS[$column][3], $character[$column]];
        }
    }

    // ---- Version texte
    $text = $greeting . "\n\n";
    $text .= "Rendez-vous : $when\nLieu : {$event['location']}\n\n";
    foreach ($sections as [$label, $body]) {
        $text .= mb_strtoupper($label) . "\n" . $body . "\n\n";
    }
    if ($outfit) {
        $text .= "COMMENT T’HABILLER\n";
        if (!empty($character['avatar'])) {
            $text .= 'Exemple de tenue : ' . site_url($character['avatar']) . "\n";
        }
        foreach ($outfit as [$label, $body]) {
            $text .= "- $label : $body\n";
        }
        $text .= "\n";
    }
    $text .= $closing . "\n";
    $promo = site_url('/?utm_source=email&utm_medium=fiche&utm_campaign=organise-la-tienne');
    $text .= "\n—\nTu as aimé jouer ? Organise la tienne : 8 enquêtes clé en main, de 4 à 10 joueurs, " . format_price(party_price_cents()) . " pour toute la tablée.\n" . $promo . "\n";

    // ---- Version HTML : dossier d'enquête « film noir » (styles en ligne, une colonne, lisible sur téléphone)
    $p = static fn (string $value): string => nl2br(h($value), false);
    $display = "font-family:'Bodoni 72',Didot,'Bodoni MT',Georgia,serif;";
    $type = "font-family:'American Typewriter','Courier New',Courier,monospace;";
    $sans = "font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;";
    $label = $type . 'margin:0 0 8px;font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#b3262f;';
    $bodyText = $sans . 'margin:0;font-size:17px;line-height:1.65;color:#241c18;';
    $key = $event['scenario'] ?? null;
    $cover = $key && is_string($key) && preg_match('/^[a-z-]+$/', $key) && is_file(ROOT_DIR . "/public/covers/$key.jpg") ? site_url("/covers/$key.jpg") : null;

    $html = '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="dark light">'
        . '<title>' . h($subject) . '</title></head>'
        . '<body style="margin:0;padding:0;background:#0e0c0b;">'
        . '<div style="display:none;max-height:0;overflow:hidden;">' . h('Tu joueras ' . $character['name'] . '. ' . $closing) . '</div>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#0e0c0b;"><tr><td align="center" style="padding:26px 10px;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;">'
        // Marque
        . '<tr><td style="padding:0 4px 18px;">'
        . '<p style="' . $display . 'margin:0;font-size:28px;font-style:italic;line-height:1;color:#efe4cf;">Les murder parties</p>'
        . '<p style="' . $type . 'margin:6px 0 0;font-size:11px;letter-spacing:4px;text-transform:uppercase;color:#b3262f;">de la Tanière Geek</p>'
        . '</td></tr>'
        . ($cover ? '<tr><td><img src="' . h($cover) . '" width="620" alt="" style="display:block;width:100%;max-width:620px;height:auto;border:0;border-bottom:4px solid #efe4cf;"></td></tr>' : '')
        // Feuille du dossier
        . '<tr><td style="background:#efe4cf;padding:30px 28px 10px;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>'
        . '<td style="' . $type . 'font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#241c18;">Dossier · ' . h($partyName) . '</td>'
        . '<td align="right"><span style="' . $type . 'display:inline-block;border:3px double #b3262f;color:#b3262f;padding:4px 8px;font-size:11px;letter-spacing:2px;text-transform:uppercase;">Confidentiel</span></td>'
        . '</tr></table>'
        . '<h1 style="' . $display . 'margin:22px 0 4px;font-size:34px;line-height:1.12;font-weight:normal;color:#1a1412;">Salut ' . h($firstName) . ',</h1>'
        . '<p style="' . $display . 'margin:0 0 24px;font-size:26px;line-height:1.2;font-style:italic;color:#b3262f;">tu joueras ' . h($character['name']) . '.</p>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #241c18;border-bottom:1px solid #241c18;"><tr><td style="padding:14px 0;">'
        . '<p style="' . $label . '">Rendez-vous</p>'
        . '<p style="' . $bodyText . '"><strong>' . h($when) . '</strong><br>' . $p($event['location']) . '</p>'
        . '</td></tr></table>'
        . '</td></tr>';

    foreach ($sections as [$title, $body]) {
        $html .= '<tr><td style="background:#efe4cf;padding:20px 28px 4px;">'
            . '<p style="' . $label . '">' . h($title) . '</p>'
            . '<p style="' . $bodyText . '">' . $p($body) . '</p>'
            . '</td></tr>';
    }

    if ($outfit) {
        $html .= '<tr><td style="background:#efe4cf;padding:26px 28px 6px;">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#171311;"><tr><td style="padding:24px 22px;">'
            . '<p style="' . $type . 'margin:0 0 6px;font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#d9505a;">Pièce à conviction</p>'
            . '<h2 style="' . $display . 'margin:0 0 16px;font-size:26px;font-weight:normal;font-style:italic;color:#efe4cf;">Comment t’habiller</h2>';
        if (!empty($character['avatar'])) {
            $html .= '<p style="margin:0 0 18px;text-align:center;"><img src="' . h(site_url($character['avatar'])) . '" width="280" alt="' . h('Exemple de tenue pour ' . $character['name']) . '" style="display:inline-block;width:280px;max-width:100%;height:auto;border:4px solid #efe4cf;"></p>';
        }
        foreach ($outfit as [$title, $body]) {
            $html .= '<p style="' . $type . 'margin:0 0 4px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#d9505a;">' . h($title) . '</p>'
                . '<p style="' . $sans . 'margin:0 0 14px;font-size:17px;line-height:1.6;color:#efe4cf;">' . $p($body) . '</p>';
        }
        $html .= '</td></tr></table></td></tr>';
    }

    $html .= '<tr><td style="background:#efe4cf;padding:22px 28px 30px;">'
        . '<p style="' . $display . 'margin:0;font-size:20px;font-style:italic;color:#b3262f;">' . h($closing) . '</p>'
        . '</td></tr>'
        . '<tr><td style="padding:28px 0 0;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #3b302b;"><tr><td style="padding:24px 26px;">'
        . '<p style="' . $type . 'margin:0 0 8px;font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#d9505a;">Après la soirée</p>'
        . '<p style="' . $display . 'margin:0 0 8px;font-size:26px;line-height:1.15;font-style:italic;color:#efe4cf;">Organise la tienne.</p>'
        . '<p style="' . $sans . 'margin:0 0 18px;font-size:16px;line-height:1.6;color:#bfb3a3;">8 enquêtes clé en main, de 4 à 10 joueurs&nbsp;: scénario, personnages, costumes, et les fiches partent toutes seules. ' . h(format_price(party_price_cents())) . ' pour toute la tablée.</p>'
        . '<table role="presentation" cellpadding="0" cellspacing="0"><tr><td style="background:#b3262f;">'
        . '<a href="' . h($promo) . '" style="' . $type . 'display:inline-block;padding:14px 24px;color:#efe4cf;font-size:15px;letter-spacing:3px;text-transform:uppercase;text-decoration:none;">Choisir mon enquête →</a>'
        . '</td></tr></table>'
        . '</td></tr></table></td></tr>'
        . '<tr><td align="center" style="' . $sans . 'padding:18px 10px 0;font-size:13px;color:#8a7d70;">'
        . '<a href="' . h(site_url('/')) . '" style="color:#8a7d70;">' . h((string) parse_url(site_url('/'), PHP_URL_HOST)) . '</a></td></tr>'
        . '</table></td></tr></table></body></html>';

    return ['to' => $participant['email'], 'subject' => $subject, 'html' => $html, 'text' => $text];
}

/** Envoie l'e-mail ; lève MailError avec un message lisible en cas d'échec. */
function send_email(array $mail): void
{
    $transport = env('MAIL_TRANSPORT', 'resend');
    if ($transport === 'outbox') {
        send_to_outbox($mail);
        return;
    }
    if ($transport !== 'resend') {
        throw new MailError("MAIL_TRANSPORT inconnu : « $transport » (attendu : resend ou outbox).");
    }
    send_with_resend($mail);
}

function send_with_resend(array $mail): void
{
    $key = env('RESEND_API_KEY');
    $from = env('MAIL_FROM');
    if ($key === '' || $from === '') {
        throw new MailError('Envoi non configuré : renseigne RESEND_API_KEY et MAIL_FROM dans .env.');
    }
    $payload = [
        'from'    => $from,
        'to'      => [$mail['to']],
        'subject' => $mail['subject'],
        'html'    => $mail['html'],
        'text'    => $mail['text'],
    ];
    if (env('MAIL_REPLY_TO') !== '') {
        $payload['reply_to'] = env('MAIL_REPLY_TO');
    }
    $ch = curl_init(env('RESEND_API_URL', 'https://api.resend.com/emails'));
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . $key,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ]);
    $response = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $curlError = curl_error($ch);

    if ($response === false) {
        throw new MailError('Impossible de joindre Resend : ' . $curlError);
    }
    if ($status < 200 || $status >= 300) {
        $data = json_decode((string) $response, true);
        $message = is_array($data) && isset($data['message']) ? (string) $data['message'] : mb_substr((string) $response, 0, 300);
        throw new MailError("Resend a refusé l’envoi (HTTP $status) : $message");
    }
}

function send_to_outbox(array $mail): void
{
    $dir = env('MAIL_OUTBOX_DIR', ROOT_DIR . '/storage/outbox');
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new MailError("Dossier d’envoi de test inaccessible : $dir");
    }
    $file = sprintf('%s/%s-%s.json', $dir, date('Ymd-His'), bin2hex(random_bytes(4)));
    if (file_put_contents($file, json_encode($mail, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) === false) {
        throw new MailError("Écriture impossible dans $dir");
    }
}
