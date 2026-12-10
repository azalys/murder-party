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

    // ---- Version HTML (styles en ligne, une colonne, lisible sur téléphone)
    $p = static fn (string $value): string => nl2br(h($value), false);
    $font = "font-family:Georgia,'Times New Roman',serif;";
    $sans = "font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;";
    $sectionTitle = $font . 'margin:0 0 8px;font-size:18px;line-height:1.3;color:#7a1c2c;';
    $bodyText = $sans . 'margin:0;font-size:16px;line-height:1.6;color:#2a2320;';

    $html = '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>' . h($subject) . '</title></head>'
        . '<body style="margin:0;padding:0;background:#1b1716;">'
        . '<div style="display:none;max-height:0;overflow:hidden;">' . h('Tu joueras ' . $character['name'] . '. ' . $closing) . '</div>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#1b1716;"><tr><td align="center" style="padding:16px 8px;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#f6efe3;border-radius:10px;">'
        // En-tête
        . '<tr><td style="padding:28px 22px 8px;border-top:6px solid #7a1c2c;border-radius:10px 10px 0 0;">'
        . '<p style="' . $sans . 'margin:0 0 6px;font-size:13px;letter-spacing:1px;text-transform:uppercase;color:#7a1c2c;">' . h($partyName) . '</p>'
        . '<h1 style="' . $font . 'margin:0;font-size:26px;line-height:1.25;color:#1b1716;">' . h($greeting) . '</h1>'
        . '</td></tr>'
        // Rendez-vous
        . '<tr><td style="padding:16px 22px;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;"><tr><td style="padding:14px 16px;">'
        . '<p style="' . $bodyText . '"><strong>Quand :</strong> ' . h($when) . '<br><strong>Où :</strong> ' . $p($event['location']) . '</p>'
        . '</td></tr></table></td></tr>';

    foreach ($sections as [$label, $body]) {
        $html .= '<tr><td style="padding:14px 22px;">'
            . '<h2 style="' . $sectionTitle . '">' . h($label) . '</h2>'
            . '<p style="' . $bodyText . '">' . $p($body) . '</p>'
            . '</td></tr>';
    }

    if ($outfit) {
        $html .= '<tr><td style="padding:18px 22px;">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#7a1c2c;border-radius:8px;"><tr><td style="padding:18px 16px;">'
            . '<h2 style="' . $font . 'margin:0 0 10px;font-size:20px;color:#f6efe3;">👗 Comment t’habiller</h2>';
        if (!empty($character['avatar'])) {
            $html .= '<p style="margin:0 0 14px;text-align:center;"><img src="' . h(site_url($character['avatar'])) . '" width="260" alt="' . h('Exemple de tenue pour ' . $character['name']) . '" style="display:inline-block;width:260px;max-width:100%;height:auto;border-radius:8px;border:0;"></p>';
        }
        foreach ($outfit as [$label, $body]) {
            $html .= '<p style="' . $sans . 'margin:0 0 10px;font-size:16px;line-height:1.6;color:#f6efe3;"><strong>' . h($label) . ' :</strong><br>' . $p($body) . '</p>';
        }
        $html .= '</td></tr></table></td></tr>';
    }

    $html .= '<tr><td style="padding:18px 22px 28px;">'
        . '<p style="' . $font . 'margin:0;font-size:17px;font-style:italic;color:#7a1c2c;">' . h($closing) . '</p>'
        . '</td></tr></table></td></tr></table></body></html>';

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
