<?php
//session practice
session_start();

echo $_SESSION["name"];
// when you close the browser then reopen this page. The variable will gone as the 1st session has ended.
//try to open back the page1 then reopen the page2 back to get the variable name.
?>