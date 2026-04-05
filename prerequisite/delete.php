<?php
include '../db.php';

$cid=$_GET['cid'];
$pid=$_GET['pid'];

mysqli_query($conn,
"DELETE FROM PREREQUISITE
WHERE course_id='$cid'
AND prereq_id='$pid'");

header("Location:view.php");
?>