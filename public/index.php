<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Smarty\Smarty;

/*
 * 1. PHP is the "kitchen": it prepares the data.
 *    In a real shop this comes from a database.
 */
$products = [
    ['id' => 1, 'name' => 'Everyday Tote Bag', 'category' => 'Accessoires', 'price' => 24.90, 'oldPrice' => 29.90, 'image' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=900&q=85', 'alt' => 'Beige Stofftasche mit langen Henkeln', 'rating' => '4,9', 'reviews' => 128, 'tag' => 'Bestseller', 'delivery' => 'Sofort lieferbar'],
    ['id' => 2, 'name' => 'Studio Hoodie', 'category' => 'Bekleidung', 'price' => 59.90, 'oldPrice' => 74.90, 'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=900&q=85', 'alt' => 'Weicher Hoodie in neutralem Beige', 'rating' => '4,8', 'reviews' => 86, 'tag' => '−20 %', 'delivery' => 'Sofort lieferbar'],
    ['id' => 3, 'name' => 'Keramik Becher Set', 'category' => 'Wohnen', 'price' => 32.00, 'oldPrice' => 0, 'image' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=900&q=85', 'alt' => 'Handgemachte Keramikbecher auf einem Tisch', 'rating' => '4,7', 'reviews' => 54, 'tag' => 'Handgemacht', 'delivery' => 'Sofort lieferbar'],
    ['id' => 4, 'name' => 'Minimalist Sneaker', 'category' => 'Bekleidung', 'price' => 89.00, 'oldPrice' => 0, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=85', 'alt' => 'Moderner Sneaker in kräftigem Rot', 'rating' => '4,9', 'reviews' => 203, 'tag' => 'Neu', 'delivery' => 'Nur noch wenige verfügbar'],
    ['id' => 5, 'name' => 'Daily Trinkflasche', 'category' => 'Accessoires', 'price' => 27.50, 'oldPrice' => 34.90, 'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85', 'alt' => 'Wiederverwendbare Trinkflasche aus Edelstahl', 'rating' => '4,6', 'reviews' => 71, 'tag' => '−21 %', 'delivery' => 'Sofort lieferbar'],
    ['id' => 6, 'name' => 'Soft Knit Throw', 'category' => 'Wohnen', 'price' => 49.90, 'oldPrice' => 0, 'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85', 'alt' => 'Gemütliche gestrickte Decke im hellen Wohnraum', 'rating' => '4,8', 'reviews' => 39, 'tag' => 'Lieblingsstück', 'delivery' => 'Sofort lieferbar'],
];

/*
 * 2. Set up Smarty.
 *    Template folders are searched in order: "child" first, then "base".
 *    This is the same idea as a JTL child template that falls back to NOVA.
 */
$smarty = new Smarty();
$smarty->setTemplateDir([
    __DIR__ . '/../templates/child',
    __DIR__ . '/../templates/base',
]);
$smarty->setCompileDir(__DIR__ . '/../templates_c');
$smarty->setCacheDir(__DIR__ . '/../cache');

/*
 * 3. assign() is the hand-over: PHP gives data to the template.
 */
$smarty->assign('shopName', 'ShopLaser');
$smarty->assign('pageTitle', 'ShopLaser — Lieblingsstücke für jeden Tag');
$smarty->assign('currentYear', date('Y'));
$smarty->assign('products', $products);
$smarty->assign('categories', ['Alle Produkte', 'Bekleidung', 'Wohnen', 'Accessoires']);

/*
 * 4. display() renders the template and sends the HTML to the browser.
 */
$smarty->display('index.tpl');
