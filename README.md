# MiniShop (Smarty version)

Practice project: the MiniShop rebuilt with PHP + Smarty templates.

## Run it

```bash
cd minishop-smarty
composer install
php -S localhost:8000 -t public
```

Open http://localhost:8000

## Structure

```
public/
  index.php      PHP "kitchen": prepares data, assign() hands it to Smarty
  style.css      same CSS as the plain version (+ .badge)
  app.js         cart counter only (cards are rendered by Smarty now)
templates/
  base/          the "parent" template (like JTL's NOVA)
    layout.tpl       page skeleton with {block} sections
    index.tpl        {extends layout.tpl}, fills the content block, {foreach} over products
    snippets/product_card.tpl   one product card
  child/         the "child" template (like your own JTL child template)
    snippets/product_card.tpl   overrides the base card (adds a badge)
templates_c/     compiled templates (generated, not committed)
```

## How the child override works

`index.php` registers two template folders:

```php
$smarty->setTemplateDir([
    __DIR__ . '/../templates/child',
    __DIR__ . '/../templates/base',
]);
```

Smarty searches them in order. If a file exists in `child`, it wins. Otherwise
Smarty falls back to `base`. Delete `templates/child/snippets/product_card.tpl`
and reload the page: the badge disappears and the base card is used.

## Things to try

- Change a product price below 25 and watch the badge appear.
- Add a `{debug}` tag inside `index.tpl` to see every variable Smarty has.
- Override `layout.tpl`'s `{block name='header'}` in a child `index.tpl`.
- Move the product array into a separate `products.php` file.
# Smarty-Shop
