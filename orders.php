<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['uid'];

/* ACCEPT ORDER */
if(isset($_POST['accept_order'])){
    $order_id = $_POST['order_id'];
    $delivery_date = $_POST['delivery_date'];
    $delivery_time = $_POST['delivery_time'];

    // prevent past dates
    if($delivery_date >= date('Y-m-d')){
        mysqli_query($conn,"
            UPDATE orders 
            SET status='Accepted',
                delivery_date='$delivery_date',
                delivery_time='$delivery_time',
                farmer_id='$id'
            WHERE id='$order_id'
        ");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

<style>
body{font-family:'Segoe UI';background:#f5f7f6;margin:0;}
.header{background:#2e7d32;color:white;padding:18px 30px;display:flex;justify-content:space-between;align-items:center;}
.container{max-width:1100px;margin:auto;padding:30px;}
.card{background:white;padding:20px;border-radius:10px;}
table{width:100%;border-collapse:collapse;}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:center;}
.btn{padding:8px 14px;border:none;border-radius:6px;color:white;background:#4CAF50;cursor:pointer;}
.add{background:#4CAF50;}
.zero{background:#ff9800;}
.logout{background:#e53935;}
</style>

</head>
<body>

<div class="header">
<h2>🌱 Farmer Dashboard</h2>
<div>
<a href="farmer.php" class="btn add">Dashboard</a>
<a href="add_product.php" class="btn add">Add Product</a>
<a href="add_zero.php" class="btn zero">Zero Waste</a>
<a href="orders.php" class="btn" style="background:#3949ab;">My Orders</a>
<a href="logout.php" class="btn logout">Logout</a>
</div>
</div>

<div class="container">
<div class="card">

<table>
<tr>
<th>Customer</th>
<th>Product</th>
<th>Quantity</th>
<th>Status</th>
<th>Delivery</th>
<th>Action</th>
</tr>

<?php
$orderQuery = mysqli_query($conn,"
SELECT * FROM orders 
WHERE farmer_id='$id' 
   OR farmer_id IS NULL
ORDER BY id DESC
");

if(mysqli_num_rows($orderQuery)>0){
while($row=mysqli_fetch_assoc($orderQuery)){
?>

<tr>
<td><?= htmlspecialchars($row['customer_name'] ?? 'Customer') ?></td>
<td><?= htmlspecialchars($row['product_name']) ?></td>
<td><?= $row['quantity'] ?></td>
<td><?= $row['status'] ?></td>

<td>
<?php
if(!empty($row['delivery_date'])){
echo $row['delivery_date']." ".$row['delivery_time'];
}else{
echo "Not Set";
}
?>
</td>

<td>
<?php if($row['status']!="Accepted"){ ?>
<form method="POST">

<input type="hidden" name="order_id" value="<?= $row['id'] ?>">

<input 
type="date" 
name="delivery_date" 
min="<?= date('Y-m-d') ?>" 
required>

<input type="time" name="delivery_time" required>

<br><br>

<button class="btn" name="accept_order">Accept</button>

</form>

<?php } else { ?>

✔ Accepted

<?php } ?>
</td>

</tr>

<?php 
} 
}else{
?>

<tr>
<td colspan="6">No orders yet</td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>