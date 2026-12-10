<?php
declare(strict_types=1);

use Smarty\Smarty;

$dotenvFile = dirname(__DIR__) . '/.env';
if (is_file($dotenvFile)) {
    (new \Symfony\Component\Dotenv\Dotenv())->load($dotenvFile);
}

function shop_env(string $name): string
{
    $value = $_ENV[$name] ?? $_SERVER[$name] ?? getenv($name);

    return is_string($value) ? $value : '';
}

function shop_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function shop_database(): PDO
{
    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException('Die PHP-Erweiterung pdo_mysql ist nicht installiert.');
    }

    $dsn = shop_env('DB_DSN');
    $username = shop_env('DB_USER');
    $password = shop_env('DB_PASSWORD');
    if ($dsn === '' || $username === '') {
        throw new RuntimeException('Die MySQL-Verbindung ist noch nicht konfiguriert.');
    }

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function shop_csrf_token(): string
{
    shop_start_session();
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function shop_verify_csrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function shop_new_csrf_token(): string
{
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function shop_create_smarty(): Smarty
{
    $smarty = new Smarty();
    $smarty->setTemplateDir([
        __DIR__ . '/../templates/child',
        __DIR__ . '/../templates/base',
    ]);
    $smarty->setCompileDir(__DIR__ . '/../templates_c');
    $smarty->setCacheDir(__DIR__ . '/../cache');
    $smarty->assign('shopName', 'ShopLaser');
    $smarty->assign('currentYear', date('Y'));
    $smarty->assign('currentUserName', $_SESSION['user_name'] ?? null);
    $smarty->assign('csrfToken', shop_csrf_token());

    return $smarty;
}

function shop_assign_categories(Smarty $smarty): void
{
    $smarty->assign('categories', [
        ['value' => 'Alle Produkte', 'label' => 'Alle Produkte'],
        ['value' => 'Bekleidung', 'label' => 'Mode'],
        ['value' => 'Schuhe', 'label' => 'Schuhe'],
        ['value' => 'Accessoires', 'label' => 'Accessoires'],
    ]);
}

function shop_json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    exit;
}
