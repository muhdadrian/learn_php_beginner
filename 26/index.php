<?php
//var_dump() and print_r() are used by the developer to debug and not by the user

//for user we use loop in the array: for / foreach to display for the user

//try to use each one below:
//$num = [3,2,15,20,11,77,89];
//$num = [3,2,15,20,11,77,89, 8];
$numbers = [3,2,15,20,11];
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<style>
		.box {
			width: 50px;
			height: 50px;
			background-color: salmon;
			text-align: center;
			line-height: 50px;
			margin: 3px;
			float: left;
		}
		/* clear means to clear the float */
		.clear {
			clear: both;
		}
	</style>
</head>
<body>

	<?php for($i = 0; $i < count($numbers); $i++) {?>
	<div class="box"><?php echo $numbers[$i]?></div>
	<?php }?>

	<div class="clear"></div>

		<!-- This is the second method, which is easier -->
	<?php foreach($numbers as $number) { ?>
		<div class="box"><?php echo $number; ?></div>
	<?php } ?>

	<!-- to make the code above cleaner can use templating - refer to 27 -->
</body>
</html>