<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/bootstrap.php';

shop_start_session();
header('Cache-Control: no-store');
if (empty($_SESSION['user_id'])) {
    header('Location: /account.php?mode=login', true, 303);
    exit;
}

$orderStatus = 'not-found';
$orderNumber = '';
$orderTotal = '';
$orderLines = [];
$sessionId = is_string($_GET['session_id'] ?? null) ? $_GET['session_id'] : '';
if ($sessionId !== '' && strlen($sessionId) <= 255) {
    try {
        $db = shop_database();
        $statement = $db->prepare(
            'SELECT id, status, total_cents, items FROM orders WHERE user_id = :user_id AND stripe_session_id = :session_id LIMIT 1',
        );
        $statement->execute([
            'user_id' => (int) $_SESSION['user_id'],
            'session_id' => $sessionId,
        ]);
        $order = $statement->fetch();
        if ($order) {
            $orderStatus = $order['status'];
            $orderNumber = (string) $order['id'];
            $orderTotal = number_format(((int) $order['total_cents']) / 100, 2, ',', '.') . ' €';
            $decodedLines = json_decode((string) $order['items'], true, 32, JSON_THROW_ON_ERROR);
            $orderLines = is_array($decodedLines) ? $decodedLines : [];
            foreach ($orderLines as &$line) {
                $line['line_total'] = number_format(
                    ((int) $line['unit_amount'] * (int) $line['quantity']) / 100,
                    2,
                    ',',
                    '.',
                ) . ' €';
            }
            unset($line);
        }
    } catch (PDOException $error) {
        error_log('Order confirmation lookup failed: ' . $error->getMessage());
        $orderStatus = 'service-error';
    } catch (RuntimeException $error) {
        $orderStatus = 'configuration-error';
        $configurationMessage = $error->getMessage();
    } catch (JsonException $error) {
        error_log('Stored order data is invalid: ' . $error->getMessage());
        $orderStatus = 'service-error';
    }
}

$smarty = shop_create_smarty();
$smarty->assign('pageTitle', 'Bestellstatus — ShopLaser');
$smarty->assign('orderStatus', $orderStatus);
$smarty->assign('orderNumber', $orderNumber);
$smarty->assign('orderTotal', $orderTotal);
$smarty->assign('orderLines', $orderLines);
$smarty->assign('configurationMessage', $configurationMessage ?? '');
$smarty->display('order-confirmation.tpl');
