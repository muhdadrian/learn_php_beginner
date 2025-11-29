<?php
//to make cookie
//setcookie('name', 'Adrian');

//we can tell the browser how long or when the cookie will expire by adding another paramater (third para) in the function.

setcookie('name', 'Adrian', time() + 60);//for example you want it to expire within a minute - if you quit the browser while it displaying a value in page2, then reopen back the browser for page2, the value will remain as long as it is not surpass the 1 minute. 
//when you check the cookie in application after a minute, the cookie is no longer there 
?>