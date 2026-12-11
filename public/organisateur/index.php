<?php
declare(strict_types=1);

/*
 * Accueil organisateur : ses murder parties.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
$parties = organizer_parties((int) $organizer['id']);
$credits = party_credits($organizer);

page_header('Les murder parties de la Tanière Geek', $organizer, 'parties');
?>
<div class="title-row">
    <h1>Les murder parties de la Tanière Geek <span class="count"><?= count($parties) ?></span></h1>
    <a class="button" href="/organisateur/reglages.php">Nouvelle murder party</a>
</div>
<p class="lead">Connecté·e : <span class="email"><?= h($organizer['email']) ?></span></p>

<?php if ($credits !== null): ?>
<section class="card codes" id="codes" aria-labelledby="codes-title">
    <h2 id="codes-title">Codes d’accès</h2>
    <?php if ($credits > 0): ?><p class="credits"><strong><?= $credits ?></strong> soirée<?= $credits > 1 ? 's' : '' ?> à créer avec tes codes libres, avec le scénario de ton choix.</p>
    <?php else: ?><p class="credits">Choisis un scénario plus bas et paie-le : ta soirée est créée aussitôt. Tu as reçu un code ? Saisis-le ici.</p><?php endif; ?>
    <form method="post" action="/organisateur/code.php" class="inline">
        <?= csrf_field() ?>
        <label class="visually-hidden" for="code">J’ai un code d’accès</label>
        <input id="code" name="code" type="text" required maxlength="40" placeholder="MP-XXXX-XXXX" autocomplete="off" autocapitalize="characters" spellcheck="false">
        <button type="submit" class="button button-secondary">Ajouter le code</button>
    </form>

</section>
<?php endif; ?>

<?php if (!$parties): ?>
    <p class="empty card">Aucune murder party pour l’instant. Crée la première, puis partage son lien d’inscription.</p>
<?php else: ?>
    <ul class="list">
    <?php foreach ($parties as $party): ?>
        <li class="card item">
            <?php if ($cover = scenario_cover($party['scenario'] ?? null)): ?><img class="party-thumb" src="<?= h($cover) ?>" alt="" width="96" height="64" loading="lazy"><?php endif; ?>
            <div>
                <h2 class="item-title"><a href="<?= h(party_url('inscrits.php', $party)) ?>"><?= h($party['name']) ?></a></h2>
                <p class="meta">
                    <?= h(format_event_date($party['event_date'])) ?> ·
                    <?= (int) $party['participant_count'] ?> inscrit<?= $party['participant_count'] > 1 ? 's' : '' ?> ·
                    <?= (int) $party['character_count'] ?> personnage<?= $party['character_count'] > 1 ? 's' : '' ?>
                </p>
            </div>
            <div class="item-actions">
                <a class="button button-secondary" href="<?= h(party_url('inscrits.php', $party)) ?>">Ouvrir</a>
                <form method="post" action="<?= h(party_url('reglages.php', $party)) ?>"
                      data-confirm="<?= h('Supprimer « ' . $party['name'] . ' » ? Ses ' . (int) $party['participant_count'] . ' inscrit(s) et ses ' . (int) $party['character_count'] . ' personnage(s) seront supprimés. Impossible à annuler.') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="confirm_name" value="<?= h($party['name']) ?>">
                    <button type="submit" class="button button-danger" aria-label="<?= h('Supprimer ' . $party['name']) ?>">Supprimer</button>
                </form>
            </div>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<section aria-labelledby="scenarios-title" class="scenarios">
    <h2 id="scenarios-title">Scénarios prêts à jouer</h2>
    <p class="lead">Une histoire complète, de 4 à 10 joueurs, dont un tueur. Tu peux tout modifier ensuite.</p>
    <ul class="list">
    <?php foreach (scenarios() as $key => $scenario): ?>
        <li class="card scenario">
            <?php if ($cover = scenario_cover($key)): ?><img class="scenario-cover" src="<?= h($cover) ?>" alt="" width="600" height="400" loading="lazy"><?php endif; ?>
            <p class="kicker"><?= h($scenario['theme']) ?> · <?= h($scenario['players']) ?></p>
            <h3 class="item-title"><?= h($scenario['name']) ?></h3>
            <p class="pitch-small"><?= h($scenario['pitch']) ?></p>
            <?php if ($credits === null || $credits > 0): ?>
            <form method="post" action="/organisateur/scenario.php">
                <?= csrf_field() ?>
                <input type="hidden" name="scenario" value="<?= h($key) ?>">
                <button type="submit" class="button button-secondary">Créer avec ce scénario</button>
            </form>
            <?php else: ?>
            <a class="button" href="/acheter.php?scenario=<?= h($key) ?>">Choisir ce scénario · <?= h(format_price(party_price_cents())) ?></a>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
    </ul>
</section>
<?php
page_footer();
