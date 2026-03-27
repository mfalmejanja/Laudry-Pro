<?php
session_start();
$conn = new mysqli("localhost","root","","laundry_db");
$error = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM admins WHERE username='$username' AND password=PASSWORD('$password')");

    if($result->num_rows > 0){
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="style.css">
<style>
    
.btn {
    display: inline-block;
    padding: 12px 25px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    margin: 5px 0;
    text-align: center;
}

.home-btn {
    background: #2c7be5;
    color: white;
}

.home-btn:hover {
    opacity: 0.85;
}

body{background:#f5f6fa; display:flex; justify-content:center; align-items:center; height:100vh;}
.login-card{background:white; padding:30px; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); width:350px; text-align:center;}
.login-card h2{margin-bottom:20px;}
.login-card input{width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc;}
.login-card button{width:100%; padding:12px; background:#2c7be5; color:white; border:none; border-radius:6px; cursor:pointer;}
.login-card .error{color:red; margin-bottom:10px;}
</style>
</head>
<body>

<div class="login-card">
<h2>Admin Login</h2>
<?php if($error!=""){echo "<div class='error'>$error</div>";} ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>
<a href="index.html" class="btn home-btn">Home</a>
</div>

</body>
</html>