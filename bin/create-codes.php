<?php
declare(strict_types=1);

/*
 * Crée des codes d'accès offerts (1 code = 1 murder party), ou rend un compte illimité.
 * Usage : php bin/create-codes.php 3                 → affiche 3 nouveaux codes libres (tout scénario)
 *         php bin/create-codes.php 1 pirates         → code réservé au scénario « pirates »
 *         php bin/create-codes.php --unlimited toi@example.fr   (--limited pour annuler)
 *         php bin/create-codes.php --admin toi@example.fr       (--no-admin pour annuler)
 */

require dirname(__DIR__) . '/src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit(1);
}
$arg = $argv[1] ?? '1';
if (in_array($arg, ['--unlimited', '--limited', '--admin', '--no-admin'], true)) {
    $column = str_contains($arg, 'admin') ? 'admin' : 'unlimited';
    $value = in_array($arg, ['--unlimited', '--admin'], true) ? 'true' : 'false';
    $n = q("UPDATE organizers SET $column = ? WHERE lower(email) = lower(?)", [$value, $argv[2] ?? ''])->rowCount();
    echo $n ? "Compte mis à jour.\n" : "Aucun compte avec cet e-mail.\n";
    exit($n ? 0 : 1);
}
$count = (int) $arg;
if ($count < 1 || $count > 100) {
    fwrite(STDERR, "Usage : php bin/create-codes.php NOMBRE (1 à 100)\n");
    exit(1);
}
$scenario = $argv[2] ?? null;
if ($scenario !== null && !isset(scenarios()[$scenario])) {
    fwrite(STDERR, 'Scénario inconnu. Choix : ' . implode(', ', array_keys(scenarios())) . "\n");
    exit(1);
}
for ($i = 0; $i < $count; $i++) {
    echo create_free_code(null, $scenario), "\n";
}
