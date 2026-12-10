<?php
declare(strict_types=1);

/*
 * Crée un compte organisateur, ou change son mot de passe s'il existe déjà.
 * Usage : php bin/create-organizer.php toi@example.fr
 * Le mot de passe est demandé au clavier (ou lu dans ORGANIZER_PASSWORD pour les scripts).
 */

require dirname(__DIR__) . '/src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$email = normalize_email($argv[1] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage : php bin/create-organizer.php toi@example.fr\n");
    exit(1);
}

function ask_hidden(string $prompt): string
{
    echo $prompt;
    $tty = stream_isatty(STDIN);
    if ($tty) {
        shell_exec('stty -echo');
    }
    $value = rtrim((string) fgets(STDIN), "\r\n");
    if ($tty) {
        shell_exec('stty echo');
        echo "\n";
    }
    return $value;
}

$password = getenv('ORGANIZER_PASSWORD') ?: '';
if ($password === '') {
    $password = ask_hidden('Mot de passe (' . MIN_PASSWORD . ' caractères minimum) : ');
    if ($password !== ask_hidden('Confirme le mot de passe : ')) {
        fwrite(STDERR, "Les deux mots de passe ne correspondent pas.\n");
        exit(1);
    }
}
if (mb_strlen($password) < MIN_PASSWORD) {
    fwrite(STDERR, 'Mot de passe trop court : ' . MIN_PASSWORD . " caractères minimum.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$updated = q('UPDATE organizers SET password_hash = ? WHERE lower(email) = ?', [$hash, $email])->rowCount();
if ($updated) {
    echo "Mot de passe mis à jour pour $email.\n";
} else {
    q('INSERT INTO organizers (email, password_hash) VALUES (?, ?)', [$email, $hash]);
    echo "Compte organisateur créé : $email\n";
}
