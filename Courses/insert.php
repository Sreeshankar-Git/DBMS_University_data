<?php
include '../db.php';

mysqli_query($conn,
"INSERT INTO COURSE VALUES(
'$_POST[id]',
'$_POST[name]',
'$_POST[credits]',
'$_POST[dept]'
)");

header("Location:view.php");
?>