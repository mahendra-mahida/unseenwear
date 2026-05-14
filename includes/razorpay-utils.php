<?php

function bw_send_json($statusCode, $payload)
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload);
    exit;
}

function bw_get_json_input()
{
    $raw = file_get_contents('php://input');
    if (!$raw) {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function bw_ensure_payment_transactions_table($conn)
{
    $sql = "CREATE TABLE IF NOT EXISTS payment_transactions (
        id INT(11) NOT NULL AUTO_INCREMENT,
        user_id INT(11) NOT NULL,
        provider VARCHAR(30) NOT NULL DEFAULT 'razorpay',
        razorpay_order_id VARCHAR(100) NOT NULL,
        razorpay_payment_id VARCHAR(100) DEFAULT NULL,
        razorpay_signature VARCHAR(255) DEFAULT NULL,
        amount DECIMAL(10,2) NOT NULL,
        currency VARCHAR(10) NOT NULL DEFAULT 'INR',
        status VARCHAR(30) NOT NULL DEFAULT 'created',
        fullname VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(40) NOT NULL,
        address TEXT NOT NULL,
        city VARCHAR(100) NOT NULL,
        cart_snapshot LONGTEXT DEFAULT NULL,
        local_order_id INT(11) DEFAULT NULL,
        failure_reason TEXT DEFAULT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uniq_razorpay_order_id (razorpay_order_id),
        UNIQUE KEY uniq_razorpay_payment_id (razorpay_payment_id),
        KEY idx_user_status (user_id, status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    return mysqli_query($conn, $sql);
}

function bw_get_cart_snapshot_and_total($conn, $userId)
{
    $items = [];
    $grandTotal = 0.0;

    $sql = "SELECT c.product_id, c.quantity, p.productname, p.productprice
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = '" . mysqli_real_escape_string($conn, (string) $userId) . "'";
    $res = mysqli_query($conn, $sql);

    if (!$res) {
        return [[], 0.0];
    }

    while ($row = mysqli_fetch_assoc($res)) {
        $qty = (int) $row['quantity'];
        $price = (float) $row['productprice'];
        $subtotal = $qty * $price;

        $items[] = [
            'product_id' => (int) $row['product_id'],
            'productname' => $row['productname'],
            'quantity' => $qty,
            'price' => $price,
            'subtotal' => $subtotal
        ];

        $grandTotal += $subtotal;
    }

    return [$items, $grandTotal];
}
