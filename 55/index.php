<?php
$students = [
	["name" => "Adrian Nandu",
	"nrp" => "08040506",
	"faculty" => "Computer Science",
	"email" => "adriannandu@mit.edu",
	"photo" => "adrian.jpg"
],
	["name" => "Sarah Sophia Adrian", "nrp" => "08040456", "faculty" => "Medical School", "email" => "sarahsophia@alazhar.edu",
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
			<!-- next data start with & -->
			<a href="index2.php?name=<?= $student["name"]; ?>&nrp= <?= $student["nrp"]; ?>&email=<?= $student["email"]; ?>&faculty= <?= $student["faculty"] ?>&photo=<?= $student["photo"]; ?>">	<?= $student["name"]; ?></a>
		</li>
	<?php endforeach; ?>
	</ul>

</body>
</html>