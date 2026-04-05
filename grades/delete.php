<?php
include '../db.php';

$sid=$_GET['sid'];
$sec=$_GET['sec'];

mysqli_query($conn,
"DELETE FROM GRADE_REPORT
WHERE student_id='$sid'
AND section_id='$sec'");

header("Location:view.php");
?>