<?php
include '../db.php';
include '../navbar.php';

$result=mysqli_query($conn,"SELECT * FROM SECTION");
?>
<link rel="stylesheet" href="../style.css">
<div class="container">

<h2>SECTION TABLE</h2>

<a href="add.php"><button>Add Section</button></a>

<table>
<tr>
<th>Section ID</th>
<th>Course ID</th>
<th>Semester</th>
<th>Year</th>
<th>Instructor</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?=$row['section_id']?></td>
<td><?=$row['course_id']?></td>
<td><?=$row['semester']?></td>
<td><?=$row['year']?></td>
<td><?=$row['instructor']?></td>

<td>
<a href="update.php?id=<?=$row['section_id']?>">Update</a> |
<a href="delete.php?id=<?=$row['section_id']?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>
</div>