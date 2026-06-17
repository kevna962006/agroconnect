<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db/connection.php';

if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

$cid = $_SESSION['uid'];

/* CART COUNT */
$cartCount = 0;
$cq=$conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE customer_id=?");
$cq->bind_param("i",$cid);
$cq->execute();
$res=$cq->get_result()->fetch_assoc();
if($res && $res['total']){
    $cartCount = $res['total'];
}

$today = date("Y-m-d");
$todayDelivery = false;
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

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

.container{
max-width:1100px;
margin:auto;
padding:30px;
}

.card{
background:white;
padding:20px;
border-radius:10px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

.ratebtn{
background:#ff9800;
color:white;
padding:6px 10px;
border-radius:6px;
text-decoration:none;
}

.today-delivery{
background:#e8f5e9;
font-weight:bold;
}

.delivered{
color:green;
font-weight:bold;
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
<a href="cart.php">Cart (<?= $cartCount ?>)</a>
<a href="my_orders.php">My Orders</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="container">
<div class="card">

<h2>📦 My Orders</h2>

<table>
<tr>
<th>Product</th>
<th>Qty</th>
<th>Status</th>
<th>Delivery</th>
<th>Rate</th>
</tr>

<?php
$q=$conn->prepare("
SELECT * FROM orders 
WHERE customer_id=? 
ORDER BY id DESC
");
$q->bind_param("i",$cid);
$q->execute();
$r=$q->get_result();

if(!$r->num_rows){
echo "<tr><td colspan='5'>No orders yet</td></tr>";
}

while($row=$r->fetch_assoc()):

$deliveryDate = $row['delivery_date'];
$isToday = ($deliveryDate == $today);
$isPast = ($deliveryDate < $today);

if($isToday) $todayDelivery = true;
?>

<tr class="<?= ($isToday || $isPast) ? 'today-delivery' : '' ?>">

<td><?= htmlspecialchars($row['product_name'] ?? '') ?></td>
<td><?= $row['quantity'] ?? 0 ?></td>

<td>
<?php
if($isToday){
echo "<span class='delivered'>Delivered</span>";
}
else if($isPast){
echo "<span class='delivered'>Completed</span>";
}
else if(($row['status'] ?? '') == "Accepted"){
echo "<span style='color:green;font-weight:bold;'>Accepted</span>";
}else{
echo "<span style='color:orange;'>Pending</span>";
}
?>
</td>

<td>
<?php
if(!empty($row['delivery_date'])){

if($isToday){
echo "<span class='delivered'>Today</span><br>".$row['delivery_time'];
}
else if($isPast){
echo "<span class='delivered'>Completed</span><br>".$row['delivery_time'];
}
else{
echo $row['delivery_date']." ".$row['delivery_time'];
}

}else{
echo "<span style='color:#888;'>Waiting</span>";
}
?>
</td>

<td>
<a class="ratebtn" href="rate.php?order=<?= $row['id'] ?>">Rate</a>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>
</div>

<?php if($todayDelivery): ?>
<script>
window.onload = function(){
let popup = document.createElement("div");
popup.innerHTML = "🚚 Today is your delivery day!";
popup.style.position="fixed";
popup.style.top="80px";
popup.style.right="20px";
popup.style.background="#2e7d32";
popup.style.color="white";
popup.style.padding="15px 20px";
popup.style.borderRadius="8px";
popup.style.fontWeight="bold";
popup.style.zIndex="9999";
popup.style.boxShadow="0 4px 12px rgba(0,0,0,0.2)";
document.body.appendChild(popup);

setTimeout(()=>{ popup.remove(); },5000);
}
</script>
<?php endif; ?>

</body>
</html>