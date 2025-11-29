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
	$name = $data["name"];
	$srn = $data["srn"];
	$email = $data["email"];
	$faculty = $data["faculty"];
	$photo = $data["photo"];


	$query = "INSERT INTO student 
						VALUES
						(NULL,'$name', '$srn', '$email', '$faculty', '$photo')"; 

	mysqli_query($conn, $query);

	return mysqli_affected_rows($conn);
	                    
}
?>

