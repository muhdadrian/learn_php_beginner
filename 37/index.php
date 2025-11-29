<?php 
$students = ["Adrian Nandu", "08040506", "Computer Science", "adriannandu@mit.edu"]
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Students Registration</title>
</head>
<body>
	<!-- For single student -->
	<h1>Students Registration</h1>
	<ul>
		<li><?php echo $students[0]; ?></li>
		<li><?php echo $students[1]; ?></li>
		<li><?php echo $students[2]; ?></li>
		<li><?php echo $students[3]; ?></li>
	</ul>
</body>
</html>