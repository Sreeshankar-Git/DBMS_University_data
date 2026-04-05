<?php
include '../db.php';

$id=$_POST['id'];
$name=$_POST['name'];
$major=$_POST['major'];
$level=$_POST['level'];
$age=$_POST['age'];

mysqli_query($conn,
"INSERT INTO STUDENT VALUES('$id','$name','$major','$level','$age')");

header("Location:view.php");
?>