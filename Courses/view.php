<?php
include '../db.php';
include '../navbar.php';

$result=mysqli_query($conn,"SELECT * FROM COURSE");
?>
<link rel="stylesheet" href="../style.css">
<div class="container">

<h2>Courses</h2>

<a href="add.php"><button>Add Course</button></a>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Credits</th>
<th>Department</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?=$row['course_id']?></td>
<td><?=$row['course_name']?></td>
<td><?=$row['credits']?></td>
<td><?=$row['department']?></td>

<td>
<a href="update.php?id=<?=$row['course_id']?>">Update</a> |
<a href="delete.php?id=<?=$row['course_id']?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</div>