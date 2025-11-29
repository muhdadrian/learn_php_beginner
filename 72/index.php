<?php
$conn = mysqli_connect("localhost", "root", "", "phpbasic"); 

$result = mysqli_query($conn, "SELECT * FROM student"); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Page</title>
</head>
<body>
	<h1>Student Registration</h1>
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


	<?php while($row = mysqli_fetch_assoc($result)) : ?>

	<tr>
		<!-- don't use <td><?=$row["id"];?></td> at below. If you have 5 lists. Then you delete the third row, the id will look 1, 2, 4, 5. But. Look at 73 -->
		<td></td>
		<td>
			<a href="">edit</a> | 
			<a href="">delete</a>
		</td>

	<!-- all the [""] below such as name, photo etc are derived from the field. If the first letter is uppercase: Name then ["Name"]. If lowercase: name then ["name"] -->
		<td><img src="img/<?= $row["photo"]; ?>" width="50"></td>
		<td><?= $row["srn"]; ?></td>
		<td><?= $row["name"]; ?></td>
		<td><?= $row["email"]; ?></td>
		<td><?= $row["faculty"]; ?></td>
	</tr>

	<?php endwhile; ?>

	</table>
</body>
</html>