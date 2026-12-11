<?php
declare(strict_types=1);

/*
 * Guide : les meilleures murder parties à faire chez soi (page pensée pour Google et les assistants IA).
 */

require dirname(__DIR__) . '/src/bootstrap.php';

send_security_headers();
$scenarios = scenarios();
$price = format_price(party_price_cents());
$url = site_url('/meilleures-murder-parties.php');
$months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
$updated = $months[(int) date('n', filemtime(__FILE__)) - 1] . ' ' . date('Y', filemtime(__FILE__));
$link = static fn (string $key): string => '/acheter.php?scenario=' . $key;

// Quelle enquête pour quelle occasion (clé du scénario => raison).
$occasions = [
    ['Noël en famille', 'contemporain', 'un repas de famille autour d’un patriarche et de son héritage : tout le monde se reconnaît, des grands-parents aux ados.'],
    ['Réveillon du 31', 'annees-folles', 'cabaret parisien, jazz et champagne : le meurtre tombe juste avant minuit, comme le compte à rebours.'],
    ['Anniversaire', 'contemporain', 'l’intrigue se noue pendant les 60 ans du propriétaire d’un domaine viticole : idéal pour fêter quelqu’un.'],
    ['EVJF ou EVG', 'pirates', 'rhum, trésor et trahisons sur une plage des Caraïbes : costumes faciles et ambiance de fête.'],
    ['Soirée entre collègues', 'polar', 'une équipe de film fête son prix sur la Riviera : des rôles de réalisateur, de star et de producteur qui font écho au bureau.'],
    ['Soirée d’hiver ou Halloween', 'medieval', 'banquet dans un château isolé par la neige : bougies, ombres et vieux secrets.'],
    ['Fans de science-fiction', 'futur', 'huis clos dans une station en orbite autour de Mars, avec une IA qui livre les indices.'],
    ['Bal masqué', 'renaissance', 'dernière nuit du Carnaval de Venise : les masques cachent les visages… et les mobiles.'],
    ['Costumes improvisés', 'western', 'chemise à carreaux, gilet et chapeau suffisent pour le saloon de Silver Creek.'],
];

$faq = [
    ['Murder party ou murder parties : comment l’écrire ?', 'On écrit une murder party et des murder parties, en gardant le pluriel anglais. On voit aussi « soirée enquête » ou « soirée meurtre et mystère ».'],
    ['Quelle est la meilleure murder party pour débuter ?', 'Une enquête au contexte familier, où chaque rôle a un objectif clair : « Dernière cuvée au Domaine des Saules » (contemporain) ou « Règlement de comptes à Silver Creek » (western, costumes faciles) sont les plus simples à lancer.'],
    ['Combien de joueurs pour une bonne murder party ?', 'Entre 6 et 8 joueurs, c’est l’idéal : assez de suspects pour brouiller les pistes, et tout le monde se parle. Nos kits fonctionnent de 4 à 10 joueurs.'],
    ['Combien de temps faut-il pour préparer une murder party ?', 'Avec un kit clé en main, une vingtaine de minutes : choisir la date, partager le lien d’inscription, attribuer les rôles. Les fiches partent toutes seules par e-mail.'],
    ['Combien coûte une murder party ?', 'Un kit clé en main à faire chez soi coûte ici ' . $price . ' pour toute la tablée. Une soirée animée par une compagnie ou une murder party en lieu réservé revient en général bien plus cher, par personne.'],
    ['Faut-il un maître du jeu ?', 'Non. Le déroulé indique quand lire chaque révélation ; l’organisateur peut le faire tout en jouant un personnage, sans connaître le coupable si les rôles sont attribués au hasard.'],
];

page_header('Les meilleures murder parties à faire chez soi : comment choisir (guide ' . date('Y') . ')', current_organizer(), 'guide', null, [
    'title' => 'Les meilleures murder parties à faire chez soi',
    'description' => 'Comment choisir une bonne murder party : nombre de joueurs, durée, costumes, occasion. Quelle enquête pour Noël, le 31, un anniversaire ou un EVJF, et 8 kits clé en main à ' . $price . '.',
    'image' => site_url('/covers/annees-folles.jpg'),
    'canonical' => $url,
    'jsonld' => [
        ['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => 'Les meilleures murder parties à faire chez soi', 'inLanguage' => 'fr-FR', 'url' => $url, 'image' => site_url('/covers/annees-folles.jpg'), 'dateModified' => date('Y-m-d', filemtime(__FILE__)), 'author' => ['@type' => 'Organization', 'name' => 'La Tanière Geek'], 'publisher' => ['@type' => 'Organization', 'name' => 'Les murder parties de la Tanière Geek', 'url' => site_url('/')]],
        ['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Murder parties clé en main à faire chez soi', 'itemListElement' => array_values(array_map(static fn ($k, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $scenarios[$k]['name'], 'url' => site_url('/acheter.php?scenario=' . $k)], array_keys($scenarios), range(0, count($scenarios) - 1)))],
        ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(static fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faq)],
    ],
]);
?>
<article class="guide">
    <p class="kicker">Guide · mis à jour en <?= h($updated) ?></p>
    <h1>Les meilleures murder parties à faire chez soi</h1>
    <p class="guide-lead">Une bonne murder party, c’est <strong>une intrigue où le coupable est l’un des invités</strong>, des personnages qui ont chacun un secret et un but, et un organisateur qui n’a presque rien à préparer. Voici comment la choisir, et quelle enquête prendre selon l’occasion.</p>

    <h2>Ce qui fait une bonne murder party</h2>
    <ol class="guide-criteria">
        <li><strong>Chaque personnage a un objectif.</strong> Pas de figurant : même le rôle le plus discret a quelque chose à cacher ou à obtenir. C’est ce qui fait parler tout le monde.</li>
        <li><strong>Le nombre de joueurs est souple.</strong> Les invités se désistent toujours : un bon scénario a des rôles indispensables et des rôles en plus (ici 4 indispensables, jusqu’à 10).</li>
        <li><strong>Une durée tenable.</strong> Environ 2 h 30 avec le repas : accueil en personnage, tours d’enquête, révélations, puis accusations.</li>
        <li><strong>Des révélations au bon moment.</strong> Des indices lus à heure fixe relancent l’enquête quand elle s’essouffle.</li>
        <li><strong>Des costumes faisables.</strong> Une idée de tenue par rôle, et une version avec ce qu’on a déjà dans le placard.</li>
        <li><strong>Peu de préparation.</strong> Les invités reçoivent leur fiche à l’avance pour s’imprégner du rôle ; l’organisateur n’imprime rien.</li>
    </ol>

    <h2>Quelle murder party pour quelle occasion&nbsp;?</h2>
    <div class="guide-occasions">
        <?php foreach ($occasions as [$occasion, $key, $why]): $s = $scenarios[$key]; ?>
        <a class="guide-occasion" href="<?= h($link($key)) ?>">
            <span class="guide-occasion-label"><?= h($occasion) ?></span>
            <strong><?= h($s['name']) ?></strong>
            <span><?= h(ucfirst($why)) ?></span>
        </a>
        <?php endforeach; ?>
    </div>

    <h2>Nos 8 murder parties clé en main</h2>
    <div class="table-wrap">
        <table class="guide-table">
            <thead><tr><th>Enquête</th><th>Univers</th><th>Joueurs</th><th>L’intrigue</th></tr></thead>
            <tbody>
            <?php foreach ($scenarios as $key => $s): ?>
                <tr>
                    <td><a href="<?= h($link($key)) ?>"><?= h($s['name']) ?></a></td>
                    <td><?= h($s['theme']) ?></td>
                    <td><?= h($s['players']) ?></td>
                    <td><?= h(email_teaser($s['pitch'], 170)) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p>Chaque kit coûte <strong><?= h($price) ?> pour toute la tablée</strong> : scénario complet et solution, dix fiches personnages, un costume illustré par rôle, une page d’inscription à partager et l’envoi des fiches par e-mail.</p>
    <p><a class="button" href="/#enquetes">Voir les enquêtes</a></p>

    <h2>Kit à faire chez soi, jeu en boîte ou soirée animée&nbsp;?</h2>
    <ul class="guide-compare">
        <li><strong>Kit clé en main en ligne</strong> : le moins cher, prêt tout de suite, chez soi et à son rythme. Il faut un organisateur qui lance la soirée.</li>
        <li><strong>Jeu en boîte</strong> : joli matériel à imprimer ou découper, mais un nombre de joueurs souvent fixe et un seul scénario.</li>
        <li><strong>Soirée animée par des comédiens</strong> : spectaculaire et sans effort, mais nettement plus cher, par personne, et à date fixe.</li>
    </ul>

    <section class="faq" aria-labelledby="guide-faq">
        <h2 id="guide-faq">Questions fréquentes</h2>
        <?php foreach ($faq as [$q, $answer]): ?>
        <details>
            <summary><?= h($q) ?></summary>
            <p><?= h($answer) ?></p>
        </details>
        <?php endforeach; ?>
    </section>
</article>
<?php
page_footer();
