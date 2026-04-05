<?php
include '../db.php';

$cid=$_POST['cid'];
$pid=$_POST['pid'];

mysqli_query($conn,
"INSERT INTO PREREQUISITE VALUES
('$cid','$pid')");

header("Location:view.php");
?>