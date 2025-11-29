<?php
$conn = mysqli_connect("localhost", "root", "", "phpbasic"); 

$result = mysqli_query($conn, "SELECT * FROM student"); 

// while($student = mysqli_fetch_assoc($result)){
// 	var_dump($student["name"]);
// }

while($student = mysqli_fetch_assoc($result)){
	var_dump($student);
} //you can view page source to view the data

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

	<tr>
		<td>1</td>
		<td>
			<a href="">edit</a> | 
			<a href="">delete</a>
		</td>
		<td><img src="img/adrian.jpg" width="50"></td>
		<td>08040506</td>
		<td>Adrian Nandu</td>
		<td>adrian@mit.edu</td>
		<td>Computer Science</td>
	</tr>

	</table>
</body>
</html>