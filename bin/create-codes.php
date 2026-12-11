<?php
declare(strict_types=1);

/*
 * Crée des codes d'accès offerts (1 code = 1 murder party), ou rend un compte illimité.
 * Usage : php bin/create-codes.php 3                 → affiche 3 nouveaux codes
 *         php bin/create-codes.php --unlimited toi@example.fr   (--limited pour annuler)
 */

require dirname(__DIR__) . '/src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit(1);
}
$arg = $argv[1] ?? '1';
if ($arg === '--unlimited' || $arg === '--limited') {
    $n = q('UPDATE organizers SET unlimited = ? WHERE lower(email) = lower(?)', [$arg === '--unlimited' ? 'true' : 'false', $argv[2] ?? ''])->rowCount();
    echo $n ? "Compte mis à jour.\n" : "Aucun compte avec cet e-mail.\n";
    exit($n ? 0 : 1);
}
$count = (int) $arg;
if ($count < 1 || $count > 100) {
    fwrite(STDERR, "Usage : php bin/create-codes.php NOMBRE (1 à 100)\n");
    exit(1);
}
for ($i = 0; $i < $count; $i++) {
    echo create_free_code(), "\n";
}
