<?php
/* 
The php mechanism - when you open the folder, it will search for index.php file first then it will open it. 
*/

/*
LOGIN SYSTEM:
1. Registration
2. Login
3. Session -information that is kept in server where user cannot access it.
4. Cookie - is similar to session, it's an information that we can access from anywhere in our web pages, but the difference is its information is kept in browser/client. Client can access, manipulate, edit and delete the cookies.

COOKIE PURPOSES:
i. to know user - the browser can identify who is the user that has logged in and accessing a web.
ii. shopping cart - you can continue shopping without losing the previous data of your selected item in cart.
iii. personal - to know user's preference - ads target 
*/

//$_COOKIE - superglobal variable to access the cookie value in our browser
//setcookie() - a function to make cookie 

/*
1. remember me checkbox in login page - if it's checked by the user, it'll use cookie, if not, it'll use session
*/

?>