<?php

//to search for student

require 'function.php';

//by default display
$student = query("SELECT * FROM student");

// ORDER BY id ASC - in ascending
//$student = query("SELECT * FROM student ORDER BY id ASC");

//in descending
//$student = query("SELECT * FROM student ORDER BY id DESC");

//specific srn
//$student = query("SELECT * FROM student WHERE srn = '08040506'");

//if there's no student based on random input:
//$student = query("SELECT * FROM student WHERE srn = 'asdfd'");

//when find button is clicked
//find is based on the name="find" in button
if(isset($_POST["find"])){
	$student = find($_POST["keyword"]);
}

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

	<!-- action to be filled with address where the data will be sent. If empty, the data will be return back to this page/file -->
	<form action="" method="post">

	<!-- autofocus means the input is active automatically. try refresh the URL -->
	<!-- autocomplete="off" means to erase the history in the input -->
		<input type="text" name="keyword" size="40" autofocus placeholder="Type search keyword..." autocomplete="off">
		<!-- why name="find" instead of name="submit". So that it's logic to find when the button is clicked -->
		<button type="submit" name="find">Find!</button>

	</form>
<br>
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