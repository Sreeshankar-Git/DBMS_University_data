<?php
include '../db.php';

$sid=$_POST['sid'];
$sec=$_POST['sec'];
$grade=$_POST['grade'];

mysqli_query($conn,
"INSERT INTO GRADE_REPORT VALUES
('$sid','$sec','$grade')");

header("Location:view.php");
?>