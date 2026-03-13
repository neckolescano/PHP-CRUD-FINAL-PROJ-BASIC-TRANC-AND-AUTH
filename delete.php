<?php
require 'db.php';
require 'functions.php';
checkLogin();

$id=$_GET['id'];

$stmt=$pdo->prepare("DELETE FROM enrollments WHERE id=:id");
$stmt->execute([':id'=>$id]);

redirectPage("read.php");