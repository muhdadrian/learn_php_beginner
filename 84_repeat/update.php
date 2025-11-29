<?php

require 'function.php';

if(isset($_POST["submit"])) {
	

		if(update($_POST) > 0){
			echo "
			<script>
			alert('Data has been updated!');
			document.location.href = 'index.php';
			</script>
			";
		}else {
			echo "
			<script>
			alert('Data failed to be updated!');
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
	<title>Update student data</title>
</head>
<body>
	<h1>Update student data</h1>

	<form action="" method="post" enctype="multipart/form-data">
		<ul>
			<li>
				<label for="name">Name :</label>
				<input type="text" name="name" id="name" required>
			</li>
			<li>
				<label for="srn">SRN :</label>
				<input type="text" name="srn" id="srn">
			</li>
			<li>
				<label for="email">Email :</label>
				<input type="text" name="email" id="email">
			</li>
			<li>
				<label for="faculty">Faculty :</label>
				<input type="text" name="faculty" id="faculty">
			</li>
			<li>
				<label for="photo">Photo :</label>
				<input type="file" name="photo" id="photo">
			</li>
			<li>
				<button type="submit" name="submit">Update Data!</button>
			</li>
		</ul>
	</form>
</body>
</html>