<?php
include '../db.php';

$id=$_GET['id'];

mysqli_query($conn,
"DELETE FROM STUDENT WHERE student_id=$id");

header("Location:view.php");
?>