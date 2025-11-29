<?php
session_start();
$_SESSION = [];//some even added this beside session_destroy() and session_unset().
session_unset();//to ensure the session is really gone, as there are cases that session are not gone
session_destroy();

//destroy cookie
setcookie('id', '', time() - 3600);// back to 1 hour
setcookie('key', '', time() -3600);

//kick back the user to login page
header("Location: login.php");
exit;

?>