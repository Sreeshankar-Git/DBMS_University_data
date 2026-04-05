<?php
include '../db.php';

$id=$_GET['id'];
$data=mysqli_query($conn,"SELECT * FROM COURSE WHERE course_id='$id'");
$row=mysqli_fetch_assoc($data);
?>

<form action="update_save.php" method="post">

<input type="hidden" name="id" value="<?=$row['course_id']?>">

Name:<input name="name" value="<?=$row['course_name']?>"><br>
Credits:<input name="credits" value="<?=$row['credits']?>"><br>
Department:<input name="dept" value="<?=$row['department']?>"><br>

<button>Update</button>
</form>