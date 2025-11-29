<?php
//Associative Array:
//its definition is similar to numeric array except that its key is a string that we create on our own 

//Revision:
//Make array old method
$day = array("Monday", "Tuesday", "Wednesday");

//Make array new method
$month = ["January", "February", "March"];

//we can make array with different data types and we can add another array within the array
$arr = [100, "text", true];
//display an element in an array
echo $arr[0];
echo "<br>";

//to display array:
//debugging version for developer
var_dump($day); //Or,
echo "<br>";
print_r($month)// print recursive
//if print only with _r, it similar to echo


?>