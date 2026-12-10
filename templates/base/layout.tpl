<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{block name='title'}{$pageTitle|escape}{/block}</title>

    <meta name="theme-color" content="#faf8f1">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    {block name='header'}
    <div class="utility-bar">
        <div class="utility-bar-inner">
            <a class="header-link account-link" href="/account.php" aria-label="Konto öffnen">
                <svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 20c.6-3.4 3.1-5.3 7-5.3s6.4 1.9 7 5.3"></path></svg>
                <span>{if $currentUserName}{$currentUserName|escape}{else}Anmelden{/if}</span>
            </a>
            <span class="utility-language" aria-label="Sprache: Deutsch">
                <svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"></path></svg>
                <span>DE</span>
            </span>
        </div>
    </div>
    <div class="announcement-bar">
        <p>Entdecke Styles für deinen Alltag</p>
    </div>
    <header class="site-header">
        <a class="logo" href="#top" aria-label="ShopLaser Startseite"><span class="logo-mark">s.</span><span>{$shopName|escape}<small>Mode · Schuhe · Accessoires</small></span></a>
        <form class="search-form" role="search" id="search-form">
            <label class="sr-only" for="shop-search">Artikel suchen</label>
            <input type="search" id="shop-search" placeholder="Sneaker, Tasche, Jacke …" autocomplete="off">
            <button type="submit" aria-label="Suchen"><svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m16 16 4 4"></path></svg></button>
        </form>
        <div class="header-actions">
            <button class="cart-trigger" type="button" data-open-cart aria-label="Warenkorb öffnen">
                <svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.4L21 8H6"></path><circle cx="10" cy="20" r="1"></circle><circle cx="18" cy="20" r="1"></circle></svg>
                <span>Warenkorb</span><b id="cart-count" aria-live="polite">0</b>
            </button>
        </div>
    </header>
    <nav class="category-nav" aria-label="Kategorien">
        <div class="category-nav-inner">
            {foreach $categories as $category}
                <a class="nav-category{if $category@first} active{/if}" href="#produkte" data-category="{$category.value|escape}">{$category.label|escape}</a>
            {/foreach}
            <a class="nav-audience" href="#produkte" data-audience="men">Herren</a>
            <a class="nav-audience" href="#produkte" data-audience="women">Damen</a>
            <a class="nav-audience" href="#produkte" data-audience="kids">Kinder</a>
            <a class="nav-highlight" href="#service">Hot Picks <svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"></path></svg></a>
        </div>
    </nav>
    {/block}

    <main>
        {block name='content'}{/block}
    </main>

    {block name='footer'}{/block}

    <dialog class="product-dialog" id="product-dialog" aria-labelledby="product-dialog-title">
        <div class="product-dialog-panel">
            <div class="product-dialog-image">
                <img id="product-dialog-image" alt="">
            </div>
            <div class="product-dialog-content">
                <button class="icon-button product-dialog-close" type="button" data-close-product aria-label="Produktdetails schließen" autofocus>
                    <svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
                </button>
                <p class="product-dialog-category" id="product-dialog-category"></p>
                <h2 id="product-dialog-title"></h2>
                <p class="product-dialog-price"><strong id="product-dialog-price"></strong><span>Beispielpreis</span></p>
                <dl class="product-detail-list">
                    <div><dt>Farbe</dt><dd id="product-dialog-color"></dd></div>
                    <div><dt>Design</dt><dd id="product-dialog-design"></dd></div>
                </dl>
                <fieldset class="dialog-size-picker">
                    <legend>Größe auswählen <span>(Beispiele)</span></legend>
                    <div class="size-options dialog-size-options" data-dialog-sizes role="group" aria-label="Beispielgröße auswählen"></div>
                    <p class="size-selection-status" data-dialog-size-status aria-live="polite">Wähle eine Beispielgröße.</p>
                </fieldset>
                <p class="product-dialog-note">Alternative Bilder, Farben und Größen sind unverbindliche Beispiele, keine bestätigten Varianten oder Lagerbestände.</p>
                <button class="button button-dark product-dialog-add" type="button" data-add>
                    <span>In den Warenkorb</span>
                    <svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8Z"></path><path d="M9 8a3 3 0 0 1 6 0M12 12v5M9.5 14.5h5"></path></svg>
                </button>
            </div>
        </div>
    </dialog>

    <aside class="cart-overlay" id="cart-overlay" aria-hidden="true"></aside>
    <section class="cart-drawer" id="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cart-title" aria-hidden="true">
        <div class="drawer-header"><div><span class="eyebrow">SHOPLASER</span><h2 id="cart-title">Warenkorb <span id="drawer-count">(0)</span></h2></div><button class="icon-button" type="button" data-close-cart aria-label="Warenkorb schließen"><svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg></button></div>
        <div class="cart-items" id="cart-items"><div class="empty-cart"><span class="empty-cart-icon"><svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l1 12H5L6 8Z"></path><path d="M9 8a3 3 0 0 1 6 0"></path></svg></span><h3>Hier ist noch nichts drin.</h3><p>Stöbere durch die Auswahl und leg etwas in den Warenkorb.</p><button class="button button-dark" type="button" data-close-cart>Weiter stöbern</button></div></div>
        <div class="cart-summary" id="cart-summary" hidden><p><span>Zwischensumme</span><strong id="cart-subtotal">0,00 €</strong></p><small>Beispielpreise · Stripe-Testmodus.</small><a class="button button-dark checkout-button" href="/checkout.php">Zum Checkout <span aria-hidden="true">→</span></a><p class="cart-action-status" id="cart-action-status" role="status" aria-live="polite"></p></div>
    </section>
    {block name='scripts'}<script src="app.js"></script>{/block}

</body>
</html>
