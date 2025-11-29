<?php
//this file is similar to update.php file. So, just copy and paste.

require 'function.php';

//capture data in URL
$id = $_GET["id"];
//var_dump($id);//you can check the result by clicking the edit button to get into edit.php file

//query student data based on id
//query function, we use from function.php 
//the id below based on the $id = $_GET["id"] above
$std = query("SELECT * FROM student WHERE id=$id")[0];
//var_dump($std);//the data in associative array, as we input into query function | but, when we View Page Source, the result from the query function is a numeric array
//var_dump($std["srn"]);//why error? the answer is at above

//the correct one:
//var_dump($std[0]["srn"]);//we have this $rows[] = $row;
//$std[0]["srn"] - we'll input this value into the value="" in input in the form below
//but, there's a way to write the code above by erasing the 0 above and put it behind query above. so the new code:
//var_dump($std["srn"]);

//when the submit button is clicked, capture the new data even there's no new data being edited, put the data in $_POST["submit"] and post it to edit function at below
if(isset($_POST["submit"])) {

	//check if the data has been edited successfully or not
		if(edit($_POST) > 0){
			echo "
			<script>
			alert('Data has been edited!');
			document.location.href = 'index.php';
			</script>
			";
		}else {
			echo "
			<script>
			alert('Data failed to be edited!');
			document.location.href = 'index.php';
			</script>
			";
		}
 }

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Edit student data</title>
</head>
<body>
	<h1>Edit student data</h1>

	<!-- action let it empty as we want the data to be returned to this page back -->
	<form action="" method="post">
		<!-- there's input element in HTML which its type is hidden -->
		<!-- the id below will be captured by $id in edit function in function.php -->
		<input type="hidden" name="id" value="<?= $std["id"]; ?>">
		<ul>
			<li>
				<label for="name">Name :</label>
				<input type="text" name="name" id="name" required value="<?= $std["name"]; ?>">
			</li>
			<li>
				<label for="srn">SRN :</label>
				<input type="text" name="srn" id="srn" value="<?= $std["srn"]; ?>">
			</li>
			<li>
				<label for="email">Email :</label>
				<input type="text" name="email" id="email" value="<?= $std["email"]; ?>">
			</li>
			<li>
				<label for="faculty">Faculty :</label>
				<input type="text" name="faculty" id="faculty" value="<?= $std["faculty"]; ?>">
			</li>
			<li>
				<label for="photo">Photo :</label>
				<input type="text" name="photo" id="photo" value="<?= $std["photo"]; ?>">
			</li>
			<li>
				<button type="submit" name="submit">Edit Data!</button>
			</li>
		</ul>
	</form>
</body>
</html>