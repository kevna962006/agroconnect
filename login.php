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

/* ---------- TRANSLATE ---------- */
function translateText($text,$target){
    $url="https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=".$target."&dt=t&q=".urlencode($text);
    $res=file_get_contents($url);
    $data=json_decode($res,true);
    return $data[0][0][0];
}
function __($text){
    return $_SESSION['lang']=="en" ? $text : translateText($text,$_SESSION['lang']);
}

/* ---------- LOGIN ATTEMPTS ---------- */
if(!isset($_SESSION['attempts'])){
    $_SESSION['attempts']=0;
}
if($_SESSION['attempts']>=5){
    die("Too many attempts. Try later.");
}

/* ---------- LOGIN ---------- */
if(isset($_POST['login'])){
    $input = $_POST['contact'] ?? '';
    $pass  = $_POST['password'] ?? '';

    if(empty($input) || empty($pass)){
        $error = "Please fill all fields";
    } else {

        // ✅ EMAIL OR PHONE LOGIN
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR phone=?");
        $stmt->bind_param("ss",$input,$input);
        $stmt->execute();
        $res = $stmt->get_result();

        if($res->num_rows > 0){
            $user = $res->fetch_assoc();

            if(password_verify($pass,$user['password'])){
                // ✅ SUCCESS LOGIN
                $_SESSION['attempts']=0;
                session_regenerate_id(true);

                $_SESSION['uid']  = $user['id'];
                $_SESSION['role'] = $user['role'];

                if($user['role']=="farmer"){
                    header("location:farmer.php");
                }else{
                    header("location:customer.php");
                }
                exit;

            } else {
                $_SESSION['attempts']++;
                $error = "Wrong Password";
            }

        } else {
            $_SESSION['attempts']++;
            $error = "User not found";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login | AgroConnect</title>

<style>
body{
margin:0;
font-family:'Segoe UI';
background:linear-gradient(120deg,#4CAF50,#1b5e20);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}
.card{
width:360px;
padding:30px;
background:white;
border-radius:10px;
text-align:center;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}
input{
width:100%;
padding:10px;
margin:10px 0;
border-radius:6px;
border:1px solid #ccc;
}
button{
width:100%;
padding:10px;
background:#4CAF50;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}
button:hover{
background:#2e7d32;
}
.error{color:red;}
</style>

</head>
<body>

<div class="card">
<h2>🌱 AgroConnect</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="post">
<input name="contact" type="text" placeholder="Email or Phone Number" required>
<input name="password" type="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<a href="register.php">Create Account</a>

</div>

</body>
</html>