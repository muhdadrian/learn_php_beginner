<?php
$students = [
	["name" => "Adrian Nandu",
	"matric no" => "08040506",
	"faculty" => "Computer Science",
	"email" => "adriannandu@mit.edu",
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
	<title>GET</title>
</head>
<body>
	<h1>Students Registration</h1>
	<ul>
	<?php foreach($students as $student) : ?>
		<li>
			<!-- by using $_GET add '?=name...' in the end of index.php -->
			<a href="index2.php?name=<?= $student["name"] ?>">	<?= $student["name"]; ?></a>
		
		</li>
	<?php endforeach; ?>
	</ul>

</body>
</html>