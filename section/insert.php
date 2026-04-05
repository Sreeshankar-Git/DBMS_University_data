<?php
include '../db.php';

$sid=$_POST['sid'];
$cid=$_POST['cid'];
$sem=$_POST['sem'];
$year=$_POST['year'];
$inst=$_POST['inst'];

mysqli_query($conn,
"INSERT INTO SECTION VALUES
('$sid','$cid','$sem','$year','$inst')");

header("Location:view.php");
?>