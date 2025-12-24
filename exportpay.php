<?php
ob_start();
session_start();
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
?>
		  <div class="row">
		<div class="col-lg-12">
		<div class=" padded" >
											</div>

			<div class="widget-container fluid-height">
				<div class="widget-content padded">
				 <div class="row">
		<div class="col-lg-12">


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
										<table id="dataTable1" class="display" cellspacing="0" width="100%">
										  <thead>
										  <tr row="">
											<th>S.no</th>
											<th>Pay User</th>
											<th>Package Name</th>
											<th>Pay month</th>
											<th>Pay For</th>
											<th>Pay amount</th>
											<th>Pay Year</th>
											</tr></thead>
										  <tbody>
											<?php
												$sql = "SELECT * FROM payment LEFT JOIN customer ON payment.payuser = customer.cusid LEFT JOIN package ON payment.paypackage = package.packageid";
												$result = $conn->query($sql);
												$serialnum = '1';
												while($row = $result->fetch_assoc()) {
												$payid = $row['payid'];
											?>
													<tr>
													  <td>
														<?php echo $row['payid'];?>
													  </td>
													  <td>
														<?php echo $row['cususerid']; ?> -
														<?php echo $row['cusname']; ?>
													  </td>
													  <td>
														<?php echo $row['packagename']; ?>
													  </td>
													  <td>
														<?php echo $row['paymonth'];  ?>
													  </td>
													  <td>
														<?php if ($row['payfor'] == '1') { echo 'Monthly'; } else { echo 'Installtalation'; }  ?>
													  </td>
													  <td>
														<?php echo $row['payamount'];  ?>
													  </td>
													  <td>
														<?php echo $row['payyear'];  ?>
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
	
		<?PHP
  function cleanData(&$str)
  {
    $str = preg_replace("/\t/", "\\t", $str);
    $str = preg_replace("/\r?\n/", "\\n", $str);
    if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"';
  }

  // filename for download
  $filename = "website_payment_data_" . date('Ymd') . ".xls";

  header("Content-Disposition: attachment; filename=\"$filename\"");
  header("Content-Type: application/vnd.ms-excel");

  $flag = false;
  foreach($data as $row) {
    if(!$flag) {
      // display field/column names as first row
      echo implode("\t", array_keys($row)) . "\r\n";
      $flag = true;
    }
    array_walk($row, __NAMESPACE__ . '\cleanData');
    echo implode("\t", array_values($row)) . "\r\n";
  }
  exit;
?>
	
	
	
	
<?php
}
}
 else {
 header('Location: /netpay/index.php');
 } 
ob_end_flush(); ?>