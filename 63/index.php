<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>POST</title>
</head>
<body>

	<?php if(isset($_POST["submit"])) : ?>
<!-- if already isset (clicked), it will display the h1 below,-->
	<h1>Good Day, <?= $_POST["name"]; ?>!</h1>
	<?php endif; ?>
	<!-- if not, it will not be displayed - this is an empty code of line after php endif   -->

	<form action="" method="post">
		Enter name:
		<input type="text" name="name">
		<br>
		<button type="submit" name="submit">Submit</button>
	</form>
</body>
</html>