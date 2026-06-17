<?php
session_start();
include 'db/connection.php';

/* Check Login */
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

/* Add Product */
if(isset($_POST['add'])){
    $name  = trim($_POST['name']);
    $price = trim($_POST['price']);
    $qty   = trim($_POST['qty']);
    $fid   = $_SESSION['uid'];

    if($name != "" && $price > 0 && $qty > 0){

        /* CHECK IF PRODUCT EXISTS */
        $check = $conn->prepare("SELECT id, quantity FROM products WHERE farmer_id=? AND name=?");
        $check->bind_param("is",$fid,$name);
        $check->execute();
        $res = $check->get_result();

        if($res->num_rows > 0){
            /* UPDATE EXISTING PRODUCT */
            $row = $res->fetch_assoc();
            $newQty = $row['quantity'] + $qty;

            $update = $conn->prepare("UPDATE products SET quantity=?, price=? WHERE id=?");
            $update->bind_param("idi",$newQty,$price,$row['id']);
            $update->execute();
        }else{
            /* INSERT NEW PRODUCT */
            $stmt = $conn->prepare("INSERT INTO products (farmer_id,name,price,quantity) VALUES (?,?,?,?)");
            $stmt->bind_param("isdi",$fid,$name,$price,$qty);
            $stmt->execute();
        }

        header("Location: farmer.php?success=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Product</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* Reset */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}
/* Background */
body{
    background:linear-gradient(120deg,#e8f5e9,#c8e6c9);
    min-height:100vh;
}
/* Header */
.header{
    background:#2e7d32;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.header h1{
    font-size:22px;
}
.header a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-size:15px;
    transition:.3s;
}
.header a:hover{
    color:#a5d6a7;
}
/* Center Container */
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
}
/* Card */
.card{
    width:420px;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    animation:fadeIn .5s ease;
}
.card h2{
    text-align:center;
    color:#2e7d32;
    margin-bottom:20px;
}
/* Inputs */
.card label{
    font-size:14px;
    color:#555;
}
.card input{
    width:100%;
    padding:12px;
    margin:8px 0 18px 0;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:15px;
    transition:.3s;
}
.card input:focus{
    border-color:#4CAF50;
    box-shadow:0 0 6px rgba(76,175,80,.4);
    outline:none;
}
/* Button */
.card button{
    width:100%;
    padding:13px;
    background:#4CAF50;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}
.card button:hover{
    background:#1b5e20;
    transform:scale(1.02);
}
/* Animation */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
/* Responsive */
@media(max-width:500px){
    .card{
        width:100%;
    }
}
</style>
</head>
<body>

<div class="header">
    <h1>🌱 AgroConnect - Farmer Panel</h1>
    <div>
        <a href="farmer.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2>Add New Product</h2>
        <form method="post">
            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Price (₹)</label>
            <input type="number" name="price" step="0.01" required>

            <label>Quantity (Kg / Units)</label>
            <input type="number" name="qty" required>

            <button type="submit" name="add">➕ Add Product</button>
        </form>
    </div>
</div>

</body>
</html>