<?php
declare(strict_types=1);

/*
 * Accueil : présentation et accès organisateur.
 * Les joueurs arrivent directement sur le lien d'inscription de leur soirée.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

send_security_headers();
if (current_organizer()) {
    redirect('/organisateur/');
}

page_header('Murder party — organise ta soirée');
?>
<section class="hero">
    <p class="kicker">Murder party</p>
    <h1>Organise ta murder party</h1>
    <p class="pitch">Crée ta soirée, écris tes personnages, partage le lien d’inscription, puis envoie à chaque joueur sa fiche par e-mail.</p>
</section>

<section class="card narrow center">
    <p><a class="button" href="/organisateur/creer-compte.php">Créer un compte organisateur</a></p>
    <p class="help">Compte gratuit. Chaque murder party se crée avec un code d’accès à <?= h(format_price(party_price_cents())) ?> : <a href="/acheter.php">acheter un code</a>.</p>
    <p class="switch">Déjà un compte ? <a href="/organisateur/connexion.php">Se connecter</a></p>
    <p class="help">Tu es joueur ? Utilise le lien d’inscription envoyé par ton organisateur.</p>
</section>
<?php
page_footer();
