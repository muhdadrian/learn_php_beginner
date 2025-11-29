<?php
$students = [
	["Adrian Nandu", "08040506", "Computer Science", "adriannandu@mit.edu"],
	["Sarah Sophia Adrian", "08040456", "Medical School", "sarahsophia@alazhar.edu"],
	["Hafizah Hamran", "08012456", "Islamic Banking", "hafizahhamran@uitm.edu"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Student Registration</title>
</head>
<body>
	<h1>Student Registration</h1>

	<?php foreach($students as $student) : ?>
	<ul>
	<li>Name : <?= $student[0]; ?></li>
	<li>Matric No : <?= $student[1]; ?></li>
	<li>Faculty : <?= $student[2]; ?></li>
	<li>Email : <?= $student[3]; ?></li>
	</ul>
	<?php endforeach; ?>

	<!-- you can add another student after this -->
</body>
</html>