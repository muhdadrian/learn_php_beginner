<?php
$x = 10; //Local variable for index.php

function displayX(){
	$x = 20;
	echo $x; //Local Variable for inside this function only
}

displayX(); //20
echo "<br>";
echo $x; //10
?>