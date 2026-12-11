<?php
declare(strict_types=1);

/*
 * Plan du site pour les moteurs de recherche : accueil, pages scénario, mentions légales.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');
$urls = [[site_url('/'), '1.0'], [site_url('/acheter.php'), '0.8']];
foreach (array_keys(scenarios()) as $key) {
    $urls[] = [site_url('/acheter.php?scenario=' . $key), '0.9'];
}
$urls[] = [site_url('/meilleures-murder-parties.php'), '0.9'];
$urls[] = [site_url('/mentions-legales.php'), '0.2'];
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($urls as [$loc, $priority]) {
    echo '  <url><loc>', h($loc), '</loc><priority>', $priority, '</priority></url>', "\n";
}
echo '</urlset>', "\n";
