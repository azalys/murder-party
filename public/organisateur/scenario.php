<?php
declare(strict_types=1);

/*
 * Crée une murder party complète à partir d'un scénario prêt à jouer.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
if (!is_post()) {
    redirect('/organisateur/');
}
check_csrf();

$key = is_string($_POST['scenario'] ?? null) ? $_POST['scenario'] : '';
if (!isset(scenarios()[$key])) {
    flash('error', 'Ce scénario n’existe pas.');
    redirect('/organisateur/');
}
$partyId = with_party_credit($organizer, fn () => create_party_from_scenario((int) $organizer['id'], $key));
if ($partyId === null) {
    flash('error', NO_CREDIT_MESSAGE);
    redirect('/organisateur/#codes');
}
flash('success', 'Murder party « ' . scenarios()[$key]['name'] . ' » créée avec ses 10 personnages. Ajoute la date, l’heure et le lieu, puis lis la solution dans les notes de l’organisateur.');
redirect(party_url('reglages.php', ['id' => $partyId]));
