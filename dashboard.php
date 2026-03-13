<?php
require 'functions.php';
checkLogin();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

<h2>Student Enrollment Dashboard</h2>

<p>Welcome <b><?php echo $_SESSION['user']; ?></b></p>

<?php
if(isset($_COOKIE['last_login'])){
echo "<p>Last Login: ".$_COOKIE['last_login']."</p>";
}
?>

<div class="nav-links">

<a href="create.php">Add Student</a>
<a href="read.php">View Students</a>
<a href="logout.php">Logout</a>

</div>

</div>

</body>
</html>