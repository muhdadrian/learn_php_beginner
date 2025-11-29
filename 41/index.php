<?php 

//to make another associative array inside an element in the main numeric array - "results" => [90, 80, 100] 

$students = [
	["name" => "Adrian Nandu",
	"matric no" => "08040506",
	"faculty" => "Computer Science",
	"email" => "adriannandu@gmail.com"],
	["name" => "Sarah Sophia Adrian", "matric no" => "08040456", "faculty" => "Medical School", "email" => "sarahsophia@alazhar.edu",
	"results" => [90, 80, 100]
],
];

//to display the result 80
echo $students[1]["results"][1];

?>


