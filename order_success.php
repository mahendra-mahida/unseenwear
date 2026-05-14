<?php
session_start();
include_once("includes/config.php");
include_once("includes/razorpay-utils.php");

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = $_GET['order_id'] ?? 0;
$payment_id_from_query = trim((string)($_GET['payment_id'] ?? ''));
$amount_from_query = trim((string)($_GET['amount'] ?? ''));
$payment_status = trim((string)($_GET['payment_status'] ?? ''));

// Fetch order details
$qry = "SELECT * FROM orders WHERE id = '$order_id' AND user_id = '{$_SESSION['user_id']}'";
$res = mysqli_query($conn, $qry);
$order = mysqli_fetch_assoc($res);

if (!$order) {
    header("Location: index.php");
    exit();
}

$paymentTxn = null;
if (bw_ensure_payment_transactions_table($conn)) {
    $txnQry = "SELECT razorpay_payment_id, amount, status
               FROM payment_transactions
               WHERE local_order_id = '" . (int)$order_id . "'
               LIMIT 1";
    $txnRes = mysqli_query($conn, $txnQry);
    if ($txnRes) {
        $paymentTxn = mysqli_fetch_assoc($txnRes);
    }
}

$isOnlinePayment = (strcasecmp((string)$order['payment'], 'Razorpay') === 0);
$displayPaymentId = ($paymentTxn && !empty($paymentTxn['razorpay_payment_id'])) ? (string)$paymentTxn['razorpay_payment_id'] : ($payment_id_from_query !== '' ? $payment_id_from_query : '');

$displayAmount = ($paymentTxn && isset($paymentTxn['amount'])) ? (float)$paymentTxn['amount'] : (is_numeric($amount_from_query) ? (float)$amount_from_query : (float)$order['total']);
$displayPaymentStatus = ($paymentTxn && !empty($paymentTxn['status'])) ? ucfirst((string)$paymentTxn['status']) : ($payment_status !== '' ? ucfirst($payment_status) : 'Paid');

// Fetch order items
$items_res = mysqli_query($conn, "SELECT oi.*, p.productname
                                  FROM order_items oi
                                  JOIN products p ON oi.product_id = p.id
                                  WHERE oi.order_id = '$order_id'");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Order Success - Unseenwear</title>
    <?php include_once("includes/style.php"); ?>
    <link rel="stylesheet" href="css/success-styles.css">
</head>

<body>
    <?php include_once("includes/header.php"); ?>

    <section class="bw-page bw-success-page">
        <div class="container">
            <div class="bw-panel success-container">
                <!-- Success Badge -->
                <div class="text-center">
                    <div class="success-badge">
                        <i class="fa-solid fa-check-circle"></i>
                    </div>
                    <h1 class="success-title">Order Confirmed!</h1>
                    <p class="success-subtitle">Thank you for your purchase. Your order <strong>#<?php echo $order_id; ?></strong> has been placed successfully.</p>
                </div>

                <!-- Order Details Panel -->
                <div class="success-details mt-4">
                    <h3 class="section-title mb-3"><i class="fa-solid fa-user"></i> Order Details</h3>

                    <div class="details-grid">
                        <div class="detail-item">
                            <span class="detail-label">Customer Name</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['fullname']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Email</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['email']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Phone</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['phone']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Address</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['address'] . ', ' . $order['city']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Payment Method</span>
                            <span class="detail-value"><?php echo htmlspecialchars($order['payment']); ?></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Total Amount</span>
                            <span class="detail-value amount-highlight">₹<?php echo number_format($order['total'], 2); ?></span>
                        </div>
                    </div>
                </div>

                <?php if ($isOnlinePayment) { ?>
                    <div class="success-payment mt-4">
                        <h3 class="section-title mb-3"><i class="fa-solid fa-wallet"></i> Payment Details</h3>
                        <div class="payment-grid">
                            <div class="payment-meta-row">
                                <span class="payment-meta-label">Order ID</span>
                                <span class="payment-meta-value">#<?php echo (int)$order_id; ?></span>
                            </div>
                            <div class="payment-meta-row">
                                <span class="payment-meta-label">Payment ID</span>
                                <span class="payment-meta-value payment-id"><?php echo htmlspecialchars($displayPaymentId ?: 'Pending Sync'); ?></span>
                            </div>
                            <div class="payment-meta-row">
                                <span class="payment-meta-label">Amount</span>
                                <span class="payment-meta-value amount-highlight">₹<?php echo number_format($displayAmount, 2); ?></span>
                            </div>
                            <div class="payment-meta-row">
                                <span class="payment-meta-label">Status</span>
                                <span class="payment-status-pill"><?php echo htmlspecialchars($displayPaymentStatus); ?></span>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <!-- Order Items Panel -->
                <div class="success-items mt-4">
                    <h3 class="section-title mb-3"><i class="fa-solid fa-shopping-bag"></i> Order Items</h3>

                    <div class="items-container">
                        <?php while ($item = mysqli_fetch_assoc($items_res)) { ?>
                            <div class="item-row">
                                <div class="item-details">
                                    <span class="item-name"><?php echo htmlspecialchars($item['productname']); ?></span>
                                    <span class="item-qty">Qty: <?php echo $item['quantity']; ?></span>
                                </div>
                                <div class="item-price">
                                    <span class="unit-price">₹<?php echo number_format($item['price'], 2); ?></span>
                                    <span class="subtotal">₹<?php echo number_format($item['subtotal'], 2); ?></span>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="success-actions mt-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="index.php" class="bw-btn bw-btn-secondary w-100">
                                <i class="fa-solid fa-arrow-left"></i> Continue Shopping
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="invoice.php?order_id=<?php echo $order_id; ?>" class="bw-btn bw-btn-primary w-100">
                                <i class="fa-solid fa-download"></i> Download Invoice
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include_once("includes/footer.php"); ?>
    <?php include_once("includes/script.php"); ?>
    <script src="js/success-page.js"></script>
</body>

</html>