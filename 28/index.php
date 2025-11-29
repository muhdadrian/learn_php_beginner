<?php
$students = ["Adrian Nandu", "08040506", "Computer Science", "adriannandu@mit.edu"];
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
	<ul>
		<?php foreach($students as $student) : ?>
			<li><?php echo $student ?></li>
			<?php endforeach; ?>
	</ul>
</body>
</html>