<?php
declare(strict_types=1);

use Smarty\Smarty;

$dotenvFile = dirname(__DIR__) . '/.env';
if (is_file($dotenvFile)) {
    (new \Symfony\Component\Dotenv\Dotenv())->load($dotenvFile);
}

final class ShopDatabaseSessionHandler implements
    \SessionHandlerInterface,
    \SessionUpdateTimestampHandlerInterface
{
    private ?PDO $pdo = null;

    public function open(string $path, string $name): bool
    {
        $this->pdo = shop_database();
        return true;
    }

    public function close(): bool
    {
        $this->pdo = null;
        return true;
    }

    public function read(string $id): string|false
    {
        if ($this->pdo === null) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'SELECT payload FROM sessions WHERE session_id = :session_id AND expires_at > :now',
        );
        $statement->execute(['session_id' => $id, 'now' => time()]);
        $payload = $statement->fetchColumn();

        return $payload === false ? '' : (string) $payload;
    }

    public function write(string $id, string $data): bool
    {
        if ($this->pdo === null) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO sessions (session_id, payload, expires_at)
             VALUES (:session_id, :payload, :expires_at)
             ON DUPLICATE KEY UPDATE payload = VALUES(payload), expires_at = VALUES(expires_at)',
        );

        return $statement->execute([
            'session_id' => $id,
            'payload' => $data,
            'expires_at' => time() + (int) ini_get('session.gc_maxlifetime'),
        ]);
    }

    public function destroy(string $id): bool
    {
        if ($this->pdo === null) {
            return false;
        }

        $statement = $this->pdo->prepare('DELETE FROM sessions WHERE session_id = :session_id');
        return $statement->execute(['session_id' => $id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        if ($this->pdo === null) {
            return false;
        }

        $statement = $this->pdo->prepare('DELETE FROM sessions WHERE expires_at <= :now');
        $statement->execute(['now' => time()]);

        return $statement->rowCount();
    }

    public function validateId(string $id): bool
    {
        if ($this->pdo === null) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'SELECT 1 FROM sessions WHERE session_id = :session_id AND expires_at > :now',
        );
        $statement->execute(['session_id' => $id, 'now' => time()]);

        return $statement->fetchColumn() !== false;
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        if ($this->pdo === null) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'UPDATE sessions SET expires_at = :expires_at WHERE session_id = :session_id',
        );
        $statement->execute([
            'session_id' => $id,
            'expires_at' => time() + (int) ini_get('session.gc_maxlifetime'),
        ]);

        return $statement->rowCount() > 0 || $this->write($id, $data);
    }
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
        'secure' => (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    $sessionHandler = shop_env('SESSION_HANDLER');
    if ($sessionHandler === 'database') {
        session_set_save_handler(new ShopDatabaseSessionHandler(), true);
    } elseif ($sessionHandler !== '' && $sessionHandler !== 'files') {
        throw new RuntimeException('SESSION_HANDLER must be either "files" or "database".');
    }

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

    $sslCa = shop_env('DB_SSL_CA');
    $tls = $sslCa !== '' ? [PDO::MYSQL_ATTR_SSL_CA => $sslCa] : [];

    return new PDO($dsn, $username, $password, $tls + [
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
    $runtimeDirectory = sys_get_temp_dir() . '/shoplaser';
    $compileDirectory = $runtimeDirectory . '/templates_c';
    $cacheDirectory = $runtimeDirectory . '/cache';
    foreach ([$compileDirectory, $cacheDirectory] as $directory) {
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Unable to create Smarty runtime directory: ' . $directory);
        }
        if (!is_writable($directory)) {
            throw new RuntimeException('Smarty runtime directory is not writable: ' . $directory);
        }
    }
    $smarty->setTemplateDir([
        __DIR__ . '/../templates/child',
        __DIR__ . '/../templates/base',
    ]);
    $smarty->setCompileDir($compileDirectory);
    $smarty->setCacheDir($cacheDirectory);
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
