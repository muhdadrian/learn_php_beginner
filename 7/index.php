<?php
//Operators (There are many operators in PHP):
//1. Arithmetic (+ - * / %)
//echo 1 + 1;
// $x = 10;
// $y = 20;
// echo $x * $y;

//2. String concatenation
// . (its operator is fullstop or period) - in JS its operator is +
// $first_name = "Adrian";
// $last_name = "Nandu";
// echo $first_name . " " . $last_name;

//3. Assignment
// =, +=, -=, *=, /=, %=, .=
/*
$x = 1;
$x = 5;
echo $x;
*/

/*
$x = 1;
$x += 5; //try minus to output -4
echo $x;
*/

/*
$name = "Adrian";
$name .= " ";
$name .= "Nandu";
echo $name; 
*/

//4. Comparison
// <, >, <=, >=, ==, !=
//var_dump(1 < 5);
//var_dump(1 > 5);
//var_dump(1 == 5);
//var_dump(1 == "1");// the comparison operator does not check data type, but value or number

//5. Identity
// ===, !==
// to check data type use identity (use triple equal not double)
//var_dump(1 === "1");//it's data type is different

//6. Logic
// &&, ||, !
// Use for conditional

/*
$x = 10;
var_dump($x < 20 && $x % 2 == 0);
*/

/*
$x = 30;
var_dump($x < 20 && $x % 2 == 0);
*/

$x = 30;
var_dump($x < 20 || $x % 2 == 0);
?>