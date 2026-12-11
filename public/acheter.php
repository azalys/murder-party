<?php
declare(strict_types=1);

/*
 * Achat d'un code d'accès (1 code = 1 murder party) par Stripe Checkout.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

send_security_headers(false, [env('STRIPE_CHECKOUT_ORIGIN', 'https://checkout.stripe.com')]);
$organizer = current_organizer();
$price = format_price(party_price_cents());

if (is_post()) {
    check_csrf();
    if (!stripe_enabled()) {
        flash('error', 'Le paiement en ligne n’est pas encore ouvert. Réessaie bientôt.');
        redirect('/acheter.php');
    }
    $bucket = 'checkout:' . client_ip();
    if (throttled($bucket, 20, 3600)) {
        flash('error', 'Trop de tentatives de paiement. Réessaie dans une heure.');
        redirect('/acheter.php');
    }
    record_attempt($bucket);
    try {
        $url = stripe_checkout_url($organizer);
    } catch (Throwable $e) {
        error_log('Stripe Checkout : ' . $e->getMessage());
        flash('error', 'Le paiement est momentanément indisponible. Réessaie dans quelques minutes.');
        redirect('/acheter.php');
    }
    header('Location: ' . $url, true, 303);
    exit;
}

page_header('Acheter un code d’accès', $organizer);
?>
<?php if ($organizer): ?><p class="back"><a href="/organisateur/">← Mes murder parties</a></p><?php endif; ?>
<section class="hero">
    <p class="kicker">Murder party</p>
    <h1>Un code, une soirée</h1>
    <p class="pitch">Un code d’accès te permet de créer une murder party complète : scénario illustré, fiches personnages, page d’inscription et envoi des fiches par e-mail.</p>
</section>

<section class="card narrow center buy">
    <p class="price"><?= h($price) ?></p>
    <p class="help">Paiement sécurisé par Stripe (carte bancaire, Apple Pay, Google Pay).</p>
    <?php if (isset($_GET['annule'])): ?><p class="help">Paiement annulé : rien n’a été débité.</p><?php endif; ?>
    <form method="post" action="/acheter.php">
        <?= csrf_field() ?>
        <button type="submit" class="button">Payer <?= h($price) ?></button>
    </form>
    <p class="help">Ton code s’affiche juste après le paiement et t’est aussi envoyé par e-mail.</p>
    <?php if (!$organizer): ?><p class="switch">Déjà un code ? <a href="/organisateur/connexion.php">Connecte-toi</a> pour l’utiliser.</p><?php endif; ?>
</section>
<?php
page_footer();
