<?php

require 'function.php';

$id = $_GET["id"];

$std = query("SELECT * FROM student WHERE id=$id")[0];

if(isset($_POST["submit"])) {

		if(edit($_POST) > 0){
			echo "
			<script>
			alert('Data has been edited!');
			document.location.href = 'index.php';
			</script>
			";
		}else {
			echo "
			<script>
			alert('Data failed to be edited!');
			document.location.href = 'index.php';
			</script>
			";
		}
 }

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit student data</title>
</head>
<body>
	<h1>Edit student data</h1>

	<form action="" method="post" enctype="multipart/form-data">
		<!-- if the user wants to replace new photo, new photo will be uploaded. If not, the old one will remain  -->
		<input type="hidden" name="id" value="<?= $std["id"]; ?>">
		<input type="hidden" name="oldPhoto" value="<?= $std["photo"]; ?>">
		<ul>
			<li>
				<label for="name">Name :</label>
				<input type="text" name="name" id="name" required value="<?= $std["name"]; ?>">
			</li>
			<li>
				<label for="srn">SRN :</label>
				<input type="text" name="srn" id="srn" value="<?= $std["srn"]; ?>">
			</li>
			<li>
				<label for="email">Email :</label>
				<input type="text" name="email" id="email" value="<?= $std["email"]; ?>">
			</li>
			<li>
				<label for="faculty">Faculty :</label>
				<input type="text" name="faculty" id="faculty" value="<?= $std["faculty"]; ?>">
			</li>
			<li>
				<label for="photo">Photo :</label> <br>
				<img src="img/<?= $std['photo']; ?>" width="40"> <br>
				<!-- change the type from text to file below to enable the edit to  -->
				<!-- no need value as it's not a text field any longer -->
				<input type="file" name="photo" id="photo">
			</li>
			<li>
				<button type="submit" name="submit">Edit Data!</button>
			</li>
		</ul>
	</form>
</body>
</html>