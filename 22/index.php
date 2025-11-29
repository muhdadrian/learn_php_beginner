<?php

//1. Old method:
$day = array("Monday", "Tuesday", "Wednesday");

//2. New method:
$month = ["January", "February", "March"]; 

$arr1 = [123, "word", false]; 

//to add new element in an array
var_dump($day); //to display the original array
$day[] = "Thursday";
echo "<br>";
var_dump($day); //to display the updated one

?>