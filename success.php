<?php
$order_id = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;
$payment_id = isset($_GET['payment_id']) ? trim((string) $_GET['payment_id']) : '';
$amount = isset($_GET['amount']) ? trim((string) $_GET['amount']) : '';
$payment_status = isset($_GET['payment_status']) ? trim((string) $_GET['payment_status']) : '';

$query = 'order_success.php?order_id=' . $order_id;

if ($payment_id !== '') {
    $query .= '&payment_id=' . urlencode($payment_id);
}

if ($amount !== '') {
    $query .= '&amount=' . urlencode($amount);
}

if ($payment_status !== '') {
    $query .= '&payment_status=' . urlencode($payment_status);
}

header('Location: ' . $query);
exit();
