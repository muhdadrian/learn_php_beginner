<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Studets Details</title>
</head>
<body>
	<ul>
		<li><img src="img/<?= $_GET["photo"]; ?>" alt=""></li>
		<li><?= $_GET["name"]; ?></li>
		<li><?= $_GET["nrp"]; ?></li>
		<li><?= $_GET["faculty"]; ?></li>
		<li><?= $_GET["email"]; ?></li>
	</ul>

	<a href="index.php">Back to Students Registration</a>

	<!-- if we type http://localhost/pemula/55/index.php to  http://localhost/pemula/55/index2.php it will output error-->
	<!-- Why error? In index2.php file, we directly output the data from the $_GET superglobal variable such as photo, name etc, with assumption the data is already available in the URL -->
	<!-- If we do not pass the data it will output error as it try to output the unavailable data -->
	<!-- How to avoid the user (hacker) who is intending to enter into index2.php file from directly trying to input something in the URL, but must go through the link available (for e.g Adrian Nandu | Sarah Sophia Adrian) in the index.php   -->
	<!-- To resolve it check at 56 -->
</body>
</html>