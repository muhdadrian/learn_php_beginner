<?php
//
//try to use each one below:
//$num = [3,2,15,20,11,77,89];
//$num = [3,2,15,20,11,77,89, 8];
//$numbers = [3,2,15,20,11];
$numbers = [3,2,15,20,11,88,1,45]; //after the templating method try use this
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
	<!-- This is the second method, which is easier -->
	<?php for($i = 0; $i < count($numbers); $i++) {?>
	<div class="box"><?php echo $numbers[$i]?></div>
	<?php }?>

	<div class="clear"></div>

	<?php foreach($numbers as $number) { ?>
		<div class="box"><?php echo $number; ?></div>
	<?php } ?>

	<div class="clear"></div>

	<!-- below is templating method or the third method -->

	<?php foreach($numbers as $number) : ?>
		<div class="box"><?= $number; ?></div>
	<?php endforeach;?>


</body>
</html>