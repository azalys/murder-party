<?php
declare(strict_types=1);

/*
 * Création (sans ?soiree=) ou modification d'une murder party :
 * nom, pitch, date, heure, lieu. Aussi : lien d'inscription et suppression.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$isNew = !isset($_GET['soiree']) && !isset($_POST['soiree']);
$party = $isNew
    ? ['id' => null, 'name' => '', 'pitch' => '', 'event_date' => null, 'event_time' => null, 'location' => '', 'organizer_notes' => '', 'solution' => '']
    : require_party($organizer);
$errors = [];
if ($isNew && !is_post() && party_credits($organizer) === 0) {
    flash('error', NO_CREDIT_MESSAGE);
    redirect('/organisateur/#codes');
}

if (is_post()) {
    check_csrf();

    if (!$isNew && ($_POST['action'] ?? '') === 'delete') {
        if (post_string('confirm_name', 200) !== $party['name']) {
            flash('error', 'Pour supprimer, recopie exactement le nom de la murder party.');
            redirect(party_url('reglages.php', $party) . '#suppression');
        }
        q('DELETE FROM parties WHERE id = ? AND organizer_id = ?', [$party['id'], $organizer['id']]);
        flash('success', 'Murder party « ' . $party['name'] . ' » supprimée, avec ses inscrits et ses personnages.');
        redirect('/organisateur/');
    }

    $party = array_merge($party, [
        'name'       => post_string('name', 120),
        'pitch'      => post_string('pitch', 2000, true),
        'event_date' => post_string('event_date', 10),
        'event_time' => post_string('event_time', 5),
        'location'   => post_string('location', 500, true),
        'organizer_notes' => post_string('organizer_notes', 20000, true),
        'solution'   => post_string('solution', 20000, true),
    ]);
    if ($party['name'] === '') {
        $errors['name'] = 'Donne un nom à la murder party.';
    }
    if ($party['event_date'] !== '' && !DateTimeImmutable::createFromFormat('!Y-m-d', $party['event_date'])) {
        $errors['event_date'] = 'Date invalide.';
    }
    if ($party['event_time'] !== '' && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $party['event_time'])) {
        $errors['event_time'] = 'Heure invalide.';
    }
    if (!$errors) {
        $values = [$party['name'], $party['pitch'], $party['event_date'] ?: null, $party['event_time'] ?: null, $party['location'], $party['organizer_notes'], $party['solution']];
        if ($isNew) {
            $id = with_party_credit($organizer, fn () => q(
                'INSERT INTO parties (organizer_id, slug, name, pitch, event_date, event_time, location, organizer_notes, solution) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?) RETURNING id',
                array_merge([$organizer['id'], new_party_slug()], $values)
            )->fetchColumn());
            if ($id === null) {
                flash('error', NO_CREDIT_MESSAGE);
                redirect('/organisateur/#codes');
            }
            flash('success', 'Murder party « ' . $party['name'] . ' » créée. Ajoute tes personnages, puis partage le lien d’inscription.');
            redirect(party_url('reglages.php', ['id' => $id]));
        }
        q(
            'UPDATE parties SET name = ?, pitch = ?, event_date = ?, event_time = ?, location = ?, organizer_notes = ?, solution = ?, updated_at = now() WHERE id = ? AND organizer_id = ?',
            array_merge($values, [$party['id'], $organizer['id']])
        );
        flash('success', 'Informations de la soirée enregistrées.');
        redirect(party_url('reglages.php', $party));
    }
}

$time = $party['event_time'] ? substr($party['event_time'], 0, 5) : '';
$action = $isNew ? '/organisateur/reglages.php' : party_url('reglages.php', $party);

page_header($isNew ? 'Nouvelle murder party' : 'Soirée — ' . $party['name'], $organizer, $isNew ? 'parties' : 'event', $isNew ? null : $party);
?>
<?php if ($isNew): ?>
    <p class="back"><a href="/organisateur/">← Mes murder parties</a></p>
    <h1>Nouvelle murder party</h1>
<?php else: ?>
    <h1><?= h($party['name']) ?></h1>
    <section class="card share">
        <h2>Lien d’inscription</h2>
        <p class="help">Partage ce lien avec tes joueurs. Il ne montre que les infos ci-dessous, jamais les personnages.</p>
        <div class="inline">
            <input type="text" readonly value="<?= h(public_party_url($party)) ?>" id="share-link" aria-label="Lien d’inscription">
            <button type="button" class="button button-secondary" data-copy="#share-link">Copier</button>
        </div>
        <?php
        $shareUrl = public_party_url($party);
        $when = trim(($party['event_date'] ? format_event_date($party['event_date']) : '') . ($party['event_time'] ? ' à ' . format_event_time($party['event_time']) : ''));
        $shareText = 'Tu es invité·e à ma murder party « ' . $party['name'] . ' »' . ($when !== '' ? ', ' . mb_strtolower(mb_substr($when, 0, 1)) . mb_substr($when, 1) : '') . ' ! Inscris-toi ici pour recevoir ton personnage : ';
        ?>
        <div class="share-actions">
            <button type="button" class="button share-native" data-share-url="<?= h($shareUrl) ?>" data-share-text="<?= h($shareText) ?>" data-share-title="<?= h($party['name']) ?>" hidden>Partager…</button>
            <a class="button button-whatsapp" href="https://wa.me/?text=<?= h(rawurlencode($shareText . $shareUrl)) ?>" target="_blank" rel="noopener">WhatsApp</a>
            <a class="button button-secondary" href="mailto:?subject=<?= h(rawurlencode('Invitation : murder party « ' . $party['name'] . ' »')) ?>&amp;body=<?= h(rawurlencode($shareText . "\n\n" . $shareUrl . "\n\nÀ très vite !")) ?>">E-mail</a>
        </div>
        <p class="meta"><a href="<?= h(public_party_path($party)) ?>" target="_blank" rel="noopener">Voir la page d’inscription</a></p>
    </section>
<?php endif; ?>
<p class="lead">Ces informations apparaissent sur la page d’inscription et dans chaque e-mail. Le pitch est public : pas de spoiler !</p>

<form method="post" action="<?= h($action) ?>" class="card">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Nom de la murder party</label>
        <input id="name" name="name" type="text" required maxlength="120" value="<?= h($party['name']) ?>">
        <?php if (isset($errors['name'])): ?><p class="field-error"><?= h($errors['name']) ?></p><?php endif; ?>
    </div>
    <div class="field">
        <label for="pitch">Pitch (sans spoiler)</label>
        <textarea id="pitch" name="pitch" rows="5" maxlength="2000"><?= h($party['pitch']) ?></textarea>
    </div>
    <div class="field-row">
        <div class="field">
            <label for="event_date">Date</label>
            <input id="event_date" name="event_date" type="date" value="<?= h($party['event_date']) ?>">
            <?php if (isset($errors['event_date'])): ?><p class="field-error"><?= h($errors['event_date']) ?></p><?php endif; ?>
        </div>
        <div class="field">
            <label for="event_time">Heure</label>
            <input id="event_time" name="event_time" type="time" value="<?= h($time) ?>">
            <?php if (isset($errors['event_time'])): ?><p class="field-error"><?= h($errors['event_time']) ?></p><?php endif; ?>
        </div>
    </div>
    <div class="field">
        <label for="location">Lieu</label>
        <textarea id="location" name="location" rows="2" maxlength="500"><?= h($party['location']) ?></textarea>
    </div>
    <div class="field">
        <label for="organizer_notes">Notes de l’organisateur : déroulé (sans spoiler)</label>
        <p class="help" id="organizer_notes-help">Privé. Comment lancer et animer la partie, sans dévoiler le coupable.</p>
        <textarea id="organizer_notes" name="organizer_notes" rows="<?= trim($party['organizer_notes']) !== '' ? 14 : 4 ?>" maxlength="20000" aria-describedby="organizer_notes-help"><?= h($party['organizer_notes']) ?></textarea>
    </div>
    <details class="spoiler">
        <summary>Solution (spoiler) : ne l’ouvre pas si tu joues</summary>
        <div class="field">
            <label for="solution">Solution</label>
            <p class="help" id="solution-help">Privé. Qui est le tueur, comment, pourquoi, et les indices qui le prouvent. À lire à la fin de la partie.</p>
            <textarea id="solution" name="solution" rows="14" maxlength="20000" aria-describedby="solution-help"><?= h($party['solution']) ?></textarea>
        </div>
    </details>
    <button type="submit" class="button"><?= $isNew ? 'Créer la murder party' : 'Enregistrer' ?></button>
</form>

<?php if (!$isNew): ?>
<form method="post" action="<?= h($action) ?>" class="card danger-zone" id="suppression">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="delete">
    <h2>Supprimer cette murder party</h2>
    <p class="help">Supprime aussi tous ses inscrits et toutes ses fiches personnages. Impossible à annuler.</p>
    <div class="field">
        <label for="confirm_name">Recopie son nom pour confirmer</label>
        <input id="confirm_name" name="confirm_name" type="text" autocomplete="off">
    </div>
    <button type="submit" class="button button-danger">Supprimer définitivement</button>
</form>
<?php endif; ?>
<?php
page_footer();
