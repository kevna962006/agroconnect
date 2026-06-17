<?php
session_start();
include 'db/connection.php';

/* ---------- DEBUG (TEMP) ---------- */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/* ---------- LANGUAGE ---------- */
if(isset($_GET['lang'])){
    $_SESSION['lang'] = $_GET['lang'];
}
if(!isset($_SESSION['lang'])){
    $_SESSION['lang'] = "en";
}

function translateText($text,$target){
    $url = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=".$target."&dt=t&q=".urlencode($text);
    $response = file_get_contents($url);
    $result = json_decode($response,true);
    return $result[0][0][0];
}

function __($text){
    return $_SESSION['lang']=="en" ? $text : translateText($text,$_SESSION['lang']);
}

/* ---------- REGISTER ---------- */
if(isset($_POST['submit'])){
    $name  = trim($_POST['name']);
    $input = trim($_POST['contact']);
    $pass  = $_POST['password'];
    $role  = $_POST['role'];

    /* 🔐 PASSWORD VALIDATION */
    if(strlen($pass) < 8 ||
       !preg_match("/[A-Z]/",$pass) ||
       !preg_match("/[a-z]/",$pass) ||
       !preg_match("/[0-9]/",$pass)){
        $error = "Password must be 8+ chars, include Uppercase, Lowercase, Number";
    } else {

        /* 🔍 EMAIL OR PHONE */
        if(filter_var($input, FILTER_VALIDATE_EMAIL)){
            $email = $input;
            $phone = "";
        } elseif(preg_match("/^[0-9]{10}$/",$input)){
            $phone = $input;
            $email = "";
        } else {
            $error = "Enter valid Email or 10-digit Phone number";
        }

        if(!isset($error)){

            /* 🔍 CHECK DUPLICATE */
            $stmt = $conn->prepare("SELECT id FROM users WHERE email=? OR phone=?");
            $stmt->bind_param("ss",$email,$phone);
            $stmt->execute();
            $check = $stmt->get_result();

            if($check->num_rows > 0){
                $error = "User already exists";
            } else {

                /* 🔐 HASH PASSWORD */
                $hash = password_hash($pass, PASSWORD_DEFAULT);

                /* ✅ INSERT USER */
                $stmt = $conn->prepare("
                    INSERT INTO users(name,email,phone,password,role)
                    VALUES(?,?,?,?,?)
                ");

                $stmt->bind_param("sssss",$name,$email,$phone,$hash,$role);

                if($stmt->execute()){
                    $success = "Registration Successful";
                } else {
                    $error = "DB Error: " . $stmt->error;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register | AgroConnect</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:linear-gradient(120deg,#66bb6a,#1b5e20);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.card{
    width:380px;
    padding:35px;
    border-radius:14px;
    background:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
    text-align:center;
}
input,select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:12px;
    background:#4CAF50;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.success{color:green;}
.error{color:red;}
</style>

</head>
<body>

<div class="card">
<h2>🌱 AgroConnect</h2>
<h3>Register</h3>

<?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="post">
<input type="text" name="name" placeholder="Full Name" required>

<!-- EMAIL OR PHONE -->
<input type="text" name="contact" placeholder="Email or Phone Number" required>

<input type="password" name="password" placeholder="Password" required>

<select name="role">
<option value="farmer">Farmer</option>
<option value="customer">Customer</option>
</select>

<button name="submit">Register</button>
</form>

<a href="login.php">Go to Login</a>

</div>

</body>
</html>