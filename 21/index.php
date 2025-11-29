<?php
//Array = a variable that contains some values | can contain many values
//Elements in array can contain different data types such as int, str and bool
//it's a key value pairs
//the key is its index started from 0, 

//2 ways to make array:

//1. Old method:
$day = array("Monday", "Tuesday", "Wednesday");//values in array called elements | put double quotes for string and no need for integer

//2. New method:
$month = ["January", "February", "March"]; //

$arr1 = [123, "word", false]; //you can mix between int, str and bool in array elements

//to display array - it's different compared to variable
//to display variable use echo

//to display array:
//use var_dump() / print_r()

var_dump($day); //for clean code: right click and view page source 
echo "<br>";

print_r($month);// in view page source - the display is much simpler which displayed only the key(index) and value pair
echo "<br>";

//to display an element in an array - we can use echo
echo $arr1[0];
echo "<br>";
echo $month[1];

?>