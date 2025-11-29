<?php

//if we try to key in from index.php to index2.php and then add '?name=hacker' in the end of the URL, the data will be keyed in - this must be resolved.
//resolve it with or ||
//if there's empty data, it will redirect to index.php 

if(!isset($_GET["name"]) || !isset($_GET["nrp"]) || !isset($_GET["faculty"]) || !isset($_GET["email"]) || !isset($_GET["photo"])  ){
	header("Location: index.php");
	exit;
}
?>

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

</body>
</html>