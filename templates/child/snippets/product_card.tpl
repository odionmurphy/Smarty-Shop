<article class="product-card" data-product-id="{$product.id}" data-name="{$product.name|escape:'html':'UTF-8'}" data-category="{$product.category|escape}" data-price="{$product.price}" data-rating="{$product.rating}" data-image="{$product.image|escape:'html':'UTF-8'}">
    <div class="product-image-wrap">
        <img src="{$product.image|escape}" alt="{$product.alt|escape}" loading="lazy">
        <span class="product-tag">{$product.tag|escape}</span>
        <button class="quick-add" type="button" data-add="{$product.id}" aria-label="{$product.name|escape} in den Warenkorb">+</button>
    </div>
    <div class="product-info">
        <div class="product-meta"><span>{$product.category|escape}</span><span class="rating">★ <strong>{$product.rating|escape}</strong> <small>({$product.reviews})</small></span></div>
        <h3><a href="#produkte">{$product.name|escape}</a></h3>
        <div class="product-buy-row"><div class="price-wrap"><span class="price">{$product.price|string_format:'%.2f'|replace:'.':','} €</span>{if $product.oldPrice > 0}<del>{$product.oldPrice|string_format:'%.2f'|replace:'.':','} €</del>{/if}</div><span class="delivery-dot" title="{$product.delivery|escape}"></span></div>
        <p class="delivery-text">{$product.delivery|escape}</p>
    </div>
</article>
