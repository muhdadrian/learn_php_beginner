<?php

//to use session
session_start();

//if there is no login, kick the user back to the login page
if(!isset($_SESSION["login"])){
	header("Location: login.php");
	exit;
}

require 'function.php';

$student = query("SELECT * FROM student");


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
	<style>
		.loader {
			width: 40px;
			position: absolute;
			top: 131px;
			z-index: -1;
			display: none;
		}

		@media print {
			.logout, .update, .find-form, .action {
				display: none;
			}

		}
	</style>

</head>
<body>

	<a href="logout.php" class="logout">Logout</a> | <a href="print.php" target="_blank">Print</a>
	
	<h1>Student Registration</h1>

	<a href="update.php" class="update">Update student data</a>
	<br><br>

	<form action="" method="post" class="find-form">
		<!-- ajax - id="keyword" -->
		<input type="text" name="keyword" size="40" autofocus placeholder="Type search keyword..." autocomplete="off" id="keyword">
<!-- ajax - id="find-button" -->
		<button type="submit" name="find" id="find-button">Find!</button>

		<img src="img/load.gif" class="loader">

	</form>
<br>
<!-- div below for ajax -->
<div id="container">
	<table border="1" cellpadding="10" cellspacing="0">

	<tr>
		<th>No.</th>
		<th class="action">Action</th>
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
		<td class="action">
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
	</div>
	<!-- CDN Google (jQuery) -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

	<script src="js/script.js">

	</script>
</body>
</html>