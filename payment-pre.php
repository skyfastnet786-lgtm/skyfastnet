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
						<h3>Customer List</h3>
											</div>

			<div class="widget-container fluid-height">
				<div class="widget-content padded">
				 <div class="row">
		<div class="col-lg-12">
		   <a href="paymentform.php" class="btn btn-default pull-right"> Add Payment</a>
		   <a href="import2.php" class="btn btn-default pull-right"> Import Password</a>


		</div>
		</div>
						  <div class="heading tabs">
							<i class="icon-sitemap"></i>	
							<ul class="nav nav-tabs pull-left" data-tabs="tabs">
							  <li class="cookie_set">
								<a  href="payment.php"><i class="icon-comments"></i><span>All</span></a>
							  </li>
							  <li class="active">
								<a  href="payment-pre.php"><i class="icon-comments"></i><span>Previous Month</span></a>
							  </li>
							  <li class="cookie_set">
								<a  href="payment-cur.php"><i class="icon-comments"></i><span>Current Month</span></a>
							  </li>
							  <li class="cookie_set">
								<a  href="payment-next.php"><i class="icon-comments"></i><span>Next Month</span></a>
							  </li>

							 </ul>

						  </div>

								<div class="row">
								  <div class="col-lg-12">
									<div class="widget-container fluid-height clearfix">

									  <div class="widget-content padded clearfix">
										<table id="paymenttab2" class="display" cellspacing="0" width="100%">
										  <thead>
										  <tr row="">
											<th>
											  S.no
											</th>
											<th>Pay User ID</th>
											<th>Pay User Name</th>
											<th>Package Name</th>
											<th>Pay month</th>
											<th>Pay For</th>
											<th>Pay amount</th>
											<th>Action</th>
											</tr></thead>
										  <tfoot>
										  <tr row="">
											<th>
											  S.no
											</th>
											<th>Pay User ID</th>
											<th>Pay User Name</th>
											<th>Package Name</th>
											<th>Pay month</th>
											<th>Pay For</th>
											<th>Pay amount</th>
											<th>Action</th>
											</tr></tfoot>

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