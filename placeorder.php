<?php
session_start();
include("includes/config.php");

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// COD flow is intentionally disabled. Orders are only created after verified Razorpay payment.
header("Location: checkout.php?payment_error=razorpay_only");
exit();
