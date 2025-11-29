<?php
//$_POST request method - the data is being sent or input through form.
//$_GET - the data is sent or being input through URL.
//even when we use form we use both $_POST and $_GET.
//if URL, we only can use $_GET
//the advantage of using form, the data is hidden or not displayed in URL whenever we send a data to another place - this is important when we do a login.
//never use $_GET to do login, lest the username and password can be seen by other users in URL
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>POST</title>
</head>
<body>
	<!-- when we input our name, then click submit button, it will direct us to index2.php file -->
	<form action="index2.php" method="post">
		Enter name:
		<input type="text" name="name">
		<br>
		<button type="submit" name="submit">Submit</button>
	</form>
</body>
</html>