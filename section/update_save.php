<?php
include '../db.php';

$sid=$_POST['sid'];
$cid=$_POST['cid'];
$sem=$_POST['sem'];
$year=$_POST['year'];
$inst=$_POST['inst'];

mysqli_query($conn,
"UPDATE SECTION SET
course_id='$cid',
semester='$sem',
year='$year',
instructor='$inst'
WHERE section_id='$sid'");

header("Location:view.php");
?>