<article class="product-card">
    <img src="{$product.image|escape}" alt="{$product.alt|escape}">
    <h3>{$product.name|escape}</h3>
    <p class="price">{$product.price|string_format:'%.2f'|replace:'.':','} €</p>
    <button type="button" data-id="{$product.id}">In den Warenkorb</button>
</article>
