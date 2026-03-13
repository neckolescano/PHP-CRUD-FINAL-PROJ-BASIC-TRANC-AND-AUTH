<?php
require 'db.php';
require 'functions.php';
checkLogin();

$id=$_GET['id'];

$stmt=$pdo->prepare("SELECT * FROM enrollments WHERE id=:id");
$stmt->execute([':id'=>$id]);
$data=$stmt->fetch();

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['student_name'];
$course=$_POST['course'];
$year=$_POST['year_level'];

if(!validatePositiveNumber($year)){
    die("Invalid Year Level. It must be a positive number.");
}

$sql="UPDATE enrollments
SET student_name=:name, course=:course, year_level=:year
WHERE id=:id";

$stmt=$pdo->prepare($sql);

$stmt->execute([
':name'=>$name,
':course'=>$course,
':year'=>$year,
':id'=>$id
]);

redirectPage("read.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

<h2>Edit Student</h2>

<form method="POST">

<label>Student Name</label>
<input type="text" name="student_name" value="<?= $data['student_name']?>">

<label>Course</label>
<input type="text" name="course" value="<?= $data['course']?>">

<label>Year Level</label>
<input type="number" name="year_level" required min="1" value="<?= $data['year_level']?>">

<button type="submit">Update</button>

</form>

<div class="nav-links">
<a href="read.php">Back</a>
</div>

</div>

</body>
</html>