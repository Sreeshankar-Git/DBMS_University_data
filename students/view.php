<?php
include '../db.php';
include '../navbar.php';

$result = mysqli_query($conn,"SELECT * FROM STUDENT");
?>

<div class="container">

<h2>Students</h2>

<a href="add.php"><button>Add Student</button></a>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Major</th>
<th>Level</th>
<th>Age</th>
<th>Action</th>
</tr>
<link rel="stylesheet" href="../style.css">
<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?=$row['student_id']?></td>
<td><?=$row['name']?></td>
<td><?=$row['major']?></td>
<td><?=$row['level']?></td>
<td><?=$row['age']?></td>

<td>
<a href="update.php?id=<?=$row['student_id']?>">Update</a> |
<a href="delete.php?id=<?=$row['student_id']?>">Delete</a>
</td>
</tr>

<?php } ?>

</table>
</div>