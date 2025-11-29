<?php
//var_dump() and print_r() are used by the developer to debug and not by the user

//for user we use loop in the array: for / foreach to display for the user

//try to use each one below:
//$num = [3,2,15,20,11,77,89];
//$num = [3,2,15,20,11,77,89, 8];
$num = [3,2,15,20,11];
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<style>
		div {
			width: 50px;
			height: 50px;
			background-color: salmon;
			text-align: center;
			line-height: 50px;
			margin: 3px;
			float: left;
		}
	</style>
</head>
<body>
	<!-- This is the first method -->
	<?php for($i = 0; $i < count($num); $i++) {?>
	<div><?php echo $num[$i]?></div>
	<?php }?>
</body>
</html>