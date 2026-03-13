<?php
require 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql="INSERT INTO users(name,email,password)
VALUES(:name,:email,:password)";

$stmt=$pdo->prepare($sql);

$stmt->execute([
':name'=>$name,
':email'=>$email,
':password'=>$password
]);

header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

<h2>Register</h2>

<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Register</button>

</form>

<div class="nav-links">
<a href="login.php">Already have an account? Login</a>
</div>

</div>

</body>
</html>