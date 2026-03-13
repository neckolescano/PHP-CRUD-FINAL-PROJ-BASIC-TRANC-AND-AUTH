<?php
require 'db.php';
require 'functions.php';
checkLogin();

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['student_name'];
$course=$_POST['course'];
$year=$_POST['year_level'];

if(!validatePositiveNumber($year)){
    die("Invalid Year Level. It must be a positive number.");
}

$sql="INSERT INTO enrollments(student_name,course,year_level)
VALUES(:name,:course,:year)";

$stmt=$pdo->prepare($sql);

$stmt->execute([
':name'=>$name,
':course'=>$course,
':year'=>$year
]);

redirectPage("read.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

<h2>Add Student</h2>

<form method="POST">

<label>Student Name</label>
<input type="text" name="student_name" required>

<label>Course</label>
<input type="text" name="course" required>

<label>Year Level</label>
<input type="number" name="year_level" required min="1">

<button type="submit">Save</button>

</form>

<div class="nav-links">
<a href="dashboard.php">Back</a>
</div>

</div>

</body>
</html>