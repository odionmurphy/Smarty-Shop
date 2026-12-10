{extends file='layout.tpl'}

{block name='title'}{$pageTitle|escape}{/block}

{block name='header'}
    <header class="account-header page-shell">
        <a class="logo" href="/" aria-label="ShopLaser Startseite"><span class="logo-mark">s.</span><span>{$shopName|escape}<small>Mode · Schuhe · Accessoires</small></span></a>
        <a class="text-link" href="/">Weiter einkaufen <span aria-hidden="true">→</span></a>
    </header>
{/block}

{block name='content'}
    <section class="checkout-page page-shell" data-catalog="{$checkoutCatalogJson|escape:'html'}">
        <div class="checkout-heading">
            <h1>Dein Warenkorb</h1>
            <p>Prüfe deine Auswahl. Bezahlen kannst du sicher über Stripe im Testmodus.</p>
        </div>
        {if $checkoutNotice}<p class="form-notice" role="status">{$checkoutNotice|escape}</p>{/if}
        <div class="checkout-layout">
            <div class="checkout-items" data-checkout-lines aria-live="polite">
                <p class="checkout-loading">Warenkorb wird geladen …</p>
            </div>
            <aside class="checkout-summary">
                <h2>Bestellübersicht</h2>
                <p><span>Zwischensumme</span><strong data-checkout-total>0,00 €</strong></p>
                <small>Beispielpreise · Versand und Steuern sind nicht berechnet.</small>
                <form id="checkout-form" data-checkout-url="/create-checkout-session.php">
                    <input type="hidden" name="csrf_token" value="{$csrfToken|escape}">
                    <button class="button button-dark checkout-submit" type="submit" disabled>Weiter zu Stripe <span aria-hidden="true">→</span></button>
                </form>
                <p class="checkout-status" data-checkout-status role="status" aria-live="polite"></p>
            </aside>
        </div>
        <p class="checkout-disclaimer">Nur Testzahlungen: Die Produktpreise, Varianten und Größen sind Beispiele. Es wird kein echter Betrag abgebucht und es erfolgt kein Versand. Für echten Verkauf müssen Produktdaten, Steuern, Versand und Stripe-Live-Zugang eingerichtet werden.</p>
    </section>
{/block}

{block name='footer'}
    <footer class="account-footer page-shell"><span>© {$currentYear} {$shopName|escape}</span><a href="/account.php">Konto</a></footer>
{/block}

{block name='scripts'}
    <script src="/checkout.js" defer></script>
{/block}
