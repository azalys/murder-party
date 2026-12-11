<?php
declare(strict_types=1);

/*
 * Gabarit HTML commun.
 */

function page_header(string $title, ?array $organizer = null, string $active = '', ?array $party = null, array $share = []): void
{
    $flashes = take_flashes();
    $current = static fn (string $key): string => $active === $key ? ' aria-current="page"' : '';
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title><?= h($title) ?></title>
    <?php if ($share): ?>
    <?php if (!empty($share['canonical'])): ?><link rel="canonical" href="<?= h($share['canonical']) ?>">
    <meta property="og:url" content="<?= h($share['canonical']) ?>"><?php endif; ?>
    <meta property="og:site_name" content="Les murder parties de la Tanière Geek">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= h($share['title']) ?>">
    <meta property="og:description" content="<?= h($share['description']) ?>">
    <meta name="description" content="<?= h($share['description']) ?>">
    <?php if (!empty($share['image'])): ?><meta property="og:image" content="<?= h($share['image']) ?>">
    <meta name="twitter:card" content="summary_large_image"><?php endif; ?>
    <?php foreach ($share['jsonld'] ?? [] as $data): ?>
    <script type="application/ld+json"><?= json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
    <?php endforeach; ?>
    <?php endif; ?>
    <meta name="theme-color" content="#141110">
    <meta name="apple-mobile-web-app-title" content="Murder party">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon.svg?v=1" type="image/svg+xml">
    <link rel="icon" href="/icons/icon-192.png?v=1" type="image/png" sizes="192x192">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png?v=1">
    <link rel="stylesheet" href="/assets/app.css?v=18">
    <script src="/assets/app.js?v=4" defer></script>
    <script src="/assets/consent.js?v=1" defer></script>
</head>
<body<?= $organizer ? ' class="admin"' : ($active === 'home' ? ' class="home"' : '') ?>>
<?php if ($organizer): ?>
<header class="admin-bar">
    <div class="admin-bar-top">
        <a class="brand" href="/organisateur/"<?= $current('parties') ?>><span class="brand-big">Les murder parties</span> <span class="brand-small">de la Tanière Geek</span></a>
        <?php if (!empty($organizer['admin'])): ?><a href="/admin/"<?= $current('admin') ?>>Admin</a><?php endif; ?>
        <form method="post" action="/organisateur/deconnexion.php">
            <?= csrf_field() ?>
            <button type="submit" class="link-button">Déconnexion</button>
        </form>
    </div>
    <?php if ($party): ?>
    <nav aria-label="<?= h($party['name']) ?>">
        <a href="<?= h(party_url('inscrits.php', $party)) ?>"<?= $current('participants') ?>>Inscrits</a>
        <a href="<?= h(party_url('personnages.php', $party)) ?>"<?= $current('characters') ?>>Personnages</a>
        <a href="<?= h(party_url('reglages.php', $party)) ?>"<?= $current('event') ?>>Soirée</a>
    </nav>
    <?php endif; ?>
</header>
<?php elseif ($active !== 'home'): ?>
<header class="admin-bar public-bar">
    <div class="admin-bar-top">
        <a class="brand" href="/"><span class="brand-big">Les murder parties</span> <span class="brand-small">de la Tanière Geek</span></a>
        <?php if ($active !== 'player'): ?><a class="bar-link" href="/organisateur/connexion.php">Se connecter</a><?php endif; ?>
    </div>
</header>
<?php endif; ?>
<main class="page<?= in_array($active, ['parties', 'admin', 'home', 'shop'], true) ? ' page-wide' : '' ?>">
<?php foreach ($flashes as $flash): ?>
    <p class="notice notice-<?= h($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>"><?= h($flash['message']) ?></p>
<?php endforeach; ?>
<?php
}

function page_footer(): void
{
    ?>
</main>
<footer class="site-foot">
    <p><span class="site-foot-brand">Les murder parties de la Tanière Geek</span> · <a href="/meilleures-murder-parties.php">Bien choisir sa murder party</a> · <a href="/mentions-legales.php">Mentions légales</a> · <a href="/mentions-legales.php#contact">Contact</a> · <button type="button" class="link-button" data-cookies="settings">Gérer les cookies</button></p>
</footer>
<div class="cookie-banner" id="cookie-banner" role="dialog" aria-labelledby="cookie-title" hidden>
    <p><strong id="cookie-title">Cookies</strong> On aimerait mesurer l’audience du site avec Google Analytics, pour savoir ce qui vous plaît. Rien de publicitaire. <a href="/mentions-legales.php#cookies">En savoir plus</a><span class="cookie-current" id="cookie-current" hidden></span></p>
    <div class="cookie-actions">
        <button type="button" class="button button-secondary" data-cookies="refuse">Refuser</button>
        <button type="button" class="button" data-cookies="accept">Accepter</button>
    </div>
</div>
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
