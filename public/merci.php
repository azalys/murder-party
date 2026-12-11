<?php
declare(strict_types=1);

/*
 * Retour de Stripe après paiement : affiche le code d'accès (aussi envoyé par e-mail).
 */

require dirname(__DIR__) . '/src/bootstrap.php';

send_security_headers(true);
$organizer = current_organizer();
$sessionId = is_string($_GET['session_id'] ?? null) ? $_GET['session_id'] : '';
$row = null;
$error = null;

if (!preg_match('/^cs_[A-Za-z0-9_]{8,250}$/', $sessionId) || !stripe_enabled()) {
    $error = 'Lien de paiement invalide.';
} else {
    try {
        $row = fulfill_checkout_session(stripe_request('GET', '/v1/checkout/sessions/' . rawurlencode($sessionId)));
        if (!$row) {
            $error = 'Le paiement n’est pas encore confirmé. Recharge cette page dans une minute : ton code arrivera aussi par e-mail.';
        }
    } catch (Throwable $e) {
        error_log('Stripe merci : ' . $e->getMessage());
        $error = 'Impossible de vérifier le paiement pour l’instant. Recharge cette page dans une minute : ton code arrivera aussi par e-mail.';
    }
}

page_header('Merci !', $organizer);
?>
<section class="hero">
    <p class="kicker">Murder party</p>
    <h1><?= $row ? 'Merci pour ton achat !' : 'Paiement' ?></h1>
</section>
<section class="card narrow center">
<?php if ($row && $row['party_id'] !== null && $organizer && (int) $row['redeemed_by'] === (int) $organizer['id']): ?>
    <?php $party = q('SELECT id, name FROM parties WHERE id = ?', [$row['party_id']])->fetch(); ?>
    <p>Ta murder party <strong>« <?= h($party['name'] ?? '') ?> »</strong> est prête.</p>
    <p><a class="button" href="<?= h(party_url('reglages.php', ['id' => $row['party_id']])) ?>">Ouvrir ma soirée</a></p>
    <p class="help">Ajoute la date, l’heure et le lieu, puis partage le lien d’inscription. Un e-mail de confirmation t’a été envoyé.</p>
<?php elseif ($row && $row['party_id'] !== null): ?>
    <p>Ta murder party est prête dans ton espace organisateur.</p>
    <p><a class="button" href="/organisateur/connexion.php">Me connecter</a></p>
<?php elseif ($row): ?>
    <p>Ton code d’accès, valable pour <?= $row['scenario'] ? 'la murder party « ' . h(scenarios()[$row['scenario']]['name'] ?? '') . ' »' : '1 murder party' ?> :</p>
    <p class="access-code" id="access-code"><?= h($row['code']) ?></p>
    <button type="button" class="button button-secondary" data-copy="#access-code">Copier le code</button>
    <?php if ($row['email']): ?><p class="help">Il t’a aussi été envoyé par e-mail à <?= h($row['email']) ?>.</p><?php endif; ?>
    <?php if ($row['redeemed_by'] !== null): ?>
        <p class="help">Ce code est déjà ajouté à un compte organisateur.</p>
        <?php if ($organizer): ?><p><a class="button" href="/organisateur/">Créer ma murder party</a></p><?php endif; ?>
    <?php elseif ($organizer): ?>
        <form method="post" action="/organisateur/code.php">
            <?= csrf_field() ?>
            <input type="hidden" name="code" value="<?= h($row['code']) ?>">
            <button type="submit" class="button">Utiliser ce code sur mon compte</button>
        </form>
    <?php else: ?>
        <p><a class="button" href="/organisateur/creer-compte.php">Créer mon compte organisateur</a></p>
        <p class="switch">Déjà un compte ? <a href="/organisateur/connexion.php">Se connecter</a>, puis saisis le code.</p>
    <?php endif; ?>
<?php else: ?>
    <p><?= h($error) ?></p>
    <p><a href="/acheter.php">Retour à l’achat</a></p>
<?php endif; ?>
</section>
<?php
page_footer();
