<?php
session_start();
include 'db/connection.php';
$cid=$_SESSION['uid'];

$q=mysqli_query($conn,"SELECT * FROM subscriptions WHERE customer_id='$cid' AND status='ACTIVE'");

echo "<h2>My Subscriptions</h2>";

while($s=mysqli_fetch_assoc($q)){

$next = date('Y-m-d',strtotime($s['start_date'].' +7 days'));

echo "<div style='border:1px solid #4CAF50;padding:10px;margin:10px'>";
echo "Plan: ".$s['type']."<br>";
echo "Next Delivery: ".$next."<br>";
echo "Price: ₹".$s['price']."<br>";
echo "<a href='cancel.php?id=".$s['id']."'>Cancel</a>";
echo "</div>";
}
?>