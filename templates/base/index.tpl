{extends file='layout.tpl'}

{block name='content'}
    <div id="top"></div>
    <section class="hero page-shell">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> SCHÖN, DASS DU DA BIST</span>
            <h1>Lieblingsstücke,<br><em>die bleiben.</em></h1>
            <p>Entdecke sorgfältig ausgewählte Dinge für deinen Alltag. Ehrlich, zeitlos und mit ganz viel Liebe gemacht.</p>
            <a class="button button-dark" href="#produkte">Jetzt entdecken <span>↓</span></a>
            <div class="hero-trust"><div class="avatar-stack"><span>J</span><span>M</span><span>L</span></div><span><strong>4,9 / 5</strong> von über 800 glücklichen Kund:innen</span></div>
        </div>
        <div class="hero-art" aria-label="Ausgewählte MiniShop Lieblingsstücke">
            <img class="hero-image" src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1200&q=90" alt="Zeitlose Lieblingsstücke und Mode in natürlichen Farben">
            <div class="hero-sticker"><span>MADE FOR</span><strong>everyday<br>moments</strong><span class="sticker-sparkle">✳</span></div>
            <div class="hero-caption"><span>01 / 04</span><span>THE EVERYDAY EDIT</span><span>→</span></div>
        </div>
        <div class="hero-side-note">A LITTLE MORE YOU <span>✳</span></div>
    </section>

    <section class="benefits page-shell" aria-label="Deine Vorteile">
        <div><span class="benefit-icon">✦</span><span><strong>Sorgfältig ausgewählt</strong><small>Qualität, die du spürst</small></span></div>
        <div><span class="benefit-icon">↗</span><span><strong>Schnell bei dir</strong><small>Versand in 1–2 Werktagen</small></span></div>
        <div><span class="benefit-icon">♡</span><span><strong>Mit Liebe verpackt</strong><small>Freude schon beim Auspacken</small></span></div>
        <div><span class="benefit-icon">✓</span><span><strong>Einfach sicher</strong><small>30 Tage entspannt testen</small></span></div>
    </section>

    <section class="products page-shell" id="produkte">
        <div class="section-heading"><div><span class="eyebrow">FÜR DEINEN ALLTAG</span><h2>Unsere <em>Lieblinge</em></h2><p>Besondere Fundstücke, die jeden Tag ein bisschen schöner machen.</p></div><a class="text-link desktop-only" href="#produkte">Alle Produkte entdecken <span>→</span></a></div>
        <div class="products-toolbar">
            <div class="filter-tabs" role="group" aria-label="Produkte nach Kategorie filtern">
                {foreach $categories as $category}
                    <button type="button" class="filter-tab{if $category@first} active{/if}" data-category="{$category|escape}">{$category|escape}</button>
                {/foreach}
            </div>
            <label class="sort-control"><span>Sortieren:</span><select id="sort-products" aria-label="Produkte sortieren"><option value="featured">Empfohlen</option><option value="price-asc">Preis aufsteigend</option><option value="price-desc">Preis absteigend</option><option value="rating">Am besten bewertet</option></select></label>
        </div>
        <p class="result-count" id="result-count">{$products|count} Produkte <span>·</span> liebevoll für dich ausgesucht</p>
        <div class="product-grid" id="product-grid">
            {foreach $products as $product}
                {include file='snippets/product_card.tpl' product=$product}
            {foreachelse}
                <p>Keine Produkte gefunden.</p>
            {/foreach}
        </div>
        <p class="no-results" id="no-results" hidden>Keine Produkte gefunden. Versuch es mit einem anderen Suchbegriff.</p>
        <div class="more-products"><span>Das war erst der Anfang.</span><a href="#produkte">Mehr Lieblingsstücke kommen bald <span>↗</span></a></div>
    </section>

    <section class="newsletter page-shell" id="service"><div><span class="eyebrow">POST VON UNS, NUR DAS SCHÖNE</span><h2>Ein bisschen Freude<br>im <em>Postfach.</em></h2><p>Neue Lieblingsstücke, kleine Geschichten und 10 % auf deine erste Bestellung.</p></div><form class="newsletter-form" id="newsletter-form"><label class="sr-only" for="newsletter-email">Deine E-Mail-Adresse</label><input type="email" id="newsletter-email" placeholder="Deine E-Mail-Adresse" required><button type="submit" aria-label="Newsletter abonnieren">Dabei sein <span>→</span></button><small>Mit deiner Anmeldung akzeptierst du unsere Datenschutzhinweise.</small></form><span class="newsletter-flower" aria-hidden="true">✳</span></section>
{/block}

{block name='footer'}
<footer class="site-footer">
    <div class="footer-main page-shell">
        <div class="footer-brand"><a class="logo" href="#top"><span class="logo-mark">m.</span><span>{$shopName|escape}<small>kleine Dinge, große Freude</small></span></a><p>Wir glauben an weniger, aber besser. An Dinge, die bleiben und Tage, die sich besonders anfühlen.</p><div class="social-links"><a href="#service" aria-label="Instagram">ig</a><a href="#service" aria-label="Pinterest">p</a><a href="#service" aria-label="TikTok">tk</a></div></div>
        <div class="footer-column"><strong>Entdecken</strong><a href="#produkte">Alle Produkte</a><a href="#produkte">Neuheiten</a><a href="#produkte">Bestseller</a><a href="#produkte">Geschenkgutscheine</a></div>
        <div class="footer-column"><strong>Wir helfen gern</strong><a href="#service">Kontakt</a><a href="#service">Versand & Rückgabe</a><a href="#service">Häufige Fragen</a><a href="#service">Größenberater</a></div>
        <div class="footer-column"><strong>MiniShop</strong><a href="#service">Unsere Geschichte</a><a href="#service">Nachhaltigkeit</a><a href="#service">Impressum</a><a href="#service">Datenschutz</a></div>
    </div>
    <div class="footer-bottom page-shell"><span>© {$currentYear} MiniShop. Mit Freude gemacht.</span><span>Versand mit <strong>♡</strong> innerhalb Deutschlands</span><div class="payment-methods"><span>VISA</span><span>PayPal</span><span>KLARNA.</span></div></div>
</footer>
{/block}
