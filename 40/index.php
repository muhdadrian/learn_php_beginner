<?php 

// Add another student
// the main array is numeric, while the array inside the main one is associative array

$students = [
	["name" => "Adrian Nandu",
	"matric no" => "08040506",
	"faculty" => "Computer Science",
	"email" => "adriannandu@gmail.com"],
	["name" => "Sarah Sophia Adrian", "matric no" => "08040456", "faculty" => "Medical School", "email" => "sarahsophia@alazhar.edu"],
];

//to display sarah's email
//echo $students[1]["email"];

//to display sarah's faculty
echo $students[1]["faculty"];

?>


