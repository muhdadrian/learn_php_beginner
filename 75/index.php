<?php
//we are going to do update function in this lesson
//we can call another file by using either require or include. The function is same even there's slight different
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

	<!-- first step is by creating the link below  -->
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

	<tr>
		<td><?= $i; ?></td>
		<td>
			<a href="">edit</a> | 
			<a href="">delete</a>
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