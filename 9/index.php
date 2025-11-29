<?php
//for
//for($i = 0; $i < 5; $i++){
	//echo "Hello World!";
	//echo "Hello World! <br>";
//}

//while
// $i = 0;
// while($i < 5){
// 	echo "Hello World! <br>";
// $i++; //don't forget this increment, lest it will loop infinitely
// }
//if $i = 10, the code will not be executed

//do while
$i = 0;
do { 
	echo "Hello World! <br>";
$i++;
} while ($i < 5 );
//in do while, when condition is false, the code will be executed once, then it is checked by while, if it is false, it will stop.
//for example $i = 10; -> this code will be executed once, but after it is checked $i < 5 (means 10 < 5) it then stopped due to false condition
?>