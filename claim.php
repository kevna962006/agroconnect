<?php
session_start();
include 'db/connection.php';

$id=$_GET['id'];
$cid=$_SESSION['uid'];

mysqli_query($conn,"UPDATE zero_waste SET status='CLAIMED' WHERE id='$id'");

mysqli_query($conn,
"INSERT INTO orders(customer_id,product_id,quantity,status)
 VALUES('$cid','0','1','Zero Waste')");

header("location:customer.php");
?>