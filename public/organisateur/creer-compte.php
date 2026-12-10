<?php
declare(strict_types=1);

/*
 * Création d'un compte organisateur depuis le site.
 * Si ORGANIZER_SIGNUP_CODE est défini, il faut le code d'invitation.
 */

require dirname(__DIR__, 2) . '/src/bootstrap.php';

send_security_headers(true);

if (current_organizer()) {
    redirect('/organisateur/');
}

$errors = [];
$email = '';
if (is_post()) {
    check_csrf();
    $email = post_string('email', MAX_EMAIL + 1);
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirm = is_string($_POST['confirm'] ?? null) ? $_POST['confirm'] : '';
    $errors = register_organizer($email, $password, $confirm, post_string('code', 200));
    if (!$errors) {
        flash('success', 'Ton compte est créé. Crée ta première murder party !');
        redirect('/organisateur/');
    }
}

$fieldError = static function (string $key) use ($errors): string {
    return isset($errors[$key]) ? '<p class="field-error" id="' . $key . '-error">' . h($errors[$key]) . '</p>' : '';
};
$invalid = static fn (string $key): string => isset($errors[$key]) ? ' aria-invalid="true" aria-describedby="' . $key . '-error"' : '';

page_header('Créer un compte organisateur');
?>
<section class="card narrow">
    <h1>Créer un compte organisateur</h1>
    <p class="help">Avec ce compte, tu crées autant de murder parties que tu veux.</p>
    <?php if (isset($errors['form'])): ?><p class="notice notice-error" role="alert"><?= h($errors['form']) ?></p><?php endif; ?>
    <form method="post" action="/organisateur/creer-compte.php" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" required autocomplete="username" value="<?= h($email) ?>"<?= $invalid('email') ?>>
            <?= $fieldError('email') ?>
        </div>
        <div class="field">
            <label for="password">Mot de passe</label>
            <p class="help" id="password-help"><?= MIN_PASSWORD ?> caractères minimum.</p>
            <input id="password" name="password" type="password" required minlength="<?= MIN_PASSWORD ?>" autocomplete="new-password"<?= $invalid('password') ?: ' aria-describedby="password-help"' ?>>
            <?= $fieldError('password') ?>
        </div>
        <div class="field">
            <label for="confirm">Confirme le mot de passe</label>
            <input id="confirm" name="confirm" type="password" required autocomplete="new-password"<?= $invalid('confirm') ?>>
            <?= $fieldError('confirm') ?>
        </div>
        <?php if (signup_requires_code()): ?>
        <div class="field">
            <label for="code">Code d’invitation</label>
            <input id="code" name="code" type="text" required autocomplete="off"<?= $invalid('code') ?>>
            <?= $fieldError('code') ?>
        </div>
        <?php endif; ?>
        <button type="submit" class="button">Créer mon compte</button>
    </form>
    <p class="switch">Déjà un compte ? <a href="/organisateur/connexion.php">Se connecter</a></p>
</section>
<?php
page_footer();
