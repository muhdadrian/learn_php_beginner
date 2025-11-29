<?php
//we make the algorithm first
//to check whether the login button already clicked or not
if(isset($_POST["submit"]))// the submit name is based on the name="submit" in button
{
//check username and password
if($_POST["username"] == "admin" && $_POST["password"] == "123"){
//if they are true then, redirect to admin.php
header("Location: admin.php");
}
else{
//if wrong then, display the error message 
$error = true;
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Page</title>
</head>
<body>
	<h1>Login Admin</h1>

	<?php if(isset($error)) : ?>
	<p style="color: red; font-style: italic;">username/password is wrong!</p>
	<?php endif; ?>

<ul>
	<form action="" method="post">
		<li>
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
		<ul>

</ul>
	</form>
	<!-- if you type admin.php in the end of the URL, it will enter into the page, we will tackle that later by using session insyaAllah-->
</body>
</html>