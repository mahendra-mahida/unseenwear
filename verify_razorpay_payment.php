<?php
session_start();
include('includes/config.php');
include('includes/razorpay-utils.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    bw_send_json(405, ['success' => false, 'message' => 'Method not allowed.']);
}

if (!isset($_SESSION['user_id'])) {
    bw_send_json(401, ['success' => false, 'message' => 'Please log in to continue.']);
}

if (empty(RAZORPAY_KEY_SECRET)) {
    bw_send_json(500, ['success' => false, 'message' => 'Payment gateway is not configured.']);
}

if (!bw_ensure_payment_transactions_table($conn)) {
    bw_send_json(500, ['success' => false, 'message' => 'Unable to prepare payment records table.']);
}

$input = bw_get_json_input();
$userId = (int) $_SESSION['user_id'];
$razorpayPaymentId = trim((string) ($input['razorpay_payment_id'] ?? ''));
$razorpayOrderId = trim((string) ($input['razorpay_order_id'] ?? ''));
$razorpaySignature = trim((string) ($input['razorpay_signature'] ?? ''));

if ($razorpayPaymentId === '' || $razorpayOrderId === '' || $razorpaySignature === '') {
    bw_send_json(422, ['success' => false, 'message' => 'Invalid payment response received.']);
}

$txnSql = "SELECT * FROM payment_transactions
           WHERE user_id = '" . $userId . "'
             AND razorpay_order_id = '" . mysqli_real_escape_string($conn, $razorpayOrderId) . "'
           LIMIT 1";
$txnRes = mysqli_query($conn, $txnSql);
$txn = $txnRes ? mysqli_fetch_assoc($txnRes) : null;

if (!$txn) {
    bw_send_json(404, ['success' => false, 'message' => 'Payment transaction not found.']);
}

$duplicateSql = "SELECT local_order_id, status FROM payment_transactions
                 WHERE razorpay_payment_id = '" . mysqli_real_escape_string($conn, $razorpayPaymentId) . "'
                 LIMIT 1";
$duplicateRes = mysqli_query($conn, $duplicateSql);
$duplicateTxn = $duplicateRes ? mysqli_fetch_assoc($duplicateRes) : null;

if ($duplicateTxn && $duplicateTxn['status'] === 'paid' && !empty($duplicateTxn['local_order_id'])) {
    bw_send_json(200, [
        'success' => true,
        'order_id' => (int) $duplicateTxn['local_order_id'],
        'payment_id' => $razorpayPaymentId,
        'amount' => (string) ($txn['amount'] ?? '0.00')
    ]);
}

if ($txn['status'] === 'paid' && !empty($txn['local_order_id'])) {
    bw_send_json(200, [
        'success' => true,
        'order_id' => (int) $txn['local_order_id'],
        'payment_id' => (string) ($txn['razorpay_payment_id'] ?? $razorpayPaymentId),
        'amount' => (string) ($txn['amount'] ?? '0.00')
    ]);
}

$generatedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, RAZORPAY_KEY_SECRET);
if (!hash_equals($generatedSignature, $razorpaySignature)) {
    $failSql = "UPDATE payment_transactions
                SET status = 'failed',
                    failure_reason = 'Signature mismatch',
                    razorpay_payment_id = '" . mysqli_real_escape_string($conn, $razorpayPaymentId) . "',
                    razorpay_signature = '" . mysqli_real_escape_string($conn, $razorpaySignature) . "'
                WHERE id = '" . (int) $txn['id'] . "'";
    mysqli_query($conn, $failSql);

    bw_send_json(400, ['success' => false, 'message' => 'Payment signature verification failed.']);
}

$cartSnapshot = json_decode((string) $txn['cart_snapshot'], true);
if (!is_array($cartSnapshot) || empty($cartSnapshot)) {
    bw_send_json(422, ['success' => false, 'message' => 'Unable to find order items for payment.']);
}

mysqli_begin_transaction($conn);

try {
    $insertOrderSql = "INSERT INTO `orders`
        (`user_id`, `email`, `phone`, `address`, `city`, `payment`, `total`, `order_date`, `fullname`)
        VALUES (
            '" . (int) $txn['user_id'] . "',
            '" . mysqli_real_escape_string($conn, $txn['email']) . "',
            '" . mysqli_real_escape_string($conn, $txn['phone']) . "',
            '" . mysqli_real_escape_string($conn, $txn['address']) . "',
            '" . mysqli_real_escape_string($conn, $txn['city']) . "',
            'Razorpay',
            '" . mysqli_real_escape_string($conn, $txn['amount']) . "',
            NOW(),
            '" . mysqli_real_escape_string($conn, $txn['fullname']) . "'
        )";

    if (!mysqli_query($conn, $insertOrderSql)) {
        throw new Exception('Unable to create local order.');
    }

    $localOrderId = (int) mysqli_insert_id($conn);

    foreach ($cartSnapshot as $item) {
        $pid = (int) ($item['product_id'] ?? 0);
        $qty = (int) ($item['quantity'] ?? 0);
        $price = (float) ($item['price'] ?? 0);
        $subtotal = (float) ($item['subtotal'] ?? 0);

        if ($pid <= 0 || $qty <= 0 || $price < 0) {
            continue;
        }

        $insertItemSql = "INSERT INTO order_items (order_id, product_id, quantity, price, subtotal)
                          VALUES (
                              '" . $localOrderId . "',
                              '" . $pid . "',
                              '" . $qty . "',
                              '" . number_format($price, 2, '.', '') . "',
                              '" . number_format($subtotal, 2, '.', '') . "'
                          )";

        if (!mysqli_query($conn, $insertItemSql)) {
            throw new Exception('Unable to save order items.');
        }
    }

    $updateTxnSql = "UPDATE payment_transactions
                     SET status = 'paid',
                         razorpay_payment_id = '" . mysqli_real_escape_string($conn, $razorpayPaymentId) . "',
                         razorpay_signature = '" . mysqli_real_escape_string($conn, $razorpaySignature) . "',
                         local_order_id = '" . $localOrderId . "',
                         failure_reason = NULL
                     WHERE id = '" . (int) $txn['id'] . "'";

    if (!mysqli_query($conn, $updateTxnSql)) {
        throw new Exception('Unable to finalize transaction record.');
    }

    $clearCartSql = "DELETE FROM cart WHERE user_id = '" . $userId . "'";
    if (!mysqli_query($conn, $clearCartSql)) {
        throw new Exception('Unable to clear cart.');
    }

    mysqli_commit($conn);

    bw_send_json(200, [
        'success' => true,
        'order_id' => $localOrderId,
        'payment_id' => $razorpayPaymentId,
        'amount' => (string) ($txn['amount'] ?? '0.00')
    ]);
} catch (Exception $e) {
    mysqli_rollback($conn);

    $errSql = "UPDATE payment_transactions
               SET status = 'failed',
                   failure_reason = '" . mysqli_real_escape_string($conn, $e->getMessage()) . "'
               WHERE id = '" . (int) $txn['id'] . "'";
    mysqli_query($conn, $errSql);

    bw_send_json(500, ['success' => false, 'message' => 'Unable to complete order after payment.']);
}
