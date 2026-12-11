<?php
declare(strict_types=1);

/*
 * Webhook Stripe (événement checkout.session.completed) : crée et envoie le code
 * même si l'acheteur a fermé la page avant le retour sur /merci.php.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

header('Content-Type: application/json');
$secret = env('STRIPE_WEBHOOK_SECRET');
$payload = (string) file_get_contents('php://input');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $secret === ''
    || !stripe_signature_valid($payload, (string) ($_SERVER['HTTP_STRIPE_SIGNATURE'] ?? ''), $secret)) {
    http_response_code(400);
    echo '{"error":"signature"}';
    exit;
}
$event = json_decode($payload, true);
if (is_array($event) && in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
    try {
        fulfill_checkout_session((array) ($event['data']['object'] ?? []));
    } catch (Throwable $e) {
        error_log('Webhook Stripe : ' . $e->getMessage());
        http_response_code(500); // Stripe réessaiera
        echo '{"error":"fulfill"}';
        exit;
    }
}
echo '{"received":true}';
