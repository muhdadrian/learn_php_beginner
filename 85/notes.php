<?php
/*
@ create new table in database: 
a) table name - users
b) 3 columns

1. name id | type INT | index PRIMARY | check in A_I

2. name username | type VARCHAR (varchar is flexible, as we do not know what the user's name) |length - we can limit to 16 or 50 for example.

3. name password | type VARCHAR | length is long is we are going to input hash password for example 255.
*/

//stripslashes() is a function to clean a username for example that contain slash

//mysqli_real_escape_string() is a function to enable the user to input his or her password that has quotes in the database

?>