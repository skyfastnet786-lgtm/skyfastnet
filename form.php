<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
if (isset($_POST['formadd'])) {

	$uniquenum = $_POST['uniquenum'];
	$cusstatus = $_POST['cusstatus'];
	$cususerid = $_POST['cususerid'];
	$cusname = $_POST['cusname'];
	$cusfathername = $_POST['cusfathername'];
	$cuscnic = $_POST['cuscnic'];
	$cusaddress = $_POST['cusaddress'];
	$cuscontact = $_POST['cuscontact'];
	$cusip = $_POST['cusip'];
	$cusexpiry = $_POST['cusexpiry'];
	$cusrouterip = $_POST['cusrouterip'];
	
	$cusidpass = $_POST['cusidpass'];
	$cuswirepass = $_POST['cuswirepass'];
	
	$cusadvpay = $_POST['cusadvpay'];
	$cusprevbals = $_POST['cusprevbals'];
	$cusbalance = $_POST['cusbalance'];
	$cusinstall = $_POST['cusinstall'];
	$custype = $_POST['custype'];
	$cuspackage = $_POST['cuspackage'];

	$sql6 = "INSERT INTO `customer` (`cusstatus`, `cussno`, `cususerid`, `cusname`, `cusfathername`, `cuscnic`, `cusaddress`, `cuscontact`, `cusip`, `cusexpiry`, `cusrouterip`, `cusidpass`, `cuswirepass`, `cusadvpay`, `cusprevbals`, `cusbalance`, `cusinstall`, `cuspackage`, `custype`) 
	VALUES 
	('$cusstatus', '$uniquenum', '$cususerid', '$cusname', '$cusfathername', '$cuscnic', '$cusaddress', '$cuscontact', '$cusip', '$cusexpiry', '$cusrouterip', '$cusidpass', '$cuswirepass', '$cusadvpay', '$cusprevbals', '$cusbalance', '$cusinstall', '$cuspackage', '$custype')";
	$result6 = $conn->query($sql6);

	header('Location: /netpay/formlist.php');
}
if (isset($_POST['updateform'])) {

	$cusid = $_POST['cusid'];
	$uniquenum = $_POST['uniquenum'];
	$cusstatus = $_POST['cusstatus'];
	$cususerid = $_POST['cususerid'];
	$cusname = $_POST['cusname'];
	$cusfathername = $_POST['cusfathername'];
	$cuscnic = $_POST['cuscnic'];
	$cusaddress = $_POST['cusaddress'];
	$cuscontact = $_POST['cuscontact'];
	$cusip = $_POST['cusip'];
	$cusexpiry = $_POST['cusexpiry'];
	$cusrouterip = $_POST['cusrouterip'];
	
	$cusidpass = $_POST['cusidpass'];
	$cuswirepass = $_POST['cuswirepass'];
	
	$cusadvpay = $_POST['cusadvpay'];
	$cusprevbals = $_POST['cusprevbals'];
	$cusbalance = $_POST['cusbalance'];
	$cusinstall = $_POST['cusinstall'];
	$custype = $_POST['custype'];
	$cuspackage = $_POST['cuspackage'];

	$sql6 = "UPDATE `customer` SET  `cusstatus` =  '$cusstatus', `cussno` =  '$uniquenum',  `cususerid` =  '$cususerid',  `cusname` =  '$cusname',  `cusfathername` =  '$cusfathername',  `cuscnic` =  '$cuscnic',  `cusaddress` =  '$cusaddress',  `cuscontact` =  '$cuscontact',  `cusip` =  '$cusip',  `cusexpiry` =  '$cusexpiry',  `cusrouterip` =  '$cusrouterip',  `cusidpass` =  '$cusidpass',  `cuswirepass` =  '$cuswirepass',  `cusadvpay` =  '$cusadvpay',  `cusprevbals` =  '$cusprevbals',  `cusbalance` =  '$cusbalance',  `cusinstall` =  '$cusinstall',  `cuspackage` =  '$cuspackage',  `custype` =  '$custype' WHERE cusid = $cusid";
	$result6 = $conn->query($sql6);
	if ($result6) {

	}	

	header('Location: /netpay/formlist.php');
}
?>

<div class="row">
   <div class="col-lg-12">
	  <div class=" padded" >
			<h3>Customer form</h3>
		</div>
		<div class="widget-container fluid-height">
			<div class="widget-content padded">
			<?php
				if( isset($_GET['delete'])!="") { 
					$delete = $_GET['delete'];
					$sql = "DELETE FROM customer WHERE cusid = $delete" ;
					$result = $conn->query($sql);
					if (isset($result)) {
						echo '<h1>Delete Successfully</h1>';
						header('Location: /netpay/formlist.php');
					} else {
						echo 'Sorry could not delete because id is not correct';
					}

				}
				if( isset($_GET['id'])!="") { 
					$getid = $_GET['id'];

					$sql = "SELECT * FROM customer WHERE cusid = $getid";

					$result = $conn->query($sql);
					if ($result->num_rows != '1') {
						header('Location: /netpay/formlist.php');
					}
					while($row = $result->fetch_assoc()) { ?>
							<form action="" name="updateform" class="form-horizontal" method="post">
								<div class="row">
									<div class="col-lg-12">
										<h4>Customer</h4>
										<input class="form-control" type="hidden" name="cusid"  value="<?php echo $row['cusid']; ?>" placeholder="Unique Number"  id="it_prc1">
										<label>Unique Number</label>
										<input class="form-control" type="text" name="uniquenum"  value="<?php echo $row['cussno']; ?>"  id="it_prc1">
										<label>Customer Status</label>
										<select name="cusstatus"  class="form-control">
											<option value="1" <?php if ($row['cusstatus'] == '1') { echo 'selected'; } ?>>On</option>
											<option value="2" <?php if ($row['cusstatus'] == '2') { echo 'selected'; } ?>>Off</option>
										</select>
										<label>Customer User ID</label>
										<input class="form-control" type="text" name="cususerid"  value="<?php echo $row['cususerid']; ?>" placeholder="User ID" id="it_prc1">
										<label>Customer Name</label>
										<input class="form-control" type="text" name="cusname"  value="<?php echo $row['cusname']; ?>" placeholder="Customer Name" id="it_prc1">
										<label>Customer Father Name</label>
										<input class="form-control" type="text" name="cusfathername" value="<?php echo $row['cusfathername']; ?>" placeholder="Customer Father Name" id="it_prc1">
										<label>Customer N.I.C</label>
										<input class="form-control cnic" type="text" name="cuscnic" id="cuscnic"  value="<?php echo $row['cuscnic']; ?>" id="it_prc1" placeholder="Customer N.I.C" onBlur="checkAvailability()">
										<span id="user-availability-status"></span>
										<p><img src="assets/frontend/images/LoaderIcon.gif" id="loaderIcon" style="display:none;"/></p>
										<label>Customer Address</label>
										<input class="form-control" type="text" name="cusaddress"  value="<?php echo $row['cusaddress']; ?>" placeholder="Customer Address" id="it_prc1">
										<label>Customer Contact</label>
										<input class="form-control" type="text" name="cuscontact"  value="<?php echo $row['cuscontact']; ?>" placeholder="Customer Contact" >
										<label>Customer IP</label>
										<input class="form-control" type="text" name="cusip"  value="<?php echo $row['cusip']; ?>" placeholder="Local IP" >
										<label>Customer Expiry</label>
										<input class="form-control" type="text" name="cusexpiry" value="<?php echo $row['cusexpiry']; ?>" id="it_prc1" placeholder="Customer Expiry">
										<label>Customer VLAN</label>
										<input class="form-control" type="text" name="cusrouterip" value="<?php echo $row['cusrouterip']; ?>" id="it_prc1" placeholder="Customer VLAN">
										<label>Customer ID Password</label>

										<input class="form-control" type="text" name="cusidpass" value="<?php echo $row['cusidpass']; ?>" id="it_prc1" placeholder="ID password">
										<label>Customer Wireless Pass</label>
										<input class="form-control" type="text" name="cuswirepass" value="<?php echo $row['cuswirepass']; ?>" id="it_prc1" placeholder="Wireless password">
										<label>Customer Advance Month</label>

										<input class="form-control" type="text" name="cusadvpay" value="<?php echo $row['cusadvpay']; ?>" id="it_prc1" placeholder="Customer Advance Month">
										<label>Customer Prev Month</label>
										<input class="form-control" type="text" name="cusprevbals" value="<?php echo $row['cusprevbals']; ?>" id="it_prc1" placeholder="Customer Prev Month">
										<label>Customer Current Month</label>
										<input class="form-control" type="text" name="cusbalance" value="<?php echo $row['cusbalance']; ?>" id="it_prc1" placeholder="Customer Current Month">
										<label>Customer Install Fee</label>
										<input class="form-control" type="text" name="cusinstall" value="<?php echo $row['cusinstall']; ?>" id="it_prc1" placeholder="Customer Installation Fee">
										<label>Customer Type</label>
										<select name="custype" class="form-control">
											<option value="1" <?php if ($row['custype'] == '1') { echo 'selected'; } ?>>Residential</option>
											<option value="2" <?php if ($row['custype'] == '2') { echo 'selected'; } ?>>Business</option>
										</select>
										<label>Customer Package</label>
										<select name="cuspackage"  class="form-control">
											<option value='0'>Select Package</option>
											<?php
												$sql2 = "SELECT * FROM package";
												$result2 = $conn->query($sql2);
												while($row2 = $result2->fetch_assoc()) { ?>
													<option value="<?php echo $row2['packageid']; ?>" <?php if($row['cuspackage'] == $row2['packageid']) { echo'Selected'; }?>><?php echo $row2['packagename']; ?></option>
												<?php }
											?>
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
								<h4>Customer</h4>
								<label>Unique Number</label><input class="form-control" type="text" name="uniquenum" placeholder="Unique Number" id="it_prc1">
								<label>Status</label>
								<select name="cusstatus" >
									<option value="1">On</option>
									<option value="2">Off</option>
								</select>
								<label>User ID</label>
								<input class="form-control" type="text" name="cususerid" placeholder="User ID" id="it_prc1">
								<label>Customer Name</label>
								<input class="form-control" type="text" name="cusname" placeholder="Customer Name" id="it_prc1">
								<label>Customer Father Name</label>
								<input class="form-control" type="text" name="cusfathername" placeholder="Customer Father Name" id="it_prc1">
								<label>Customer N.I.C</label>
								<input class="form-control cnic" type="text" name="cuscnic" id="cuscnic" placeholder="41111-1111111-1"  id="it_prc1"  onBlur="checkAvailability()">
								<span id="user-availability-status"></span>
								<p><img src="assets/frontend/images/LoaderIcon.gif" id="loaderIcon" style="display:none;"/></p>
								<label>Customer Address</label>
								<input class="form-control" type="text" name="cusaddress" placeholder="Customer Address" id="it_prc1">
								<label>Customer Number</label>
								<input class="form-control" type="text" name="cuscontact" placeholder="Contact Number" id="it_prc1">
								<label>Customer I.P</label>
								<input class="form-control" type="text" name="cusip" placeholder="IP" id="it_prc1">
								<label>Customer Expiry</label>
								<input class="form-control" type="text" name="cusexpiry" placeholder="Expiry date" id="it_prc1">
								<label>Customer Router I.P</label>
								<input class="form-control" type="text" name="cusrouterip" placeholder="Router I.P" id="it_prc1">
								<label>Customer ID Password</label>
								
								<input class="form-control" type="text" name="cusidpass" placeholder="ID password" id="it_prc1">
								<label>Customer Wireless Password</label>
								<input class="form-control" type="text" name="cuswirepass" placeholder="wireless password" id="it_prc1">
								<label>Customer Advance Payment</label>
								
								<input class="form-control" type="text" name="cusadvpay" placeholder="Customer Adv Balance" id="it_prc1">
								<label>Customer Prev Balance</label>
								<input class="form-control" type="text" name="cusprevbals" placeholder="Customer Prev Balance" id="it_prc1">
								<label>Customer Balance</label>
								<input class="form-control" type="text" name="cusbalance" placeholder="Balance" id="it_prc1">
								<label>Customer Install Fee</label>
								<input class="form-control" type="text" name="cusinstall" placeholder="Install Fee" id="it_prc1">
								<label>Customer Type</label>
								<select name="custype" >
									<option value="1">Residential</option>
									<option value="2">Business</option>
								</select>
								<label>Customer Package</label>
								<select name="cuspackage" >
									<option value=''>Select Package</option>
									<?php
										$sql2 = "SELECT * FROM package";
										$result2 = $conn->query($sql2);
										while($row2 = $result2->fetch_assoc()) {
											echo '<option value="'.$row2['packageid'].'">'.$row2['packagename'].'</option>';
										}
									?>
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