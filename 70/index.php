<?php
//to connect this index.php with MySQL Database
//MySQLi username as admin
//password let empty
//database name
//parameters: "hostname", "username", "", "phpbasic");
//In MAMP: the password is root
$conn = mysqli_connect("localhost", "root", "", "phpbasic"); //conn - connection

//query or fetch data from student table
$result = mysqli_query($conn, "SELECT * FROM student"); //two parameters: database connection and query 
//the select * from student can also be lowercase, but it's recommended to use the SQL syntax

//var_dump($result);// to check the data inside the database | its function also to check like try and except which produce bool result for example if we wrongly type SELECT * FROM student to SELECT * FROM students - which the second one has s in the end. 

//to really check error for example the unexpected s above - use conditional
// if(!$result){
// 	echo mysqli_error($conn);
// }

//fetch student data from object results. There are four methods to fetch the data:
//1. mysqli_fetch_row() - to return numeric array (index)
//2. mysqli_fetch_assoc() - to return associative array
//3. mysqli_fetch_array() - return both numeric and associative
//4. mysqli_fetch_object() - we are not going to use this. I

//mysqli_fetch_row($result);//the data is still in the memory and not yet displayed - put it in the variable below

// $student = mysqli_fetch_row($result);
// var_dump($student); //this will return only a student

// $student = mysqli_fetch_row($result);
// var_dump($student[3]);//to fetch a data in a student by using index 

//to fetch associative array
// $student = mysqli_fetch_assoc($result);
// var_dump($student);

//to fetch faculty
// $student = mysqli_fetch_assoc($result);
// var_dump($student["faculty"]);

//the weakness of this is the data being output in view page source is double. That's why you can fetch the same data by using associative and numeric array  
// $student = mysqli_fetch_array($result);
// var_dump($student);

// $student = mysqli_fetch_array($result);
// var_dump($student["faculty"]);//associative array

// $student = mysqli_fetch_array($result);
// var_dump($student[4]);// numeric array

// $student = mysqli_fetch_object($result);
// var_dump($student->name);//can try email etc

//CONCLUSION:
//It's recommended to use either mysqli_fetch_row() or mysqli_fetch_assoc(). Pak dhika prefers the second one as he's doing the table himself and he knows the fields' name.   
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