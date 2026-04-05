<?php
include '../db.php';
include '../navbar.php';

$result=mysqli_query($conn,"SELECT * FROM PREREQUISITE");
?>
<link rel="stylesheet" href="../style.css">
<div class="container">

<h2>PREREQUISITE TABLE</h2>

<a href="add.php"><button>Add Prerequisite</button></a>

<table>
<tr>
<th>Course ID</th>
<th>Prerequisite Course</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?=$row['course_id']?></td>
<td><?=$row['prereq_id']?></td>

<td>
<a href="delete.php?cid=<?=$row['course_id']?>&pid=<?=$row['prereq_id']?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>