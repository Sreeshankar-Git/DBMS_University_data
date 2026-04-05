<?php
include '../db.php';

$id=$_POST['id'];
$name=$_POST['name'];
$major=$_POST['major'];
$level=$_POST['level'];
$age=$_POST['age'];

mysqli_query($conn,
"UPDATE STUDENT SET
name='$name',
major='$major',
level='$level',
age='$age'
WHERE student_id=$id");

header("Location:view.php");
?>