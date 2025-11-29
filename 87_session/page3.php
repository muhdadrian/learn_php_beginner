<?php
session_start();

session_destroy();//destroy the session manually without closing the browser
//if in page2 there's the variable, then try to open page3 and reopen the page2. It will destroy the session without closing the browser
?>