<?php
session_start();
include 'db/connection.php';

/* CHECK LOGIN */
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

$fid = $_SESSION['uid'];
$message = "";

/* INSERT ZERO WASTE PRODUCT */
if(isset($_POST['add'])){

    $name  = trim($_POST['name']);
    $qty   = intval($_POST['qty']);
    $price = floatval($_POST['price']);

    if($name != "" && $qty > 0 && $price >= 0){

        $stmt = mysqli_prepare($conn,
        "INSERT INTO zero_waste (farmer_id, product_name, quantity, price, posted_on)
         VALUES (?, ?, ?, ?, CURDATE())");

        mysqli_stmt_bind_param($stmt,"isid",$fid,$name,$qty,$price);

        if(mysqli_stmt_execute($stmt)){
            $message = "✅ Product posted successfully!";
        }else{
            $message = "❌ Database error. Try again.";
        }

        mysqli_stmt_close($stmt);
    }
    else{
        $message = "❌ Please fill all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Zero Waste Product | AgroConnect</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
margin:0;
font-family:'Segoe UI',sans-serif;
background:#f5f7f6;
}

/* HEADER */

.header{
background:#2e7d32;
color:white;
padding:15px 30px;
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
}

.logo{
font-size:20px;
font-weight:bold;
}

.nav a{
color:white;
text-decoration:none;
margin-left:15px;
font-size:14px;
}

.nav a:hover{
text-decoration:underline;
}

/* CENTER CONTAINER */

.container{
display:flex;
justify-content:center;
align-items:center;
height:85vh;
padding:20px;
}

/* CARD */

.card{
width:420px;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 6px 20px rgba(0,0,0,0.12);
animation:fadeIn .4s ease;
}

.card h2{
margin-top:0;
color:#2e7d32;
}

/* INPUTS */

.card input{
width:100%;
padding:12px;
margin:12px 0;
border-radius:6px;
border:1px solid #ccc;
font-size:15px;
}

.card input:focus{
border-color:#4CAF50;
outline:none;
}

/* BUTTON */

.card button{
width:100%;
padding:12px;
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
}

/* MESSAGE */

.msg{
margin-bottom:15px;
padding:10px;
border-radius:6px;
background:#e8f5e9;
color:#2e7d32;
font-size:14px;
}

/* ERROR MESSAGE */

.error{
background:#ffebee;
color:#c62828;
}

/* ANIMATION */

@keyframes fadeIn{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body>

<!-- HEADER -->

<div class="header">
<div class="logo">🌱 AgroConnect</div>

<div class="nav">
<a href="farmer.php">Dashboard</a>
<a href="logout.php">Logout</a>
</div>
</div>

<!-- CENTER FORM -->

<div class="container">

<div class="card">

<h2>♻ Zero Waste Product</h2>

<?php if($message!=""){ ?>
<div class="msg"><?php echo $message; ?></div>
<?php } ?>

<form method="post">

<input type="text" name="name"
placeholder="Product Name (e.g., Extra Tomatoes)" required>

<input type="number" name="qty"
placeholder="Quantity Available" min="1" required>

<input type="number" step="0.01" name="price"
placeholder="Low Price (₹)" min="0" required>

<button type="submit" name="add">Post Product</button>

</form>

</div>
</div>

</body>
</html>