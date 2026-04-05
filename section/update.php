<?php
include '../db.php';
include '../navbar.php';

$id=$_GET['id'];

$data=mysqli_query($conn,
"SELECT * FROM SECTION WHERE section_id='$id'");

$row=mysqli_fetch_assoc($data);
?>

<div class="container">

<h2>Update Section</h2>

<form action="update_save.php" method="post">

<input type="hidden" name="sid" value="<?=$row['section_id']?>">

Course ID:<br>
<input name="cid" value="<?=$row['course_id']?>"><br>

Semester:<br>
<input name="sem" value="<?=$row['semester']?>"><br>

Year:<br>
<input name="year" value="<?=$row['year']?>"><br>

Instructor:<br>
<input name="inst" value="<?=$row['instructor']?>"><br><br>

<button>Update</button>

</form>
</div>