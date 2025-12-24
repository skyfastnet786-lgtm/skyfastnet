<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' AND $_SESSION['group'] == '1') {
if (isset($_POST['update'])) {
	$i = 1;
	if (isset($_POST['statuschange'])) {
		foreach ($_POST['statuschange'] as $statuschange) {?>
		<?php
			$sql = "SELECT * FROM customer WHERE cusid=$statuschange";
			$result = $conn->query($sql);
			while($row = $result->fetch_assoc()) {
				$skyuserid = $row['cususerid'];
				$skynic = $row['cuscnic'];
				if ($row['cusstatus'] == '1' ) {?>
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
					$sql6 = "UPDATE `customer` SET  `cusstatus` =  '2' WHERE cusid = $statuschange";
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
					$sql6 = "UPDATE `customer` SET  `cusstatus` =  '1' WHERE cusid = $statuschange";
					$result6 = $conn->query($sql6);
					if ($result6) {		
					}	
				}
			}


		}
	}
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
								<form action="" method="post" name="submit" id="statusform">
								  <div class="col-lg-12">
									<div class="widget-container fluid-height clearfix">

									  <div class="widget-content padded clearfix">
										<table class="table table-bordered table-striped">
										  <thead>
										  <tr row="">
											<th class="check-header hidden-xs">
											  S.no
											</th>
											<th>
											  Unique Code
											</th>
											<th>Name</th>
											<th>Address</th>
											<th>Contact</th>
											<th>IP</th>
											<th>User I.D</th>
											<th>I.D Pass</th>
											<th>Package</th>
											<th>Last Month</th>
											<th>Balance</th>
											<th>Adv Month</th>
											<th>Status</th>
											<th>Wifi Pass</th>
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
														<?php echo $row['cussno']; ?>
													  </td>
													  <td>
														<?php echo $row['cusname']; ?>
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
														<?php echo $row['cusidpass']; ?>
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
														<?php if ($row['cusstatus'] == '1') { echo 'ON'; } else { echo 'OFF'; } ?>
													  </td>
													  <td>
														<?php echo $row['cuswirepass']; ?>
													  </td>
													<td>
													  <div class="btn-group">
													<ul style="list-style:none;">
													  <li style=" float:left; padding-left:10px;">
														<input type="checkbox" value="<?php echo $row['cusid']; ?>" name="statuschange[]">
														</li>
														</ul>
														
														</div>
													  </td>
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
								<div class="col-lg-12">
									<button class="btn btn-primary pull-right" type="submit" name="update" >Save</button>
								</div>
								</form>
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