<?php
declare(strict_types=1);

/*
 * Création, modification et suppression d'une fiche personnage.
 * Sans ?id= : nouvelle fiche.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();

$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : null;
$character = $id ? find_character($id) : null;
if ($id && !$character) {
    http_response_code(404);
    flash('error', 'Ce personnage n’existe pas.');
    redirect('/organisateur/personnages.php');
}
$character ??= array_fill_keys(array_merge(['name'], array_keys(CHARACTER_FIELDS)), '');
$assignedTo = $id ? q('SELECT first_name FROM participants WHERE character_id = ?', [$id])->fetchColumn() : false;
$error = null;

if (is_post()) {
    check_csrf();

    if (($_POST['action'] ?? '') === 'delete' && $id) {
        if ($assignedTo !== false) {
            flash('error', 'Ce personnage est attribué : retire-le d’abord à ' . $assignedTo . '.');
            redirect('/organisateur/personnage.php?id=' . $id);
        }
        q('DELETE FROM characters WHERE id = ?', [$id]);
        flash('success', 'Personnage « ' . $character['name'] . ' » supprimé.');
        redirect('/organisateur/personnages.php');
    }

    $character['name'] = post_string('name', 120);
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
            q("UPDATE characters SET name = ?, $set, updated_at = now() WHERE id = ?", array_merge([$character['name']], $values, [$id]));
        } else {
            $placeholders = implode(', ', array_fill(0, count($columns) + 1, '?'));
            $id = (int) q(
                'INSERT INTO characters (name, ' . implode(', ', $columns) . ") VALUES ($placeholders) RETURNING id",
                array_merge([$character['name']], $values)
            )->fetchColumn();
        }
        flash('success', 'Fiche « ' . $character['name'] . ' » enregistrée.');
        redirect('/organisateur/personnage.php?id=' . $id);
    }
}

$title = $id ? $character['name'] : 'Nouveau personnage';
page_header($title, $organizer, 'characters');
?>
<p class="back"><a href="/organisateur/personnages.php">← Tous les personnages</a></p>
<h1><?= h($title) ?></h1>
<?php if ($id): ?>
    <p class="lead"><?= $assignedTo !== false ? 'Attribué à ' . h($assignedTo) . '.' : 'Pas encore attribué.' ?></p>
<?php endif; ?>
<?php if ($error): ?><p class="notice notice-error" role="alert"><?= h($error) ?></p><?php endif; ?>

<form method="post" action="/organisateur/personnage.php<?= $id ? '?id=' . $id : '' ?>" class="card">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Nom du personnage</label>
        <input id="name" name="name" type="text" required maxlength="120" value="<?= h($character['name']) ?>">
    </div>
    <?php foreach (array_keys(CHARACTER_FIELDS) as $column): ?>
        <?php if ($column === OUTFIT_FIELDS[0]): ?>
            <fieldset class="outfit">
            <legend>Comment s’habiller</legend>
        <?php endif; ?>
        <?php character_textarea($column, $character); ?>
        <?php if ($column === OUTFIT_FIELDS[count(OUTFIT_FIELDS) - 1]): ?>
            </fieldset>
        <?php endif; ?>
    <?php endforeach; ?>
    <button type="submit" class="button">Enregistrer la fiche</button>
</form>

<?php if ($id && $assignedTo === false): ?>
    <form method="post" action="/organisateur/personnage.php?id=<?= $id ?>" class="danger-zone"
          data-confirm="Supprimer définitivement la fiche « <?= h($character['name']) ?> » ?">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="delete">
        <button type="submit" class="button button-danger">Supprimer ce personnage</button>
    </form>
<?php endif; ?>
<?php
page_footer();
