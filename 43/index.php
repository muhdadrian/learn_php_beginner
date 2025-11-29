<?php 

//to add photos to each student

$students = [
	["name" => "Adrian Nandu",
	"matric no" => "08040506",
	"faculty" => "Computer Science",
	"email" => "adriannandu@gmail.com",
	"photo" => "adrian.jpg"
],
	["name" => "Sarah Sophia Adrian", "matric no" => "08040456", "faculty" => "Medical School", "email" => "sarahsophia@alazhar.edu",
	"photo" => "sarah.jpg"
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
	<h1>Students Registration</h1>
	<?php foreach($students as $student) : ?>
	<ul>
		<li>
			<img src="img/<?= $student["photo"]; ?>" alt="">
		</li>
		<li>Name: <?= $student["name"]; ?></li>
		<li>Matric No: <?= $student["matric no"]; ?></li>
		<li>Faculty: <?= $student["faculty"]; ?></li>
		<li>Email: <?= $student["email"]; ?></li>
	</ul>
	<?php endforeach; ?>
</body>
</html>