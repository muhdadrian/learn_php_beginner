<?php

$conn = mysqli_connect("localhost", "root", "", "phpbasic");

if(isset($_POST["submit"])) {
	$name = $_POST["name"];
	$srn = $_POST["srn"];
	$email = $_POST["email"];
	$faculty = $_POST["faculty"];
	$photo = $_POST["photo"];

	$query = "INSERT INTO student 
						VALUES
						(NULL,'$name', '$srn', '$email', '$faculty', '$photo')"; 

	mysqli_query($conn, $query);

	//var_dump(mysqli_affected_rows($conn)); //try and error by deleting one of the single quote in $query variable for example '$photo - then try to correct it again. If you check in the database, the data already being inserted after filling the form and clicking the submit button (after the correction is made).


	//to check whether the data is already being inserted or not
	if(mysqli_affected_rows($conn) > 0){
		echo "Success!";
	} else {
		echo "Failed!";
		echo "<br>";
		echo mysqli_error($conn);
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

	<!-- we leave the action below empty so that the data will be sent to this page itself-->
	<form action="" method="post">
		<ul>
			<li>
				<label for="name">Name :</label>
				<input type="text" name="name" id="name">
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
				<input type="text" name="photo" id="photo">
			</li>
			<li>
				<button type="submit" name="submit">Update Data!</button>
			</li>
		</ul>
	</form>
</body>
</html>