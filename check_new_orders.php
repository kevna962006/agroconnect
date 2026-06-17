<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['uid'])){
    exit();
}

$id = $_SESSION['uid'];

$q = mysqli_query($conn,"
SELECT id FROM orders
WHERE farmer_id IS NULL
AND seen = 0
ORDER BY id DESC
LIMIT 1
");

if(mysqli_num_rows($q) > 0){

    $row = mysqli_fetch_assoc($q);
    $order_id = $row['id'];

    // mark as seen
    mysqli_query($conn,"
        UPDATE orders 
        SET seen = 1 
        WHERE id='$order_id'
    ");

    echo "new";
}else{
    echo "none";
}
?>