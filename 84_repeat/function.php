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


	//upload photo
	$photo = upload();
	if(!$photo){
		return false;
	}


	$query = "INSERT INTO student 
						VALUES
						(NULL,'$name', '$srn', '$email', '$faculty', '$photo')"; 

	mysqli_query($conn, $query);

	return mysqli_affected_rows($conn);                 
}

function delete($id){
	global $conn;
	mysqli_query($conn, "DELETE FROM student WHERE id = $id");

	return mysqli_affected_rows($conn);
}

function upload(){
	$fileName = $_FILES['photo']['name'];
	//$fullPath = $_FILES['photo']['full_path'];
	$fileSize = $_FILES['photo']['size'];
	$error = $_FILES['photo']['error'];
	$tmpName = $_FILES['photo']['tmp_name'];

	//check if there's no uploaded photo
	if($error === 4){
		echo "<script>
		alert('select photo first!');
		</script>";
		return false;
	}

	//check the uploaded file is photo or not
	$validPhotoExt = ['jpg', 'jpeg', 'png'];
	$photoExt = explode('.', $fileName);
	$photoExt = strtolower(end($photoExt));

	if(!in_array($photoExt, $validPhotoExt)){
		echo "<script>
		alert('What you upload is not a photo!');
		</script>";
		return false;
	}

	//check if the size too big
	if($fileSize > 1000000){
		echo "<script>
		alert('photo size too big!');
		</script>";
		return false;
	}

	//ready to be uploaded if passed all
	move_uploaded_file($tmpName, 'img/' . $fileName);
	return $fileName;

}


function edit($data){
	global $conn;

	$id = $data["id"];
	$name = htmlspecialchars($data["name"]);
	$srn = htmlspecialchars($data["srn"]);
	$email = htmlspecialchars($data["email"]) ;
	$faculty = htmlspecialchars($data["faculty"]);
	$photo = htmlspecialchars($data["photo"]) ;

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
?>

