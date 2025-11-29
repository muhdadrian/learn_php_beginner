<?php
//The coding of PHP syntax:
//1. PHP in HTML -> recommended (to separate between HTML and PHP)
//2. HTML in PHP -> not recommended
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Learn PHP</title>
</head>
<body>
	<!-- PHP in HTML -->
	<h1>Hello, Welcome <?php echo "Adrian"; ?></h1>
	<!-- The name of Adrian above can be replaced with other name retreived from a variable or database -->
	<p><?php echo "This is a paragraph"; ?></p>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<!-- HTML in PHP -->
	<?php
	echo "<h1>Hello, Welcome Adrian</h1>"
	?>
</body>
</html>