<?php
include '../db.php';

mysqli_query($conn,
"DELETE FROM COURSE WHERE course_id='$_GET[id]'");

header("Location:view.php");
?>