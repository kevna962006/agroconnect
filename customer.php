<?php
session_start();
include 'db/connection.php';
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}
$cid = $_SESSION['uid'];

/* ADD TO CART */
if(isset($_POST['add_to_cart'])){
    $pid = intval($_POST['product_id']);
    $qty = max(1, intval($_POST['quantity']));
    $stmt = $conn->prepare("SELECT quantity FROM products WHERE id=?");
    $stmt->bind_param("i",$pid);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res && $qty <= $res['quantity']){
        $check = $conn->prepare("SELECT id,quantity FROM cart WHERE customer_id=? AND product_id=?");
        $check->bind_param("ii",$cid,$pid);
        $check->execute();
        $cRes = $check->get_result();
        if($cRes->num_rows){
            $row = $cRes->fetch_assoc();
            $newQty = $row['quantity'] + $qty;
            $update = $conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
            $update->bind_param("ii",$newQty,$row['id']);
            $update->execute();
        }else{
            $insert = $conn->prepare("INSERT INTO cart(customer_id,product_id,quantity) VALUES(?,?,?)");
            $insert->bind_param("iii",$cid,$pid,$qty);
            $insert->execute();
        }
    }
}

/* ADD WASTE TO CART */
if(isset($_POST['add_waste_cart'])){
    $wid = intval($_POST['waste_id']);
    $qty = max(1, intval($_POST['quantity']));
    $stmt = $conn->prepare("SELECT quantity FROM zero_waste WHERE id=?");
    $stmt->bind_param("i",$wid);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res && $qty <= $res['quantity']){
        $insert = $conn->prepare("INSERT INTO cart(customer_id,product_id,quantity) VALUES(?,?,?)");
        $insert->bind_param("iii",$cid,$wid,$qty);
        $insert->execute();
    }
}

/* IMAGE MAPPING FUNCTION */
function getVegImage($name){
$name = strtolower(trim($name));
if(strpos($name,'tomato')!==false || strpos($name,'tamoto')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/8/88/Bright_red_tomato_and_cross_section02.jpg";
if(strpos($name,'potato')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/a/ab/Patates.jpg";
if(strpos($name,'onion')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/2/25/Onion_on_White.JPG";
if(strpos($name,'garlic')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/2/2c/Single_Head_of_Garlic.jpg";
if(strpos($name,'spinach')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/0/0c/Spinach_leaves.jpg";
if(strpos($name,'cauliflower')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/2/2f/Cauliflower.JPG";
if(strpos($name,'brinjal')!==false || strpos($name,'eggplant')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/7/7f/Aubergine.jpg";
if(strpos($name,'mango')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/9/90/Hapus_Mango.jpg";
if(strpos($name,'guava')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/0/02/Guava_ID.jpg";
if(strpos($name,'rice')!==false)
return "https://upload.wikimedia.org/wikipedia/commons/6/6f/Rice_grains_%28IRRI%29.jpg";
return "https://upload.wikimedia.org/wikipedia/commons/6/6f/Vegetables.jpg";
}

/* CART COUNT */
$cq=$conn->prepare("SELECT SUM(quantity) t FROM cart WHERE customer_id=?");
$cq->bind_param("i",$cid);
$cq->execute();
$cartCount=$cq->get_result()->fetch_assoc()['t'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Customer Dashboard | AgroConnect</title>

<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f9;}
.header{background:#2e7d32;color:white;padding:15px 25px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;}
.header a{color:white;margin-left:15px;text-decoration:none;font-weight:500;}
.container{max-width:1200px;margin:auto;padding:30px;}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:15px;}
.card{background:white;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.08);overflow:hidden;}
.card img{width:100%;height:140px;object-fit:cover;}
.card-body{padding:10px;}
.price{color:#2e7d32;font-weight:bold;font-size:16px;}
.btn{background:#4CAF50;color:white;padding:8px 12px;border:none;border-radius:6px;cursor:pointer;}
.btn-orange{background:#ff9800;}
.subs{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:40px;}
.sub-card{background:white;padding:20px;border-radius:10px;text-align:center;box-shadow:0 6px 18px rgba(0,0,0,0.1);}
.compare-section{background:#fff3e0;padding:15px 25px;display:flex;justify-content:space-between;align-items:center;}
</style>

<script>
function googleTranslateElementInit() {
new google.translate.TranslateElement(
{
pageLanguage: 'en',
includedLanguages: 'en,te,hi'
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

<div class="compare-section">
📊 Compare market prices before you buy vegetables
<a href="https://agmarknet.gov.in/home" target="_blank" class="btn-orange btn">Compare</a>
</div>

<div class="container">

<h2>📦 Vegetable Basket Subscription</h2>

<div class="subs">
<div class="sub-card">
<img src="images/weekly.jpg">
<h3>Weekly Basket</h3>
<a href="weekly_subscription.php" class="btn-orange btn">Customize</a>
</div>

<div class="sub-card">
<img src="images/monthly.jpg">
<h3>Monthly Basket</h3>
<a href="monthly_subscription.php" class="btn-orange btn">Customize</a>
</div>
</div>

<h2>🥦 Fresh Farmer Products</h2>

<div class="grid">
<?php
$p=$conn->query("SELECT * FROM products ORDER BY id DESC");
while($row=$p->fetch_assoc()):
?>
<div class="card">
<img src="<?= getVegImage($row['name']) ?>">
<div class="card-body">
<h3><?= htmlspecialchars($row['name']) ?></h3>
<p class="price">₹ <?= $row['price'] ?></p>
<p>Available: <?= $row['quantity'] ?></p>

<form method="POST">
<input type="hidden" name="product_id" value="<?= $row['id'] ?>">
<input type="number" name="quantity" value="1" min="1" max="<?= $row['quantity'] ?>" style="width:60px;">
<br><br>
<button class="btn" name="add_to_cart">Add</button>
</form>

</div>
</div>
<?php endwhile; ?>
</div>

<h2 style="margin-top:40px;">♻ Waste Deals</h2>

<div class="grid">
<?php
$w=$conn->query("SELECT * FROM zero_waste ORDER BY id DESC");
while($row=$w->fetch_assoc()):
?>
<div class="card">
<img src="images/waste.jpg">
<div class="card-body">
<h3><?= htmlspecialchars($row['product_name']) ?></h3>
<p class="price">₹ <?= $row['price'] ?></p>
<p>Qty: <?= $row['quantity'] ?></p>

<form method="POST">
<input type="hidden" name="waste_id" value="<?= $row['id'] ?>">
<input type="number" name="quantity" value="1" min="1" max="<?= $row['quantity'] ?>" style="width:60px;">
<br><br>
<button class="btn" name="add_waste_cart">Add</button>
</form>

</div>
</div>
<?php endwhile; ?>
</div>

</div>
</body>
</html>