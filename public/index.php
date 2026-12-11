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
$faq = [
    ['Qu’est-ce qu’une murder party ?', 'Un jeu d’enquête grandeur nature entre amis : un meurtre a eu lieu pendant la soirée, chaque invité incarne un suspect avec ses secrets et ses objectifs, et tout le monde cherche le coupable… qui est l’un des joueurs.'],
    ['Combien de joueurs faut-il ?', 'Chaque enquête se joue de 4 à 10 joueurs. Les 4 rôles indispensables (dont le coupable) sont attribués en premier ; les autres s’ajoutent selon le nombre d’inscrits.'],
    ['Combien de temps dure une partie ?', 'Comptez environ 2 h 30 de jeu : accueil en personnage, trois tours d’enquête ponctués de révélations, puis les accusations et la solution. Idéal pour un dîner ou une soirée.'],
    ['Qu’est-ce qui est fourni pour 9,90 € ?', 'Le scénario complet (intrigue, indices, déroulé minute par minute, solution), dix fiches personnages avec histoire, liens, secrets et objectifs, une illustration de costume par rôle, une page d’inscription à partager et l’envoi des fiches par e-mail. Le prix couvre toute la tablée.'],
    ['Faut-il des costumes ?', 'Ce n’est pas obligatoire, mais c’est la moitié du plaisir ! Chaque fiche donne une idée de tenue illustrée, avec une option simple à faire avec des vêtements du quotidien.'],
    ['L’organisateur peut-il jouer aussi ?', 'Oui. Le site attribue les rôles et envoie les fiches à ta place : tu peux recevoir un personnage comme les autres, sans connaître la solution.'],
    ['Pour quelles occasions ?', 'Noël en famille, réveillon du Nouvel An, anniversaire, enterrement de vie de jeune fille ou de garçon, soirée entre collègues, Halloween… dès qu’on est 4 à 10 autour d’une table.'],
];
$home = site_url('/');
$products = [];
foreach ($scenarios as $key => $s) {
    $products[] = [
        '@type' => 'Product',
        'name' => 'Murder party : ' . $s['name'],
        'description' => $s['theme'] . ', ' . $s['players'] . '. ' . email_teaser($s['pitch'], 200),
        'image' => site_url('/covers/' . $key . '.jpg'),
        'url' => site_url('/acheter.php?scenario=' . $key),
        'brand' => ['@type' => 'Brand', 'name' => 'La Tanière Geek'],
        'offers' => ['@type' => 'Offer', 'price' => number_format(party_price_cents() / 100, 2, '.', ''), 'priceCurrency' => 'EUR', 'availability' => 'https://schema.org/InStock', 'url' => site_url('/acheter.php?scenario=' . $key)],
    ];
}
page_header('Murder party clé en main pour Noël, le Nouvel An ou un anniversaire — 9,90 € | La Tanière Geek', null, 'home', null, [
    'title' => 'Pas d’idée pour Noël ou ton 31 ? Organise une murder party clé en main',
    'description' => count($scenarios) . ' kits de murder party prêts à jouer, de 4 à 10 joueurs : scénario complet, personnages avec secrets et objectifs, costumes illustrés, invitations et fiches envoyées par e-mail. ' . $price . ' la soirée.',
    'image' => site_url('/covers/annees-folles.jpg'),
    'canonical' => $home,
    'jsonld' => [
        ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Les murder parties de la Tanière Geek', 'url' => $home, 'inLanguage' => 'fr-FR'],
        ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Kits de murder party clé en main', 'itemListElement' => array_map(static fn ($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'item' => $p], $products, array_keys($products))],
        ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(static fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faq)],
    ],
]);
$n = 0;
?>
<header class="masthead">
    <a class="wordmark" href="/">
        <span class="wordmark-big">Les murder parties</span>
        <span class="wordmark-small">de la Tanière Geek</span>
    </a>
    <a class="masthead-login" href="/organisateur/connexion.php">Se connecter</a>
</header>

<section class="poster">
    <img class="poster-img" src="/covers/annees-folles.webp?v=2" srcset="/covers/sm/annees-folles.webp?v=2 800w, /covers/annees-folles.webp?v=2 1200w" sizes="100vw" alt="" width="1200" height="800" fetchpriority="high">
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

<section class="occasion" aria-labelledby="occasion-title">
    <h2 id="occasion-title">Pas d’idée pour ta soirée de Noël ou ton 31&nbsp;? <em>Et si tu organisais une murder party&nbsp;?</em></h2>
    <div class="occasion-cols">
        <p class="occasion-lead">Tout est prévu. Le scénario, les dix personnages, leurs liens, leurs secrets et leurs objectifs, l’idée de costume de chacun, les révélations à lire au bon moment et la solution. Tu partages un lien, tes invités s’inscrivent, chacun reçoit sa fiche par e-mail. Le soir venu, il ne reste qu’à jouer.</p>
        <ul class="occasion-list typewriter">
            <li>Noël en famille</li>
            <li>Réveillon du 31</li>
            <li>Anniversaire</li>
            <li>EVJF &amp; EVG</li>
            <li>Soirée entre collègues</li>
            <li>Halloween</li>
        </ul>
    </div>
    <ul class="included">
        <li><strong>Un scénario complet</strong>intrigue, indices, déroulé minute par minute, solution</li>
        <li><strong>Dix personnages</strong>chacun avec son histoire, ses secrets et son but pour la soirée</li>
        <li><strong>Un costume illustré par rôle</strong>avec une version simple, faite avec ce qu’on a dans le placard</li>
        <li><strong>Les invitations</strong>une page d’inscription à partager par WhatsApp ou e-mail</li>
    </ul>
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
                <?php if ($cover = scenario_cover($key)): ?><img src="/covers/sm/<?= h($key) ?>.webp?v=2" srcset="/covers/sm/<?= h($key) ?>.webp?v=2 800w, <?= h($cover) ?>?v=2 1200w" sizes="(max-width: 700px) 100vw, 400px" alt="" width="800" height="537" loading="lazy" decoding="async"><?php endif; ?>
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

<p class="guide-teaser"><a href="/meilleures-murder-parties.php">Quelle murder party choisir pour Noël, le 31, un anniversaire ou un EVJF&nbsp;? Notre guide&nbsp;→</a></p>

<section class="faq" aria-labelledby="faq-title">
    <p class="typewriter section-label">Interrogatoire</p>
    <h2 id="faq-title">Questions fréquentes</h2>
    <?php foreach ($faq as [$q, $answer]): ?>
    <details>
        <summary><?= h($q) ?></summary>
        <p><?= h($answer) ?></p>
    </details>
    <?php endforeach; ?>
</section>

<footer class="home-foot">
    <p>Déjà une soirée achetée ? <a href="/organisateur/connexion.php">Connecte-toi à ton espace</a>.</p>
    <p>Tu es invité·e ? Utilise le lien envoyé par ton organisateur.</p>
</footer>
<?php
page_footer();
