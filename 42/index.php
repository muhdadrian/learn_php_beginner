<?php 

$students = [
	["name" => "Adrian Nandu",
	"matric no" => "08040506",
	"faculty" => "Computer Science",
	"email" => "adriannandu@gmail.com"],
	["name" => "Sarah Sophia Adrian", "matric no" => "08040456", "faculty" => "Medical School", "email" => "sarahsophia@alazhar.edu"
]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Students Registration</title>
</head>
<body>
	<!-- For multiple students -->
	<h1>Students Registration</h1>
	<?php foreach($students as $student) : ?>
	<ul>
			<!-- the index in numeric will not work any longer. Therefore, change to string -->
		<!-- <li>Name: <?= $student[0]; ?></li>
		<li>Matric No: <?= $student[1]; ?></li>
		<li>Faculty: <?= $student[2]; ?></li>
		<li>Email: <?= $student[3]; ?></li> -->

		<li>Name: <?= $student["name"]; ?></li>
		<li>Matric No: <?= $student["matric no"]; ?></li>
		<li>Faculty: <?= $student["faculty"]; ?></li>
		<li>Email: <?= $student["email"]; ?></li>
	</ul>
	<?php endforeach; ?>
</body>
</html>