{extends file='layout.tpl'}

{block name='title'}{$pageTitle|escape}{/block}

{block name='header'}
    <header class="account-header page-shell">
        <a class="logo" href="/" aria-label="ShopLaser Startseite"><span class="logo-mark">s.</span><span>{$shopName|escape}<small>Mode · Schuhe · Accessoires</small></span></a>
        <a class="text-link" href="/">Weiter einkaufen <span aria-hidden="true">→</span></a>
    </header>
{/block}

{block name='content'}
    <section class="confirmation-page page-shell" data-order-status="{$orderStatus|escape}">
        {if $orderStatus === 'paid'}
            <h1>Testzahlung bestätigt</h1>
            <p class="confirmation-lead">Deine Zahlung wurde im Stripe-Testmodus bestätigt. Es wird nichts versendet.</p>
            <dl class="confirmation-meta">
                <div><dt>Bestellnummer</dt><dd>{$orderNumber|escape}</dd></div>
                <div><dt>Testbetrag</dt><dd>{$orderTotal|escape}</dd></div>
            </dl>
            <ul class="confirmation-lines">
                {foreach $orderLines as $line}
                    <li><span>{$line.name|escape}<small>Größe {$line.size|escape} · Menge {$line.quantity|escape}</small></span><strong>{$line.line_total|escape}</strong></li>
                {/foreach}
            </ul>
            <a class="button button-dark confirmation-action" href="/">Zurück zum Sortiment <span aria-hidden="true">→</span></a>
        {elseif $orderStatus === 'pending'}
            <h1>Zahlung wird bestätigt</h1>
            <p class="confirmation-lead">Stripe hat dich zurückgeleitet. Die Bestätigung deiner Testzahlung ist noch nicht eingetroffen.</p>
            <p>Aktualisiere diese Seite in wenigen Sekunden. Deine Bestellung bleibt bis zur bestätigten Zahlung offen.</p>
            <p class="confirmation-refresh">Aktualisiere die Seite mit der Browser-Schaltfläche.</p>
        {elseif $orderStatus === 'failed'}
            <h1>Zahlung nicht abgeschlossen</h1>
            <p class="confirmation-lead">Für diese Bestellung wurde keine abgeschlossene Testzahlung bestätigt.</p>
            <a class="button button-dark confirmation-action" href="/checkout.php">Zurück zum Checkout <span aria-hidden="true">→</span></a>
        {elseif $orderStatus === 'configuration-error'}
            <h1>Bestellstatus nicht verfügbar</h1>
            <p class="confirmation-lead">{$configurationMessage|escape}</p>
        {elseif $orderStatus === 'service-error'}
            <h1>Bestellstatus nicht verfügbar</h1>
            <p class="confirmation-lead">Der Bestellstatus kann gerade nicht geladen werden. Bitte versuche es später erneut.</p>
        {else}
            <h1>Keine Bestellung gefunden</h1>
            <p class="confirmation-lead">Dieser Bestellstatus ist nicht verfügbar. Melde dich mit dem Konto an, das den Checkout gestartet hat.</p>
            <a class="button button-dark confirmation-action" href="/">Zum Sortiment <span aria-hidden="true">→</span></a>
        {/if}
    </section>
{/block}

{block name='footer'}
    <footer class="account-footer page-shell"><span>© {$currentYear} {$shopName|escape}</span><a href="/">Zum Sortiment</a></footer>
{/block}

{block name='scripts'}
    {if $orderStatus === 'paid'}<script src="/order-confirmation.js" defer></script>{/if}
{/block}
