<?php
declare(strict_types=1);

/*
 * Création, modification et suppression d'une fiche personnage.
 * Sans &id= : nouvelle fiche dans la soirée.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$party = require_party($organizer);
$partyId = (int) $party['id'];
$list = party_url('personnages.php', $party);

$raw = $_GET['id'] ?? '';
$id = is_string($raw) && ctype_digit($raw) ? (int) $raw : null;
$character = $id ? find_character($partyId, $id) : null;
if ($id && !$character) {
    flash('error', 'Ce personnage n’existe pas.');
    redirect($list);
}
$character ??= array_fill_keys(array_merge(['name'], array_keys(CHARACTER_FIELDS)), '') + ['essential' => false];
$assignedTo = $id ? q('SELECT first_name FROM participants WHERE character_id = ? AND party_id = ?', [$id, $partyId])->fetchColumn() : false;
$self = $id ? party_url('personnage.php', $party, ['id' => $id]) : party_url('personnage.php', $party);
$error = null;

if (is_post()) {
    check_csrf();

    if (($_POST['action'] ?? '') === 'delete' && $id) {
        if ($assignedTo !== false) {
            flash('error', 'Ce personnage est attribué : retire-le d’abord à ' . $assignedTo . '.');
            redirect($self);
        }
        q('DELETE FROM characters WHERE id = ? AND party_id = ?', [$id, $partyId]);
        flash('success', 'Personnage « ' . $character['name'] . ' » supprimé.');
        redirect($list);
    }

    $character['name'] = post_string('name', 120);
    $character['essential'] = ($_POST['essential'] ?? '') === '1';
    foreach (CHARACTER_FIELDS as $column => [, , $max]) {
        $character[$column] = post_string($column, $max, true);
    }

    if ($character['name'] === '') {
        $error = 'Le nom du personnage est obligatoire.';
    } else {
        $columns = array_keys(CHARACTER_FIELDS);
        $values = array_map(static fn ($c) => $character[$c], $columns);
        if ($id) {
            $set = implode(', ', array_map(static fn ($c) => "$c = ?", $columns));
            q("UPDATE characters SET name = ?, essential = ?, $set, updated_at = now() WHERE id = ? AND party_id = ?", array_merge([$character['name'], $character['essential'] ? 'true' : 'false'], $values, [$id, $partyId]));
        } else {
            $placeholders = implode(', ', array_fill(0, count($columns) + 4, '?'));
            $position = (int) q('SELECT coalesce(max(position), 0) + 1 FROM characters WHERE party_id = ?', [$partyId])->fetchColumn();
            $id = (int) q(
                'INSERT INTO characters (party_id, position, essential, name, ' . implode(', ', $columns) . ") VALUES ($placeholders) RETURNING id",
                array_merge([$partyId, $position, $character['essential'] ? 'true' : 'false', $character['name']], $values)
            )->fetchColumn();
        }
        flash('success', 'Fiche « ' . $character['name'] . ' » enregistrée.');
        redirect(party_url('personnage.php', $party, ['id' => $id]));
    }
}

$title = $id ? $character['name'] : 'Nouveau personnage';
// L'organisateur qui joue ne voit pas les fiches sans le demander explicitement.
$hidden = $id && !is_post() && ($_GET['voir'] ?? '') !== '1' && organizer_participant($party, $organizer) !== null;
page_header($title, $organizer, 'characters', $party);
if ($hidden): ?>
<p class="back"><a href="<?= h($list) ?>">← Tous les personnages</a></p>
<h1><?= h($title) ?></h1>
<section class="card">
    <p>Tu joues dans cette soirée : cette fiche contient des secrets qui pourraient te gâcher la partie.</p>
    <a class="button button-secondary" href="<?= h(party_url('personnage.php', $party, ['id' => $id, 'voir' => 1])) ?>">Afficher la fiche quand même</a>
</section>
<?php
    page_footer();
    exit;
endif;
?>
<p class="back"><a href="<?= h($list) ?>">← Tous les personnages</a></p>
<h1><?= h($title) ?></h1>
<?php if ($id): ?>
    <p class="lead"><?= $assignedTo !== false ? 'Attribué à ' . h($assignedTo) . '.' : 'Pas encore attribué.' ?></p>
<?php endif; ?>
<?php if ($error): ?><p class="notice notice-error" role="alert"><?= h($error) ?></p><?php endif; ?>

<form method="post" action="<?= h($self) ?>" class="card">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Nom du personnage</label>
        <input id="name" name="name" type="text" required maxlength="120" value="<?= h($character['name']) ?>">
    </div>
    <div class="field checkbox">
        <input id="essential" name="essential" type="checkbox" value="1"<?= $character['essential'] ? ' checked' : '' ?>>
        <label for="essential">Indispensable : à attribuer même avec peu de joueurs (le tueur et les témoins clés)</label>
    </div>
    <?php foreach (array_keys(CHARACTER_FIELDS) as $column): ?>
        <?php if ($column === OUTFIT_FIELDS[0]): ?>
            <fieldset class="outfit">
            <legend>Comment s’habiller</legend>
            <?php if (!empty($character['avatar'])): ?>
                <img class="avatar" src="<?= h($character['avatar']) ?>" alt="Exemple de tenue pour <?= h($character['name']) ?>" width="240" height="360">
                <p class="help">Cette illustration est envoyée avec la fiche pour aider le joueur à composer sa tenue.</p>
            <?php endif; ?>
        <?php endif; ?>
        <?php character_textarea($column, $character); ?>
        <?php if ($column === OUTFIT_FIELDS[count(OUTFIT_FIELDS) - 1]): ?>
            </fieldset>
        <?php endif; ?>
    <?php endforeach; ?>
    <button type="submit" class="button">Enregistrer la fiche</button>
</form>

<?php if ($id && $assignedTo === false): ?>
    <form method="post" action="<?= h($self) ?>" class="danger-zone"
          data-confirm="Supprimer définitivement la fiche « <?= h($character['name']) ?> » ?">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="delete">
        <button type="submit" class="button button-danger">Supprimer ce personnage</button>
    </form>
<?php endif; ?>
<?php
page_footer();
