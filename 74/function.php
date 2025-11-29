<?php
//connect to database
$conn = mysqli_connect("localhost", "root", "", "phpbasic");

//to capture the parameter of query("SELECT * FROM student"); from index.php
function query($query){
	global $conn;//use conn variable above
	//result is cupboard
	$result = mysqli_query($conn, $query);
	//rows is a box to put the shirts
	$rows = [];
	//row is each shirt taken using looping
	while($row = mysqli_fetch_assoc($result)){
	//the box (rows) is filled by each shirt(row)
	$rows[] = $row;
	}
	//bring the box with shirts. No need to bring the cupboard anymore
	return $rows;//the rows is in associative array
}
?>