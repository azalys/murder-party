<?php
declare(strict_types=1);

/*
 * Ajoute un code d'accès au compte de l'organisateur.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$organizer = require_organizer();
if (!is_post()) {
    redirect('/organisateur/');
}
check_csrf();
$error = redeem_access_code($organizer, post_string('code', 40));
if ($error) {
    flash('error', $error);
} else {
    flash('success', 'Code ajouté : tu peux créer ta murder party.');
}
redirect('/organisateur/#codes');
