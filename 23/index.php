<?php

//1. Old method before PHP 5.4:
$day = array("Monday", "Tuesday", "Wednesday");

//2. New method:
$month = ["January", "February", "March"]; 

$arr1 = [123, "word", false]; 

//to add new element in an array
var_dump($day); //to display the original array
$day[] = "Thursday";
$day[] = "Friday";// add another day
echo "<br>";
var_dump($day); //to display the updated one

?>