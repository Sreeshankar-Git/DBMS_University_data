<?php
include '../db.php';
include '../navbar.php';

$result=mysqli_query($conn,"SELECT * FROM GRADE_REPORT");
?>
<link rel="stylesheet" href="../style.css">
<div class="container">

<h2>GRADE REPORT</h2>

<a href="add.php"><button>Add Grade</button></a>

<table>
<tr>
<th>Student ID</th>
<th>Section ID</th>
<th>Grade</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?=$row['student_id']?></td>
<td><?=$row['section_id']?></td>
<td><?=$row['grade']?></td>

<td>
<a href="update.php?sid=<?=$row['student_id']?>&sec=<?=$row['section_id']?>">Update</a> |
<a href="delete.php?sid=<?=$row['student_id']?>&sec=<?=$row['section_id']?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>
</div>