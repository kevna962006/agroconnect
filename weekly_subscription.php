<?php
session_start();
include 'db/connection.php';
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}
$cid = $_SESSION['uid'];

/* CART COUNT */
$count = 0;
$cq=$conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE customer_id=?");
$cq->bind_param("i",$cid);
$cq->execute();
$res=$cq->get_result()->fetch_assoc();
if($res && $res['total']){
    $count = $res['total'];
}

/* SUBSCRIBE */
if(isset($_POST['subscribe'])){
    $plan = $_POST['plan'];
    $products = $_POST['product'];
    $quantities = $_POST['quantity'];

    // 🔥 CHANGE: weight limit instead of item count
    $weight_limit = ($plan == "5") ? 5 : 10;

    $total_weight = array_sum($quantities);

    if($total_weight > $weight_limit){
        $msg="❌ Total weight exceeds {$weight_limit} kg limit";
    }else{
        $status = "Weekly Subscription ({$weight_limit} KG Limit)";
        $customer = $_SESSION['name'] ?? "Customer";

        foreach($products as $i=>$product){
            $qty = intval($quantities[$i]);
            if($qty > 0){
                $stmt=$conn->prepare("
                INSERT INTO orders(product_name,customer_name,quantity,status,customer_id)
                VALUES(?,?,?,?,?)
                ");
                $stmt->bind_param("sssii",
                    $product,
                    $customer,
                    $qty,
                    $status,
                    $cid
                );
                $stmt->execute();
            }
        }
        $msg="✅ Weekly Subscription Added!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Weekly Basket Plans</title>
<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.header{
background:#2e7d32;
color:white;
padding:15px 25px;
display:flex;
justify-content:space-between;
align-items:center;
}
.header a{
color:white;
margin-left:15px;
text-decoration:none;
}
#google_translate_element{
margin-right:15px;
}
.container{
max-width:800px;
margin:40px auto;
}
.plan-box{
display:flex;
gap:20px;
margin-bottom:25px;
}
.plan{
flex:1;
background:white;
padding:20px;
border-radius:12px;
text-align:center;
box-shadow:0 6px 18px rgba(0,0,0,0.1);
cursor:pointer;
border:2px solid transparent;
}
.plan.active{
border:2px solid #4CAF50;
}
.price{
font-size:20px;
font-weight:bold;
margin-top:10px;
}
.box{
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 6px 18px rgba(0,0,0,0.1);
}
.item{
display:flex;
gap:10px;
margin-top:10px;
}
.item select,
.item input{
padding:10px;
flex:1;
}
.add-btn{
background:#ff9800;
color:white;
border:none;
padding:8px 15px;
margin-top:10px;
border-radius:6px;
cursor:pointer;
}
.subscribe-btn{
background:#4CAF50;
color:white;
border:none;
padding:12px;
margin-top:15px;
border-radius:6px;
width:100%;
font-size:16px;
}
</style>

<script>
let selectedPlan = 5;

function choosePlan(plan){
    selectedPlan = plan;
    document.getElementById("plan").value = plan;
    document.querySelectorAll(".plan").forEach(p=>p.classList.remove("active"));
    document.getElementById("plan"+plan).classList.add("active");
}

function addItem(){
    let container = document.getElementById("items");
    let div = document.createElement("div");
    div.className="item";

    div.innerHTML = `
    <select name="product[]" required>
    <option value="">Select Vegetable</option>
    <?php
    $p=$conn->query("SELECT name FROM products");
    while($row=$p->fetch_assoc()){
        echo "<option>".$row['name']."</option>";
    }
    ?>
    </select>
    <input type="number" name="quantity[]" placeholder="Kg" required>
    `;

    container.appendChild(div);
}

/* 🔥 NEW VALIDATION */
function validateWeight(){
    let inputs = document.querySelectorAll('input[name="quantity[]"]');
    let total = 0;

    inputs.forEach(i=>{
        total += parseInt(i.value) || 0;
    });

    if(total > selectedPlan){
        alert("Total weight exceeds " + selectedPlan + " KG limit");
        return false;
    }
    return true;
}

function googleTranslateElementInit() {
new google.translate.TranslateElement(
{
pageLanguage: 'en',
includedLanguages: 'en,te,hi',
layout: google.translate.TranslateElement.InlineLayout.SIMPLE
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
<a href="cart.php">Cart (<?= $count ?>)</a>
<a href="my_orders.php">My Orders</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="container">
<h2>🥦 Choose Weekly Basket Plan</h2>

<div class="plan-box">
<div class="plan active" id="plan5" onclick="choosePlan(5)">
<h3>5 KG Plan</h3>
<p>Total vegetables up to 5 KG</p>
<div class="price">₹199 / week</div>
</div>

<div class="plan" id="plan10" onclick="choosePlan(10)">
<h3>10 KG Plan</h3>
<p>Total vegetables up to 10 KG</p>
<div class="price">₹349 / week</div>
</div>
</div>

<div class="box">
<form method="POST" onsubmit="return validateWeight()">
<input type="hidden" name="plan" id="plan" value="5">

<div id="items">
<div class="item">
<select name="product[]" required>
<option value="">Select Vegetable</option>
<?php
$p=$conn->query("SELECT name FROM products");
while($row=$p->fetch_assoc()){
echo "<option>".$row['name']."</option>";
}
?>
</select>
<input type="number" name="quantity[]" placeholder="Kg" required>
</div>
</div>

<button type="button" class="add-btn" onclick="addItem()">+ Add Vegetable</button>

<button class="subscribe-btn" name="subscribe">
Subscribe Weekly Basket
</button>

</form>

<?php if(isset($msg)) echo "<p style='text-align:center;'>$msg</p>"; ?>
</div>
</div>

</body>
</html>