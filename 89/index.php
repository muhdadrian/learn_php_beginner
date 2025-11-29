<?php

//to use session
session_start();

//if there is no login, kick the user back to the login page
if(!isset($_SESSION["login"])){
	header("Location: login.php");
	exit;
}

require 'function.php';
 
//pagination
//configuration
$totalDataPerPage = 2;
// $result = mysqli_query($conn, "SELECT * FROM student");
// $totalData = mysqli_num_rows($result);
// var_dump($totalData);

//Or,

$totalData = count(query("SELECT * FROM student")); //this one is simpler
//var_dump($totalData);
$totalPage = ceil($totalData / $totalDataPerPage);
//var_dump($totalPage);

/*
if(isset($_GET["page"])){
	$activePage = $_GET["page"];
} else {
	$activePage = 1; //we assume page 1
}
//var_dump($activePage); -> add: '/?page=2' in the end of the URL to move the page
*/

//Or, in ternary

 $activePage = (isset($_GET["page"])) ? $_GET["page"] : 1;//true : false
// //page = 2, earlyData = 2 (index)
// //page = 3, earlyData = 4 (index)
 $earlyData = ($totalDataPerPage * $activePage) - $totalDataPerPage;


//$student = query("SELECT * FROM student LIMIT 0, $totalDataPerPage"); //display two data from data with index 0

$student = query("SELECT * FROM student LIMIT $earlyData, $totalDataPerPage"); 


if(isset($_POST["find"])){
	$student = find($_POST["keyword"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Page</title>
</head>
<body>

	<a href="logout.php">Logout</a>
	
	<h1>Student Registration</h1>

	<a href="update.php">Update student data</a>
	<br><br>

	<form action="" method="post">
		<input type="text" name="keyword" size="40" autofocus placeholder="Type search keyword..." autocomplete="off">
		<button type="submit" name="find">Find!</button>

	</form>
<br><br>
	<!-- navigation -->

	<!-- less than | it'll gone when in page 1 -->
	<?php if($activePage > 1) : ?>
	<a href="?page=<?= $activePage - 1; ?>">&laquo</a> 
	<?php endif; ?>

	<?php for($i = 1; $i <= $totalPage; $i++) : ?>
		<?php if($i == $activePage): ?>
		<a href="?page=<?= $i; ?>" style="font-weight: bold; color: red;" ><?= $i; ?></a>
		<!-- href above is refering to index.php or move to the same page -->
		<?php else : ?>
			<a href="?page=<?= $i; ?>"><?= $i; ?></a>
			<?php endif;?>
	<?php endfor; ?>

	<!-- greater than -->
	<?php if($activePage < $totalPage) : ?>
	<a href="?page=<?= $activePage + 1; ?>">&raquo</a> 
	<?php endif; ?>


<br>
	<table border="1" cellpadding="10" cellspacing="0">

	<tr>
		<th>No.</th>
		<th>Action</th>
		<th>Photo</th>
		<th>SRN</th>
		<th>Name</th>
		<th>Email</th>
		<th>Faculty</th>
	</tr>

<?php $i = 1; ?>
	<?php foreach($student as $row) : ?>
	<tr>
		<td><?= $i; ?></td>
		<td>
			<a href="edit.php?id=<?= $row["id"]; ?>">edit</a>  
			<a href="delete.php?id=<?= $row["id"]; ?>" onclick="return confirm('Are you sure?')">delete</a>
		</td>
		<?php $i++; ?>

		<td><img src="img/<?= $row["photo"]; ?>" width="50"></td>
		<td><?= $row["srn"]; ?></td>
		<td><?= $row["name"]; ?></td>
		<td><?= $row["email"]; ?></td>
		<td><?= $row["faculty"]; ?></td>
	</tr>

	<?php endforeach; ?>

	</table>
</body>
</html>