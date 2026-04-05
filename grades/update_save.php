<?php
include '../db.php';

$sid=$_POST['sid'];
$sec=$_POST['sec'];
$grade=$_POST['grade'];

mysqli_query($conn,
"UPDATE GRADE_REPORT SET
grade='$grade'
WHERE student_id='$sid'
AND section_id='$sec'");

header("Location:view.php");
?>