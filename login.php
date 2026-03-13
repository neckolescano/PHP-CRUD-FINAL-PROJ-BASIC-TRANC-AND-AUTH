<?php
require 'db.php';
session_start();

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email=:email";
$stmt=$pdo->prepare($sql);
$stmt->execute([':email'=>$email]);

$user=$stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password,$user['password'])){

$_SESSION['user']=$user['name'];

setcookie("last_login",date("Y-m-d H:i:s"),time()+3600);

header("Location: dashboard.php");
exit();

}else{
echo "Invalid login";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

<h2>Login</h2>

<form method="POST">

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

<div class="nav-links">
<a href="register.php">Create Account</a>
</div>

</div>

</body>
</html>