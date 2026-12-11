<?php
declare(strict_types=1);

/*
 * Mentions légales, données personnelles et cookies.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

send_security_headers();
$contact = 'latanieregeek@gmail.com';
page_header('Mentions légales', current_organizer(), 'legal');
?>
<article class="legal">
    <p class="kicker">Les murder parties de la Tanière Geek</p>
    <h1>Mentions légales</h1>

    <section class="legal-ai">
        <p class="typewriter-label">Avertissement</p>
        <p><strong>Ce site a été entièrement réalisé grâce à l’intelligence artificielle</strong> : le code, les textes des scénarios et des fiches personnages, ainsi que les illustrations (couvertures et costumes). Nous relisons et testons, mais des erreurs peuvent subsister.</p>
        <p>Si quelque chose ne fonctionne pas, ou si un contenu te pose problème, écris-nous à <a href="mailto:<?= h($contact) ?>"><?= h($contact) ?></a>. Nous répondons vite.</p>
    </section>

    <h2 id="contact">Éditeur du site</h2>
    <p>Les murder parties de la Tanière Geek<br>
    Contact : <a href="mailto:<?= h($contact) ?>"><?= h($contact) ?></a></p>

    <h2>Hébergement</h2>
    <p>alwaysdata, SAS<br>91 rue du Faubourg Saint-Honoré, 75008 Paris, France<br>
    <a href="https://www.alwaysdata.com" rel="noopener">www.alwaysdata.com</a></p>

    <h2>Paiement</h2>
    <p>Les paiements sont traités par Stripe. Nous ne voyons ni ne conservons jamais tes coordonnées bancaires : nous recevons seulement la confirmation du paiement, son montant et l’adresse e-mail de l’acheteur.</p>

    <h2>Données personnelles</h2>
    <p>Nous collectons uniquement ce qui sert à faire fonctionner les soirées :</p>
    <ul>
        <li><strong>Organisateurs</strong> : adresse e-mail et mot de passe (chiffré, jamais lisible), soirées créées, achats.</li>
        <li><strong>Joueurs</strong> : prénom et adresse e-mail saisis à l’inscription, pour recevoir sa fiche personnage.</li>
    </ul>
    <p>Ces données ne sont ni vendues ni utilisées pour de la publicité. Elles sont hébergées en France chez alwaysdata ; les e-mails partent par Resend, les paiements passent par Stripe et, si tu l’acceptes, la mesure d’audience par Google Analytics. Elles sont supprimées avec la soirée ou le compte concerné.</p>
    <p>Tu peux demander à consulter, corriger ou supprimer tes données en écrivant à <a href="mailto:<?= h($contact) ?>"><?= h($contact) ?></a>. Tu peux aussi saisir la CNIL (<a href="https://www.cnil.fr" rel="noopener">cnil.fr</a>).</p>

    <h2 id="cookies">Cookies</h2>
    <p><strong>Cookie technique</strong> : un cookie de session, indispensable pour rester connecté à l’espace organisateur. Il ne sert à rien d’autre et disparaît à la déconnexion.</p>
    <p><strong>Mesure d’audience (Google Analytics)</strong> : avec ton accord, nous utilisons Google Analytics pour savoir combien de personnes visitent le site, quelles pages elles consultent et d’où elles viennent. Ils sont chargés via Google Tag Manager. Ces cookies (<code>_ga</code>, <code>_ga_*</code>) sont déposés par Google Ireland Limited et conservés 13 mois au maximum. Les données peuvent être transférées aux États-Unis, dans le cadre du Data Privacy Framework.</p>
    <p>Ils ne sont déposés que si tu les acceptes. Tu peux les refuser ou retirer ton accord à tout moment, via le lien « Gérer les cookies » en bas de chaque page, sans que cela change quoi que ce soit au fonctionnement du site. Aucun cookie publicitaire n’est utilisé.</p>

    <h2>Contenus</h2>
    <p>Les scénarios, fiches et illustrations sont fournis pour un usage privé lors de tes soirées. Merci de ne pas les revendre ni les republier.</p>
</article>
<?php
page_footer();
