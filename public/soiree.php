<?php
declare(strict_types=1);

/*
 * Page publique d'une murder party (?s=identifiant) : présentation et inscription.
 * Aucune information sur les personnages n'est affichée ici.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

send_security_headers();
header('X-Robots-Tag: noindex, nofollow'); // page d'une soirée privée : pas dans les moteurs
start_session();

$slug = is_string($_GET['s'] ?? null) ? $_GET['s'] : '';
$event = find_party_by_slug($slug);
if (!$event) {
    http_response_code(404);
    page_header('Murder party introuvable', null, 'player');
    echo '<section class="card narrow"><h1>Murder party introuvable</h1><p>Vérifie le lien que l’organisateur t’a envoyé.</p></section>';
    page_footer();
    exit;
}
$self = public_party_path($event);
$errors = [];
$values = ['first_name' => '', 'email' => ''];

if (is_post()) {
    check_csrf();
    $values['first_name'] = post_string('first_name', MAX_FIRST_NAME + 1);
    $values['email'] = post_string('email', MAX_EMAIL + 1);

    // Champ piège invisible : rempli uniquement par les robots.
    if (post_string('website', 200) !== '') {
        redirect($self . '&inscrit=1');
    }

    if ($values['first_name'] === '') {
        $errors['first_name'] = 'Indique ton prénom.';
    } elseif (mb_strlen($values['first_name']) > MAX_FIRST_NAME) {
        $errors['first_name'] = 'Ton prénom est trop long (' . MAX_FIRST_NAME . ' caractères maximum).';
    }
    if ($values['email'] === '') {
        $errors['email'] = 'Indique ton adresse e-mail.';
    } elseif (mb_strlen($values['email']) > MAX_EMAIL || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Cette adresse e-mail n’est pas valide.';
    }

    if (!$errors) {
        $bucket = 'signup-ip:' . client_ip();
        if (throttled($bucket, 20, 3600)) {
            $errors['form'] = 'Trop d’inscriptions depuis cette connexion. Réessaie dans une heure.';
        } else {
            record_attempt($bucket);
            try {
                q('INSERT INTO participants (party_id, first_name, email) VALUES (?, ?, ?)', [$event['id'], $values['first_name'], normalize_email($values['email'])]);
                redirect($self . '&inscrit=1');
            } catch (PDOException $e) {
                if (!is_unique_violation($e)) {
                    throw $e;
                }
                $errors['email'] = 'Cette adresse e-mail est déjà inscrite pour cette soirée.';
            }
        }
    }
}

$registered = !$errors && ($_GET['inscrit'] ?? '') === '1';

$cover = scenario_cover($event['scenario'] ?? null);
page_header($event['name'], null, 'player', null, [
    'title'       => $event['name'] . ' — murder party',
    'description' => mb_strimwidth(trim($event['pitch']) !== '' ? $event['pitch'] : 'Inscris-toi et reçois ta fiche personnage par e-mail.', 0, 200, '…'),
    'image'       => $cover ? site_url($cover) : site_url('/icons/icon-512.png'),
]);
?>
<?php if ($cover): ?>
    <img class="hero-cover" src="<?= h($cover) ?>" alt="" width="1200" height="800" fetchpriority="high">
<?php endif; ?>
<section class="hero">
    <p class="kicker">Murder party</p>
    <h1><?= h($event['name']) ?></h1>
    <?php if (trim($event['pitch']) !== ''): ?>
        <p class="pitch"><?= nl2br(h($event['pitch']), false) ?></p>
    <?php endif; ?>
    <dl class="event-facts">
        <div><dt>Date</dt><dd><?= h(format_event_date($event['event_date'])) ?></dd></div>
        <div><dt>Heure</dt><dd><?= h(format_event_time($event['event_time'])) ?></dd></div>
        <div><dt>Lieu</dt><dd><?= trim($event['location']) !== '' ? nl2br(h($event['location']), false) : 'Lieu à venir' ?></dd></div>
    </dl>
</section>

<section class="card" aria-labelledby="signup-title">
<?php if ($registered): ?>
    <h2 id="signup-title">C’est noté !</h2>
    <p class="notice notice-success" role="status">Ton inscription est enregistrée. Tu recevras ta fiche personnage par e-mail dès que ton rôle aura été attribué.</p>
<?php else: ?>
    <h2 id="signup-title">Je m’inscris</h2>
    <?php if (isset($errors['form'])): ?>
        <p class="notice notice-error" role="alert"><?= h($errors['form']) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= h($self) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="first_name">Prénom</label>
            <input id="first_name" name="first_name" type="text" required maxlength="<?= MAX_FIRST_NAME ?>" autocomplete="given-name"
                   value="<?= h($values['first_name']) ?>"<?= isset($errors['first_name']) ? ' aria-invalid="true" aria-describedby="first_name-error"' : '' ?>>
            <?php if (isset($errors['first_name'])): ?><p class="field-error" id="first_name-error"><?= h($errors['first_name']) ?></p><?php endif; ?>
        </div>
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" required maxlength="<?= MAX_EMAIL ?>" autocomplete="email" inputmode="email"
                   value="<?= h($values['email']) ?>"<?= isset($errors['email']) ? ' aria-invalid="true" aria-describedby="email-error"' : '' ?>>
            <?php if (isset($errors['email'])): ?><p class="field-error" id="email-error"><?= h($errors['email']) ?></p><?php endif; ?>
        </div>
        <div class="trap" aria-hidden="true">
            <label for="website">Ne pas remplir</label>
            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
        </div>
        <button type="submit" class="button">Valider mon inscription</button>
        <p class="help">Ton adresse sert uniquement à t’envoyer ta fiche personnage.</p>
    </form>
<?php endif; ?>
</section>
<?php
page_footer();
