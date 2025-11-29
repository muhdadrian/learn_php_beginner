<?php
//sleep(1); //this is for simulation only for the loading gif. No need to use if already deployed as web 

//can also use usleep apart from sleep
usleep(500000); //1,000,000 means 1 second | 500,000 for half second

require '../function.php';
$keyword = $_GET["keyword"]; //we capture from ?keyword = in script.js | we get the ajax
$query = "SELECT * FROM student 
					WHERE 
					name LIKE '%$keyword%' OR
					srn LIKE '%$keyword%' OR
					email LIKE '%$keyword%' OR
					faculty LIKE '%$keyword%' 			
					";
$student = query($query);//$student will have array_assoc data for all student 

//var_dump($student); //try to key in a in input, we'll request the ajax
?>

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