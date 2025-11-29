<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<style>
		.line-color {
			background-color: silver;
		}
	</style>
</head>
<body>
	<table border="1" cellpadding="10" cellspacing="0">
		<?php for($i = 1; $i <= 5; $i++) : ?>
			<!-- if you want to color the even row then change the 1 to 0 below  -->
			<?php if($i % 2 == 1) : ?>
			<tr class="line-color">
				<?php else : ?>
				<tr>
				<?php endif; ?>
				<?php for($j = 1; $j <= 5; $j++) : ?>
					<td><?= "$i. $j"; ?></td>				
					<?php endfor; ?>
			</tr>
		<?php endfor; ?>
	</table>
</body>
</html>