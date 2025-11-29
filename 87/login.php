<?php

session_start();

//if the user already login, kick back to user
if(isset($_SESSION["login"])){
	header("Location: index.php");
	exit;
}

require 'function.php';

if(isset($_POST["login"])){
	$username = $_POST["username"];
	$password = $_POST["password"];

	$result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

	//check username
	if(mysqli_num_rows($result) === 1){

		//check password
		$row = mysqli_fetch_assoc($result);
		if(password_verify($password, $row["password"]))//$password is the real one from above,  $row["password"] is the hash password
		{
			//set session
			$_SESSION["login"] = true;

			header("Location: index.php");
			exit; //stop at here
		}
	}

	$error = true;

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
	<h1>Login Page</h1>

<?php
if(isset($error)) : ?>
<p style="color: red; font-style: italic;">username/password is wrong</p>
<?php endif; ?>

	<form action="" method="post">
		<ul>
			<li><label for="username">username :</label>
			<input type="text" name="username" id="username">
		</li>
		<li>
			<label for="password">Password :</label>
			<input type="password" name="password" id="password">
		</li>
<li><button type="submit" name="login">Login</button>
</li>
		</ul>

	</form>
</body>
</html>