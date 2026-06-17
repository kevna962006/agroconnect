<?php
session_start();
include 'db/connection.php';

$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM products WHERE id='$id'");

header("Location: farmer.php");
?>