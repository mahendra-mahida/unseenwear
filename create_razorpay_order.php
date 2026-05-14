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

if (empty(RAZORPAY_KEY_ID) || empty(RAZORPAY_KEY_SECRET)) {
    bw_send_json(500, ['success' => false, 'message' => 'Payment gateway is not configured.']);
}

if (!function_exists('curl_init')) {
    bw_send_json(500, ['success' => false, 'message' => 'Server is missing cURL support for payments.']);
}

if (!bw_ensure_payment_transactions_table($conn)) {
    bw_send_json(500, ['success' => false, 'message' => 'Unable to prepare payment records table.']);
}

$input = bw_get_json_input();
$userId = (int) $_SESSION['user_id'];
$fullname = trim((string) ($input['fullname'] ?? ''));
$email = trim((string) ($input['email'] ?? ''));
$phone = trim((string) ($input['phone'] ?? ''));
$address = trim((string) ($input['address'] ?? ''));
$city = trim((string) ($input['city'] ?? ''));

if ($fullname === '' || $email === '' || $phone === '' || $address === '' || $city === '') {
    bw_send_json(422, ['success' => false, 'message' => 'All billing fields are required.']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    bw_send_json(422, ['success' => false, 'message' => 'Invalid email address.']);
}

$phoneDigits = preg_replace('/\D+/', '', $phone);
if (strlen($phoneDigits) < 10) {
    bw_send_json(422, ['success' => false, 'message' => 'Invalid mobile number.']);
}

list($cartItems, $grandTotal) = bw_get_cart_snapshot_and_total($conn, $userId);
if (empty($cartItems) || $grandTotal <= 0) {
    bw_send_json(422, ['success' => false, 'message' => 'Cart is empty. Please add products before checkout.']);
}

$amountPaise = (int) round($grandTotal * 100);
$receipt = 'uw_' . $userId . '_' . time();

$payload = [
    'amount' => $amountPaise,
    'currency' => 'INR',
    'receipt' => $receipt,
    'payment_capture' => 1,
    'notes' => [
        'user_id' => (string) $userId,
        'email' => $email
    ]
];

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
curl_setopt($ch, CURLOPT_USERPWD, RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$responseRaw = curl_exec($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr = curl_error($ch);
curl_close($ch);

if ($responseRaw === false || $curlErr) {
    bw_send_json(502, ['success' => false, 'message' => 'Could not connect to payment gateway.']);
}

$response = json_decode($responseRaw, true);
if ($httpCode >= 400 || !is_array($response) || empty($response['id'])) {
    $msg = 'Failed to create Razorpay order.';
    if (!empty($response['error']['description'])) {
        $msg = $response['error']['description'];
    }
    bw_send_json(502, ['success' => false, 'message' => $msg]);
}

$razorpayOrderId = mysqli_real_escape_string($conn, $response['id']);
$amountFormatted = number_format($grandTotal, 2, '.', '');
$cartSnapshot = mysqli_real_escape_string($conn, json_encode($cartItems));

$insertSql = "INSERT INTO payment_transactions
    (user_id, provider, razorpay_order_id, amount, currency, status, fullname, email, phone, address, city, cart_snapshot)
    VALUES (
        '" . $userId . "',
        'razorpay',
        '" . $razorpayOrderId . "',
        '" . $amountFormatted . "',
        'INR',
        'created',
        '" . mysqli_real_escape_string($conn, $fullname) . "',
        '" . mysqli_real_escape_string($conn, $email) . "',
        '" . mysqli_real_escape_string($conn, $phoneDigits) . "',
        '" . mysqli_real_escape_string($conn, $address) . "',
        '" . mysqli_real_escape_string($conn, $city) . "',
        '" . $cartSnapshot . "'
    )";

if (!mysqli_query($conn, $insertSql)) {
    bw_send_json(500, ['success' => false, 'message' => 'Unable to save payment transaction.']);
}

$transactionId = (int) mysqli_insert_id($conn);

bw_send_json(200, [
    'success' => true,
    'transaction_id' => $transactionId,
    'razorpay_order_id' => $response['id'],
    'amount' => (int) $response['amount'],
    'currency' => $response['currency'] ?? 'INR'
]);
