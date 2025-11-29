<?php
echo $_COOKIE['name'];

//to check the cookie, right click inspect in browser and go to application
//PHPSESSID - we ever make a session start before
//if you delete the name in cookie in page2, it will display error in browser. But if you go back to page1, the name will be added back in the cookie. Try to open back page2, it will display back the value.
//if you quit the browser, then go directly to page2. It will display error same like session.

?>