<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Studets Details</title>
</head>
<body>
	<ul>
		<li><img src="img/adrian.jpg" alt=""></li>
		<!-- the $_GET["name"] will capture the data from name - ?'name'= in the index.php-->
		<!-- if it is x: ?x=, then it is $_GET["x"] to get the data-->
		<li><?= $_GET["name"]; ?></li>
		<li>08040506</li>
		<li>Computer Science</li>
		<li>adriannandu@mit.edu</li>
	</ul>

	<a href="index.php">Back to Students Registration</a>

</body>
</html>