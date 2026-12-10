{extends file='layout.tpl'}

{block name='content'}
    <div id="top"></div>
    <section class="hero page-shell">
        <div class="hero-copy">
            <h1>Hot Picks<br><em>für jeden Tag.</em></h1>
            <p>Mode, Schuhe und Accessoires: {$products|count} Artikel zum Entdecken. Alle Preise sind Beispiele.</p>
            <a class="button button-primary" href="#produkte">Jetzt entdecken <span>↓</span></a>
            <div class="hero-trust"><span><strong>{$products|count} Artikel</strong> · drei Kategorien · Beispielpreise</span></div>
        </div>
        <div class="hero-art" data-hot-picks="{$hotPickImagesJson|escape:'html'}">
            <div class="hero-photo">
                <img class="hero-image" data-hot-pick-image src="{$heroImage.image|escape}" alt="{$heroImage.alt|escape}">
                <button class="hero-rotation-toggle" type="button" data-hot-pick-toggle aria-label="Bildwechsel pausieren">
                    <svg class="ui-icon" data-pause-icon viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5h3v14H8zM15 5h3v14h-3z"></path></svg>
                    <svg class="ui-icon" data-play-icon viewBox="0 0 24 24" aria-hidden="true" hidden><path d="m8 5 11 7-11 7z"></path></svg>
                </button>
            </div>
            <div class="hero-promo">
                <span>ShopLaser · Hot Picks</span>
                <strong>Mode, Schuhe &amp; Accessoires</strong>
                <a class="button-primary" href="#produkte">Zum Sortiment <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="benefits page-shell" aria-label="ShopLaser auf einen Blick">
        <div><span><strong>{$products|count} Artikel</strong><small>Mode · Schuhe · Accessoires</small></span></div>
        <div><span><strong>Schnell finden</strong><small>Suche nach Name und Kategorie</small></span></div>
        <div><span><strong>Preise sortieren</strong><small>Von niedrig bis hoch</small></span></div>
        <div><span><strong>Preise im Blick</strong><small>Beispielpreise, kein Kauf</small></span></div>
    </section>

    <section class="products page-shell" id="produkte">
        <div class="section-heading"><div><h2>Hot Picks, <em>sortiert</em></h2><p>{$products|count} Artikel aus Mode, Schuhen und Accessoires. Alle Preise sind Beispiele.</p></div><a class="text-link desktop-only" href="#produkte">Alle Artikel <span>→</span></a></div>
        <div class="products-toolbar">
            <div class="filter-tabs" role="group" aria-label="Produkte nach Kategorie filtern">
                {foreach $categories as $category}
                    <button type="button" class="filter-tab{if $category@first} active{/if}" data-category="{$category.value|escape}">{$category.label|escape}</button>
                {/foreach}
            </div>
            <div class="audience-filter">
                <span>Für wen?</span>
                <div class="audience-tabs" role="group" aria-label="Produkte nach Zielgruppe filtern">
                    <button type="button" class="filter-tab audience-tab active" data-audience="all">Alle</button>
                    <button type="button" class="filter-tab audience-tab" data-audience="men">Herren</button>
                    <button type="button" class="filter-tab audience-tab" data-audience="women">Damen</button>
                    <button type="button" class="filter-tab audience-tab" data-audience="kids">Kinder</button>
                </div>
            </div>
            <label class="sort-control"><span>Sortieren:</span><select id="sort-products" aria-label="Artikel sortieren"><option value="featured">Empfohlene Reihenfolge</option><option value="price-asc">Preis: niedrig zuerst</option><option value="price-desc">Preis: hoch zuerst</option><option value="name">Name: A–Z</option></select></label>
        </div>
        <p class="result-count" id="result-count">{$products|count} Artikel <span>·</span> Beispielpreise</p>
        <div class="product-grid" id="product-grid">
            {foreach $products as $product}
                {include file='snippets/product_card.tpl' product=$product}
            {foreachelse}
                <p>Zurzeit sind keine Artikel verfügbar.</p>
            {/foreach}
        </div>
        <p class="no-results" id="no-results" hidden>Kein Treffer. Suche nach Sneaker, Tasche oder einer Kategorie.</p>
        <div class="more-products"><span>Schon alles gesehen?</span><a href="#service">Zu den Hot Picks <span>↗</span></a></div>
    </section>

    <section class="newsletter page-shell" id="service">
        <header class="newsletter-heading">
            <h2>Hot Picks<br><em>im Überblick.</em></h2>
            <p>Drei Bereiche, {$products|count} Artikel. Es gibt keine Rabatt- oder Cashback-Angebote.</p>
        </header>
        <div class="deal-grid">
            {foreach $newsletterPicks as $pick}
                <article class="deal-card">
                    <p class="deal-card-label">{$pick.label|escape}</p>
                    <img src="{$pick.image|escape}" alt="{$pick.alt|escape}" loading="lazy">
                    <div class="deal-card-content">
                        <h3>{$pick.name|escape}</h3>
                        <ul>
                            {foreach $pick.features as $feature}
                                <li>{$feature|escape}</li>
                            {/foreach}
                        </ul>
                        <a class="deal-card-action" href="#produkte" data-category="{$pick.category|escape}">{$pick.action|escape}<span aria-hidden="true">→</span></a>
                    </div>
                </article>
            {/foreach}
        </div>
        <div class="newsletter-signup">
            <p>Die Newsletter-Anmeldung ist noch nicht aktiv.</p>
            <form class="newsletter-form" id="newsletter-form">
                <label class="sr-only" for="newsletter-email">E-Mail-Adresse</label>
                <input type="email" id="newsletter-email" placeholder="E-Mail-Adresse" required>
                <button type="submit">Eingabe prüfen <span aria-hidden="true">→</span></button>
                <small role="status" aria-live="polite">Es wird nichts gespeichert oder verschickt.</small>
            </form>
        </div>
    </section>
{/block}

{block name='footer'}
<footer class="site-footer">
    <div class="footer-main page-shell">
        <div class="footer-brand"><a class="logo" href="#top"><span class="logo-mark">s.</span><span>{$shopName|escape}<small>Mode · Schuhe · Accessoires</small></span></a><p id="footer-about">ShopLaser zeigt {$products|count} Artikel. Alle Preise sind Beispiele; Kaufabschluss und Versand sind nicht verfügbar.</p></div>
        <div class="footer-column"><strong>Stöbern</strong><a class="footer-category-link" href="#produkte" data-category="Alle Produkte">Alle Artikel</a><a class="footer-category-link" href="#produkte" data-category="Bekleidung">Mode</a><a class="footer-category-link" href="#produkte" data-category="Schuhe">Schuhe</a><a class="footer-category-link" href="#produkte" data-category="Accessoires">Accessoires</a></div>
        <div class="footer-column"><strong>ShopLaser</strong><a href="#footer-about">Über ShopLaser</a><a href="#service">Newsletter</a><a href="#shop-info">Shop-Informationen</a></div>
    </div>
    <div class="footer-bottom page-shell"><span>© {$currentYear} {$shopName|escape}</span><span id="shop-info">Beispielpreise · kein Checkout oder Versand · Produktbilder: Unsplash.</span></div>
</footer>
{/block}
