<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Page</title>
</head>
<body>
	<h1>Login Admin</h1>
<ul>
	<!-- make the action="" empty as we want to process the data inside this file -->
	<form action="" method="post">
		<li>
			<!-- to link between the label and input below is by adding for="username" in label and id="username" in input. When you click the Username: in the page, the input will response with blue borderline -->
			<label for="username">username :</label>
			<input type="text" name="username" id="username">
		</li>
		<li>
		<label for="password">password :</label>
			<input type="password" name="password" id="password">
		</li>
		<li>
			<button type="submit" name="submit">Login</button>
		</li>
		<!-- when you click the login button after filling both the username and password, the data will be sent to this file because the action="" in the form above is empty -->
		<ul>

</ul>
	</form>
</body>
</html>