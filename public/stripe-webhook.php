<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/bootstrap.php';

use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

$webhookSecret = shop_env('STRIPE_WEBHOOK_SECRET');
if (!str_starts_with($webhookSecret, 'whsec_')) {
    http_response_code(503);
    exit('Webhook is not configured.');
}

$payload = (string) file_get_contents('php://input');
$signature = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
try {
    $event = Webhook::constructEvent($payload, $signature, $webhookSecret);
} catch (UnexpectedValueException | SignatureVerificationException) {
    http_response_code(400);
    exit('Invalid webhook signature or payload.');
}

if (!in_array($event->type, ['checkout.session.completed', 'checkout.session.expired'], true)) {
    http_response_code(200);
    exit('Event ignored.');
}

$session = $event->data->object;
$isTestEvent = ($event->livemode ?? true) === false
    && ($session->livemode ?? true) === false;
$orderId = filter_var($session->metadata->order_id ?? null, FILTER_VALIDATE_INT);
if (!$isTestEvent || $orderId === false || $orderId < 1 || !is_string($session->id ?? null)) {
    http_response_code(400);
    exit('Invalid order reference.');
}

try {
    $db = shop_database();
    $db->beginTransaction();
    $recordEvent = $db->prepare(
        'INSERT INTO stripe_webhook_events (event_id) VALUES (:event_id)',
    );
    try {
        $recordEvent->execute(['event_id' => $event->id]);
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            $db->rollBack();
            http_response_code(200);
            exit('Event already processed.');
        }
        throw $error;
    }

    $findOrder = $db->prepare(
        'SELECT id, status, currency, total_cents FROM orders WHERE id = :id AND stripe_session_id = :session_id FOR UPDATE',
    );
    $findOrder->execute(['id' => $orderId, 'session_id' => $session->id]);
    $order = $findOrder->fetch();
    if (!$order) {
        throw new RuntimeException('Stripe event does not match a stored order.');
    }

    if ($event->type === 'checkout.session.completed') {
        if (
            $session->payment_status !== 'paid'
            || (int) $session->amount_total !== (int) $order['total_cents']
            || strtolower((string) $session->currency) !== $order['currency']
        ) {
            throw new RuntimeException('Stripe payment does not match the stored order total.');
        }
        $updateOrder = $db->prepare(
            "UPDATE orders SET status = 'paid' WHERE id = :id AND status = 'pending'",
        );
        $updateOrder->execute(['id' => $orderId]);
    } elseif ($order['status'] === 'pending') {
        $db->prepare("UPDATE orders SET status = 'failed' WHERE id = :id")
            ->execute(['id' => $orderId]);
    }

    $db->commit();
    http_response_code(200);
    echo 'Event processed.';
} catch (PDOException $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Stripe webhook database failure: ' . $error->getMessage());
    http_response_code(500);
    echo 'Order status could not be saved.';
} catch (RuntimeException $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Stripe webhook validation failed: ' . $error->getMessage());
    http_response_code(400);
    echo 'Order validation failed.';
}
