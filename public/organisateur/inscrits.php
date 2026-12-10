<?php
declare(strict_types=1);

/*
 * Inscrits d'une murder party : attribution des personnages, état des envois.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$party = require_party($organizer);
$partyId = (int) $party['id'];
$self = party_url('inscrits.php', $party);

if (is_post()) {
    check_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'join') {
        $firstName = post_string('first_name', MAX_FIRST_NAME);
        if ($firstName === '') {
            flash('error', 'Indique ton prénom pour t’inscrire comme joueur.');
            redirect($self);
        }
        try {
            q('INSERT INTO participants (party_id, first_name, email) VALUES (?, ?, ?)', [$partyId, $firstName, normalize_email($organizer['email'])]);
            flash('success', 'Tu joues aussi ! Attribue les rôles au hasard pour ne pas savoir qui est le tueur.');
        } catch (PDOException $e) {
            if (!is_unique_violation($e)) {
                throw $e;
            }
            flash('info', 'Tu es déjà inscrit·e dans cette soirée.');
        }
        redirect($self);
    }

    if ($action === 'random') {
        $result = assign_randomly($partyId);
        if ($result['assigned'] === 0 && $result['missing'] === 0) {
            flash('info', 'Tous les inscrits ont déjà un personnage.');
        } elseif ($result['missing'] > 0) {
            flash('error', $result['assigned'] . ' rôle(s) attribué(s) au hasard. Il manque ' . $result['missing'] . ' personnage(s) : crée d’autres fiches.');
        } else {
            flash('success', $result['assigned'] . ' rôle(s) attribué(s) au hasard.');
        }
        redirect($self);
    }

    $participantId = post_int('participant_id');
    $participant = $participantId ? find_participant($partyId, $participantId) : null;
    if (!$participant) {
        flash('error', 'Cette inscription n’existe plus.');
        redirect($self);
    }
    $back = $self . '#p' . $participant['id'];

    if ($action === 'assign') {
        $characterId = post_int('character_id');
        $character = $characterId !== null ? find_character($partyId, $characterId) : null;
        if ($characterId !== null && !$character) {
            flash('error', 'Ce personnage n’existe plus.');
            redirect($back);
        }
        if ($characterId === ($participant['character_id'] !== null ? (int) $participant['character_id'] : null)) {
            redirect($back);
        }
        try {
            // Changer de personnage remet l'envoi à faire.
            q(
                "UPDATE participants SET character_id = ?, send_status = 'none', last_error = NULL WHERE id = ? AND party_id = ?",
                [$characterId, $participant['id'], $partyId]
            );
        } catch (PDOException $e) {
            if (!is_unique_violation($e)) {
                throw $e;
            }
            $holder = q('SELECT first_name FROM participants WHERE character_id = ? AND party_id = ?', [$characterId, $partyId])->fetchColumn();
            flash('error', 'Ce personnage est déjà attribué' . ($holder !== false ? ' à ' . $holder : '') . '.');
            redirect($back);
        }
        flash('success', $character
            ? $participant['first_name'] . ' jouera ' . $character['name'] . '.'
            : 'Personnage retiré à ' . $participant['first_name'] . '.');
        redirect($back);
    }

    if ($action === 'delete') {
        q('DELETE FROM participants WHERE id = ? AND party_id = ?', [$participant['id'], $partyId]);
        flash('success', 'Inscription de ' . $participant['first_name'] . ' supprimée.');
        redirect($self);
    }

    redirect($self);
}

$participants = all_participants($partyId);
$characters = all_characters($partyId);
$counts = ['todo' => 0, 'ready' => 0, 'sent' => 0, 'failed' => 0];
foreach ($participants as $p) {
    $counts[participant_state($p)[0]]++;
}
$partyProblem = party_incomplete($party);
$me = organizer_participant($party, $organizer);
$unassignedEssentials = array_filter($characters, static fn ($c) => $c['essential'] && !$c['participant_id']);
$waiting = $counts['todo'];

page_header('Inscrits — ' . $party['name'], $organizer, 'participants', $party);
?>
<h1><?= h($party['name']) ?></h1>
<p class="lead"><?= h(format_event_date($party['event_date'])) ?> · <a href="<?= h(party_url('reglages.php', $party)) ?>">Lien d’inscription</a></p>

<h2>Inscrits <span class="count"><?= count($participants) ?></span></h2>
<ul class="stats" aria-label="Résumé">
    <li><strong><?= $counts['todo'] ?></strong> à attribuer</li>
    <li><strong><?= $counts['ready'] ?></strong> prêts à envoyer</li>
    <li><strong><?= $counts['sent'] ?></strong> envoyés</li>
    <li><strong><?= $counts['failed'] ?></strong> en échec</li>
</ul>

<?php if ($partyProblem): ?>
    <p class="notice notice-info"><?= h($partyProblem) ?> <a href="<?= h(party_url('reglages.php', $party)) ?>">Compléter la soirée</a></p>
<?php endif; ?>
<?php if (!$characters): ?>
    <p class="notice notice-info">Aucun personnage pour l’instant. <a href="<?= h(party_url('personnage.php', $party)) ?>">Créer une fiche</a></p>
<?php endif; ?>

<?php if ($participants && $unassignedEssentials): ?>
    <p class="notice notice-info"><?= count($unassignedEssentials) ?> personnage(s) indispensable(s) pas encore attribué(s). Ils doivent être joués pour que l’enquête tienne, même à 4 joueurs. L’attribution au hasard les donne en premier.</p>
<?php endif; ?>

<section class="card tools">
    <?php if ($waiting > 0 && $characters): ?>
    <form method="post" action="<?= h($self) ?>" data-confirm="Attribuer au hasard un personnage à chacun des <?= $waiting ?> inscrit(s) sans rôle ?">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="random">
        <button type="submit" class="button">Attribuer au hasard (<?= $waiting ?>)</button>
        <p class="help">Personne ne choisit : pratique si tu joues aussi. Les rôles indispensables partent en premier.</p>
    </form>
    <?php endif; ?>
    <?php if (!$me): ?>
    <form method="post" action="<?= h($self) ?>" class="join">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="join">
        <label for="join-first-name">Tu joues aussi ? Inscris-toi avec ton adresse (<span class="email"><?= h($organizer['email']) ?></span>)</label>
        <div class="inline">
            <input id="join-first-name" name="first_name" type="text" maxlength="<?= MAX_FIRST_NAME ?>" placeholder="Ton prénom" autocomplete="given-name" required>
            <button type="submit" class="button button-secondary">Je joue aussi</button>
        </div>
    </form>
    <?php else: ?>
    <p class="meta">Tu joues dans cette soirée (<?= h($me['first_name']) ?>). Évite d’ouvrir les fiches et la solution : utilise l’attribution au hasard.</p>
    <?php endif; ?>
</section>

<?php if (!$participants): ?>
    <p class="empty card">Personne n’est encore inscrit. <a href="<?= h(party_url('reglages.php', $party)) ?>">Partage le lien d’inscription</a> !</p>
<?php else: ?>
<ul class="list">
<?php foreach ($participants as $p):
    [$stateCode, $stateLabel] = participant_state($p);
    $sentBefore = already_sent_current($p);
    $sendUrl = party_url('envoyer.php', $party, ['id' => $p['id']]);
    ?>
    <li class="card participant" id="p<?= (int) $p['id'] ?>">
        <div class="participant-head">
            <div>
                <h3 class="item-title"><?= h($p['first_name']) ?><?= $me && (int) $me['id'] === (int) $p['id'] ? ' <span class="you">(toi)</span>' : '' ?></h3>
                <p class="meta email"><?= h($p['email']) ?></p>
            </div>
            <span class="badge badge-<?= h($stateCode) ?>"><?= h($stateLabel) ?></span>
        </div>

        <form method="post" action="<?= h($self) ?>" class="assign">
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
                    <a class="button" href="<?= h($sendUrl) ?>">Réessayer l’envoi</a>
                <?php elseif ($sentBefore): ?>
                    <a class="button button-secondary" href="<?= h($sendUrl) ?>">Renvoyer la fiche</a>
                <?php else: ?>
                    <a class="button" href="<?= h($sendUrl) ?>">Envoyer la fiche</a>
                <?php endif; ?>
            <?php endif; ?>
            <form method="post" action="<?= h($self) ?>" data-confirm="Supprimer l’inscription de <?= h($p['first_name']) ?> (<?= h($p['email']) ?>) ?">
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
