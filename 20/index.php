<?php
//give default values to both of the parameters
function greet($time = "Day", $name = "Admin"){
	return "Good $time, $name!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Function</title>
</head>
<body>
	<!-- If there is no parameter being put inside greet() at below, the function above will use the default value  -->
	<h1><?= greet(); ?></h1>

	<!-- <h1><?= greet("Morning"); ?></h1> -->

	<!-- <h1><?= greet("Morning", "Adrian"); ?></h1> -->
</body>
</html>