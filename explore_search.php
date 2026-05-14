<?php
session_start();
include_once('includes/config.php');
header('Content-Type: application/json; charset=UTF-8');

$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($searchQuery === '') {
    echo json_encode(array(
        'success' => true,
        'query' => '',
        'count' => 0,
        'products' => array()
    ));
    exit;
}

$sql = "SELECT p.id, p.productname, p.productprice, p.image, c.catname, s.subcatname
        FROM products p
        LEFT JOIN categories c ON p.catid = c.id
        LEFT JOIN subcategories s ON p.subcatid = s.id";

$params = array();
$types = '';

$sql .= " WHERE (p.productname LIKE ? OR p.productdesc LIKE ? OR c.catname LIKE ? OR s.subcatname LIKE ?)";
$like = '%' . $searchQuery . '%';
$params = array($like, $like, $like, $like);
$types = 'ssss';

$sql .= " ORDER BY p.id DESC";

$products = array();
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = array(
                'id' => (int)$row['id'],
                'productname' => $row['productname'],
                'productprice' => (float)$row['productprice'],
                'image' => $row['image'],
                'catname' => $row['catname'],
                'subcatname' => $row['subcatname']
            );
        }
    }

    mysqli_stmt_close($stmt);
}

echo json_encode(array(
    'success' => true,
    'query' => $searchQuery,
    'count' => count($products),
    'products' => $products
));
