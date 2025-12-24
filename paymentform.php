<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
$adminuser = $_SESSION['user'];
if (isset($_POST['formadd'])) {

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
	if (isset($_POST['status'])) {
		if ($_POST['status'] == '1') {
				if ($curstatus == '1' ) {?>
				<script>
				$(document).ready(function() {	
					var urlList = "/netpay/statusfariya.php?userid=<?php echo $skyuserid; ?>&nic=<?php echo $skynic; ?>&status=YES"
					$.each( urlList.split( "," ), function( index, item ) {
						window.open( item, "_blank" )
					});
					document.forms[0].submit()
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
					var urlList = "/netpay/statusfariya.php?userid=<?php echo $skyuserid; ?>&nic=<?php echo $skynic; ?>&status=NO"
					$.each( urlList.split( "," ), function( index, item ) {
						window.open( item, "_blank" )
					});
					document.forms[0].submit()
				});
				</script>
				<?php
					$sql6 = "UPDATE `customer` SET  `cusstatus` =  '1' WHERE cusid = $customerid";
					$result6 = $conn->query($sql6);
					if ($result6) {		
					}	
				}
			}
		}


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
?>
<script>
  $(document).ready(function(){
      window.open('/netpay/print2.php?id=<?php echo $last_pay;?>', "_blank"); // will open new tab on document ready
  });
</script>
<?php
	echo '<div class="col-lg-12">
								<a href="print2.php?id='.$last_pay.'" class="btn btn-primary">Print</a>
							</div>';
//	header('Location: /netpay/print2.php?id='.$last_pay);
}
if (isset($_POST['updateform'])) {

	$pkid = $_POST['pkid'];
	$amount = $_POST['amount'];
	$pkname = $_POST['pkname'];
	$pkcom = $_POST['pkcom'];
	$pkmonth = $_POST['pkmonth'];
	$payfor = $_POST['payfor'];
	$pkyear = date("Y");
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

	$sql6 = "UPDATE `package` SET  `payuser` =  '$pkname',  `paypackage` =  '$pkcom',  `paymonth` =  '$pkmonth',  `payamount` =  '$amount',  `payyear` =  '$pkyear',  `payfor` =  '$payfor',  `paydate` =  '$today' WHERE payid = $pkid";
	$result6 = $conn->query($sql6);
	if ($result6->num_rows == '1') {

	}	

	header('Location: /netpay/payment.php');
}
?>

<div class="row">
   <div class="col-lg-12">
	  <div class=" padded" >
			<h3>Payment form</h3>
		</div>
		<div class="widget-container fluid-height">
			<div class="widget-content padded">
			<?php
				if( isset($_GET['delete'])!="") { 
					$delete = $_GET['delete'];
					$sql = "DELETE FROM payment WHERE payid = $delete" ;
					$result = $conn->query($sql);
					if (isset($result)) {
						echo '<h1>Delete Successfully</h1>';
					} else {
						echo 'Sorry could not delete because id is not correct';
					}

				}
				if( isset($_GET['pay'])!="") { 
				$getpay = $_GET['pay'];
				$sql = "SELECT * FROM customer LEFT JOIN package ON customer.cuspackage = package.packageid WHERE cusid = $getpay";
				$result = $conn->query($sql);
				while($row = $result->fetch_assoc()) { 
				$curmonth =  date('m');
				?>
					<form action="" name="formadd" class="form-horizontal" method="post">
						<div class="row">
							<div class="col-lg-12">
								<h4>Payment</h4>
								<input class="form-control" type="text" name="amount" placeholder="Amount" id="it_prc1" value="<?php echo $row['packageprice']; ?>">
								<input type="hidden" name="pkname" value="<?php echo $row['cusid']; ?>">
								<input type="hidden" name="pkcom" value="<?php echo $row['cuspackage']; ?>">
								<input type="hidden" name="customerid" value="<?php echo $row['cusid']; ?>">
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
								<input type="hidden" name="skyuserid" value="<?php echo $row['cususerid']; ?>">
								<input type="hidden" name="skynic" value="<?php echo $row['cuscnic']; ?>">
								<input type="hidden" name="curstatus" value="<?php echo $row['cusstatus']; ?>">
								<input type="checkbox" name="status" value="1"><label><?php if ($row['cusstatus'] == '1') { echo 'ON'; } else { echo 'OFF'; } ?> </label>
							</div>
							<div class="col-lg-12">
								<button class="btn btn-primary pull-right" type="submit" name="formadd">Save</button>
							</div>
						</div>
					</form>
					
					<?php }
				}
				elseif( isset($_GET['id'])!="") { 
					$getid = $_GET['id'];

					$sql = "SELECT * FROM payment WHERE payid = $getid";

					$result = $conn->query($sql);
					if ($result->num_rows != '1') {
						header('Location: /netpay/payment.php');
					}
					while($row = $result->fetch_assoc()) { ?>
							<form action="" name="updateform" class="form-horizontal" method="post">
								<div class="row">
									<div class="col-lg-12">
										<h4>Payment</h4>
										<input class="form-control" type="text" name="amount" value="<?php echo $row['payamount']; ?>" id="it_prc1">
										<select name="pkname" >
											<option>Select Customer</option>
											<?php
												$sql3 = "SELECT * FROM customer";
												$result3 = $conn->query($sql3);
												while($row3 = $result3->fetch_assoc()) {
													echo '<option value="'.$row3['cusid'].'">'.$row3['cususerid'].'-'.$row3['cusname'].'</option>';
												}
											?>
										</select>
										<select name="pkcom" >
											<option>Select Package</option>
											<?php
												$sql2 = "SELECT * FROM package";
												$result2 = $conn->query($sql2);
												while($row2 = $result2->fetch_assoc()) {
													echo '<option value="'.$row2['packageid'].'">'.$row2['packagename'].'</option>';
												}
											?>
										</select>
										<select name="pkmonth" >
											<option>Select Month</option>
											<option value="January">January</option>
											<option value="February">February</option>
											<option value="March">March</option>
											<option value="April">April</option>
											<option value="May">May</option>
											<option value="June">June</option>
											<option value="July">July</option>
											<option value="August">August</option>
											<option value="September">September</option>
											<option value="October">October</option>
											<option value="November">November</option>
											<option value="December">December</option>
										</select>
										<select name="payfor" >
											<option value="1">Monthly Charges</option>
											<option value="2">Installation Charges</option>
										</select>
									</div>
									<div class="col-lg-12">
										<button class="btn btn-primary pull-right" type="submit" name="updateform">Save</button>
									</div>
							<?php
								}
							}
							else {
							?>
					<form action="" name="formadd" class="form-horizontal" method="post">
						<div class="row">
							<div class="col-lg-12">
								<h4>Payment</h4>
								<input class="form-control" type="text" name="amount" placeholder="Amount" id="it_prc1">
								<select name="pkname" >
									<option>Select Customer</option>
									<?php
										$sql3 = "SELECT * FROM customer";
										$result3 = $conn->query($sql3);
										while($row3 = $result3->fetch_assoc()) {
											echo '<option value="'.$row3['cusid'].'">'.$row3['cususerid'].'-'.$row3['cusname'].'</option>';
										}
									?>
								</select>
								<select name="pkcom" >
									<option>Select Package</option>
									<?php
										$sql2 = "SELECT * FROM package";
										$result2 = $conn->query($sql2);
										while($row2 = $result2->fetch_assoc()) {
											echo '<option value="'.$row2['packageid'].'">'.$row2['packagename'].'</option>';
										}
									?>
								</select>
								<select name="pkmonth" >
									<option>Select Month</option>
									<option value="January">January</option>
									<option value="February">February</option>
									<option value="March">March</option>
									<option value="April">April</option>
									<option value="May">May</option>
									<option value="June">June</option>
									<option value="July">July</option>
									<option value="August">August</option>
									<option value="September">September</option>
									<option value="October">October</option>
									<option value="November">November</option>
									<option value="December">December</option>
								</select>
								<select name="payfor" >
									<option value="1">Monthly Charges</option>
									<option value="2">Installation Charges</option>
								</select>
							</div>
							<div class="col-lg-12">
								<button class="btn btn-primary pull-right" type="submit" name="formadd">Save</button>
							</div>
						</div>
					</form>
				<?php } ?>
			 </div>
		  </div>
	   </div>
	</div>
</div>
<?php
}
 }
 else {
 header('Location: /netpay');
 } 
ob_end_flush(); 
include 'footer.php'; ?>