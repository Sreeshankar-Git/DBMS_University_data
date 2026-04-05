<?php
include '../db.php';
include '../navbar.php';

$sid=$_GET['sid'];
$sec=$_GET['sec'];

$data=mysqli_query($conn,
"SELECT * FROM GRADE_REPORT
WHERE student_id='$sid'
AND section_id='$sec'");

$row=mysqli_fetch_assoc($data);
?>

<div class="container">

<h2>Update Grade</h2>

<form action="update_save.php" method="post">

<input type="hidden" name="sid" value="<?=$row['student_id']?>">
<input type="hidden" name="sec" value="<?=$row['section_id']?>">

Grade:<br>
<input name="grade" value="<?=$row['grade']?>"><br><br>

<button>Update</button>

</form>

</div>