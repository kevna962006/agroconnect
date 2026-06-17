<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit();
}

$fid = $_SESSION['uid'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Farmer Analytics</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.navbar{
background:#2e7d32;
}

.navbar a{
color:black !important;
}

.chart-box{
height:250px; /* smaller graphs */
}
</style>

</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
<div class="container">
<a class="navbar-brand text-white" href="farmer.php">🌱 Farmer Panel</a>

<div>
<a href="farmer.php" class="btn btn-light btn-sm">Dashboard</a>
<a href="orders.php" class="btn btn-light btn-sm">Orders</a>
<a href="analytics.php" class="btn btn-warning btn-sm">Analytics</a>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

</div>
</nav>

<div class="container mt-4">

<h2 class="mb-4">📊 My Performance</h2>

<!-- CARDS -->
<div class="row text-center">

<div class="col-md-4">
<div class="card p-3">
<h5>Total Orders</h5>
<h3 id="orders">0</h3>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h5>Total Sales</h5>
<h3 id="sales">₹0</h3>
</div>
</div>

<div class="col-md-4">
<div class="card p-3">
<h5>Products</h5>
<h3 id="products">0</h3>
</div>
</div>

</div>

<!-- GRAPHS (VERTICAL) -->
<div class="mt-4">

<!-- Orders Graph -->
<div class="card p-3 mb-4">
<h5>Orders by Product</h5>
<div class="chart-box">
<canvas id="ordersChart"></canvas>
</div>
</div>

<!-- Farmer Profile Graph -->
<div class="card p-3">
<h5>Farmer Profile Overview</h5>
<div class="chart-box">
<canvas id="profileChart"></canvas>
</div>
</div>

</div>

</div>

<script>
fetch('analytics_data.php')
.then(res => res.json())
.then(data => {

document.getElementById('orders').innerText = data.orders;
document.getElementById('sales').innerText = "₹" + data.sales;
document.getElementById('products').innerText = data.products;

/* ORDERS BAR GRAPH */
new Chart(document.getElementById('ordersChart'), {
type: 'bar',
data: {
labels: data.labels,
datasets: [{
label: 'Orders',
data: data.values,
backgroundColor: '#4CAF50'
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

/* FARMER PROFILE PIE GRAPH */
new Chart(document.getElementById('profileChart'), {
type: 'pie',
data: {
labels: ['Orders','Products','Sales'],
datasets: [{
data: [data.orders, data.products, data.sales],
backgroundColor:[
'#4CAF50',
'#2196F3',
'#FF9800'
]
}]
},
options:{
responsive:true,
maintainAspectRatio:false
}
});

});
</script>

</body>
</html>