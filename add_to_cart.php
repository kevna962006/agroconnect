session_start();
include 'db/connection.php';

$pid = $_GET['id'];

$stmt = $conn->prepare("SELECT name,price FROM products WHERE id=?");
$stmt->bind_param("i",$pid);
$stmt->execute();
$res = $stmt->get_result();
$p = $res->fetch_assoc();

if(!isset($_SESSION['cart'][$pid])){
    $_SESSION['cart'][$pid] = [
        'name' => $p['name'],
        'price' => $p['price'],
        'qty' => 1
    ];
}else{
    $_SESSION['cart'][$pid]['qty']++;
}

header("Location: cart.php");