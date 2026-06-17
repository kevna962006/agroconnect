<?php
session_start();
include 'db/connection.php';
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}
$customer_id = $_SESSION['uid'];

/* DELETE ITEM */
if(isset($_GET['delete'])){
    $cart_id = intval($_GET['delete']);
    $del = $conn->prepare("DELETE FROM cart WHERE id=? AND customer_id=?");
    $del->bind_param("ii",$cart_id,$customer_id);
    $del->execute();
    header("Location: cart.php");
    exit();
}

/* CART COUNT */
$count = 0;
$cq=$conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE customer_id=?");
$cq->bind_param("i",$customer_id);
$cq->execute();
$res=$cq->get_result()->fetch_assoc();
if($res && $res['total']){
    $count = $res['total'];
}

/* Fetch Cart Items (UPDATED TO SUPPORT WASTE + PRODUCTS) */
$stmt = $conn->prepare("
SELECT 
cart.id,
COALESCE(products.name, zero_waste.product_name) AS name,
COALESCE(products.price, zero_waste.price) AS price,
cart.quantity
FROM cart
LEFT JOIN products ON cart.product_id = products.id
LEFT JOIN zero_waste ON cart.product_id = zero_waste.id
WHERE cart.customer_id=?
");

$stmt->bind_param("i",$customer_id);
$stmt->execute();
$result = $stmt->get_result();
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Your Cart</title>
<style>
#google_translate_element{
margin-right:15px;
}
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.header{
background:#2e7d32;
color:white;
padding:15px 25px;
display:flex;
justify-content:space-between;
align-items:center;
}
.header a{
color:white;
margin-left:15px;
text-decoration:none;
font-weight:500;
}
.container{padding:30px;}
table{
width:100%;
border-collapse:collapse;
background:#fff;
}
th,td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}
th{background:#f1f1f1;}
.total{
font-size:20px;
margin-top:20px;
text-align:right;
}
.btn{
background:#4CAF50;
color:white;
padding:10px 15px;
text-decoration:none;
border-radius:5px;
}
.delete{
background:#e53935;
padding:6px 10px;
border-radius:5px;
color:white;
text-decoration:none;
}
.delete:hover{background:#b71c1c;}
.actions{
display:flex;
justify-content:space-between;
margin-top:25px;
}
.continue{background:#757575;}
.checkout{background:#4CAF50;}
@media(max-width:600px){
.actions{
flex-direction:column;
gap:10px;
}
}
</style>
<script>
function googleTranslateElementInit() {
new google.translate.TranslateElement(
{
pageLanguage: 'en',
includedLanguages: 'en,te,hi',
layout: google.translate.TranslateElement.InlineLayout.SIMPLE
},
'google_translate_element'
);
}
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>
<body>
<div class="header">
<h2>🌾 AgroConnect</h2>
<div id="google_translate_element"></div>
<div>
<a href="customer.php">Home</a>
<a href="cart.php">Cart (<?= $count ?>)</a>
<a href="my_orders.php">My Orders</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="container">
<h2>🛒 Your Cart</h2>

<table>
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()):
$subtotal = $row['price'] * $row['quantity'];
$total += $subtotal;
?>
<tr>
<td><?= htmlspecialchars($row['name']) ?></td>
<td>₹<?= $row['price'] ?></td>
<td><?= $row['quantity'] ?></td>
<td>₹<?= $subtotal ?></td>
<td>
<a class="delete" 
href="?delete=<?= $row['id'] ?>" 
onclick="return confirm('Remove this item?')">
Delete
</a>
</td>
</tr>
<?php endwhile; ?>

</table>

<div class="total">
<strong>Total: ₹<?= $total ?></strong>
</div>

<br>

<div class="actions">
<a class="btn continue" href="customer.php">← Continue Shopping</a>
<a class="btn checkout" href="checkout.php">Proceed to Checkout →</a>
</div>

</div>
</body>
</html>