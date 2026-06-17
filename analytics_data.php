<?php
session_start();
include 'db/connection.php';

header('Content-Type: application/json');

if(!isset($_SESSION['uid'])){
    echo json_encode([]);
    exit();
}

$id = $_SESSION['uid'];

/* ✅ TOTAL PRODUCTS */
$p = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM products 
    WHERE farmer_id='$id'
"));

/* ✅ TOTAL ORDERS */
$o = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM orders 
    WHERE farmer_id='$id'
"));

/* ✅ TOTAL SALES (FIXED) */
$s = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT SUM(o.quantity * p.price) as total
    FROM orders o
    JOIN products p ON o.product_name = p.name
    WHERE o.farmer_id='$id'
"));

/* ✅ CHART DATA */
$chart = mysqli_query($conn,"
    SELECT product_name, COUNT(*) as total
    FROM orders
    WHERE farmer_id='$id'
    GROUP BY product_name
");

$labels = [];
$values = [];

while($row = mysqli_fetch_assoc($chart)){
    $labels[] = $row['product_name'];
    $values[] = $row['total'];
}

echo json_encode([
    "orders"   => $o['total'] ?? 0,
    "sales"    => $s['total'] ?? 0,
    "products" => $p['total'] ?? 0,
    "labels"   => $labels,
    "values"   => $values
]);