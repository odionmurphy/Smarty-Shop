<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/bootstrap.php';

shop_start_session();
header('Cache-Control: no-store');

$modeInput = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['intent'] ?? 'login')
    : ($_GET['mode'] ?? 'login');
$mode = is_string($modeInput) ? $modeInput : 'login';
$mode = in_array($mode, ['login', 'register', 'logout'], true) ? $mode : 'login';
$nextInput = $_POST['next'] ?? $_GET['next'] ?? '';
$nextPage = is_string($nextInput) && $nextInput === 'checkout.php'
    ? 'checkout.php'
    : 'index.php';
$nameInput = $_POST['name'] ?? '';
$emailInput = $_POST['email'] ?? '';
$nameValue = is_string($nameInput) ? trim($nameInput) : '';
$emailValue = is_string($emailInput) ? strtolower(trim($emailInput)) : '';
$formError = '';
$emailError = '';
$passwordError = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfInput = $_POST['csrf_token'] ?? null;
    if (!shop_verify_csrf(is_string($csrfInput) ? $csrfInput : null)) {
        http_response_code(403);
        $formError = 'Deine Sitzung ist abgelaufen. Lade die Seite neu und versuche es erneut.';
    } elseif ($mode === 'logout') {
        $_SESSION = [];
        session_regenerate_id(true);
        shop_new_csrf_token();
        $successMessage = 'Du bist abgemeldet.';
        $mode = 'login';
    } elseif (!empty($_SESSION['user_id'])) {
        header('Location: /' . $nextPage, true, 303);
        exit;
    } else {
        $passwordInput = $_POST['password'] ?? '';
        $password = is_string($passwordInput) ? $passwordInput : '';

        if (strlen($emailValue) > 254 || !filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
            $emailError = 'Gib eine gültige E-Mail-Adresse ein.';
        } elseif ($mode === 'register') {
            $passwordConfirmationInput = $_POST['password_confirmation'] ?? '';
            $passwordConfirmation = is_string($passwordConfirmationInput)
                ? $passwordConfirmationInput
                : '';
            $nameLength = preg_match_all('/./us', $nameValue);
            $passwordLength = preg_match_all('/./us', $password);
            if ($nameValue === '' || $nameLength === false || $nameLength > 120) {
                $formError = 'Gib deinen Namen mit höchstens 120 Zeichen ein.';
            } elseif ($passwordLength === false || $passwordLength < 12) {
                $formError = 'Das Passwort muss mindestens 12 Zeichen enthalten.';
            } elseif (strlen($password) > 72) {
                $formError = 'Das Passwort darf höchstens 72 Bytes enthalten.';
            } elseif (preg_match('/\p{Lu}/u', $password) !== 1) {
                $passwordError = 'Das Passwort muss mindestens einen Großbuchstaben enthalten.';
            } elseif ($password !== $passwordConfirmation) {
                $formError = 'Die Passwörter stimmen nicht überein.';
            } else {
                try {
                    $db = shop_database();
                    $statement = $db->prepare(
                        'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)',
                    );
                    $statement->execute([
                        'name' => $nameValue,
                        'email' => $emailValue,
                        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    ]);

                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $db->lastInsertId();
                    $_SESSION['user_name'] = $nameValue;
                    $_SESSION['user_email'] = $emailValue;
                    shop_new_csrf_token();
                    header('Location: /' . $nextPage, true, 303);
                    exit;
                } catch (PDOException $error) {
                    if ($error->getCode() === '23000') {
                        $emailError = 'Diese E-Mail-Adresse ist bereits registriert.';
                    } else {
                        error_log('Account registration failed: ' . $error->getMessage());
                        $formError = 'Die Registrierung ist gerade nicht verfügbar. Bitte versuche es später erneut.';
                    }
                } catch (RuntimeException $error) {
                    $formError = $error->getMessage();
                }
            }
        } else {
            try {
                $db = shop_database();
                $emailHash = hash('sha256', $emailValue);
                $db->exec('DELETE FROM login_attempts WHERE attempted_at < CURRENT_TIMESTAMP - INTERVAL 1 DAY');
                $attempts = $db->prepare(
                    'SELECT COUNT(*) FROM login_attempts WHERE email_hash = :email_hash AND attempted_at >= CURRENT_TIMESTAMP - INTERVAL 15 MINUTE',
                );
                $attempts->execute(['email_hash' => $emailHash]);
                if ((int) $attempts->fetchColumn() >= 5) {
                    $formError = 'Anmeldung vorübergehend gesperrt. Bitte versuche es in 15 Minuten erneut.';
                } else {
                    $statement = $db->prepare(
                        'SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1',
                    );
                    $statement->execute(['email' => $emailValue]);
                    $user = $statement->fetch();
                    if (!$user || !password_verify($password, $user['password_hash'])) {
                        $recordAttempt = $db->prepare(
                            'INSERT INTO login_attempts (email_hash) VALUES (:email_hash)',
                        );
                        $recordAttempt->execute(['email_hash' => $emailHash]);
                        $formError = 'E-Mail-Adresse oder Passwort ist nicht korrekt.';
                    } else {
                        $db->prepare('DELETE FROM login_attempts WHERE email_hash = :email_hash')
                            ->execute(['email_hash' => $emailHash]);
                        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                            $db->prepare('UPDATE users SET password_hash = :hash WHERE id = :id')
                                ->execute([
                                    'hash' => password_hash($password, PASSWORD_DEFAULT),
                                    'id' => $user['id'],
                                ]);
                        }
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = (int) $user['id'];
                        $_SESSION['user_name'] = $user['name'];
                        $_SESSION['user_email'] = $user['email'];
                        shop_new_csrf_token();
                        header('Location: /' . $nextPage, true, 303);
                        exit;
                    }
                }
            } catch (PDOException $error) {
                error_log('Account login failed: ' . $error->getMessage());
                $formError = 'Die Anmeldung ist gerade nicht verfügbar. Bitte versuche es später erneut.';
            } catch (RuntimeException $error) {
                $formError = $error->getMessage();
            }
        }
    }
}

$smarty = shop_create_smarty();
$smarty->assign('pageTitle', $mode === 'register' ? 'Konto erstellen — ShopLaser' : 'Anmelden — ShopLaser');
$smarty->assign('accountMode', $mode);
$smarty->assign('formError', $formError);
$smarty->assign('emailError', $emailError);
$smarty->assign('passwordError', $passwordError);
$smarty->assign('nameValue', $nameValue);
$smarty->assign('emailValue', $emailValue);
$smarty->assign('nextPage', $nextPage);
$smarty->assign('successMessage', $successMessage);
$smarty->display('account.tpl');
