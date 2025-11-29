<?php

session_start();

require 'function.php';

//check cookie
// if(isset($_COOKIE['login'])){
// 	if($_COOKIE['login'] == 'true'){
// 		$_SESSION['login'] = true;
// 	}
// }

if(isset($_COOKIE['id']) && isset($_COOKIE['key'])){
	$id = $_COOKIE['id'];
	$key = $_COOKIE['key'];

	//fetch username based on id
	$result = mysqli_query($conn, "SELECT username FROM users WHERE id = $id");
	$row = mysqli_fetch_assoc($result);

	//check cookie and username
	if($key === hash('sha256', $row['username'])){
		$_SESSION['login'] = true;
	}
}

//if the user already login, kick back to user
if(isset($_SESSION["login"])){
	header("Location: index.php");
	exit;
}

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

			//check remember me
			if(isset($_POST['remember'])){
				//make cookie
				//setcookie('login', 'true', time() + 60); - this is so simple and vurnerable

				setcookie('id', $row['id'], time() + 60);
				setcookie('key', hash('sha256', $row['username']), time() + 60);
			}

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
		<li>
			<input type="checkbox" name="remember" id="remember">
			<label for="remember">Remember me</label>
		</li>
<li><button type="submit" name="login">Login</button>
</li>
		</ul>

	</form>
</body>
</html>