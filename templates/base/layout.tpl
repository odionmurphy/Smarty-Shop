<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{block name='title'}{$pageTitle|escape}{/block}</title>

    <meta name="theme-color" content="#f7f6f2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    {block name='header'}
    <div class="announcement-bar">
        <p>Kostenloser Versand ab 50 € <span aria-hidden="true">✦</span> Mit Liebe ausgewählt, für dich gemacht</p>
        <a href="#service">Unser Versprechen <span aria-hidden="true">↗</span></a>
    </div>
    <header class="site-header">
        <a class="logo" href="#top" aria-label="ShopLaser Startseite"><span class="logo-mark">m.</span><span>{$shopName|escape}<small>kleine Dinge, große Freude</small></span></a>
        <form class="search-form" role="search" id="search-form">
            <label class="sr-only" for="shop-search">Im Shop suchen</label>
            <input type="search" id="shop-search" placeholder="Wonach suchst du?" autocomplete="off">
            <button type="submit" aria-label="Suchen"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 4 4"></path></svg></button>
        </form>
        <div class="header-actions">
            <a class="header-link account-link" href="#service"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 20c.6-3.4 3.1-5.3 7-5.3s6.4 1.9 7 5.3"></path></svg><span>Mein Konto</span></a>
            <button class="cart-trigger" type="button" data-open-cart aria-label="Warenkorb öffnen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.4L21 8H6"></path><circle cx="10" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle></svg><span>Warenkorb</span><b id="cart-count" aria-live="polite">0</b></button>
        </div>
    </header>
    <nav class="category-nav" aria-label="Kategorien">
        <div class="category-nav-inner">
            <a class="nav-category active" href="#produkte" data-category="Alle Produkte">Alle Produkte</a>
            <a class="nav-category" href="#produkte" data-category="Bekleidung">Bekleidung</a>
            <a class="nav-category" href="#produkte" data-category="Wohnen">Wohnen</a>
            <a class="nav-category" href="#produkte" data-category="Accessoires">Accessoires</a>
            <a class="nav-highlight" href="#produkte">Neu entdeckt <span aria-hidden="true">↗</span></a>
            <a class="nav-category service-nav" href="#service">Über uns</a>
        </div>
    </nav>
    {/block}

    <main>
        {block name='content'}{/block}
    </main>

    {block name='footer'}{/block}

    <aside class="cart-overlay" id="cart-overlay" aria-hidden="true"></aside>
    <section class="cart-drawer" id="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cart-title" aria-hidden="true">
        <div class="drawer-header"><div><span class="eyebrow">DEIN MINI-SHOPPING</span><h2 id="cart-title">Warenkorb <span id="drawer-count">(0)</span></h2></div><button class="icon-button" type="button" data-close-cart aria-label="Warenkorb schließen">×</button></div>
        <div class="cart-items" id="cart-items"><div class="empty-cart"><span class="empty-cart-icon">♡</span><h3>Dein Warenkorb ist noch leer</h3><p>Finde ein neues Lieblingsstück und leg los.</p><button class="button button-dark" type="button" data-close-cart>Weiter stöbern</button></div></div>
        <div class="cart-summary" id="cart-summary" hidden><p><span>Zwischensumme</span><strong id="cart-subtotal">0,00 €</strong></p><small>Versandkosten werden im nächsten Schritt berechnet.</small><button type="button" class="button button-dark checkout-button">Zur Kasse <span>→</span></button></div>
    </section>
    <script src="app.js"></script>

</body>
</html>
