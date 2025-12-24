<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {


if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
if (isset($_POST['payform'])) {

	$adminuser = $_SESSION['user'];
	$amount = $_POST['amount'];
	$pkname = $_POST['pkname'];
	$pkcom = $_POST['pkcom'];
	$pkmonth = $_POST['pkmonth'];
	$payfor = $_POST['payfor'];
	$pkyear = date("Y");
	$curstatus = $_POST['curstatus'];
	$customerid = $_POST['customerid'];
	$skyuserid = $_POST['skyuserid'];
	$skynic = $_POST['skynic'];
	$today = date("d");
	$contact_display = $row['cuscontact'];
	$contact_link = str_replace(array('-', ' '), '', $contact_display);

		$sql2 = "SELECT * FROM customer LEFT JOIN package ON customer.cuspackage = package.packageid WHERE cusid <= '$pkname'";
	$result2 = $conn->query($sql2);
	while($row2 = $result2->fetch_assoc()) { 
		$userprevbalance = $row2['cusprevbals'];
		$userbalance = $row2['cusbalance'];
		$newuserbalance = $amount + $userbalance;
		
		$sqlupdate7 = "UPDATE `customer` SET `cusbalance` =  '$newuserbalance' WHERE cusid = $pkname";
		$resultupdate7 = $conn->query($sqlupdate7);
	
	}

	$todaymonth = date("F");
	$currentdatetime = date('Y-m-d H:i:s');
	
	$sql6 = "INSERT INTO `payment` (`payuser`, `paypackage`, `paymonth`, `payamount`, `payyear`, `payfor`, `payadmin`, `paydate`, `paycurmon`, `paytime`) 
	VALUES 
	('$pkname', '$pkcom', '$pkmonth', '$amount', '$pkyear', '$payfor', '$adminuser', '$today', '$todaymonth', '$currentdatetime')";
	$result6 = $conn->query($sql6);
    $last_pay = $conn->insert_id;
	echo '<div class="col-lg-12">
	<a href="print2.php?id='.$last_pay.'" class="btn btn-primary">Print</a>
	</div>';
	if (isset($_POST['status'])) {
		if ($_POST['status'] == '1') {
			if ($curstatus == '1' ) {?>			
			<script>
			$(document).ready(function() {	
				var urlList = "/netpay/statusfariya.php?userid=<?php echo $skyuserid; ?>&bulk=yes, /netpay/print2.php?id=<?php echo $last_pay;?>"
				$.each( urlList.split( "," ), function( index, item ) {
					window.open( item, "_blank" )
				});
			});
			</script>
				<?php
				$sql6 = "UPDATE `customer` SET  `cusstatus` =  '2' WHERE cusid = $customerid";
				$result6 = $conn->query($sql6);
				if ($result6) {		
				}	
			}
			else {?>
			<script>
			$(document).ready(function() {	
				var urlList = "/netpay/statusfariya.php?userid=<?php echo $skyuserid; ?>&bulk=yes, /netpay/print2.php?id=<?php echo $last_pay;?>"
				$.each( urlList.split( "," ), function( index, item ) {
					window.open( item, "_blank" )
				});
			});
			</script>
			<?php
				$sql6 = "UPDATE `customer` SET  `cusstatus` =  '1' WHERE cusid = $customerid";
				$result6 = $conn->query($sql6);
				if ($result6) {		
				}	
			}
		}
	} else {?>
		<script>
			$(document).ready(function() {	
				var urlList = "/netpay/print2.php?id=<?php echo $last_pay;?>"
				$.each( urlList.split( "," ), function( index, item ) {
					window.open( item, "_blank" )
				    window.history.back();

				});
			});
		</script>
	<?php }
}




?>

		  <div class="row">
		<div class="col-lg-12">
		<div class=" padded" >
						<h3> All User List </h3>
											</div>
											
											<div> 
											

											
											
											</div>

			<div class="widget-container fluid-height">
				<div class="widget-content padded">
				 <div class="row">



		</div>

		<p><b>


		<a href="balance-recover.php" class="btn btn-default pull-right" style="text-decoration: none"> 
		<font color="#00FF00">Balance Recover  </font>  </a>


		</b></p>





		<a href="export.php" class="btn btn-default pull-right"> Export All User list </a>



		<p align="left"><b>


		<a href="balance.php" class="btn btn-default pull-right"> 
		<font color="#FF0000">Balance  </font>  </a>


		</b></p>




						  <div class="heading tabs">
							<i class="icon-sitemap"></i>	
							<ul class="nav nav-tabs pull-left" data-tabs="tabs">
							  <li class="active">
								<a><i class="icon-comments"></i><span>All User List</span></a> 
							  </li>


							 </ul>


							 </ul>



						  </div>
			




								<div class="row">
								  <div class="col-lg-12">
									<div class="widget-container fluid-height clearfix">

									  <div class="widget-content padded clearfix">
										<table class="table table-bordered table-striped" id="dataTable1">
										  <thead>
										  <tr row="">
											<th class="check-header hidden-xs">
											  S.no
											</th>
											<th>Unique Number</th>
											<th>Name</th>
											<th>Address</th>
											<th>Contact</th>
											<th>CNIC</th>
											<th>User I.D</th>
											<th>Package</th>
											<th>Id Pass</th>
											</tr></thead>
										  <tbody>
											<?php
												$sql = "SELECT * FROM customer LEFT JOIN package ON customer.cuspackage = package.packageid";
												$result = $conn->query($sql);
												$serialnum = '1';
												while($row = $result->fetch_assoc()) {
											?>
													<tr>
													  <td>
														<?php echo $serialnum; ?>
													  </td>

													  <td>
														<?php echo $row['cussno'];  ?>
													  </td>
													  <td>
														<?php echo $row['cusname'];  ?>
													  </td>
													  <td>
														<?php echo $row['cusaddress'];  ?>
													  </td>
													  <td>
														<?php echo $row['cuscontact']; ?>
													  </td>
													  <td>
														<?php echo $row['cuscnic']; ?>
														</td>


													  


													  <td>
																									  



														<?php echo $row['cususerid']; ?> 
													  </td>

													  <td>
														<?php echo $row['packagename']; ?>
													  </td>
													<td>
														<?php echo $row['cusidpass']; ?>
													  </td>

				  </div>
			</div>
		</div>
	</div>

													</tr>
												<?php
														$serialnum++;
													}
												?>

										  </tbody>
										</table>
									  </div>
									</div>
								  </div>
								</div>
											</div>
			</div>
		</div>
	</div>
	

	
	
	
	
<?php
}
}
 else {
 header('Location: /netpay/index.php');
 } 
ob_end_flush(); ?>