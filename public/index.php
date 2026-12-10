<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/bootstrap.php';

shop_start_session();

/*
 * 1. PHP is the "kitchen": it prepares the data.
 *    In a real shop this comes from a database.
 */
$products = require __DIR__ . '/../app/catalog.php';

$categoryLabels = [
    'Bekleidung' => 'Mode',
    'Schuhe' => 'Schuhe',
    'Accessoires' => 'Accessoires',
];
$productDetails = [
    1 => ['color' => 'Cremeweiß', 'design' => 'Handtasche mit kurzen Henkeln und Schulterriemen'],
    2 => ['color' => 'Offwhite', 'design' => 'Steppjacke mit hohem Kragen und voluminösem Schnitt'],
    3 => ['color' => 'Beige', 'design' => 'Gestrickter Poncho mit Fransen am Saum'],
    4 => ['color' => 'Mehrfarbig', 'design' => 'Sneaker mit weißer Basis und bunten Schnürsenkeln'],
    5 => ['color' => 'Schwarz', 'design' => 'Rucksack mit Klappe und Fronttaschen'],
    6 => ['color' => 'Grau', 'design' => 'Mesh-Sneaker mit strukturierter Strickoptik'],
    7 => ['color' => 'Blau', 'design' => 'Jeansjacke mit Knopfleiste und Brusttaschen'],
    8 => ['color' => 'Weiß mit dunklem Print', 'design' => 'T-Shirt mit dunklem Frontmotiv'],
    9 => ['color' => 'Gelb', 'design' => 'Zweiteiler aus kurzem Kapuzenoberteil und Hose'],
    10 => ['color' => 'Braun', 'design' => 'Knöchelhohe Stiefelette mit runder Schuhspitze'],
    11 => ['color' => 'Schwarz', 'design' => 'Sonnenbrille mit markanter Fassung und dunklen Gläsern'],
    12 => ['color' => 'Schwarz', 'design' => 'Kompakte Umhängetasche mit schmalem Riemen'],
    13 => ['color' => 'Gold', 'design' => 'Gliederkette mit breiten, ineinandergreifenden Elementen'],
    14 => ['color' => 'Dunkelrot', 'design' => 'Handtasche mit kurzem Griff, Schulterriemen und Zierbeschlag'],
    15 => ['color' => 'Gold', 'design' => 'Mehrere Ringe mit glatter und geflochtener Optik'],
];
$sampleVariantPreviews = [
    1 => [
        ['color' => 'Karamell', 'image' => '/images/accessories/muneeb-malhotra-IRGo0Q0-IJc.jpg', 'alt' => 'Beispielansicht einer karamellfarbenen Handtasche'],
        ['color' => 'Dunkelrot', 'image' => '/images/accessories/pesce-huang-L-2C6lVRFiM.webp', 'alt' => 'Beispielansicht einer roten Handtasche'],
    ],
    2 => [
        ['color' => 'Rosé', 'image' => '/images/clothes/tobias-tullius-Fg15LdqpWrs-unsplash.jpg', 'alt' => 'Beispielansicht einer roséfarbenen Jacke'],
        ['color' => 'Dunkel', 'image' => '/images/clothes/mark-broadhead-0mhWMvUlr3k.jpg', 'alt' => 'Beispielansicht dunkler Oberbekleidung'],
    ],
    3 => [
        ['color' => 'Schwarz', 'image' => '/images/clothes/emmanuel-black-LPyatuZfG5A.jpg', 'alt' => 'Beispielansicht eines schwarzen Oberteils'],
        ['color' => 'Blau', 'image' => '/images/clothes/farshad-sheikhzadeh-ngXEpbGdTHI.jpg', 'alt' => 'Beispielansicht blauer Oberbekleidung'],
    ],
    4 => [
        ['color' => 'Pastell', 'image' => '/images/shoes/ryan-plomp-jvoZ-Aux9aw.jpg', 'alt' => 'Beispielansicht pastellfarbener Sneaker'],
        ['color' => 'Grün', 'image' => '/images/shoes/vlad-ciutacu-sgRh0WENun0.jpg', 'alt' => 'Beispielansicht grüner Sneaker'],
        ['color' => 'Braun', 'image' => '/images/shoes/maksim-larin-NOpsC3nWTzY-unsplash.jpg', 'alt' => 'Beispielansicht eines braunen Sneakers mit heller Sohle'],
        ['color' => 'Mehrfarbig', 'image' => '/images/shoes/omar-prestwich-jLEGurepDco.jpg', 'alt' => 'Beispielansicht eines mehrfarbigen Sneakers vor Stadthintergrund'],
    ],
    5 => [
        ['color' => 'Braun', 'image' => '/images/accessories/muneeb-malhotra-IRGo0Q0-IJc.jpg', 'alt' => 'Beispielansicht einer braunen Tasche'],
        ['color' => 'Schwarz', 'image' => '/images/accessories/maryam-nemati-LW2iqpHzr8Y.webp', 'alt' => 'Beispielansicht einer schwarzen Tasche'],
    ],
    6 => [
        ['color' => 'Weiß', 'image' => '/images/shoes/the-dk-photography-NUoPWImmjCU.jpg', 'alt' => 'Beispielansicht weißer Sneaker'],
        ['color' => 'Pastell', 'image' => '/images/shoes/ryan-plomp-jvoZ-Aux9aw.jpg', 'alt' => 'Beispielansicht pastellfarbener Sneaker'],
        ['color' => 'Rosa', 'image' => '/images/shoes/maksim-larin-ezdrvzA1hZw.jpg', 'alt' => 'Beispielansicht eines rosa Mesh-Sneakers'],
    ],
    7 => [
        ['color' => 'Rot', 'image' => '/images/clothes/max-titov-Mhktr6dFD3I.jpg', 'alt' => 'Beispielansicht roter Oberbekleidung'],
        ['color' => 'Rosé', 'image' => '/images/clothes/tobias-tullius-Fg15LdqpWrs-unsplash.jpg', 'alt' => 'Beispielansicht einer roséfarbenen Jacke'],
    ],
    8 => [
        ['color' => 'Schwarz', 'image' => '/images/clothes/emmanuel-black-LPyatuZfG5A.jpg', 'alt' => 'Beispielansicht eines schwarzen Oberteils'],
        ['color' => 'Dunkel', 'image' => '/images/clothes/mark-broadhead-0mhWMvUlr3k.jpg', 'alt' => 'Beispielansicht dunkler Oberbekleidung'],
    ],
    9 => [
        ['color' => 'Rot', 'image' => '/images/clothes/samanta-sokolova-Qvt58TMCtXQ.jpg', 'alt' => 'Beispielansicht eines roten Outfits'],
        ['color' => 'Mehrfarbig', 'image' => '/images/clothes/shalom-ejiofor-t_prchAm4ag.jpg', 'alt' => 'Beispielansicht mehrfarbiger Kleidung'],
    ],
    10 => [
        ['color' => 'Blau', 'image' => '/images/shoes/mohammad-metri-E-0ON3VGrBc.jpg', 'alt' => 'Beispielansicht blauer Damenschuhe'],
        ['color' => 'Weiß', 'image' => '/images/shoes/the-dk-photography-NUoPWImmjCU.jpg', 'alt' => 'Beispielansicht weißer Sneaker'],
    ],
    11 => [
        ['color' => 'Braun', 'image' => '/images/accessories/hamza-nouasria-0NZU8ef-Ejs.jpg', 'alt' => 'Beispielansicht einer braunen Sonnenbrille'],
        ['color' => 'Mehrfarbig', 'image' => '/images/accessories/glassesshop-x8pXaa89Qvo.jpg', 'alt' => 'Beispielansicht mehrerer Sonnenbrillen'],
        ['color' => 'Schwarz', 'image' => '/images/accessories/glassesshop-6v40_wcBzEA.jpg', 'alt' => 'Beispielansicht einer schwarzen Brille auf gelbem Hintergrund'],
    ],
    12 => [
        ['color' => 'Braun', 'image' => '/images/accessories/muneeb-malhotra-IRGo0Q0-IJc.jpg', 'alt' => 'Beispielansicht einer braunen Tasche'],
        ['color' => 'Cremeweiß', 'image' => '/images/accessories/arno-senoner-iUvQRvdIhsY.webp', 'alt' => 'Beispielansicht einer cremeweißen Handtasche'],
    ],
    13 => [
        ['color' => 'Roségold', 'image' => '/images/accessories/giustina-barison-wMEpCCumsEE.jpg', 'alt' => 'Beispielansicht einer roségoldenen Kette'],
        ['color' => 'Silber', 'image' => '/images/accessories/prahant-studio-n7oX4baLbFg.jpg', 'alt' => 'Beispielansicht silberfarbener Ketten'],
        ['color' => 'Gold', 'image' => '/images/accessories/juan-burgos-3_XeNGVbTQA.jpg', 'alt' => 'Beispielansicht einer goldfarbenen Halskette'],
    ],
    14 => [
        ['color' => 'Karamell', 'image' => '/images/accessories/muneeb-malhotra-IRGo0Q0-IJc.jpg', 'alt' => 'Beispielansicht einer karamellfarbenen Handtasche'],
        ['color' => 'Cremeweiß', 'image' => '/images/accessories/arno-senoner-iUvQRvdIhsY.webp', 'alt' => 'Beispielansicht einer cremeweißen Handtasche'],
    ],
    15 => [
        ['color' => 'Silber', 'image' => '/images/accessories/sama-hosseini-h_ssRPj8UZo.jpg', 'alt' => 'Beispielansicht silberfarbenen Schmucks'],
        ['color' => 'Roségold', 'image' => '/images/accessories/giustina-barison-wMEpCCumsEE.jpg', 'alt' => 'Beispielansicht roségoldenen Schmucks'],
    ],
];
$sampleSizesByCategory = [
    'Bekleidung' => ['XS', 'S', 'M', 'L', 'XL'],
    'Schuhe' => ['EU 36', 'EU 37', 'EU 38', 'EU 39', 'EU 40', 'EU 41', 'EU 42'],
    'Accessoires' => ['Einheitsgröße'],
];
$sampleSizesByProductId = [
    15 => ['52', '54', '56', '58'],
];
$hotPickImages = array_map(
    static function (int $index) use ($products): array {
        return [
            'image' => $products[$index]['image'],
            'alt' => $products[$index]['alt'],
        ];
    },
    [8, 3, 13, 6],
);
foreach ($products as &$product) {
    $product['categoryLabel'] = $categoryLabels[$product['category']];
    $product += $productDetails[$product['id']];
    $sizes = $sampleSizesByProductId[$product['id']]
        ?? $sampleSizesByCategory[$product['category']];
    $variants = [[
        'name' => $product['name'],
        'subtitle' => $product['design'],
        'color' => $product['color'],
        'design' => $product['design'],
        'image' => $product['image'],
        'alt' => $product['alt'],
        'price' => $product['price'],
        'sample' => false,
    ]];
    foreach ($sampleVariantPreviews[$product['id']] as $preview) {
        $variants[] = [
            'name' => $product['name'] . ' · ' . $preview['color'],
            'subtitle' => 'Beispielvariante · ' . $preview['color'],
            'color' => $preview['color'] . ' (Beispiel)',
            'design' => $preview['alt'],
            'image' => $preview['image'],
            'alt' => $preview['alt'],
            'price' => $product['price'],
            'sample' => true,
        ];
    }
    $product['sizeOptions'] = $sizes;
    $product['variantsJson'] = json_encode(
        $variants,
        JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT,
    );
    $product['sizeOptionsJson'] = json_encode(
        $sizes,
        JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT,
    );
    $product['audiencesJson'] = json_encode(
        $product['audiences'],
        JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT,
    );
}
unset($product);

/*
 * 2. Set up Smarty.
 *    Template folders are searched in order: "child" first, then "base".
 *    This is the same idea as a JTL child template that falls back to NOVA.
 */
$smarty = shop_create_smarty();

/*
 * 3. assign() is the hand-over: PHP gives data to the template.
 */
$smarty->assign('pageTitle', 'ShopLaser — Mode, Schuhe & Accessoires');
$smarty->assign('currentYear', date('Y'));
$smarty->assign('currentUserName', $_SESSION['user_name'] ?? null);
$smarty->assign('products', $products);
$smarty->assign('heroImage', $hotPickImages[0]);
$smarty->assign('hotPickImages', $hotPickImages);
$smarty->assign(
    'hotPickImagesJson',
    json_encode(
        $hotPickImages,
        JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT,
    ),
);
shop_assign_categories($smarty);
$smarty->assign('newsletterPicks', [
    [
        'category' => 'Bekleidung',
        'label' => 'Mode',
        'name' => $products[6]['name'],
        'image' => $products[6]['image'],
        'alt' => $products[6]['alt'],
        'features' => ['Steppjacke · Strickponcho · Jeansjacke', 'T-Shirt mit Print · Zweiteiler'],
        'action' => 'Mode ansehen',
    ],
    [
        'category' => 'Schuhe',
        'label' => 'Schuhe',
        'name' => $products[3]['name'],
        'image' => $products[3]['image'],
        'alt' => $products[3]['alt'],
        'features' => ['Bunte · graue Sneaker', 'Braune Stiefeletten'],
        'action' => 'Schuhe ansehen',
    ],
    [
        'category' => 'Accessoires',
        'label' => 'Accessoires',
        'name' => $products[0]['name'],
        'image' => $products[0]['image'],
        'alt' => $products[0]['alt'],
        'features' => ['Handtasche · Rucksack · Umhängetasche', 'Sonnenbrille · Kette · Ringe'],
        'action' => 'Accessoires ansehen',
    ],
]);

/*
 * 4. display() renders the template and sends the HTML to the browser.
 */
$smarty->display('index.tpl');
