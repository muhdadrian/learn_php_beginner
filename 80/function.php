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
	//htmlspecialchars() - to prevent hacker from filling unwanted characters into the input 
	//the <script>VIRUS</script> filled in email input for example will not be executed, but being added into database  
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
?>

