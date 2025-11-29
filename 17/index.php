<?php
//User-defined Function:

//Function that we build on our own.
//even though php has thousands of built-in functions, but we may still need to do on our own

function greet(){
	return "Welcome, Admin!";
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
	<!-- <h1><?php echo greet(); ?></h1> -->
	<!-- Or 'php echo' replaced with '=' -->
	<h1><?= greet(); ?></h1>
</body>
</html>