<?php
declare(strict_types=1);

/*
 * Achat d'un scénario (1 paiement = 1 murder party de ce scénario) par Stripe Checkout.
 * Parcours : choisir le scénario → se connecter ou créer son compte → payer → la soirée est créée.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

send_security_headers(false, [env('STRIPE_CHECKOUT_ORIGIN', 'https://checkout.stripe.com')]);
$organizer = current_organizer();
$price = format_price(party_price_cents());
$scenarios = scenarios();
$key = is_string($_REQUEST['scenario'] ?? null) ? $_REQUEST['scenario'] : '';
$scenario = $scenarios[$key] ?? null;

if (is_post()) {
    check_csrf();
    if (!$scenario) {
        redirect('/acheter.php');
    }
    if (!$organizer) {
        // Le paiement se fait depuis un compte : la soirée y sera créée.
        remember_after_login('/acheter.php?scenario=' . $key);
        flash('info', 'Crée ton compte organisateur (gratuit) : tu paieras « ' . $scenario['name'] . ' » juste après.');
        redirect('/organisateur/creer-compte.php');
    }
    if (!stripe_enabled()) {
        flash('error', 'Le paiement en ligne n’est pas encore ouvert. Réessaie bientôt.');
        redirect('/acheter.php?scenario=' . $key);
    }
    $bucket = 'checkout:' . client_ip();
    if (throttled($bucket, 20, 3600)) {
        flash('error', 'Trop de tentatives de paiement. Réessaie dans une heure.');
        redirect('/acheter.php?scenario=' . $key);
    }
    record_attempt($bucket);
    try {
        $url = stripe_checkout_url($organizer, $key);
    } catch (Throwable $e) {
        error_log('Stripe Checkout : ' . $e->getMessage());
        flash('error', 'Le paiement est momentanément indisponible. Réessaie dans quelques minutes.');
        redirect('/acheter.php?scenario=' . $key);
    }
    header('Location: ' . $url, true, 303);
    exit;
}

$share = [];
if ($scenario) {
    $url = site_url('/acheter.php?scenario=' . $key);
    $share = [
        'title' => 'Murder party « ' . $scenario['name'] . ' » — ' . $scenario['theme'] . ', ' . $scenario['players'],
        'description' => email_teaser($scenario['pitch'], 150) . ' Kit clé en main : scénario, 10 personnages avec secrets et objectifs, costumes. ' . $price . '.',
        'image' => site_url('/covers/' . $key . '.jpg'),
        'canonical' => $url,
        'jsonld' => [[
            '@context' => 'https://schema.org', '@type' => 'Product',
            'name' => 'Murder party : ' . $scenario['name'],
            'description' => $scenario['pitch'],
            'image' => site_url('/covers/' . $key . '.jpg'),
            'brand' => ['@type' => 'Brand', 'name' => 'La Tanière Geek'],
            'offers' => ['@type' => 'Offer', 'price' => number_format(party_price_cents() / 100, 2, '.', ''), 'priceCurrency' => 'EUR', 'availability' => 'https://schema.org/InStock', 'url' => $url],
        ]],
    ];
}
page_header($scenario ? 'Murder party ' . $scenario['name'] . ' (' . mb_strtolower($scenario['theme']) . ', ' . $scenario['players'] . ') — kit à ' . $price : 'Choisis ton scénario de murder party', $organizer, 'shop', null, $share);
?>
<p class="back"><a href="<?= $organizer ? '/organisateur/' : '/' ?>">← <?= $organizer ? 'Mes murder parties' : 'Accueil' ?></a></p>
<?php if ($scenario): ?>
    <?php if ($cover = scenario_cover($key)): ?><img class="hero-cover" src="<?= h($cover) ?>" alt="" width="1200" height="800" fetchpriority="high"><?php endif; ?>
    <section class="hero">
        <p class="kicker"><?= h($scenario['theme']) ?> · <?= h($scenario['players']) ?></p>
        <h1><?= h($scenario['name']) ?></h1>
        <p class="pitch"><?= h($scenario['pitch']) ?></p>
    </section>
    <section class="card narrow center buy">
        <p class="price"><?= h($price) ?></p>
        <p class="help">Scénario complet, 10 fiches personnages illustrées, inscriptions et envoi des fiches par e-mail.<?= $organizer ? '' : ' Tu crées ton compte gratuit juste avant de payer.' ?></p>
        <?php if (isset($_GET['annule'])): ?><p class="help">Paiement annulé : rien n’a été débité.</p><?php endif; ?>
        <form method="post" action="/acheter.php">
            <?= csrf_field() ?>
            <input type="hidden" name="scenario" value="<?= h($key) ?>">
            <button type="submit" class="button">Payer <?= h($price) ?></button>
        </form>
        <p class="help">Paiement sécurisé par Stripe (carte, Apple Pay, Google Pay). Ta soirée est créée dès le paiement validé.</p>
        <p class="switch"><a href="/acheter.php">Choisir un autre scénario</a></p>
    </section>
<?php else: ?>
    <section class="hero">
        <p class="kicker">Murder party · <?= h($price) ?> la soirée</p>
        <h1>Choisis ton scénario</h1>
    </section>
    <ul class="scenario-grid">
    <?php foreach ($scenarios as $k => $s): ?>
        <li class="scenario-tile">
            <a href="/acheter.php?scenario=<?= h($k) ?>">
                <?php if ($cover = scenario_cover($k)): ?><img src="<?= h($cover) ?>" alt="" width="600" height="400" loading="lazy"><?php endif; ?>
                <div>
                    <p class="kicker"><?= h($s['theme']) ?> · <?= h($s['players']) ?></p>
                    <h3><?= h($s['name']) ?></h3>
                    <p class="pitch-small"><?= h($s['pitch']) ?></p>
                </div>
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php
page_footer();
