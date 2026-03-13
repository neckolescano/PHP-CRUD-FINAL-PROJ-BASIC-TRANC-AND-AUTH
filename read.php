<?php
require 'db.php';
require 'functions.php';
checkLogin();

$stmt=$pdo->query("SELECT * FROM enrollments ORDER BY id DESC");
$rows=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

<h2>Student Enrollment List</h2>

<a href="create.php">Add Student</a>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Course</th>
<th>Year</th>
<th>Action</th>
</tr>

<?php foreach($rows as $row): ?>

<tr>

<td><?= $row['id'] ?></td>
<td><?= $row['student_name'] ?></td>
<td><?= $row['course'] ?></td>
<td><?= $row['year_level'] ?></td>

<td>

<a href="update.php?id=<?= $row['id']?>">Edit</a> |
<a href="delete.php?id=<?= $row['id']?>"
onclick="return confirm('Delete this student?')">Delete</a>

</td>

</tr>

<?php endforeach; ?>

</table>

<div class="nav-links">
<a href="dashboard.php">Back to Dashboard</a>
</div>

</div>

</body>
</html>