<?php
declare(strict_types=1);

/*
 * Tableau de bord : inscrits, attribution des personnages, état des envois.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();

if (is_post()) {
    check_csrf();
    $action = $_POST['action'] ?? '';
    $participantId = post_int('participant_id');
    $participant = $participantId ? find_participant($participantId) : null;
    if (!$participant) {
        flash('error', 'Cette inscription n’existe plus.');
        redirect('/organisateur/');
    }
    $anchor = '#p' . $participant['id'];

    if ($action === 'assign') {
        $characterId = post_int('character_id');
        if ($characterId !== null && !find_character($characterId)) {
            flash('error', 'Ce personnage n’existe plus.');
            redirect('/organisateur/' . $anchor);
        }
        if ($characterId === ($participant['character_id'] !== null ? (int) $participant['character_id'] : null)) {
            redirect('/organisateur/' . $anchor);
        }
        try {
            // Changer de personnage remet l'envoi à faire.
            q(
                "UPDATE participants SET character_id = ?, send_status = 'none', last_error = NULL WHERE id = ?",
                [$characterId, $participant['id']]
            );
        } catch (PDOException $e) {
            if (!is_unique_violation($e)) {
                throw $e;
            }
            $holder = q('SELECT first_name FROM participants WHERE character_id = ?', [$characterId])->fetchColumn();
            flash('error', 'Ce personnage est déjà attribué' . ($holder !== false ? ' à ' . $holder : '') . '.');
            redirect('/organisateur/' . $anchor);
        }
        $character = $characterId ? find_character($characterId) : null;
        flash('success', $character
            ? $participant['first_name'] . ' jouera ' . $character['name'] . '.'
            : 'Personnage retiré à ' . $participant['first_name'] . '.');
        redirect('/organisateur/' . $anchor);
    }

    if ($action === 'delete') {
        q('DELETE FROM participants WHERE id = ?', [$participant['id']]);
        flash('success', 'Inscription de ' . $participant['first_name'] . ' supprimée.');
        redirect('/organisateur/');
    }

    redirect('/organisateur/');
}

$event = event_settings();
$participants = all_participants();
$characters = all_characters();
$counts = ['todo' => 0, 'ready' => 0, 'sent' => 0, 'failed' => 0];
foreach ($participants as $p) {
    $counts[participant_state($p)[0]]++;
}
$eventProblem = event_incomplete($event);

page_header('Inscrits — ' . $event['name'], $organizer, 'participants');
?>
<h1>Inscrits <span class="count"><?= count($participants) ?></span></h1>
<p class="lead"><?= h($event['name']) ?> · <?= h(format_event_date($event['event_date'])) ?></p>

<ul class="stats" aria-label="Résumé">
    <li><strong><?= $counts['todo'] ?></strong> à attribuer</li>
    <li><strong><?= $counts['ready'] ?></strong> prêts à envoyer</li>
    <li><strong><?= $counts['sent'] ?></strong> envoyés</li>
    <li><strong><?= $counts['failed'] ?></strong> en échec</li>
</ul>

<?php if ($eventProblem): ?>
    <p class="notice notice-info"><?= h($eventProblem) ?> <a href="/organisateur/soiree.php">Compléter la soirée</a></p>
<?php endif; ?>
<?php if (!$characters): ?>
    <p class="notice notice-info">Aucun personnage pour l’instant. <a href="/organisateur/personnage.php">Créer une fiche</a></p>
<?php endif; ?>

<?php if (!$participants): ?>
    <p class="empty card">Personne n’est encore inscrit. Partage le lien de la page d’accueil !</p>
<?php else: ?>
<ul class="list">
<?php foreach ($participants as $p):
    [$stateCode, $stateLabel] = participant_state($p);
    $sentBefore = already_sent_current($p);
    ?>
    <li class="card participant" id="p<?= (int) $p['id'] ?>">
        <div class="participant-head">
            <div>
                <h2 class="item-title"><?= h($p['first_name']) ?></h2>
                <p class="meta email"><?= h($p['email']) ?></p>
            </div>
            <span class="badge badge-<?= h($stateCode) ?>"><?= h($stateLabel) ?></span>
        </div>

        <form method="post" action="/organisateur/" class="assign">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="assign">
            <input type="hidden" name="participant_id" value="<?= (int) $p['id'] ?>">
            <label for="character-<?= (int) $p['id'] ?>">Personnage</label>
            <div class="inline">
                <select id="character-<?= (int) $p['id'] ?>" name="character_id">
                    <option value="">— Aucun —</option>
                    <?php foreach ($characters as $c):
                        $mine = (int) $c['id'] === (int) $p['character_id'];
                        if ($c['participant_id'] && !$mine) {
                            continue; // déjà attribué à quelqu'un d'autre
                        } ?>
                        <option value="<?= (int) $c['id'] ?>"<?= $mine ? ' selected' : '' ?>><?= h($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="button button-secondary">Attribuer</button>
            </div>
        </form>

        <?php if ($p['send_status'] === 'failed' && $p['last_error']): ?>
            <p class="notice notice-error send-error"><strong>Échec du dernier envoi :</strong> <?= h($p['last_error']) ?></p>
        <?php endif; ?>
        <?php if ($sentBefore): ?>
            <p class="meta">Dernier envoi : <?= h(format_datetime($p['last_sent_at'])) ?></p>
        <?php endif; ?>

        <div class="actions">
            <?php if ($p['character_id']): ?>
                <?php if ($stateCode === 'failed'): ?>
                    <a class="button" href="/organisateur/envoyer.php?id=<?= (int) $p['id'] ?>">Réessayer l’envoi</a>
                <?php elseif ($sentBefore): ?>
                    <a class="button button-secondary" href="/organisateur/envoyer.php?id=<?= (int) $p['id'] ?>">Renvoyer la fiche</a>
                <?php else: ?>
                    <a class="button" href="/organisateur/envoyer.php?id=<?= (int) $p['id'] ?>">Envoyer la fiche</a>
                <?php endif; ?>
            <?php endif; ?>
            <form method="post" action="/organisateur/" data-confirm="Supprimer l’inscription de <?= h($p['first_name']) ?> (<?= h($p['email']) ?>) ?">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="participant_id" value="<?= (int) $p['id'] ?>">
                <button type="submit" class="link-button danger">Supprimer l’inscription</button>
            </form>
        </div>
    </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
<?php
page_footer();
