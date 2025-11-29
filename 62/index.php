<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>POST</title>
</head>
<body>

	<!-- if there's no data or name being keyed in, it will output error when we refresh the URL or when we access this page for the first time -->
	<!-- there must be input to make it work -->
	<!-- refer to 63 for solution -->

	<h1>Good Day, <?= $_POST["name"]; ?>!</h1>

	<!-- the action is empty below -->
	<form action="" method="post">
		Enter name:
		<input type="text" name="name">
		<br>
		<button type="submit" name="submit">Submit</button>
	</form>
</body>
</html>