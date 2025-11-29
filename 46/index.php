<?php

//Global Variable

$x = 10; 

function displayX(){
	//to get the variable value outside this function - use keyword global
	//the global keyword will search for variable x outside this function. If there is variable x, then it will use it
	global $x;   
	echo $x; 
}

displayX(); 
?>