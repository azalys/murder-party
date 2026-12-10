<?php
declare(strict_types=1);

/*
 * Fiches personnages d'une murder party.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$party = require_party($organizer);
$characters = all_characters((int) $party['id']);

page_header('Personnages — ' . $party['name'], $organizer, 'characters', $party);
?>
<div class="title-row">
    <h1>Personnages <span class="count"><?= count($characters) ?></span></h1>
    <a class="button" href="<?= h(party_url('personnage.php', $party)) ?>">Nouveau personnage</a>
</div>
<p class="lead"><?= h($party['name']) ?></p>

<?php if (!$characters): ?>
    <p class="empty card">Aucun personnage pour l’instant. Crée ta première fiche.</p>
<?php else: ?>
    <ul class="list">
    <?php foreach ($characters as $c):
        $url = party_url('personnage.php', $party, ['id' => $c['id']]); ?>
        <li class="card item">
            <div>
                <h2 class="item-title"><a href="<?= h($url) ?>"><?= h($c['name']) ?></a></h2>
                <p class="meta"><?= $c['participant_id'] ? 'Attribué à ' . h($c['participant_first_name']) : 'Libre' ?></p>
            </div>
            <a class="button button-secondary" href="<?= h($url) ?>">Modifier</a>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php
page_footer();
