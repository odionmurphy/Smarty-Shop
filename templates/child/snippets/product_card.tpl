<article class="product-card" data-product-id="{$product.id}" data-name="{$product.name|escape:'html':'UTF-8'}" data-category="{$product.category|escape}" data-audiences="{$product.audiencesJson|escape:'html':'UTF-8'}" data-category-label="{$product.categoryLabel|escape:'html':'UTF-8'}" data-price="{$product.price}" data-image="{$product.image|escape:'html':'UTF-8'}" data-alt="{$product.alt|escape:'html':'UTF-8'}" data-color="{$product.color|escape:'html':'UTF-8'}" data-design="{$product.design|escape:'html':'UTF-8'}" data-variants="{$product.variantsJson|escape:'html':'UTF-8'}" data-size-options="{$product.sizeOptionsJson|escape:'html':'UTF-8'}">
    <div class="product-image-wrap">
        <a class="product-image-link" href="#product-dialog" data-product-details aria-label="Details zu {$product.name|escape:'html':'UTF-8'} öffnen">
            <img data-product-image src="{$product.image|escape}" alt="{$product.alt|escape}" loading="lazy">
        </a>
        <button class="product-favorite" type="button" data-favorite-toggle aria-label="Zur Merkliste hinzufügen: {$product.name|escape:'html':'UTF-8'}" aria-pressed="false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"></path></svg>
        </button>
        </div>
        <div class="product-variant-panel">
            <div class="variant-panel-heading">
                <span>Beispielbilder</span>
                <small>Farben nicht bestätigt</small>
            </div>
            <div class="variant-gallery-controls">
                <div class="variant-thumbnails" data-variant-list role="group" aria-label="Beispielbilder auswählen"></div>
                <button class="product-gallery-arrow" type="button" data-variant-next aria-label="Nächste Beispielansicht von {$product.name|escape:'html':'UTF-8'} anzeigen">
                    <svg class="ui-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>
    <div class="product-info">
        <div class="product-meta"><span>{$product.categoryLabel|escape}</span><span class="price-note">Beispielpreis</span></div>
        <a class="product-info-link" href="#product-dialog" data-product-details>
            <h3 data-product-name>{$product.name|escape}</h3>
            <p class="product-subtitle" data-product-subtitle>{$product.design|escape}</p>
            <div class="product-buy-row">
                <div class="price-wrap"><span class="price" data-product-price>{$product.price|string_format:'%.2f'|replace:'.':','} €</span>{if $product.oldPrice > 0}<del>{$product.oldPrice|string_format:'%.2f'|replace:'.':','} €</del>{/if}</div>
                <span class="delivery-dot" title="{$product.priceNote|escape}"></span>
            </div>
        </a>
    </div>
</article>
