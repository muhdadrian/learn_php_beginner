<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<table border="1" cellpadding="10" cellspacing="0">
		<?php
			for($i = 1; $i <= 3; $i++){
				echo "<tr>";
				//to repeat column/td
				for($j = 1; $j <= 5; $j++){
					//echo "<td>1.1</td>"; //change to below 
					echo "<td>$i.$j</td>"; //another method to do this is called templating and liked by Sandhika at 11

				}
				echo "</tr>";
				
			}

		?>
	</table>
</body>
</html>