<?php

require_once __DIR__ . '/vendor/autoload.php';

require 'function.php';

$student = query("SELECT * FROM student");

$mpdf = new \Mpdf\Mpdf(['tempDir' => '../../../temp']); 

// $mpdf->WriteHTML('<p>Hello world!</p>');
// $mpdf->Output();

$html = '<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Student Registration</title>
</head>
<link rel="stylesheet" href="css/print.css">
<body>
	<h1>Student Registration</h1>
	<table border="1" cellpadding="10" cellspacing="0">

	<tr>
		<th>No.</th>
		<th>Photo</th>
		<th>SRN</th>
		<th>Name</th>
		<th>Email</th>
		<th>Faculty</th>
	</tr>';

	$i = 1;
	foreach($student as $row){
		$html .= '<tr>
		<td>'. $i++ .'</td>
		<td><img src="img/'. $row["photo"] .'" width="50"></td>
		<td>'. $row["srn"] .'</td>
		<td>'. $row["name"] .'</td>
		<td>'. $row["email"] .'</td>
		<td>'. $row["faculty"] .'</td>
		</tr>'; 
	}

$html .= '</table>
</body>
</html>

';
$mpdf->WriteHTML($html);
// $mpdf->Output('student-registration.pdf',  \Mpdf\Output\Destination::DOWNLOAD); INLINE will let the user to download manually

//Simpler code:

$mpdf->Output('student-registration.pdf', 'D'); // I (INLINE) | D (DOWNLOAD)

?>

