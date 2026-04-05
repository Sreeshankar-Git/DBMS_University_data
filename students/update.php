<?php
include '../db.php';

$id=$_GET['id'];

$data=mysqli_query($conn,
"SELECT * FROM STUDENT WHERE student_id=$id");

$row=mysqli_fetch_assoc($data);
?>

<form action="update_save.php" method="post">

<input type="hidden" name="id" value="<?=$row['student_id']?>">

Name:
<input name="name" value="<?=$row['name']?>"><br>

Major:
<input name="major" value="<?=$row['major']?>"><br>

Level:
<input name="level" value="<?=$row['level']?>"><br>

Age:
<input name="age" value="<?=$row['age']?>"><br>

<button>Update</button>

</form>