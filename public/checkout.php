<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/bootstrap.php';

shop_start_session();
header('Cache-Control: no-store');
if (empty($_SESSION['user_id'])) {
    header('Location: /account.php?mode=login&next=checkout.php', true, 303);
    exit;
}

$products = require __DIR__ . '/../app/catalog.php';
$sizesByCategory = [
    'Bekleidung' => ['XS', 'S', 'M', 'L', 'XL'],
    'Schuhe' => ['EU 36', 'EU 37', 'EU 38', 'EU 39', 'EU 40', 'EU 41', 'EU 42'],
    'Accessoires' => ['Einheitsgröße'],
];
$checkoutCatalog = array_map(
    static function (array $product) use ($sizesByCategory): array {
        return [
            'id' => $product['id'],
            'name' => $product['name'],
            'category' => $product['category'],
            'price' => $product['price'],
            'sizes' => $product['id'] === 15
                ? ['52', '54', '56', '58']
                : $sizesByCategory[$product['category']],
        ];
    },
    $products,
);

$smarty = shop_create_smarty();
$smarty->assign('pageTitle', 'Checkout — ShopLaser');
$smarty->assign('checkoutCatalogJson', json_encode(
    $checkoutCatalog,
    JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT,
));
$smarty->assign('checkoutNotice', isset($_GET['cancelled'])
    ? 'Die Zahlung wurde abgebrochen. Deine Auswahl ist noch im Warenkorb.'
    : '');
$smarty->display('checkout.tpl');
