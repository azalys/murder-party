<?php
declare(strict_types=1);

/*
 * Liste des fiches personnages.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$characters = all_characters();

page_header('Personnages', $organizer, 'characters');
?>
<div class="title-row">
    <h1>Personnages <span class="count"><?= count($characters) ?></span></h1>
    <a class="button" href="/organisateur/personnage.php">Nouveau personnage</a>
</div>

<?php if (!$characters): ?>
    <p class="empty card">Aucun personnage pour l’instant. Crée ta première fiche.</p>
<?php else: ?>
    <ul class="list">
    <?php foreach ($characters as $c): ?>
        <li class="card item">
            <div>
                <h2 class="item-title"><a href="/organisateur/personnage.php?id=<?= (int) $c['id'] ?>"><?= h($c['name']) ?></a></h2>
                <p class="meta">
                    <?= $c['participant_id'] ? 'Attribué à ' . h($c['participant_first_name']) : 'Libre' ?>
                </p>
            </div>
            <a class="button button-secondary" href="/organisateur/personnage.php?id=<?= (int) $c['id'] ?>">Modifier</a>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php
page_footer();
