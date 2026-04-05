<?php
include '../db.php';

mysqli_query($conn,
"UPDATE COURSE SET
course_name='$_POST[name]',
credits='$_POST[credits]',
department='$_POST[dept]'
WHERE course_id='$_POST[id]'");

header("Location:view.php");
?>