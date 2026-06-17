<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

$cid = $_SESSION['uid'];

/* GET CART ITEMS FROM DATABASE */
$stmt = $conn->prepare("
SELECT product_id, quantity
FROM cart
WHERE customer_id=?
");
$stmt->bind_param("i",$cid);
$stmt->execute();
$result = $stmt->get_result();

/* CHECK IF CART EMPTY */
if($result->num_rows == 0){
    echo "<h2>⚠ Your cart is empty!</h2>";
    echo "<a href='customer.php'>Go Back to Shop</a>";
    exit();
}

/* INSERT ORDERS + REDUCE STOCK */
while($row = $result->fetch_assoc()){
    $pid = $row['product_id'];
    $qty = $row['quantity'];
    $status = "Cash On Delivery";

    // ✅ INSERT ORDER
    $insert = $conn->prepare("
    INSERT INTO orders(customer_id,product_name,quantity,status)
    SELECT ?, name, ?, ?
    FROM products
    WHERE id=?
    ");
    $insert->bind_param("iisi",$cid,$qty,$status,$pid);
    $insert->execute();

    // 🔥 NEW: REDUCE PRODUCT STOCK
    $updateStock = $conn->prepare("
    UPDATE products 
    SET quantity = quantity - ? 
    WHERE id = ? AND quantity >= ?
    ");
    $updateStock->bind_param("iii", $qty, $pid, $qty);
    $updateStock->execute();
}

/* CLEAR CART */
$delete = $conn->prepare("DELETE FROM cart WHERE customer_id=?");
$delete->bind_param("i",$cid);
$delete->execute();
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Success</title>
<style>
body{
font-family:Arial;
text-align:center;
padding-top:100px;
}
.success{
background:#4CAF50;
color:white;
padding:20px;
display:inline-block;
border-radius:8px;
}
a{
display:block;
margin-top:20px;
text-decoration:none;
color:#2e7d32;
font-weight:bold;
}
</style>
</head>
<body>

<div class="success">
<h2>✅ Order Placed Successfully!</h2>
</div>

<a href="customer.php">Continue Shopping</a>

</body>
</html>