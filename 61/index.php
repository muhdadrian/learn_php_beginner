<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>POST</title>
</head>
<body>
	<!-- if the action="" is empty, the data will be sent to this page itself -->
	<!-- action="" is deleted the data also will be sent to this page itself -->
	<!-- if the method="post" is deleted, by default the value is $_GET -->
	<form>
		Enter name:
		<input type="text" name="name">
		<br>
		<button type="submit" name="submit">Submit</button>
	</form>
</body>
</html>