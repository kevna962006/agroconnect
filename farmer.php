<?php
session_start();
include 'db/connection.php';

/* ---------- LANGUAGE ---------- */
if(isset($_GET['lang'])){
    $_SESSION['lang'] = $_GET['lang'];
}
if(!isset($_SESSION['lang'])){
    $_SESSION['lang'] = "en";
}
function translateText($text,$target){
    $url="https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=".$target."&dt=t&q=".urlencode($text);
    $res=file_get_contents($url);
    $data=json_decode($res,true);
    return $data[0][0][0];
}
function __($text){
    return $_SESSION['lang']=="en" ? $text : translateText($text,$_SESSION['lang']);
}

/* ---------- LOGIN CHECK ---------- */
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

$id = $_SESSION['uid'];

/* ---------- DELETE PRODUCT ---------- */
if(isset($_GET['delete_product'])){
    $pid = intval($_GET['delete_product']);
    mysqli_query($conn,"DELETE FROM products WHERE id='$pid' AND farmer_id='$id'");
    header("Location: farmer.php");
    exit();
}

/* ---------- UPDATE PRODUCT (EDIT SAVE) ---------- */
if(isset($_POST['update_product'])){
    $pid = intval($_POST['pid']);
    $name = $_POST['name'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    mysqli_query($conn,"
        UPDATE products 
        SET name='$name', price='$price', quantity='$qty'
        WHERE id='$pid' AND farmer_id='$id'
    ");

    header("Location: farmer.php");
    exit();
}

/* ---------- PROFILE IMAGE UPLOAD ---------- */
if(isset($_POST['upload_image']) && isset($_FILES['farmer_image'])){
    $img = time().'_'.$_FILES['farmer_image']['name'];
    $tmp = $_FILES['farmer_image']['tmp_name'];
    $path = "uploads/farmers/".$img;
    if(move_uploaded_file($tmp,$path)){
        mysqli_query($conn,"
            UPDATE users 
            SET farmer_image='$img' 
            WHERE id='$id'
        ");
    }
}

/* ---------- GET IMAGE ---------- */
$userImg = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT farmer_image, name FROM users WHERE id='$id'
"));
$profileImage = !empty($userImg['farmer_image']) 
    ? "uploads/farmers/".$userImg['farmer_image']
    : "https://cdn-icons-png.flaticon.com/512/149/149071.png";
$farmerName = $userImg['name'];

/* ---------- RATING ---------- */
$ratingQuery = mysqli_query($conn,"
    SELECT AVG(rating) as avg, COUNT(*) as total 
    FROM ratings 
    WHERE farmer_id='$id'
");
$ratingData  = mysqli_fetch_assoc($ratingQuery);
$avgRating   = $ratingData['avg'] ? round($ratingData['avg'],1) : 0;
$totalReviews= $ratingData['total'];

/* ---------- COUNTS ---------- */
$productCount = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total FROM products WHERE farmer_id='$id'
"));
$zeroCount = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total FROM zero_waste WHERE farmer_id='$id'
"));
$orderCount = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) as total 
    FROM orders 
    WHERE farmer_id = '$id'
"));
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Farmer Dashboard</title>
<style>
body{margin:0;font-family:'Segoe UI';background:#f5f7f6;}
.header{background:#2e7d32;color:white;padding:18px 30px;display:flex;justify-content:space-between;align-items:center;}
.btn{padding:8px 14px;border-radius:6px;text-decoration:none;color:white;margin-left:6px;font-size:14px;}
.btn:hover{opacity:0.9;}
.add{background:#4CAF50;}
.zero{background:#ff9800;}
.logout{background:#e53935;}
.analytics{background:#00897b;}
.orders{background:#3949ab;}
.container{max-width:1100px;margin:auto;padding:30px;}
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px;}
.stat-card{background:white;padding:20px;border-radius:10px;text-align:center;}
.dashboard{display:grid;grid-template-columns:300px 1fr;gap:20px;}
.card{background:white;padding:20px;border-radius:10px;margin-top:20px;}
.profile-img{width:120px;height:120px;border-radius:50%;object-fit:cover;display:block;margin:0 auto 10px;}
.upload-btn{background:#2e7d32;color:white;border:none;padding:6px 12px;border-radius:6px;cursor:pointer;margin-bottom:10px;display:inline-block;}
.file-input{display:none;}
table{width:100%;border-collapse:collapse;}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:center;}
.delete-btn{background:#e53935;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;font-size:12px;}
.edit-btn{background:#fb8c00;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;font-size:12px;}
</style>
</head>
<body>

<div class="header">
<h2>🌱 <?php echo __('Farmer Dashboard'); ?></h2>
<div>
<form method="get" style="display:inline;">
<select name="lang" onchange="this.form.submit()">
<option value="en" <?= $_SESSION['lang']=="en"?"selected":"" ?>>English</option>
<option value="hi" <?= $_SESSION['lang']=="hi"?"selected":"" ?>>हिंदी</option>
<option value="te" <?= $_SESSION['lang']=="te"?"selected":"" ?>>తెలుగు</option>
</select>
</form>
<a href="orders.php" class="btn orders">My Orders</a>
<a href="analytics.php" class="btn analytics">📊 My Performance</a>
<a href="add_product.php" class="btn add">Add Product</a>
<a href="add_zero.php" class="btn zero">Zero Waste</a>
<a href="logout.php" class="btn logout">Logout</a>
</div>
</div>

<div class="container">

<div class="stats">
<div class="stat-card"><h3><?= $productCount['total']; ?></h3><p>Products</p></div>
<div class="stat-card"><h3><?= $zeroCount['total']; ?></h3><p>Zero Waste</p></div>
<div class="stat-card"><h3><?= $avgRating; ?></h3><p>Rating</p></div>
<div class="stat-card"><h3><?= $orderCount['total']; ?></h3><p>Orders</p></div>
</div>

<div class="dashboard">

<div class="card" style="text-align:center;">
<img src="<?= $profileImage ?>" class="profile-img">
<h3><?= $farmerName ?></h3>
<form method="POST" enctype="multipart/form-data">
<input type="file" name="farmer_image" id="fileUpload" class="file-input" required>
<label for="fileUpload" class="upload-btn">Choose Photo</label>
<br><br>
<button type="submit" name="upload_image" class="upload-btn">Upload Photo</button>
</form>
<h3>⭐ Your Rating</h3>
<h2><?= $avgRating; ?>/5</h2>
<p><?= $totalReviews ?> Reviews</p>
</div>

<div>

<div class="card">
<h3>📊 Market Prices</h3>
<p>Check mandi prices for crops</p>
<a href="https://agmarknet.gov.in/home" target="_blank"
style="display:inline-block;padding:10px 15px;background:#2e7d32;color:white;text-decoration:none;border-radius:6px;">
View Market Prices
</a>
</div>

<div class="card">
<h3>Your Products</h3>
<table>
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Action</th>
</tr>

<?php
$q=mysqli_query($conn,"SELECT * FROM products WHERE farmer_id='$id'");
while($row=mysqli_fetch_assoc($q)){
?>

<?php if(isset($_GET['edit']) && $_GET['edit']==$row['id']){ ?>
<tr>
<form method="POST">
<td><input type="text" name="name" value="<?= $row['name'] ?>"></td>
<td><input type="number" step="0.01" name="price" value="<?= $row['price'] ?>"></td>
<td><input type="number" name="qty" value="<?= $row['quantity'] ?>"></td>
<td>
<input type="hidden" name="pid" value="<?= $row['id'] ?>">
<button type="submit" name="update_product" class="edit-btn">Save</button>
</td>
</form>
</tr>

<?php } else { ?>

<tr>
<td><?= $row['name'] ?></td>
<td>₹ <?= $row['price'] ?></td>
<td><?= $row['quantity'] ?></td>
<td>
<a class="edit-btn" href="?edit=<?= $row['id'] ?>">Edit</a>
<a class="delete-btn" href="?delete_product=<?= $row['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
</td>
</tr>

<?php } ?>
<?php } ?>

</table>
</div>

</div>
</div>
</div>

</body>
</html>