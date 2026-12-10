<?php
declare(strict_types=1);

/*
 * Fiches personnages d'une murder party.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$party = require_party($organizer);
$characters = all_characters((int) $party['id']);
$playing = organizer_participant($party, $organizer) !== null;
$essentialCount = count(array_filter($characters, static fn ($c) => $c['essential']));

page_header('Personnages — ' . $party['name'], $organizer, 'characters', $party);
?>
<div class="title-row">
    <h1>Personnages <span class="count"><?= count($characters) ?></span></h1>
    <a class="button" href="<?= h(party_url('personnage.php', $party)) ?>">Nouveau personnage</a>
</div>
<p class="lead"><?= h($party['name']) ?></p>
<?php if ($essentialCount): ?>
    <p class="help">Les <?= $essentialCount ?> personnages <strong>indispensables</strong> doivent être joués, même à <?= $essentialCount ?> joueurs. Avec plus de joueurs, ajoute les suivants dans l’ordre de la liste.</p>
<?php endif; ?>
<?php if ($playing): ?>
    <p class="notice notice-info">Tu joues dans cette soirée : les fiches sont masquées pour ne pas te gâcher la partie.</p>
<?php endif; ?>

<?php if (!$characters): ?>
    <p class="empty card">Aucun personnage pour l’instant. Crée ta première fiche.</p>
<?php else: ?>
    <ul class="list">
    <?php foreach ($characters as $c):
        $url = party_url('personnage.php', $party, ['id' => $c['id']]); ?>
        <li class="card item">
            <?php if ($c['avatar'] && !$playing): ?><img class="avatar-thumb" src="<?= h($c['avatar']) ?>" alt="" width="56" height="84" loading="lazy"><?php endif; ?>
            <div>
                <h2 class="item-title"><a href="<?= h($url) ?>"><?= h($c['name']) ?></a>
                    <?php if ($c['essential']): ?><span class="badge badge-essential">Indispensable</span><?php endif; ?></h2>
                <p class="meta"><?= $c['participant_id'] ? 'Attribué à ' . h($c['participant_first_name']) : 'Libre' ?></p>
            </div>
            <a class="button button-secondary" href="<?= h($url) ?>">Modifier</a>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php
page_footer();
