<?php
	include 'connect.php';

if (isset($_SESSION['user'])) {

if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {

	$sql = "SELECT * FROM payment WHERE paymonth = 'June'";
	$result = $conn->query($sql);
	while($row = $result->fetch_assoc()) { 
		$userbalance = $row['payamount'];
		$mainuserid = $row['payuser'];
		echo $userbalance;
		echo '<br>';
		$sqlupdate6 = "UPDATE `customer` SET `cusbalance` =  '$userbalance' WHERE cusid = $mainuserid";
		$resultupdate6 = $conn->query($sqlupdate6);
	}
}
}
 else {
 header('Location: /skyfast');
 } 

?>