<?php
declare(strict_types=1);

/*
 * Faux Stripe pour les tests (routeur de php -S) :
 *   POST /v1/checkout/sessions      → crée une session, url = /pay/<id>
 *   GET  /v1/checkout/sessions/<id> → la session
 *   GET  /pay/<id>                  → « paie » et renvoie vers success_url
 */

$dir = getenv('FAKE_STRIPE_DIR') ?: sys_get_temp_dir() . '/fake-stripe';
@mkdir($dir, 0700, true);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$load = static fn (string $id) => is_file("$dir/$id.json") ? json_decode(file_get_contents("$dir/$id.json"), true) : null;
$save = static fn (array $s) => file_put_contents("$dir/{$s['id']}.json", json_encode($s));
$json = static function (int $status, array $data): never {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
};

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === '/v1/checkout/sessions') {
    if (($_SERVER['PHP_AUTH_USER'] ?? '') !== 'sk_test_fake') {
        $json(401, ['error' => ['message' => 'Invalid API Key']]);
    }
    $id = 'cs_test_' . bin2hex(random_bytes(12));
    $session = [
        'id' => $id, 'object' => 'checkout.session', 'payment_status' => 'unpaid',
        'amount_total' => (int) $_POST['line_items'][0]['price_data']['unit_amount'],
        'currency' => $_POST['line_items'][0]['price_data']['currency'],
        'customer_email' => $_POST['customer_email'] ?? null, 'customer_details' => null,
        'metadata' => $_POST['metadata'] ?? [], 'success_url' => $_POST['success_url'], 'cancel_url' => $_POST['cancel_url'],
        'url' => 'http://' . $_SERVER['HTTP_HOST'] . '/pay/' . $id,
    ];
    $save($session);
    $json(200, $session);
}
if (preg_match('#^/v1/checkout/sessions/(cs_test_\w+)$#', $path, $m)) {
    ($s = $load($m[1])) ? $json(200, $s) : $json(404, ['error' => ['message' => 'No such session']]);
}
if (preg_match('#^/pay/(cs_test_\w+)$#', $path, $m) && ($s = $load($m[1]))) {
    $s['payment_status'] = 'paid';
    $s['customer_details'] = ['email' => $s['customer_email'] ?: ($_GET['email'] ?? 'acheteur@example.test')];
    $save($s);
    if (isset($_GET['noredirect'])) {
        $json(200, $s);
    }
    header('Location: ' . str_replace('{CHECKOUT_SESSION_ID}', $s['id'], $s['success_url']), true, 303);
    exit;
}
$json(404, ['error' => ['message' => 'Unknown route']]);
