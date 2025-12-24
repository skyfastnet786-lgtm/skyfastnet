<?php
ob_start();
session_start();
include 'connect.php';
if (isset($_SESSION['user'])) {

	if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
		$todaydate = date("d");
		$premonth = date('F'); 
		$curmonth = date('m'); 
		$pkyear = date("Y");

		$sql = "SELECT cusid, cuspackage, cusprevbals, cusbalance, packageprice FROM customer LEFT JOIN package ON customer.cuspackage = package.packageid WHERE cusupdatemonth != '".$curmonth."'";
		$result = $conn->query($sql);
		while($row = $result->fetch_assoc()) { 

			$cususerid = $row['cusid'];
			$userpackid = $row['cuspackage'];
			$userprevbalance = $row['cusprevbals'];
			$userbalance = $row['cusbalance'];
			$userpackageprice = $row['packageprice'];

			$newbalance = $userbalance - $userpackageprice;

					$sqlupdate6 = "UPDATE `customer` SET `cusupdatemonth` =  '$curmonth', `cusprevbals` =  '$userbalance', `cusbalance` =  '$newbalance' WHERE cusid = $cususerid";
					$resultupdate6 = $conn->query($sqlupdate6);


			}

	}
}
 else {
 header('Location: /netpay');
 } 


?>