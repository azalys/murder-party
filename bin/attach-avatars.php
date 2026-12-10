<?php
declare(strict_types=1);

/*
 * Rattache les illustrations de tenue aux personnages des soirées créées depuis un scénario
 * (utile pour les soirées créées avant l'arrivée des avatars). Ne remplace jamais un avatar existant.
 * Usage : php bin/attach-avatars.php
 */

require dirname(__DIR__) . '/src/bootstrap.php';

$rows = q('SELECT c.id, c.name, p.scenario FROM characters c JOIN parties p ON p.id = c.party_id
            WHERE p.scenario IS NOT NULL AND c.avatar IS NULL')->fetchAll();
$done = 0;
foreach ($rows as $row) {
    if ($avatar = scenario_avatar($row['scenario'], $row['name'])) {
        q('UPDATE characters SET avatar = ? WHERE id = ? AND avatar IS NULL', [$avatar, $row['id']]);
        $done++;
    }
}
echo "$done avatar(s) rattaché(s) sur " . count($rows) . " personnage(s) sans avatar.\n";
