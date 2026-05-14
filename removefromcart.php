<?php
session_start();
include("includes/config.php");

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $cart_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Delete only this user's cart item
    $qry = "DELETE FROM cart WHERE id='$cart_id' AND user_id='$user_id'";
    mysqli_query($conn, $qry);
}

// Redirect back to cart
header("Location: cartview.php");
exit();
