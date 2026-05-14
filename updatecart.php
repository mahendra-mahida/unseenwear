<?php
session_start();
include("includes/config.php");

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(array('success' => false, 'message' => 'login_required'));
        exit();
    }

    header("Location: login.php");
    exit();
}

$isAjaxRequest = (isset($_POST['ajax']) && $_POST['ajax'] == '1')
    || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cart_id'], $_POST['action'])) {
    $cart_id = intval($_POST['cart_id']);
    $action = $_POST['action'];
    $user_id = $_SESSION['user_id'];

    // Get current quantity
    $qry = "SELECT quantity FROM cart WHERE id='$cart_id' AND user_id='$user_id'";
    $result = mysqli_query($conn, $qry);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $quantity = $row['quantity'];

        if ($action == "increase") {
            $quantity++;
        } elseif ($action == "decrease" && $quantity > 1) {
            $quantity--;
        }

        // Update cart
        mysqli_query($conn, "UPDATE cart SET quantity='$quantity' WHERE id='$cart_id' AND user_id='$user_id'");

        if ($isAjaxRequest) {
            $itemResult = mysqli_query($conn, "SELECT c.quantity, p.productprice FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id='$cart_id' AND c.user_id='$user_id' LIMIT 1");

            $itemSubtotal = 0;
            if ($itemResult && mysqli_num_rows($itemResult) === 1) {
                $itemData = mysqli_fetch_assoc($itemResult);
                $quantity = (int)$itemData['quantity'];
                $itemSubtotal = (int)$itemData['productprice'] * $quantity;
            }

            $totalResult = mysqli_query($conn, "SELECT SUM(c.quantity * p.productprice) AS grand_total FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id='$user_id'");
            $grandTotal = 0;
            if ($totalResult && mysqli_num_rows($totalResult) === 1) {
                $totalData = mysqli_fetch_assoc($totalResult);
                $grandTotal = (int)$totalData['grand_total'];
            }

            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(array(
                'success' => true,
                'cart_id' => $cart_id,
                'quantity' => $quantity,
                'item_subtotal' => $itemSubtotal,
                'cart_total' => $grandTotal
            ));
            exit();
        }
    }
}

if ($isAjaxRequest) {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(array('success' => false, 'message' => 'invalid_request'));
    exit();
}

// Redirect back to cart
header("Location: cartview.php");
exit();
