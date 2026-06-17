<?php
session_start();
include 'db/connection.php';

/* Check Login */
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

/* Only allow POST request (prevents refresh duplicate order) */
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: customer.php");
    exit();
}

/* Validate Product ID */
if(!isset($_POST['pid']) || !is_numeric($_POST['pid'])){
    die("Invalid Product");
}

$pid = intval($_POST['pid']);
$cid = $_SESSION['uid'];

/* Get Product Details */
$stmt = $conn->prepare("SELECT name, price FROM products WHERE id=?");
$stmt->bind_param("i",$pid);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Product not found");
}

$product = $result->fetch_assoc();

/* Insert Order */
$order = $conn->prepare(
"INSERT INTO orders(customer_id,product_id,quantity,status)
 VALUES(?,?,?,?)"
);

$qty = 1;
$status = "Cash On Delivery";

$order->bind_param("iiis",$cid,$pid,$qty,$status);
$order->execute();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Order Confirmation</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#43a047,#1b5e20);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* Card */
.card{
    background:white;
    width:400px;
    padding:35px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.25);
    animation:fadeIn .6s ease;
}

/* Icon */
.icon{
    font-size:60px;
    margin-bottom:10px;
}

/* Title */
h2{
    color:#2e7d32;
    margin-bottom:10px;
}

/* Details */
.details{
    margin:20px 0;
    font-size:17px;
    color:#444;
    line-height:1.7;
}

/* Button */
.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:#4CAF50;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-size:16px;
    transition:.3s;
}
.btn:hover{
    background:#1b5e20;
    transform:scale(1.05);
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(25px);}
    to{opacity:1; transform:translateY(0);}
}

</style>
</head>
<body>

<div class="card">
    <div class="icon">✅</div>
    <h2>Order Placed Successfully!</h2>

    <div class="details">
        <strong>Product:</strong> <?php echo htmlspecialchars($product['name']); ?><br>
        <strong>Price:</strong> ₹<?php echo htmlspecialchars($product['price']); ?><br>
        <strong>Payment Method:</strong> Cash On Delivery
    </div>

    <a href="customer.php" class="btn">Continue Shopping</a>
</div>

</body>
</html>