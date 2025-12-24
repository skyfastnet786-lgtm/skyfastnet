<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
if (isset($_POST['formadd'])) {

	$pkid = $_POST['pkid'];
	$pkname = $_POST['pkname'];
	$pkprice = $_POST['pkprice'];
	$pkcom = $_POST['pkcom'];
	$pkunq = $_POST['pkunq'];


	$sql6 = "INSERT INTO `package` (`packagename`, `packageprice`, `packagecompany`, `packunique`) 
	VALUES 
	('$pkname', '$pkprice', '$pkcom', '$pkunq')";
	$result6 = $conn->query($sql6);

	header('Location: /netpay/package.php');
}
if (isset($_POST['updateform'])) {

	$pkid = $_POST['pkid'];
	$pkname = $_POST['pkname'];
	$pkprice = $_POST['pkprice'];
	$pkcom = $_POST['pkcom'];
	$pkunq = $_POST['pkunq'];

	$sql6 = "UPDATE `package` SET  `packagename` =  '$pkname',  `packageprice` =  '$pkprice',  `packagecompany` =  '$pkcom',  `packunique` =  '$pkunq' WHERE packageid = $pkid";
	$result6 = $conn->query($sql6);
	if ($result6->num_rows == '1') {

	}	

	header('Location: /netpay/package.php');
}
?>

<div class="row">
   <div class="col-lg-12">
	  <div class=" padded" >
			<h3>Package form</h3>
		</div>
		<div class="widget-container fluid-height">
			<div class="widget-content padded">
			<?php
				if( isset($_GET['delete'])!="") { 
					$delete = $_GET['delete'];
					$sql = "DELETE FROM package WHERE packageid = $delete" ;
					$result = $conn->query($sql);
					if (isset($result)) {
						echo '<h1>Delete Successfully</h1>';
						header('Location: /netpay/package.php');
					} else {
						echo 'Sorry could not delete because id is not correct';
					}

				}
				if( isset($_GET['id'])!="") { 
					$getid = $_GET['id'];

					$sql = "SELECT * FROM package WHERE packageid = $getid";

					$result = $conn->query($sql);
					if ($result->num_rows != '1') {
						header('Location: /netpay/package.php');
					}
					while($row = $result->fetch_assoc()) { ?>
							<form action="" name="updateform" class="form-horizontal" method="post">
								<div class="row">
									<div class="col-lg-12">
										<h4>Package</h4>
										<input class="form-control" type="hidden" name="pkid" placeholder="Package I.D" id="it_prc1" value="<?php echo $row['packageid']; ?>">
										<input class="form-control" type="text" name="pkunq" placeholder="Package Unique I.D" id="it_prc1" value="<?php echo $row['packunique']; ?>">
										<input class="form-control" type="text" name="pkname" placeholder="Package Name" id="it_prc1" value="<?php echo $row['packagename']; ?>">
										<input class="form-control" type="text" name="pkprice" placeholder="Package Price" id="it_prc1" value="<?php echo $row['packageprice']; ?>">
										<input class="form-control" type="text" name="pkcom" placeholder="Package Company" id="it_prc1" value="<?php echo $row['packagecompany']; ?>">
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
								<h4>Package</h4>
								<input class="form-control" type="text" name="pkname" placeholder="Package Name" id="it_prc1">
								<input class="form-control" type="text" name="pkunq" placeholder="Package Unique I.D" id="it_prc1">
								<input class="form-control" type="text" name="pkprice" placeholder="Package Price" id="it_prc1">
								<input class="form-control" type="text" name="pkcom" placeholder="Package Company" id="it_prc1">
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
 header('Location: /skyfast');
 } 
ob_end_flush(); 
include 'footer.php'; ?>