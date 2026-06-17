<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['uid'])){
    exit("Login required");
}

$customer = $_SESSION['uid'];

$order_id   = $_POST['order_id'];
$product_id = $_POST['product_id'];
$farmer_id  = $_POST['farmer_id'];
$quality    = $_POST['quality'];
$quantity   = $_POST['quantity'];
$review     = $_POST['review'];

/* Check already rated */
$check = $conn->prepare("SELECT rating_id FROM ratings WHERE order_id=?");
$check->bind_param("i",$order_id);
$check->execute();
$res = $check->get_result();

if($res->num_rows > 0){
    die("Already Rated");
}

/* Insert Rating */
$stmt = $conn->prepare("
INSERT INTO ratings(order_id,product_id,farmer_id,customer_id,quality_rating,quantity_rating,review)
VALUES(?,?,?,?,?,?,?)
");

$stmt->bind_param("iiiiiss",
$order_id,$product_id,$farmer_id,$customer,$quality,$quantity,$review);

$stmt->execute();

header("Location: customer.php?msg=rated");