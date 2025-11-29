<?php
//session practice
session_start();

$_SESSION["name"] = "Adrian"; //this will be printed in page2.php due to the $_SESSION superglobal variable
?>