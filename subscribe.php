<?php
session_start();
include 'db/connection.php';

$fid = $_GET['fid'];
$price = $_GET['price'];
$cid = $_SESSION['uid'];

if(isset($_POST['type'])){

$type = $_POST['type'];
$final_price = ($type=='weekly') ? $price*0.9 : $price*3.5;

$stmt = mysqli_prepare($conn,
"INSERT INTO subscriptions(customer_id,farmer_id,type,price,start_date)
 VALUES(?,?,?,?,CURDATE())");

mysqli_stmt_bind_param($stmt,"iisd",$cid,$fid,$type,$final_price);
mysqli_stmt_execute($stmt);

echo "Subscribed Successfully <a href='customer.php'>Back</a>";
exit;
}
?>

<form method="post">
<h3>Select Plan</h3>
<select name="type">
<option value="weekly">Weekly</option>
<option value="monthly">Monthly</option>
</select>
<button>Confirm</button>
</form>