<?php

$conn = mysqli_connect("localhost", "root", "", "phpbasic");


function query($query){
	global $conn;
	$result = mysqli_query($conn, $query);
	$rows = [];
	while($row = mysqli_fetch_assoc($result)){
	$rows[] = $row;
	}
	return $rows;
}

function update($data){
	global $conn;
	$name = htmlspecialchars($data["name"]);
	$srn = htmlspecialchars($data["srn"]);
	$email = htmlspecialchars($data["email"]) ;
	$faculty = htmlspecialchars($data["faculty"]);
	$photo = htmlspecialchars($data["photo"]) ;


	$query = "INSERT INTO student 
						VALUES
						(NULL,'$name', '$srn', '$email', '$faculty', '$photo')"; 

	mysqli_query($conn, $query);

	return mysqli_affected_rows($conn);                 
}

function delete($id){
	global $conn;
	mysqli_query($conn, "DELETE FROM student WHERE id = $id");

	return mysqli_affected_rows($conn);
}

//this function similar to update above
function edit($data){
	global $conn;

	//the id need not the htmlspecialchars as the id is not input by user
	$id = $data["id"];
	$name = htmlspecialchars($data["name"]);
	$srn = htmlspecialchars($data["srn"]);
	$email = htmlspecialchars($data["email"]) ;
	$faculty = htmlspecialchars($data["faculty"]);
	$photo = htmlspecialchars($data["photo"]) ;


	$query = "UPDATE student SET
				   name = '$name',
					 srn = '$srn',
					 email = '$email',
					 faculty = '$faculty',
					 photo = '$photo'
					 WHERE id = $id
	"; 

//execute the query
	mysqli_query($conn, $query);

	return mysqli_affected_rows($conn);  
}
?>

