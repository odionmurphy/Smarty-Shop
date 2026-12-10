<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/bootstrap.php';

use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

shop_start_session();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    shop_json_response(['error' => 'Nur POST-Anfragen sind erlaubt.'], 405);
}
if (empty($_SESSION['user_id'])) {
    shop_json_response(['error' => 'Bitte melde dich erneut an.'], 401);
}
if (!shop_verify_csrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    shop_json_response(['error' => 'Sitzung abgelaufen. Lade den Checkout neu.'], 403);
}

$stripeSecret = shop_env('STRIPE_SECRET_KEY');
$webhookSecret = shop_env('STRIPE_WEBHOOK_SECRET');
$baseUrl = rtrim(shop_env('APP_BASE_URL'), '/');
if (!str_starts_with($stripeSecret, 'sk_test_') || !str_starts_with($webhookSecret, 'whsec_')) {
    shop_json_response([
        'error' => 'Stripe-Testzugang fehlt. Setze STRIPE_SECRET_KEY und STRIPE_WEBHOOK_SECRET.',
    ], 503);
}
$baseUrlParts = parse_url($baseUrl);
$isLocalHttp = is_array($baseUrlParts)
    && ($baseUrlParts['scheme'] ?? '') === 'http'
    && in_array($baseUrlParts['host'] ?? '', ['localhost', '127.0.0.1'], true);
if (
    !is_array($baseUrlParts)
    || !in_array($baseUrlParts['scheme'] ?? '', ['https', 'http'], true)
    || empty($baseUrlParts['host'])
    || isset($baseUrlParts['user'])
    || isset($baseUrlParts['pass'])
    || (!($baseUrlParts['scheme'] === 'https') && !$isLocalHttp)
    || isset($baseUrlParts['query'])
    || isset($baseUrlParts['fragment'])
) {
    shop_json_response([
        'error' => 'APP_BASE_URL muss auf eine HTTPS-Adresse oder lokale Entwicklungsadresse zeigen.',
    ], 503);
}

try {
    $payload = json_decode((string) file_get_contents('php://input'), true, 32, JSON_THROW_ON_ERROR);
} catch (JsonException) {
    shop_json_response(['error' => 'Die Warenkorbdaten sind ungültig.'], 400);
}
if (!is_array($payload) || !isset($payload['items']) || !is_array($payload['items'])) {
    shop_json_response(['error' => 'Der Warenkorb konnte nicht gelesen werden.'], 400);
}
if (count($payload['items']) < 1 || count($payload['items']) > 30) {
    shop_json_response(['error' => 'Der Warenkorb muss 1 bis 30 Positionen enthalten.'], 400);
}

$catalog = array_column(require __DIR__ . '/../app/catalog.php', null, 'id');
$sizesByCategory = [
    'Bekleidung' => ['XS', 'S', 'M', 'L', 'XL'],
    'Schuhe' => ['EU 36', 'EU 37', 'EU 38', 'EU 39', 'EU 40', 'EU 41', 'EU 42'],
    'Accessoires' => ['Einheitsgröße'],
];
$lines = [];
$lineItems = [];
$totalCents = 0;
foreach ($payload['items'] as $item) {
    if (!is_array($item)) {
        shop_json_response(['error' => 'Eine Warenkorbposition ist ungültig.'], 400);
    }

    $productId = filter_var($item['productId'] ?? null, FILTER_VALIDATE_INT);
    $variantIndex = filter_var($item['variantIndex'] ?? null, FILTER_VALIDATE_INT);
    $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
    $size = is_string($item['size'] ?? null) ? $item['size'] : '';
    $product = $productId !== false ? ($catalog[$productId] ?? null) : null;
    $allowedSizes = $product
        ? ($productId === 15 ? ['52', '54', '56', '58'] : $sizesByCategory[$product['category']])
        : [];
    if (
        !$product
        || $variantIndex === false
        || $variantIndex < 0
        || $variantIndex > 2
        || $quantity === false
        || $quantity < 1
        || $quantity > 10
        || !in_array($size, $allowedSizes, true)
    ) {
        shop_json_response(['error' => 'Ein Artikel, eine Variante oder eine Größe ist ungültig.'], 400);
    }

    $unitAmount = (int) round($product['price'] * 100);
    $lineTotal = $unitAmount * $quantity;
    $totalCents += $lineTotal;
    if ($totalCents > 100_000_00) {
        shop_json_response(['error' => 'Der Beispielwarenkorb überschreitet das Testlimit.'], 400);
    }
    $displayName = sprintf('%s · Beispielansicht %d', $product['name'], $variantIndex + 1);
    $lines[] = [
        'product_id' => $productId,
        'name' => $displayName,
        'size' => $size,
        'quantity' => $quantity,
        'unit_amount' => $unitAmount,
    ];
    $lineItems[] = [
        'price_data' => [
            'currency' => 'eur',
            'product_data' => [
                'name' => $displayName,
                'description' => 'Größe ' . $size . ' · ausschließlich Stripe-Testmodus',
            ],
            'unit_amount' => $unitAmount,
        ],
        'quantity' => $quantity,
    ];
}

try {
    $db = shop_database();
    $db->beginTransaction();
    $insertOrder = $db->prepare(
        'INSERT INTO orders (user_id, currency, total_cents, items) VALUES (:user_id, :currency, :total_cents, :items)',
    );
    $insertOrder->execute([
        'user_id' => (int) $_SESSION['user_id'],
        'currency' => 'eur',
        'total_cents' => $totalCents,
        'items' => json_encode($lines, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
    ]);
    $orderId = (string) $db->lastInsertId();

    $stripe = new StripeClient($stripeSecret);
    $session = $stripe->checkout->sessions->create([
        'mode' => 'payment',
        'allowed_payment_method_types' => ['card'],
        'line_items' => $lineItems,
        'customer_email' => (string) $_SESSION['user_email'],
        'client_reference_id' => (string) $_SESSION['user_id'],
        'metadata' => ['order_id' => $orderId],
        'success_url' => $baseUrl . '/order-confirmation.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => $baseUrl . '/checkout.php?cancelled=1',
    ]);

    $updateOrder = $db->prepare(
        'UPDATE orders SET stripe_session_id = :session_id WHERE id = :id',
    );
    $updateOrder->execute(['session_id' => $session->id, 'id' => $orderId]);
    $db->commit();
    shop_json_response(['url' => $session->url], 200);
} catch (PDOException $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Checkout database failure: ' . $error->getMessage());
    shop_json_response(['error' => 'Die Bestellverwaltung ist gerade nicht erreichbar.'], 503);
} catch (RuntimeException $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    shop_json_response(['error' => $error->getMessage()], 503);
} catch (ApiErrorException $error) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Stripe test checkout failure: ' . $error->getMessage());
    shop_json_response(['error' => 'Stripe konnte die Testzahlung nicht starten. Bitte prüfe die Testkonfiguration.'], 502);
}
