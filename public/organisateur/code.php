<?php
declare(strict_types=1);

/*
 * Ajoute un code d'accès au compte de l'organisateur.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
if (!is_post()) {
    redirect('/organisateur/');
}
check_csrf();
$result = redeem_access_code($organizer, post_string('code', 40));
if (isset($result['error'])) {
    flash('error', $result['error']);
} elseif ($result['party_id']) {
    flash('success', 'Code validé : ta murder party est créée. Ajoute la date, l’heure et le lieu.');
    redirect(party_url('reglages.php', ['id' => $result['party_id']]));
} else {
    flash('success', 'Code ajouté : tu peux créer ta murder party.');
}
redirect('/organisateur/#codes');
