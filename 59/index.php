<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>POST</title>
</head>
<body>
	<form action="index2.php" method="post">
		Enter name:
		<!-- the "name" below will be the key in the associative array of $_POST, while its value is user's input (key value pair)   -->
		<input type="text" name="name">
		<br>
		<button type="submit" name="submit">Submit</button>
	</form>
</body>
</html>