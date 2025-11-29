<?php

require 'function.php';

$id = $_GET["id"];

if (delete($id) > 0){
	echo "
	<script>
	alert('Data has been deleted!');
	document.location.href = 'index.php';
	</script>
	";
}else {
	echo "
	<script>
	alert('Data failed to be updated!');
	document.location.href = 'index.php';
	</script>
	";
}
?>