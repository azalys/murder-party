<?php
declare(strict_types=1);

/*
 * Vérification puis envoi de la fiche d'un participant.
 * GET  : récapitulatif (prénom, adresse, personnage) à confirmer.
 * POST : envoi. Le personnage confirmé doit toujours être celui attribué.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$party = require_party($organizer);
$partyId = (int) $party['id'];
$list = party_url('inscrits.php', $party);

$raw = $_GET['id'] ?? '';
$id = is_string($raw) && ctype_digit($raw) ? (int) $raw : 0;
$participant = find_participant($partyId, $id);
if (!$participant) {
    flash('error', 'Cette inscription n’existe plus.');
    redirect($list);
}
$back = $list . '#p' . $participant['id'];
if (!$participant['character_id']) {
    flash('error', 'Attribue d’abord un personnage à ' . $participant['first_name'] . '.');
    redirect($back);
}

$partyProblem = party_incomplete($party);

if (is_post()) {
    check_csrf();
    if ($partyProblem) {
        flash('error', $partyProblem);
        redirect($back);
    }
    $limit = (int) env('MAIL_DAILY_LIMIT', '300');
    $bucket = 'mail-orga:' . $organizer['id'];
    if (throttled($bucket, $limit, 86400)) {
        flash('error', "Limite de $limit e-mails sur 24 heures atteinte pour ton compte. Réessaie plus tard.");
        redirect($back);
    }

    $result = transaction(function () use ($participant, $party, $partyId, $bucket) {
        // Verrou : deux clics ou deux onglets ne peuvent pas envoyer en même temps.
        $current = q('SELECT * FROM participants WHERE id = ? AND party_id = ? FOR UPDATE', [$participant['id'], $partyId])->fetch();
        if (!$current || (string) $current['character_id'] !== (string) post_int('character_id')) {
            return ['error', 'Le personnage attribué a changé entre-temps : vérifie à nouveau avant d’envoyer.'];
        }
        $character = find_character($partyId, (int) $current['character_id']);
        $mail = build_character_email($party, $current, $character);
        record_attempt($bucket);
        try {
            send_email($mail);
        } catch (MailError $e) {
            q("UPDATE participants SET send_status = 'failed', last_error = ? WHERE id = ?", [mb_substr($e->getMessage(), 0, 1000), $current['id']]);
            return ['error', 'L’envoi à ' . $current['first_name'] . ' a échoué : ' . $e->getMessage()];
        }
        q(
            "UPDATE participants SET send_status = 'sent', last_error = NULL, last_sent_at = now(), last_sent_character_id = character_id WHERE id = ?",
            [$current['id']]
        );
        return ['success', 'Fiche « ' . $character['name'] . ' » envoyée à ' . $current['first_name'] . ' (' . $current['email'] . ').'];
    });
    flash($result[0], $result[1]);
    redirect($back);
}

$resend = already_sent_current($participant);
page_header('Envoyer la fiche', $organizer, 'participants', $party);
?>
<p class="back"><a href="<?= h($back) ?>">← Retour aux inscrits</a></p>
<h1><?= $resend ? 'Renvoyer la fiche' : 'Envoyer la fiche' ?></h1>
<p class="lead">Vérifie avant d’envoyer : chaque participant ne doit recevoir que sa propre fiche.</p>

<section class="card">
    <dl class="recap">
        <div><dt>Prénom</dt><dd><?= h($participant['first_name']) ?></dd></div>
        <div><dt>Adresse destinataire</dt><dd class="email"><?= h($participant['email']) ?></dd></div>
        <div><dt>Personnage</dt><dd><?= h($participant['character_name']) ?></dd></div>
    </dl>
    <?php if ($resend): ?>
        <p class="notice notice-info">Cette fiche a déjà été envoyée le <?= h(format_datetime($participant['last_sent_at'])) ?>. Confirmer l’enverra une nouvelle fois.</p>
    <?php endif; ?>
    <?php if ($partyProblem): ?>
        <p class="notice notice-error"><?= h($partyProblem) ?> <a href="<?= h(party_url('reglages.php', $party)) ?>">Compléter la soirée</a></p>
    <?php else: ?>
        <form method="post" action="<?= h(party_url('envoyer.php', $party, ['id' => $participant['id']])) ?>" data-busy="Envoi en cours…">
            <?= csrf_field() ?>
            <input type="hidden" name="character_id" value="<?= (int) $participant['character_id'] ?>">
            <div class="actions">
                <button type="submit" class="button"><?= $resend ? 'Confirmer le renvoi' : 'Confirmer l’envoi' ?></button>
                <a class="button button-secondary" href="<?= h($back) ?>">Annuler</a>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php
page_footer();
