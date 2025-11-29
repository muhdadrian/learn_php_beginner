<?php

//Seven Variables of Superglobals owned by PHP:

//$_GET - this is variable
//$_POST - this is variable
//$_REQUEST - this is variable
//$_SESSION - this is variable
//$_COOKIE - this is variable
//$_SERVER - this is variable
//$_ENV - (environment) - this is variable

//All the variables above are associative array.

//var_dump($_GET);//the output is an array even though it still empty

//var_dump($_POST);//this one also an empty array

//var_dump($_SERVER);//this one is not empty - to look clean, go to view, developer and view source | all the details being displayed are about our server info

//to know our server
echo $_SERVER["SERVER_NAME"];//copy paste from the view_source | the output will be localhost 
//the $_SERVER - a superglobal variable - it can access any file from anywhwere - it already has its content

//we will discuss only four superglobals:
//1. $_GET
//2. $_POST
//3. $_SESSION
//4. $_COOKIE


?>