<?php
session_start();

// Prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("includes/config.php");
require("fpdf/fpdf.php"); // Make sure you have FPDF library in your project folder
$order_id = $_GET['order_id'] ?? 0;

// Fetch order details
$qry = "SELECT * FROM orders WHERE id = '$order_id' AND user_id = '{$_SESSION['user_id']}'";
$res = mysqli_query($conn, $qry);
$order = mysqli_fetch_assoc($res);

if (!$order) {
    die("Invalid Order!");
}

// Fetch order items
$items_res = mysqli_query($conn, "SELECT oi.*, p.productname
                                  FROM order_items oi
                                  JOIN products p ON oi.product_id = p.id
                                  WHERE oi.order_id = '$order_id'");

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// Company Header
$pdf->SetFont("Arial", "B", 16);
$pdf->Cell(0, 10, "Unseenwear - Invoice", 0, 1, "C");

$pdf->SetFont("Arial", "", 12);
$pdf->Cell(0, 10, "Order ID: #" . $order_id, 0, 1, "C");
$pdf->Ln(5);

// Customer Info
$pdf->SetFont("Arial", "B", 12);
$pdf->Cell(100, 8, "Customer Details", 0, 1);
$pdf->SetFont("Arial", "", 11);
$pdf->Cell(100, 6, "Name: " . $order['fullname'], 0, 1);
$pdf->Cell(100, 6, "Email: " . $order['email'], 0, 1);
$pdf->Cell(100, 6, "Phone: " . $order['phone'], 0, 1);
$pdf->Cell(100, 6, "Address: " . $order['address'] . ", " . $order['city'], 0, 1);
$pdf->Ln(5);

// Ordered Items Table
$pdf->SetFont("Arial", "B", 12);
$pdf->Cell(80, 8, "Product", 1);
$pdf->Cell(30, 8, "Qty", 1);
$pdf->Cell(40, 8, "Price", 1);
$pdf->Cell(40, 8, "Subtotal", 1);
$pdf->Ln();

$pdf->SetFont("Arial", "", 11);
while ($item = mysqli_fetch_assoc($items_res)) {
    // Limit product name to 30 characters
    $product_name = strlen($item['productname']) > 30 ? substr($item['productname'], 0, 27) . "..." : $item['productname'];

    $pdf->Cell(80, 8, $product_name, 1);
    $pdf->Cell(30, 8, $item['quantity'], 1, 0, "C");
    $pdf->Cell(40, 8, "Rs." . number_format($item['price'], 2), 1, 0, "R");
    $pdf->Cell(40, 8, "Rs." . number_format($item['subtotal'], 2), 1, 0, "R");
    $pdf->Ln();
}

// Footer Note
$pdf->Ln(10);
$pdf->SetFont("Arial", "I", 10);
$pdf->Cell(0, 6, "Thank you for shopping with Unseenwear!", 0, 1, "C");

// Output PDF
$pdf->Output("D", "Invoice_Order_" . $order_id . ".pdf"); // Forces download
