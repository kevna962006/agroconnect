<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AgroConnect | Smart Farming Platform</title>
<link rel="stylesheet" href="css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
margin:0;
font-family:Arial, Helvetica, sans-serif;
background:#f5f7f6;
}

/* NAVBAR */

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
background:#2e7d32;
padding:12px 30px;
color:white;
flex-wrap:wrap;
}

.nav-left a{
color:white;
text-decoration:none;
margin-right:20px;
font-weight:500;
}

.nav-left a:hover{
text-decoration:underline;
}

.nav-center a{
margin:0 6px;
padding:8px 16px;
border-radius:5px;
text-decoration:none;
font-size:14px;
}

.login{background:white;color:#2e7d32;}
.register{background:#ff9800;color:white;}
.logout{background:#d32f2f;color:white;}
.dash{background:#2196f3;color:white;}

.nav-right{
display:flex;
align-items:center;
gap:15px;
font-size:18px;
font-weight:bold;
}

/* HERO */

.hero{
background:url('https://images.unsplash.com/photo-1500382017468-9049fed747ef') center/cover;
height:70vh;
display:flex;
align-items:center;
justify-content:center;
color:white;
text-align:center;
}

.hero-content{
background:rgba(0,0,0,0.55);
padding:40px;
border-radius:10px;
}

.hero h1{
font-size:42px;
margin-bottom:10px;
}

.hero p{
font-size:18px;
margin-bottom:20px;
}

.main-btn{
background:#4CAF50;
color:white;
padding:12px 25px;
text-decoration:none;
border-radius:6px;
margin:5px;
}

.main-btn:hover{
background:#2e7d32;
}

.outline{
background:transparent;
border:2px solid white;
}

/* CONTENT */

.content{
max-width:1100px;
margin:auto;
padding:40px 20px;
}

.section{
animation:fade 0.5s ease;
}

@keyframes fade{
from{opacity:0;}
to{opacity:1;}
}

/* FEATURES */

.feature-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:20px;
margin-top:25px;
}

.feature-card{
background:white;
padding:22px;
border-radius:8px;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
text-align:center;
transition:0.3s;
}

.feature-card:hover{
transform:translateY(-5px);
}

.feature-card h3{
color:#2e7d32;
}

/* CONTACT */

.contact-box{
background:white;
padding:25px;
border-radius:8px;
box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

/* FOOTER */

footer{
background:#1b5e20;
color:white;
text-align:center;
padding:15px;
margin-top:40px;
}

</style>

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="nav-left">
<a href="#" onclick="showSection('home')">Home</a>
<a href="#" onclick="showSection('about')">About</a>
<a href="#" onclick="showSection('features')">Features</a>
<a href="#" onclick="showSection('contact')">Contact</a>
</div>

<div class="nav-center">

<?php if(isset($_SESSION['uid'])) { ?>
<a href="farmer.php" class="dash">Dashboard</a>
<a href="logout.php" class="logout">Logout</a>
<?php } else { ?>
<a href="login.php" class="login">Login</a>
<a href="register.php" class="register">Register</a>
<?php } ?>

</div>

<div class="nav-right">
🌱 AgroConnect
<div id="google_translate_element"></div>
</div>

</div>

<!-- HERO -->

<section class="hero">

<div class="hero-content">

<h1>Connecting Farmers & Customers</h1>

<p>
Buy fresh farm products directly from farmers and support sustainable agriculture.
</p>

<a href="register.php" class="main-btn">Get Started</a>
<a href="login.php" class="main-btn outline">Login</a>

</div>

</section>

<!-- CONTENT -->

<div class="content">

<!-- HOME -->

<section id="home" class="section">

<h2>Welcome to AgroConnect 🌱</h2>

<p>
AgroConnect is a smart agricultural marketplace where farmers can sell their
fresh produce directly to customers without middlemen.
This ensures fair prices for farmers and affordable fresh food for customers.
</p>

</section>

<!-- ABOUT -->

<section id="about" class="section" style="display:none;">

<h2>About AgroConnect</h2>

<p style="line-height:1.7">

AgroConnect is a digital agricultural marketplace designed to connect farmers 
directly with customers. Traditional supply chains involve multiple middlemen 
which reduce farmer profits and increase customer prices.

Our platform removes these barriers by allowing farmers to list their produce 
online and sell directly to consumers. Customers benefit from fresher produce 
and transparent pricing.

AgroConnect also promotes sustainability through a **Zero-Waste system**, where 
farmers can sell surplus or slightly imperfect produce at lower prices instead 
of wasting it.

In addition, our platform introduces **Weekly Basket Subscriptions**, allowing 
customers to receive regular deliveries of fresh farm produce. A **Farmer Rating 
System** helps maintain quality and trust between buyers and farmers.

</p>

</section>

<!-- FEATURES -->

<section id="features" class="section" style="display:none;">

<h2>Platform Features</h2>

<div class="feature-grid">

<div class="feature-card">
<h3>🌾 Farmer Marketplace</h3>
<p>Farmers list and sell products directly to customers.</p>
</div>

<div class="feature-card">
<h3>🥬 Fresh Produce</h3>
<p>Customers receive fresh farm products without middlemen.</p>
</div>

<div class="feature-card">
<h3>💰 Fair Pricing</h3>
<p>Farmers get better profits and customers pay fair prices.</p>
</div>

<div class="feature-card">
<h3>📦 Order Management</h3>
<p>Farmers can manage and accept customer orders easily.</p>
</div>

<div class="feature-card">
<h3>♻ Zero Waste Products</h3>
<p>Farmers can sell surplus or imperfect produce at lower prices.</p>
</div>

<div class="feature-card">
<h3>⭐ Farmer Rating System</h3>
<p>Customers can rate farmers based on product quality and reliability.</p>
</div>

<div class="feature-card">
<h3>🧺 Weekly Basket Subscription</h3>
<p>Customers can subscribe to receive fresh vegetable baskets every week.</p>
</div>

<div class="feature-card">
<h3>📅 Monthly Basket Subscription</h3>
<p>Customers can choose monthly delivery plans for regular fresh produce.</p>
</div>

</div>

</section>

<!-- CONTACT -->

<section id="contact" class="section" style="display:none;">

<h2>Contact Us</h2>

<div class="contact-box">

<p><b>Email:</b> agroconnect@gmail.com</p>
<p><b>Phone:</b> +91 9876543210</p>
<p><b>Location:</b> India</p>

</div>

</section>

</div>

<!-- FOOTER -->

<footer>
<p>© <?php echo date("Y"); ?> AgroConnect | All Rights Reserved</p>
</footer>

<!-- SECTION SWITCH -->

<script>

function showSection(id){

let sections=document.querySelectorAll('.section');

sections.forEach(sec=>{
sec.style.display="none";
});

document.getElementById(id).style.display="block";

}

</script>

<!-- GOOGLE TRANSLATE -->

<script>

function googleTranslateElementInit() {
new google.translate.TranslateElement(
{
pageLanguage:'en',
includedLanguages:'en,hi,te'
},
'google_translate_element'
);
}

</script>

<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>