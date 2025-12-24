<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
?>
		  <div class="row">
		<div class="col-lg-12">
		<div class=" padded" >
						<h3>Package List</h3>
											</div>

			<div class="widget-container fluid-height">
				<div class="widget-content padded">
				 <div class="row">
		<div class="col-lg-12">
		   <a href="packageform.php" class="btn btn-default pull-right"> Add Package</a>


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
											<th>
											  Package Name
											</th>
											<th>Package Price</th>
											<th>Comapny</th>
											<th>Total</th>
											<th>Action</th>
											</tr></thead>
										  <tbody>
											<?php
												$sql = "SELECT * FROM package";
												$result = $conn->query($sql);
												$serialnum = '1';
												while($row = $result->fetch_assoc()) {
												$packageid = $row['packageid'];
											?>
													<tr>
													  <td>
														<?php echo $serialnum; ?>
													  </td>
													  <td>
														<?php echo $row['packagename']; ?>
													  </td>
													  <td>
														<?php echo $row['packageprice']; ?>
													  </td>
													  <td>
														<?php echo $row['packagecompany'];  ?>
													  </td>
													  <td>
															<?php 
																$sql2 = "SELECT * FROM customer WHERE cuspackage = $packageid";
																$result2 = $conn->query($sql2);
																echo $result2->num_rows; 
															?>
													  </td>
													<td>
													  <div class="btn-group">
													<ul style="list-style:none;">
														  <li style=" float:left; padding-left:10px;">
														   <a href="packageform.php?id=<?php echo $row['packageid'];?>"><i class="fa fa-edit"></i>Edit</a>
														 </li>
														  <li style=" float:left; padding-left:10px;">
														<a href="packageform.php?delete=<?php echo $row['packageid'];?>"><i class="fa fa-edit"></i>Delete</a>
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