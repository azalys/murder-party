<?php
declare(strict_types=1);

/*
 * Accueil organisateur : ses murder parties.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$parties = organizer_parties((int) $organizer['id']);

page_header('Mes murder parties', $organizer, 'parties');
?>
<div class="title-row">
    <h1>Mes murder parties <span class="count"><?= count($parties) ?></span></h1>
    <a class="button" href="/organisateur/reglages.php">Nouvelle murder party</a>
</div>
<p class="lead">Connecté·e : <span class="email"><?= h($organizer['email']) ?></span></p>

<?php if (!$parties): ?>
    <p class="empty card">Aucune murder party pour l’instant. Crée la première, puis partage son lien d’inscription.</p>
<?php else: ?>
    <ul class="list">
    <?php foreach ($parties as $party): ?>
        <li class="card item">
            <div>
                <h2 class="item-title"><a href="<?= h(party_url('inscrits.php', $party)) ?>"><?= h($party['name']) ?></a></h2>
                <p class="meta">
                    <?= h(format_event_date($party['event_date'])) ?> ·
                    <?= (int) $party['participant_count'] ?> inscrit<?= $party['participant_count'] > 1 ? 's' : '' ?> ·
                    <?= (int) $party['character_count'] ?> personnage<?= $party['character_count'] > 1 ? 's' : '' ?>
                </p>
            </div>
            <a class="button button-secondary" href="<?= h(party_url('inscrits.php', $party)) ?>">Ouvrir</a>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php
page_footer();
