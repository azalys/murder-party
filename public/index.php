<?php
declare(strict_types=1);

/*
 * Accueil : présentation et accès organisateur.
 * Les joueurs arrivent directement sur le lien d'inscription de leur soirée.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

send_security_headers();
if (current_organizer()) {
    redirect('/organisateur/');
}

$price = format_price(party_price_cents());
$scenarios = scenarios();
page_header('Murder party — ta soirée enquête clé en main', null, 'home', null, [
    'title' => 'Murder party clé en main — ' . $price . ' la soirée',
    'description' => count($scenarios) . ' scénarios illustrés de 4 à 10 joueurs : fiches personnages, costumes, inscriptions et envoi par e-mail.',
    'image' => site_url('/covers/annees-folles.webp'),
]);
?>
<section class="landing-hero">
    <img class="landing-hero-img" src="/covers/annees-folles.webp" alt="" width="1200" height="800" fetchpriority="high">
    <div class="landing-hero-text">
        <p class="kicker">Murder party clé en main</p>
        <h1>Ce soir, l’un de tes invités est un assassin.</h1>
        <p class="pitch">Choisis une enquête, invite tes amis : chacun reçoit son personnage, ses secrets et l’idée de costume. Toi, tu n’as plus qu’à servir l’apéro.</p>
        <p class="landing-cta">
            <a class="button" href="#enquetes">Choisir mon enquête</a>
            <span class="price-tag"><strong><?= h($price) ?></strong> la soirée · de 4 à 10 joueurs</span>
        </p>
    </div>
</section>

<section class="landing-steps" aria-labelledby="steps-title">
    <h2 id="steps-title" class="visually-hidden">Comment ça marche</h2>
    <ol>
        <li><strong>Choisis ton enquête</strong> parmi <?= count($scenarios) ?> histoires complètes, de 4 à 10 joueurs.</li>
        <li><strong>Partage le lien</strong> : tes amis s’inscrivent en 30 secondes.</li>
        <li><strong>Attribue les rôles</strong> : chacun reçoit sa fiche et son costume par e-mail.</li>
        <li><strong>Joue l’enquête</strong>, avec le déroulé et la solution sous la main. Tu peux même jouer aussi.</li>
    </ol>
</section>

<section class="landing-scenarios" id="enquetes" aria-labelledby="scenarios-title">
    <h2 id="scenarios-title"><?= count($scenarios) ?> enquêtes prêtes à jouer</h2>
    <p class="lead">Une époque, un décor, dix personnages illustrés et un seul coupable.</p>
    <ul class="scenario-grid">
    <?php foreach ($scenarios as $key => $scenario): ?>
        <li class="scenario-tile">
            <a href="/acheter.php?scenario=<?= h($key) ?>">
                <?php if ($cover = scenario_cover($key)): ?><img src="<?= h($cover) ?>" alt="" width="600" height="400" loading="lazy"><?php endif; ?>
                <div>
                    <p class="kicker"><?= h($scenario['theme']) ?> · <?= h($scenario['players']) ?></p>
                    <h3><?= h($scenario['name']) ?></h3>
                    <p class="pitch-small"><?= h($scenario['pitch']) ?></p>
                    <span class="tile-cta">Choisir · <?= h($price) ?></span>
                </div>
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
</section>

<section class="landing-offer card" aria-labelledby="offer-title">
    <h2 id="offer-title"><?= h($price) ?> <span>la soirée, pour toute la tablée : de 4 à 10 joueurs</span></h2>
    <ul class="offer-list">
        <li>Scénario complet : intrigue, indices, déroulé et solution</li>
        <li>10 fiches personnages avec secrets et objectifs</li>
        <li>Une illustration de costume pour chaque rôle</li>
        <li>Page d’inscription à partager et envoi des fiches par e-mail</li>
        <li>Tout reste modifiable : noms, rôles, textes</li>
    </ul>
    <p><a class="button" href="#enquetes">Choisir mon enquête</a></p>
    <p class="help">Choisis ton enquête, crée ton compte gratuit, paie par Stripe : ta soirée est prête.</p>
</section>

<p class="center switch">Déjà acheté une soirée ? <a href="/organisateur/connexion.php">Connecte-toi à ton espace</a> · Tu es joueur ? Utilise le lien envoyé par ton organisateur.</p>
<?php
page_footer();
