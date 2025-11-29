<?php
//to use session
session_start();

//if there is no login, kick the user back to the login page
if(!isset($_SESSION["login"])){
	header("Location: login.php");
	exit;
}

require 'function.php';

if(isset($_POST["submit"])) {

	//to check the content of $_POST when the button is clicked after its type replaced from text to file
	//the die; -> the script after $_POST will not be executed. 
	//for clean code click View Page Source
	//var_dump($_POST); die;

	//var_dump($_POST); 
	//var_dump($_FILES); 
	//die; //when you check in View Page Source for photo detail, it is as if it's gone. In fact, it's not handled by $_POST any longer but by $_FILES. The array in the above is $_POST, while at below is $_FILES.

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
<!-- to enable the form below to organize photo file, add enctype attribute  -->
<!-- the form as if has two courses: for string, it will be organized by $_POST and for file, it will be organized by $_FILES, but it must have enctype first to make it happened -->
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
				<!-- change the data type below from text to file to organize photo file-->
				<input type="file" name="photo" id="photo">
			</li>
			<li>
				<button type="submit" name="submit">Update Data!</button>
			</li>
		</ul>
	</form>
</body>
</html>