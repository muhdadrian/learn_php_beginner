<?php

$conn = mysqli_connect("localhost", "root", "", "phpbasic");

function query($query){
	global $conn;
	$result = mysqli_query($conn, $query);
	$rows = [];
	while($row = mysqli_fetch_assoc($result)){
	$rows[] = $row;
	}
	return $rows;
}

function update($data){
	global $conn;
	$name = htmlspecialchars($data["name"]);
	$srn = htmlspecialchars($data["srn"]);
	$email = htmlspecialchars($data["email"]) ;
	$faculty = htmlspecialchars($data["faculty"]);
	// the photo is uploaded in directory and we capture its name file, then insert it to database
	//this photo we capture after we managed to upload it
	
	//1. upload photo - if the upload function successful - 2 things will happen - 
	//i) the photo is uploaded 
	//ii) the photo file name will be sent to the photo variable below
	// if the function is failed, then there's no file name will be sent
	$photo = upload();
	//can also write $photo === false below
	if(!$photo){
		return false; //if it's false the code or insert below will not be executed
	}


	$query = "INSERT INTO student 
						VALUES
						(NULL,'$name', '$srn', '$email', '$faculty', '$photo')"; 

	mysqli_query($conn, $query);

	return mysqli_affected_rows($conn);                 
}

function upload() {

	//this function we capture the photo data 
	// the ['photo'] will is from the name="photo" in input
	$fileName = $_FILES['photo']['name'];
	
	$fileSize = $_FILES['photo']['size'];
	$error = $_FILES['photo']['error']; //to check whether there's photo being uploaded or not 
	$tmpName = $_FILES['photo']['tmp_name'];

	//check whether there's photo being uploaded or not 
	//please find the errors message in PHP 
	if($error === 4) {
		echo "<script>
		alert('please select your photo first');
		</script>";
		return false;//stop the function after the error message is displayed
	}

	//to check whether the user uploads photo file
	$validPhotoExtension = ['jpg', 'jpeg', 'png'];
	$photoExtension = explode('.', $fileName);//if I have file name: adrian.jpg -> this will change to ['adrian', 'jpg'] by using explode function
	$photoExtension = strtolower(end($photoExtension));//end means - to capture the last element of array: adrian.nandu.jpg -> capture the jpg | adrian.JPG - the .JPG is tackled with strtolower function to force all string to be in lowercase format
	//explode -> end -> strtolower

	if(!in_array($photoExtension, $validPhotoExtension)){
		echo "<script>
		alert('the file you upload is not a photo');
		</script>";
		return false;
	}

	//check if the size is too big
	//1000000(1 million) - this is 1MB
	if($fileSize > 1000000){
		echo "<script>
		alert('photo size is too big!');
		</script>";
		return false;
	}

	//after passed all the checking above, the photo is ready to be uploaded
	//generate new photo name

	$newFileName = uniqid();//it will generate random string - number that will be our photo name | so that new photo file that has similar name with another person's will not replaced the previous file
	$newFileName .= '.';
	$newFileName .= $photoExtension;
	//var_dump($newFileName);die; //try upload a photo, it will generate no to be inserted into database
	
	move_uploaded_file($tmpName, 'img/' . $newFileName); 

	return $newFileName;// why return refer to upload() function above, if it's successful, then the photo is contained inside the $photo variable then to be inserted into $query

}

function delete($id){
	global $conn;
	mysqli_query($conn, "DELETE FROM student WHERE id = $id");

	return mysqli_affected_rows($conn);
}

function edit($data){
	global $conn;

	$id = $data["id"];
	$name = htmlspecialchars($data["name"]);
	$srn = htmlspecialchars($data["srn"]);
	$email = htmlspecialchars($data["email"]) ;
	$faculty = htmlspecialchars($data["faculty"]);
	$oldPhoto = htmlspecialchars($data["oldPhoto"]);//no need htmlspecialchars, as it not input by user

	//check whether the use choose a new photo or not
	if($_FILES['photo']['error'] === 4){
		$photo = $oldPhoto;//if the user not selecting new photo, but only replaced his/her faculty for example
	}else {
		$photo = upload();	
	}
	//$photo = htmlspecialchars($data["photo"]) ;//move this to else above


	$query = "UPDATE student SET
				   name = '$name',
					 srn = '$srn',
					 email = '$email',
					 faculty = '$faculty',
					 photo = '$photo'
					 WHERE id = $id
	"; 

	mysqli_query($conn, $query);

	return mysqli_affected_rows($conn);  
}

function find($keyword){
	$query = "SELECT * FROM student 
						WHERE 
						name LIKE '%$keyword%' OR
						srn LIKE '%$keyword%' OR
						email LIKE '%$keyword%' OR
						faculty LIKE '%$keyword%' 			
	";
	return query($query);
}

function registration($data){
	global $conn;

	$username = strtolower(stripslashes($data["username"]));
	$password = mysqli_real_escape_string($conn, $data["password"]);
	$password2 = mysqli_real_escape_string($conn, $data["password2"]);

	//to check if the username is already in database or not
	$result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
	if (mysqli_fetch_assoc($result)){
		echo "<script>
		alert('username is already registered');
		</script>";
		return false;//to stop the function and the new insert is failed
	}

	//to check password confirmation

if($password === $password2){
	echo "<script>
	alert('new user has been successfully added!');
	</script>";

		//to encrypt the password
	$password = password_hash($password, PASSWORD_DEFAULT);

	//add new user in database
	mysqli_query($conn, "INSERT INTO users VALUES(NULL, '$username', '$password')");

	return mysqli_affected_rows($conn);

} else {
	echo "<script>
	alert('password confirmation is wrong!');
	</script>";
}


	/*
	if($password !== $password2){
		echo "<script>
		alert('password confirmation is wrong!');
		</script>";
		return false;// //this will stop the function and return will enter into else {echo mysqli_error($conn);} in registration.php
	}
	//to encrypt the password
	//$password = password_hash($password, PASSWORD_DEFAULT);//password _default is an algorithm selected by default by PHP
	//var_dump($password);

	//add new user in database
	//mysqli_query($conn, "INSERT INTO users VALUES(NULL, '$username', '$password')");

	//return mysqli_affected_rows($conn);//return 1 if successfull and -1 if failed	
*/

/*
if($password !== $password2){
	echo "<script>
	alert('password confirmation is wrong!');
	</script>";
	return false;
}
return 1;
*/

/*
if($password === $password2){
	return true;
	// echo "<script>
	// alert('new user has been successfully added!');
	// </script>";
		
	}
	return false;
*/
}

?>

