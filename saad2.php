<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';

	$uniquenum = '122222';

	$sql6 = "INSERT INTO `customer` (`cusstatus`) 
	VALUES 
	('$uniquenum')";
	$result6 = $conn->query($sql6);


include 'footer.php';
ob_end_flush(); 

?>