<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['uid'];

if(!isset($_GET['order'])){
    die("Invalid Access");
}

$order_id = (int)$_GET['order'];

/* ---------- FETCH ORDER DETAILS ---------- */

$checkOrder = $conn->prepare("
SELECT 
o.id,
o.product_name,
p.farmer_id
FROM orders o
JOIN products p ON o.product_name = p.name
WHERE o.id=? AND o.customer_id=?
");

$checkOrder->bind_param("ii",$order_id,$customer_id);
$checkOrder->execute();
$orderRes = $checkOrder->get_result();

if(!$orderRes->num_rows){
    die("Invalid Order");
}

$orderData = $orderRes->fetch_assoc();

$farmer_id = $orderData['farmer_id'];
$product_name = $orderData['product_name'];

$message = "";

/* ---------- HANDLE RATING SUBMIT ---------- */

if(isset($_POST['submit_rating'])){

    $rating = (int)$_POST['rating'];
    $review = trim($_POST['review']);

    if($rating < 1 || $rating > 5){
        $message = "Invalid Rating!";
    }
    else{

        /* Prevent duplicate rating */

        $dup = $conn->prepare("SELECT rating_id FROM ratings WHERE order_id=?");
        $dup->bind_param("i",$order_id);
        $dup->execute();

        if($dup->get_result()->num_rows){
            $message = "You already rated this order.";
        }
        else{

            $insert = $conn->prepare("
            INSERT INTO ratings(order_id, farmer_id, customer_id, rating, review)
            VALUES(?,?,?,?,?)
            ");

            $insert->bind_param(
                "iiiis",
                $order_id,
                $farmer_id,
                $customer_id,
                $rating,
                $review
            );

            if($insert->execute()){
                $message = "✅ Rating Submitted Successfully!";
            }
            else{
                $message = "❌ Failed to submit.";
            }

        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Rate Product</title>

<style>

body{
margin:0;
font-family:Segoe UI;
background:linear-gradient(120deg,#4CAF50,#1b5e20);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.card{
background:#fff;
padding:30px;
border-radius:12px;
width:420px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

h2{
color:#2e7d32;
margin-top:0;
}

.stars input{
display:none;
}

.stars label{
font-size:30px;
color:#ccc;
cursor:pointer;
}

.stars input:checked ~ label{
color:#FFD700;
}

.stars label:hover,
.stars label:hover ~ label{
color:#FFD700;
}

textarea{
width:100%;
margin-top:15px;
padding:10px;
border-radius:6px;
border:1px solid #ccc;
}

button{
margin-top:15px;
padding:10px 20px;
border:none;
background:#4CAF50;
color:#fff;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#1b5e20;
}

.msg{
margin-top:10px;
font-weight:bold;
}

a{
display:inline-block;
margin-top:15px;
text-decoration:none;
color:#2e7d32;
font-weight:bold;
}

</style>
</head>

<body>

<div class="card">

<h2>⭐ Rate: <?= htmlspecialchars($product_name) ?></h2>

<form method="POST">

<div class="stars">

<input type="radio" name="rating" value="5" id="s5">
<label for="s5">★</label>

<input type="radio" name="rating" value="4" id="s4">
<label for="s4">★</label>

<input type="radio" name="rating" value="3" id="s3">
<label for="s3">★</label>

<input type="radio" name="rating" value="2" id="s2">
<label for="s2">★</label>

<input type="radio" name="rating" value="1" id="s1" required>
<label for="s1">★</label>

</div>

<textarea name="review" placeholder="Write your feedback (optional)"></textarea>

<button name="submit_rating">Submit Rating</button>

</form>

<?php if($message!=""){ ?>
<div class="msg"><?= $message ?></div>
<?php } ?>

<br>

<a href="customer.php">⬅ Back to My Orders</a>

</div>

</body>
</html>