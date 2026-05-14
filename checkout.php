<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include("includes/config.php");
$user_id = $_SESSION['user_id'];
$qry = "SELECT c.quantity, p.productname, p.productprice FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = '$user_id'";
$result = mysqli_query($conn, $qry);
$grand_total = 0;
$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row['subtotal'] = $row['productprice'] * $row['quantity'];
    $grand_total += $row['subtotal'];
    $items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Checkout - Unseenwear</title>
    <?php include_once("includes/style.php"); ?>
    <link rel="stylesheet" href="css/checkout-styles.css">
</head>

<body>
    <?php include_once("includes/header.php"); ?>

    <section class="bw-page bw-checkout-page">
        <div class="container">
            <div class="checkout-container">
                <div class="bw-page-header">
                    <h1 class="bw-page-title"><i class="fa-solid fa-credit-card"></i> Checkout</h1>
                    <p class="bw-page-subtitle">Your order is almost complete. Enter your billing details and pay securely with Razorpay.</p>
                </div>

                <form method="post" action="#" id="checkout-form" novalidate>
                    <div class="row g-4">
                        <!-- Billing Details Panel -->
                        <div class="col-lg-6">
                            <div class="bw-panel bw-checkout-form">
                                <h4 class="section-title mb-4"><i class="fa-solid fa-user-check"></i> Billing Details</h4>

                                <div class="bw-form-group">
                                    <input class="bw-form-input" type="text" placeholder="Full Name" name="fullname" id="fullname" required>
                                </div>

                                <div class="bw-form-group">
                                    <input class="bw-form-input" type="email" placeholder="Email Address" name="email" id="email" required>
                                </div>

                                <div class="bw-form-group">
                                    <input class="bw-form-input" type="text" placeholder="Mobile Number" name="phone" id="phone" required>
                                </div>

                                <div class="bw-form-group">
                                    <input class="bw-form-input" type="text" placeholder="Address" name="address" id="address" required>
                                </div>

                                <div class="bw-form-group">
                                    <input class="bw-form-input" type="text" placeholder="City" name="city" id="city" required>
                                </div>

                                <input type="hidden" name="payment" value="Razorpay">
                            </div>
                        </div>

                        <!-- Order Summary Panel -->
                        <div class="col-lg-6">
                            <div class="bw-panel bw-order-summary">
                                <h4 class="section-title mb-4"><i class="fa-solid fa-receipt"></i> Order Summary</h4>

                                <div class="order-items">
                                    <?php foreach ($items as $item) { ?>
                                        <div class="order-item">
                                            <div class="item-name"><?php echo htmlspecialchars($item['productname']); ?> <span class="item-qty">×<?php echo $item['quantity']; ?></span></div>
                                            <div class="item-price">₹<?php echo number_format($item['subtotal'], 2); ?></div>
                                        </div>
                                    <?php } ?>
                                </div>

                                <div class="order-divider"></div>

                                <div class="order-total">
                                    <span class="total-label">Grand Total</span>
                                    <span class="total-amount" id="checkout-total">₹<?php echo number_format($grand_total, 2); ?></span>
                                </div>

                                <div class="payment-card" id="razorpay-section">
                                    <h5 class="payment-card-title"><i class="fa-solid fa-shield-halved"></i> Secure Online Payment</h5>
                                    <p class="payment-card-text">Secure Payment via Razorpay</p>
                                    <div class="payment-method-icons" aria-label="Supported methods">
                                        <span class="payment-chip"><i class="fa-solid fa-mobile-screen-button"></i> UPI</span>
                                        <span class="payment-chip"><i class="fa-regular fa-credit-card"></i> Cards</span>
                                        <span class="payment-chip"><i class="fa-solid fa-building-columns"></i> Net Banking</span>
                                    </div>
                                    <p class="payment-feedback" id="payment-feedback" aria-live="polite"></p>
                                    <button type="button" id="retry-payment-btn" class="bw-btn bw-btn-secondary retry-payment-btn" hidden>
                                        <i class="fa-solid fa-rotate-right"></i> Retry Payment
                                    </button>
                                </div>

                                <input type="hidden" name="total" id="order-total-input" value="<?php echo $grand_total; ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="checkout-actions mt-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <a href="cartview.php" class="bw-btn bw-btn-secondary w-100">
                                    <i class="fa-solid fa-arrow-left"></i> Back
                                </a>
                            </div>
                            <div class="col-6">
                                <button type="button" id="pay-razorpay-btn" class="bw-btn bw-btn-primary pay-razorpay-btn w-100">
                                    <span class="btn-content" id="pay-btn-content"><i class="fa-solid fa-bolt"></i> Pay Now</span>
                                    <span class="btn-loading" id="pay-btn-loading" hidden>
                                        <span class="btn-spinner" aria-hidden="true"></span>
                                        Processing...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?php include_once("includes/footer.php"); ?>
    <?php include_once("includes/script.php"); ?>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        window.bwRazorpayConfig = {
            key: <?php echo json_encode($rzpKeyId); ?>,
            amount: <?php echo (int) round($grand_total * 100); ?>,
            displayAmount: <?php echo json_encode(number_format($grand_total, 2)); ?>
        };
    </script>
    <script src="js/checkout-razorpay.js"></script>
</body>

</html>