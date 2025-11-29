<?php
//connect to DBMS
$conn = mysqli_connect("localhost", "root", "", "phpbasic");

if(isset($_POST["submit"])) {
	//to capture data from each element in form
	$name = $_POST["name"];
	$srn = $_POST["srn"];
	$email = $_POST["email"];
	$faculty = $_POST["faculty"];
	$photo = $_POST["photo"];

	//query insert data (three methods below will work)
	$query = "INSERT INTO student 
						VALUES
						(NULL,'$name', '$srn', '$email', '$faculty', '$photo')"; 

//OR,

// $query = "INSERT INTO student 
// VALUES
// (0,'$name', '$srn', '$email', '$faculty', '$photo')"; 

//OR,

	// $query = "INSERT INTO student (name, srn, email, faculty, photo) VALUES ('$name', '$srn', '$email', '$faculty', '$photo')";

	mysqli_query($conn, $query);

	//to check if there's error please go to 77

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