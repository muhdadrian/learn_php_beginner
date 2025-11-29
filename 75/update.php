<?php
//to check whether the submit (update data)button has been clicked or not
//the submit below is referring to the name="submit" in the button at the bottom
if(isset($_POST["submit"])) {
	//var_dump($_POST);//this purpose is to check if there's data inside '$_POST' by clicking the button. But, first try to fill in the form first. | This data is sent to this page, as the action="" is empty. 
	//please refer to 76 to connect with database
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Update student data</title>
</head>
<body>
	<h1>Update student data</h1>

	<!-- we leave the action below empty so that the data will be sent to this page itself-->
	<form action="" method="post">
		<ul>
			<li>
				<!-- to link label with input use the pair of for in label and id in input -->
				<label for="srn">SRN :</label>
				<!-- write the srn etc according to the name in the field -->
				<input type="text" name="srn" id="srn">
			</li>
			<li>
				<label for="name">Name :</label>
				<input type="text" name="name" id="name">
			</li>
			<li>
				<label for="email">Email :</label>
				<input type="text" name="email" id="email">
			</li>
			<li>
				<label for="faculty">Faculty :</label>
				<input type="text" name="faculty" id="faculty">
			</li>
			<li>
				<label for="photo">Photo :</label>
				<input type="text" name="photo" id="photo">
			</li>
			<li>
				<!-- we can use either input or button below. But, input is a form element in HTML4. Now already replaced with button because it's irrelevant to use input, as user giving input to textfield and password. But, button you just click it. It is improved or used in HTML5 as a new tag -->
				<button type="submit" name="submit">Update Data!</button>
			</li>
		</ul>
	</form>
</body>
</html>