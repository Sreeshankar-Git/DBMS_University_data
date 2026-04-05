<?php
include '../db.php';

$id=$_GET['id'];

mysqli_query($conn,
"DELETE FROM SECTION WHERE section_id='$id'");

header("Location:view.php");
?>