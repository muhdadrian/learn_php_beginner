<?php
// to check if there's no data in $_GET
//if there's no name variable being created (!isset - if the name is not set) then we force or redirect the user to move from index2.php to index.php by using header function - header("Location: index.php");
//it ended with 'exit' so the code below it will not be executed
//IF THE USER TRY TO KEY IN FROM index.php TO index2.php IN THE URL, THE USER WILL BE 'KICKED BACK' TO THE index.php.

if(!isset($_GET["name"])){
	//redirect
	header("Location: index.php");
	exit;
}

//isset - to check whether a variable has been created or not
// isset - already created | !isset - never created
//the error occurred in 55 -> $_GET["name"] is never been done before, but it was tried to be printed as output 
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