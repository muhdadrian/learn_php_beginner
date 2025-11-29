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

//find($keyword) capture the data sent by 'post keyword in index.php 
//name = '$keyword' below is string | name = '$keyword' is not flexible, as you must find the exact same name
//to be flexible in searching - there's keyword in SQL -> LIKE. If we use LIKE we can add a wildcard(%), whatever after adrian, the result will be displayed for example Adrian Nandu, Adrian James, Adrian Mustafa etc. 
//with wildcard even you type ad, it will search the front ad name, while the next (behind), whatever it is.
//but if you type ian name, it will not be displayed as there is not ian on the front name. So, add another wildcard (%) at the front
//query below will result in associative array
//the result of find function will be returned back to the $student variable in index.php under isset
//OR - means you can search based on the rest of the details

function find($keyword){
	$query = "SELECT * FROM student 
						WHERE 
						name LIKE '%$keyword%' OR
						srn LIKE '%$keyword%' OR
						email LIKE '%$keyword%' OR
						faculty LIKE '%$keyword%' 
					
						
	";
	return query($query);
}
?>

