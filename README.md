# ShopLaser

German-language example shop built with PHP and Smarty. Product prices, product variants, sizes, and stock are illustrative. Accounts and pending/paid order records use MySQL; payment is deliberately limited to Stripe test mode. No order is shipped or fulfilled.

## Run the storefront

```bash
composer install
php -S localhost:8000 -t public
```

Open http://localhost:8000. Browsing and the local cart work without database setup; account and checkout routes require the setup below.

## Deploy on Vercel

The app runs on Vercel's beta Container Runtime using the root `Dockerfile`. Import this repository in Vercel and keep the Container framework preset from `vercel.json`.

Browsing works without database configuration. To enable account registration, persistent login sessions, orders, and Stripe test checkout, configure the environment variables below in Vercel. Set `SESSION_HANDLER=database` there so sessions are shared across container instances; the local `.env.example` uses file sessions for development.

Smarty's compiled templates and cache are written to `/tmp`, which is ephemeral on Vercel. Persistent account and order data must remain in the configured MySQL database.

## Account and test checkout setup

Requirements: PHP 8.1+, Composer, MySQL or MariaDB, and PHP's `pdo_mysql` extension. Create an empty database, then apply `database/schema.sql` to it. Copy `.env.example` to `.env` and set these values:

- `DB_DSN`, `DB_USER`, and `DB_PASSWORD` for that database
- `APP_BASE_URL` to the canonical HTTPS origin (HTTP `localhost` is allowed for development)
- `SESSION_HANDLER=database` to store sessions in MySQL (`files` is suitable for local development)
- `STRIPE_SECRET_KEY` to a Stripe **test** secret key (`sk_test_...`)
- `STRIPE_WEBHOOK_SECRET` to the signing secret for a Stripe test webhook forwarding to `/stripe-webhook.php`

The app loads `.env` for local development; `.env` is ignored by Git. Never commit secrets or place real credentials in the repository. For local Stripe testing, Stripe CLI can forward test events to `http://localhost:8000/stripe-webhook.php`; use the signing secret it prints as `STRIPE_WEBHOOK_SECRET`.

The checkout session endpoint rejects non-test Stripe secret keys. The webhook also rejects live-mode events. Use Stripe's documented test card details only. Example catalog prices are sent to Stripe as test amounts; shipping, tax, inventory, fulfillment, and live payments are not implemented.

## Password storage

Registration requires at least 12 characters and one uppercase letter. Passwords are stored with PHP's `password_hash()` in the MySQL `users.password_hash` column; the original password is never stored. To inspect the stored hash for troubleshooting, use a database client such as phpMyAdmin and view the `users` table's `password_hash` column. A hash cannot be turned back into the original password, and the account page deliberately does not display it.

## Project structure

- `app/`: shared session/database helpers and canonical example catalog
- `database/schema.sql`: users, rate-limit records, orders, and webhook idempotency schema
- `public/`: storefront, account routes, checkout session endpoint, Stripe webhook, and styles/scripts
- `templates/base/` and `templates/child/`: Smarty layout and page templates
- `templates_c/`: generated compiled templates (not committed)
