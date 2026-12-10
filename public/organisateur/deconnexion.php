<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/src/bootstrap.php';

send_security_headers(true);
if (!is_post()) {
    redirect('/organisateur/');
}
check_csrf();
logout_organizer();
flash('info', 'Tu es déconnecté·e.');
redirect('/organisateur/connexion.php');
