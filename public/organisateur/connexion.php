<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/src/bootstrap.php';

send_security_headers(true);

if (current_organizer()) {
    redirect(after_login_path());
}

$error = null;
$email = '';
if (is_post()) {
    check_csrf();
    $email = post_string('email', MAX_EMAIL);
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $error = login_organizer($email, $password);
    if ($error === null) {
        redirect(after_login_path());
    }
}

page_header('Connexion organisateur');
?>
<section class="card narrow">
    <h1>Espace organisateur</h1>
    <?php if ($error): ?><p class="notice notice-error" role="alert"><?= h($error) ?></p><?php endif; ?>
    <form method="post" action="/organisateur/connexion.php">
        <?= csrf_field() ?>
        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" required autocomplete="username" value="<?= h($email) ?>">
        </div>
        <div class="field">
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="button">Se connecter</button>
    </form>
    <p class="switch">Pas encore de compte ? <a href="/organisateur/creer-compte.php">Créer un compte organisateur</a></p>
</section>
<?php
page_footer();
