<?php

//to delete data go to <a href="">delete</a>

require 'function.php';
$student = query("SELECT * FROM student");
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Page</title>
</head>
<body>
	<h1>Student Registration</h1>

	<a href="update.php">Update student data</a>
	<br><br>

	<table border="1" cellpadding="10" cellspacing="0">

	<tr>
		<th>No.</th>
		<th>Action</th>
		<th>Photo</th>
		<th>SRN</th>
		<th>Name</th>
		<th>Email</th>
		<th>Faculty</th>
	</tr>

<?php $i = 1; ?>
	<?php foreach($student as $row) : ?>

		<!-- to alert user before deleting, use confirm() function at below, which is a JS pop up-->
	<tr>
		<td><?= $i; ?></td>
		<td>
			<a href="edit.php?id=<?= $row["id"]; ?>">edit</a>  
			<a href="delete.php?id=<?= $row["id"]; ?>" onclick="return confirm('Are you sure?')">delete</a>
		</td>
		<?php $i++; ?>

		<td><img src="img/<?= $row["photo"]; ?>" width="50"></td>
		<td><?= $row["srn"]; ?></td>
		<td><?= $row["name"]; ?></td>
		<td><?= $row["email"]; ?></td>
		<td><?= $row["faculty"]; ?></td>
	</tr>

	<?php endforeach; ?>

	</table>
</body>
</html>