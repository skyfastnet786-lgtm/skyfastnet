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
						<h3>Customer List</h3>
											</div>

			<div class="widget-container fluid-height">
				<div class="widget-content padded">
				 <div class="row">
		<div class="col-lg-12">
		   <a href="import.php" class="btn btn-default pull-right"> Import Excel</a>
		   <a href="form.php" class="btn btn-default pull-right"> Add Customer</a>
			<a href="payment.php" class="btn btn-default pull-right">Add Payment</a>


		</div>
		</div>
						  <div class="heading tabs">
							<i class="icon-sitemap"></i>	
							<ul class="nav nav-tabs pull-left" data-tabs="tabs">
							  <li class="active">
								<a  href="#"><i class="icon-comments"></i><span>All</span></a>
							  </li>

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
											<th>Name</th>
											<th>Address</th>
											<th>Contact</th>
											<th>IP</th>
											<th>User I.D</th>
											<th>Package</th>
											<th><?php echo date("F", strtotime("first day of previous month")); ?></th>
											<th><?php echo date("F"); ?></th>
											<th><?php echo date("F", strtotime("+1 months")); ?></th>
											<th>Expiry</th>
											<th>Wifi Pass</th>
											<th>Id Pass</th>
											<th>Action</th>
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
														<a href="history.php?id=<?php echo $row['cusid']; ?>"><?php echo $row['cusname']; ?></a>
													  </td>
													  <td>
														<?php echo $row['cusaddress'];  ?>
													  </td>
													  <td>
														<?php echo $row['cuscontact']; ?>
													  </td>
													  <td>
														<?php echo $row['cusip']; ?> 
													  </td>
													  <td>
														<?php echo $row['cususerid']; ?>
													  </td>
													  <td>
														<?php echo $row['packagename']; ?>
													  </td>
													  <td>
														<?php echo $row['cusprevbals']; ?>
													  </td>
													  <td>
														<?php echo $row['cusbalance']; ?>
													  </td>
													  <td>
														<?php echo $row['cusadvpay']; ?>
													  </td>
													  <td>
														<?php echo $row['cusexpiry']; ?>
													  </td>
													<td>
														<?php echo $row['cuswirepass']; ?>
													  </td>
													<td>
														<?php echo $row['cusidpass']; ?>
													  </td>
													<td>
													  <div class="btn-group">
													<ul style="list-style:none;">
													  <li style=" float:left; padding-left:10px;">
														<a href="print.php?id=<?php echo $row['cusid'];?>"><i class="fa fa-edit"></i>Print</a>
														  </li>
																										  <li style=" float:left; padding-left:10px;">
																										   <a href="form.php?id=<?php echo $row['cusid'];?>"><i class="fa fa-edit"></i>Edit</a>
																										 </li>
															<li style=" float:left; padding-left:10px;"><a id="various1" href="#inline<?php echo $row['cusid'];?>" title="Lorem ipsum dolor sit amet">Payment</a></li>
														</ul>
														
														</div>
													  </td>

	<div id="inline<?php echo $row['cusid'];?>" class="inline1" style="display:none;">
		<div class="row">
		   <div class="col-lg-12">
			  <div class=" padded">
					<h3>Payment form</h3>
				</div>
				<div class="widget-container fluid-height">
					<div class="widget-content padded">
					<?php
						$getpay = $row['cusid'];
						$sql3 = "SELECT * FROM customer LEFT JOIN package ON customer.cuspackage = package.packageid WHERE cusid = $getpay";
						$result3 = $conn->query($sql3);
						while($row3 = $result3->fetch_assoc()) { 
						$curmonth =  date('m');
						?>
							<form action="" name="payform" class="form-horizontal" method="post">
								<div class="row">
									<div class="col-lg-12">
										<h4>Payment</h4>
										<input class="form-control" type="text" name="amount" placeholder="Amount" id="it_prc1" value="<?php echo $row3['packageprice']; ?>">
										<input type="hidden" name="pkname" value="<?php echo $row3['cusid']; ?>">
										<input type="hidden" name="pkcom" value="<?php echo $row3['cuspackage']; ?>">
										<input type="hidden" name="customerid" value="<?php echo $row3['cusid']; ?>">
										<select name="pkmonth" >
											<option>Select Month</option>
											<option value="January" <?php if ($curmonth == '1') { echo 'selected'; } ?>>January</option>
											<option value="February" <?php if ($curmonth == '2') { echo 'selected'; } ?>>February</option>
											<option value="March" <?php if ($curmonth == '3') { echo 'selected'; } ?>>March</option>
											<option value="April" <?php if ($curmonth == '4') { echo 'selected'; } ?>>April</option>
											<option value="May" <?php if ($curmonth == '5') { echo 'selected'; } ?>>May</option>
											<option value="June" <?php if ($curmonth == '6') { echo 'selected'; } ?>>June</option>
											<option value="July" <?php if ($curmonth == '7') { echo 'selected'; } ?>>July</option>
											<option value="August" <?php if ($curmonth == '8') { echo 'selected'; } ?>>August</option>
											<option value="September" <?php if ($curmonth == '9') { echo 'selected'; } ?>>September</option>
											<option value="October" <?php if ($curmonth == '10') { echo 'selected'; } ?>>October</option>
											<option value="November" <?php if ($curmonth == '11') { echo 'selected'; } ?>>November</option>
											<option value="December" <?php if ($curmonth == '12') { echo 'selected'; } ?>>December</option>
										</select>
										<select name="payfor" >
											<option value="1">Monthly Charges</option>
											<option value="2">Installation Charges</option>
										</select>
										<input type="hidden" name="skyuserid" value="<?php echo $row3['cususerid']; ?>">
										<input type="hidden" name="skynic" value="<?php echo $row3['cuscnic']; ?>">
										<input type="hidden" name="curstatus" value="<?php echo $row3['cusstatus']; ?>">
										<input type="checkbox" name="status" value="1"><label><?php if ($row3['cusstatus'] == '1') { echo 'ON'; } else { echo 'OFF'; } ?> </label>
									</div>
									<div class="col-lg-12">
										<button class="btn btn-primary pull-right" type="submit" name="payform">Save</button>
									</div>
								</div>
							</form>
							<?php }?>
					 </div>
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
ob_end_flush(); 
include 'footer.php'; ?>