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
$n = 0;
?>
<header class="masthead">
    <a class="wordmark" href="/">
        <span class="wordmark-small">Les murder parties de</span>
        <span class="wordmark-big">la Tanière Geek</span>
    </a>
    <a class="masthead-login" href="/organisateur/connexion.php">Se connecter</a>
</header>

<section class="poster">
    <img class="poster-img" src="/covers/annees-folles.webp" alt="" width="1200" height="800" fetchpriority="high">
    <div class="poster-text">
        <p class="typewriter poster-kicker">Affaire n° 1926-04 · Classée confidentielle</p>
        <h1>Ce soir, l’un de tes invités <em>est un assassin.</em></h1>
        <p class="poster-pitch">Tu choisis l’enquête, tes amis s’inscrivent, chacun reçoit son rôle, ses secrets et son costume. Toi, tu sers l’apéro et tu regardes les mensonges s’empiler.</p>
        <p class="poster-cta">
            <a class="btn-noir" href="#enquetes">Choisir mon enquête</a>
            <span class="stamp"><span class="stamp-price"><?= h($price) ?></span><span>la soirée · 4 à 10 joueurs</span></span>
        </p>
    </div>
</section>

<section class="procedure" aria-labelledby="steps-title">
    <h2 id="steps-title" class="typewriter section-label">Procédure</h2>
    <ol>
        <li><span class="numeral">I</span><strong>Choisis ton enquête.</strong> <?= count($scenarios) ?> histoires complètes, de 4 à 10 joueurs.</li>
        <li><span class="numeral">II</span><strong>Partage le lien.</strong> Tes amis s’inscrivent en trente secondes, par WhatsApp ou par e-mail.</li>
        <li><span class="numeral">III</span><strong>Distribue les rôles.</strong> Chacun reçoit sa fiche et l’idée de costume, sans rien savoir des autres.</li>
        <li><span class="numeral">IV</span><strong>Démasque le coupable.</strong> Le déroulé et la solution sont sous ta main. Tu peux même jouer.</li>
    </ol>
</section>

<section class="dossiers" id="enquetes" aria-labelledby="scenarios-title">
    <div class="section-head">
        <h2 id="scenarios-title">Les dossiers ouverts</h2>
        <p><?= count($scenarios) ?> enquêtes. Une époque, un décor, dix suspects illustrés, un seul coupable.</p>
    </div>
    <ul class="dossier-grid">
    <?php foreach ($scenarios as $key => $scenario): $n++; ?>
        <li class="dossier">
            <a href="/acheter.php?scenario=<?= h($key) ?>">
                <span class="typewriter dossier-tab">Dossier n° <?= sprintf('%02d', $n) ?> — <?= h($scenario['theme']) ?></span>
                <?php if ($cover = scenario_cover($key)): ?><img src="<?= h($cover) ?>" alt="" width="600" height="400" loading="lazy"><?php endif; ?>
                <span class="dossier-body">
                    <span class="dossier-title"><?= h($scenario['name']) ?></span>
                    <span class="dossier-pitch"><?= h(email_teaser($scenario['pitch'], 170)) ?></span>
                    <span class="typewriter dossier-foot"><span><?= h($scenario['players']) ?></span><span><?= h($price) ?> →</span></span>
                </span>
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
</section>

<section class="evidence" aria-labelledby="offer-title">
    <div class="evidence-sheet">
        <p class="typewriter section-label">Pièces fournies</p>
        <h2 id="offer-title"><?= h($price) ?> <em>pour toute la tablée.</em></h2>
        <ul>
            <li>Le scénario complet : intrigue, indices, déroulé, solution.</li>
            <li>Dix fiches personnages, avec secrets et objectifs.</li>
            <li>Une illustration de costume pour chaque rôle.</li>
            <li>La page d’inscription à partager, et l’envoi des fiches par e-mail.</li>
            <li>Tout reste modifiable : noms, rôles, textes.</li>
        </ul>
        <p><a class="btn-noir" href="#enquetes">Ouvrir un dossier</a></p>
    </div>
</section>

<footer class="home-foot">
    <p>Déjà une soirée achetée ? <a href="/organisateur/connexion.php">Connecte-toi à ton espace</a>.</p>
    <p>Tu es invité·e ? Utilise le lien envoyé par ton organisateur.</p>
</footer>
<?php
page_footer();
