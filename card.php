<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {

if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') { ?>


		  <div class="row">
		<div class="col-lg-12">
		<div class=" padded" >
						<h3>Card List</h3>
											</div>

			<div class="widget-container fluid-height">
				<div class="widget-content padded">
				 <div class="row">
		</div>
		<div class="row">
		<div class="col-lg-12">
		   <a href="cardload.php" class="btn btn-default pull-right"> Add Card</a>
		   <a href="cardload.php?import=yes" class="btn btn-default pull-right"> Import Card</a>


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
										<table id="cardtab" class="display" cellspacing="0" width="100%">
											<thead>
												<tr>
													<th>S.no</th>
													<th>Package</th>
													<th>Card Number</th>
													<th>User ID</th>
													<th>Card Sratch</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
											</thead>
											<tfoot>
												<tr>
													<th>S.no</th>
													<th>Package</th>
													<th>Card Number</th>
													<th>User ID</th>
													<th>Card Sratch</th>
													<th>Status</th>
													<th>Action</th>
												</tr>
											</tfoot>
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