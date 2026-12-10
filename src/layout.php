<?php
declare(strict_types=1);

/*
 * Gabarit HTML commun.
 */

function page_header(string $title, ?array $organizer = null, string $active = ''): void
{
    $flashes = take_flashes();
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title><?= h($title) ?></title>
    <link rel="stylesheet" href="/assets/app.css?v=1">
    <script src="/assets/app.js?v=1" defer></script>
</head>
<body<?= $organizer ? ' class="admin"' : '' ?>>
<?php if ($organizer): ?>
<header class="admin-bar">
    <nav aria-label="Espace organisateur">
        <a href="/organisateur/" <?= $active === 'participants' ? 'aria-current="page"' : '' ?>>Inscrits</a>
        <a href="/organisateur/personnages.php" <?= $active === 'characters' ? 'aria-current="page"' : '' ?>>Personnages</a>
        <a href="/organisateur/soiree.php" <?= $active === 'event' ? 'aria-current="page"' : '' ?>>Soirée</a>
    </nav>
    <form method="post" action="/organisateur/deconnexion.php">
        <?= csrf_field() ?>
        <button type="submit" class="link-button">Déconnexion</button>
    </form>
</header>
<?php endif; ?>
<main class="page">
<?php foreach ($flashes as $flash): ?>
    <p class="notice notice-<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>"><?= h($flash['message']) ?></p>
<?php endforeach; ?>
<?php
}

function page_footer(): void
{
    ?>
</main>
</body>
</html>
<?php
}

/** Champ de texte multiligne d'une fiche personnage. */
function character_textarea(string $column, array $character): void
{
    [$label, $help, $max] = CHARACTER_FIELDS[$column];
    $rows = in_array($column, OUTFIT_FIELDS, true) ? 3 : 6;
    ?>
    <div class="field">
        <label for="<?= h($column) ?>"><?= h($label) ?></label>
        <?php if ($help !== ''): ?><p class="help" id="<?= h($column) ?>-help"><?= h($help) ?></p><?php endif; ?>
        <textarea id="<?= h($column) ?>" name="<?= h($column) ?>" rows="<?= $rows ?>" maxlength="<?= $max ?>"<?= $help !== '' ? ' aria-describedby="' . h($column) . '-help"' : '' ?>><?= h($character[$column] ?? '') ?></textarea>
    </div>
    <?php
}
