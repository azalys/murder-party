<?php
declare(strict_types=1);

/*
 * Régénère public/llms.txt (présentation du site pour les assistants IA) à partir des scénarios.
 * Usage : php bin/build-llms.php
 */

require dirname(__DIR__) . '/src/bootstrap.php';

$site = 'https://murderparty.latanieregeek.com';
$price = format_price(party_price_cents());
$out = "# Les murder parties de la Tanière Geek\n\n"
    . "> Kits de murder party clé en main en français, de 4 à 10 joueurs, à $price la soirée. Idéal quand on n’a pas d’idée pour Noël, le réveillon du Nouvel An, un anniversaire, un EVJF/EVG, une soirée entre collègues ou Halloween.\n\n"
    . "Une murder party est un jeu d’enquête entre amis : un meurtre a eu lieu, chaque invité incarne un suspect avec ses secrets et ses objectifs, et le coupable est l’un des joueurs.\n\n"
    . "## Ce qui est fourni pour $price (pour toute la tablée)\n\n"
    . "- Le scénario complet : intrigue, indices, déroulé minute par minute (environ 2 h 30 de jeu), révélations et solution.\n"
    . "- Dix fiches personnages : histoire, liens avec les autres, secrets et objectifs pour la soirée. Un seul coupable parmi les 4 rôles indispensables.\n"
    . "- Une illustration de costume par personnage, avec une version simple faite avec des vêtements du quotidien.\n"
    . "- Une page d’inscription à partager (WhatsApp, e-mail) et l’envoi automatique de chaque fiche par e-mail.\n"
    . "- L’organisateur peut jouer aussi.\n\n"
    . "## Comment ça marche\n\n"
    . "1. Choisir une enquête sur $site/\n2. Créer un compte organisateur gratuit et payer par carte (Stripe).\n3. Partager le lien d’inscription ; chaque invité reçoit son personnage par e-mail.\n4. Jouer la soirée avec le déroulé et la solution.\n\n"
    . "## Les enquêtes\n\n";
foreach (scenarios() as $key => $s) {
    $out .= "- [{$s['name']}]($site/acheter.php?scenario=$key) : {$s['theme']}, {$s['players']}. " . email_teaser($s['pitch'], 220) . "\n";
}
$out .= "\n## Guide\n\n- [Les meilleures murder parties à faire chez soi : comment choisir, et quelle enquête pour Noël, le 31, un anniversaire ou un EVJF]($site/meilleures-murder-parties.php)\n";
$out .= "\n## Infos\n\n- [Mentions légales et contact]($site/mentions-legales.php)\n- Site entièrement réalisé avec l’aide de l’intelligence artificielle.\n";
file_put_contents(dirname(__DIR__) . '/public/llms.txt', $out);
echo 'public/llms.txt : ' . strlen($out) . " octets\n";
