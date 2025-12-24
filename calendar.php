<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {

if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
	if (isset($_GET['year'])) {?>
		  <div class="row">
		<div class="col-lg-12">
		<div class=" padded" >
						<h3>Payment List</h3>
											</div>

			<div class="widget-container fluid-height">
				<div class="widget-content padded">
				 <div class="row">
		</div>
						  <div class="heading tabs">
							<i class="icon-sitemap"></i>	
							<ul class="nav nav-tabs pull-left" data-tabs="tabs">
							  <li class="active">
								<a  href="#"><i class="icon-comments"></i><span>Pay history</span></a>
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
											<th>
											  S.no
											</th>
											<th>Pay User</th>
											<th>User I.D</th>
											<th>Package Name</th>
											<th>Pay month</th>
											<th>Pay For</th>
											<th>Pay Amount</th>
											<th>Pay Year</th>
											<th>Action</th>
											</tr></thead>
										  <tbody>
											<?php
												$year = $_GET['year'];
												$month = $_GET['month'];
												$day = $_GET['day']; 
												$todaydate = $year.'-'.$month.'-'.$day;
												$sql = "SELECT * FROM payment LEFT JOIN customer ON payment.payuser = customer.cusid LEFT JOIN package ON payment.paypackage = package.packageid WHERE DATE(paytime) = '$todaydate'";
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
														<?php echo $row['cusname']; ?>
													  </td>
													  <td>
														<?php echo $row['cususerid']; ?>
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
													<td>
													  <div class="btn-group">
													<ul style="list-style:none;">

														  <li style=" float:left; padding-left:10px;">
														   <a href="print2.php?id=<?php echo $row['payid'];?>" target="_blank"><i class="fa fa-print" style="font-size:20px;color:blue;text-shadow: 1px 1px #000000"></i> Print</a>
														 </li>
	
														  <li style=" float:left; padding-left:10px;">
														   <a href="memo.php?id=<?php echo $row['payid'];?>" target="_blank"><i class="fa fa-print" style="font-size:20px;color: #a70b06;text-shadow: 1px 1px #000000"></i> Memo Print</a>
														  </li>
											  </li>											</ul>
														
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
													<div class="total" style="width:65%; float:left; font-size:22px;">Recieve</div>
													<div class="totalamount" style="width:35%; float:left; font-size:22px; font-weight:bold;">	<?php 	
													  $sql = " ";
														$res = mysqli_query($conn,"SELECT SUM(payamount) FROM payment WHERE DATE(paytime) = '$todaydate'");
														$row = mysqli_fetch_row($res);
														$sum = $row[0];
														echo $sum;
															?>
													</div>
													
													<?php if($_SESSION['group'] == '2') { ?>
													<div class="total" style="width:65%; float:left; font-size:22px;">Goal</div>
													<div class="totalamount" style="width:35%; float:left; font-size:22px; font-weight:bold;">	<?php 	
													  $sql = " ";
														$res2 = mysqli_query($conn,"SELECT SUM(packageprice) FROM package, customer WHERE customer.cuspackage = package.packageid");
														$row2 = mysqli_fetch_row($res2);
														$sum2 = $row2[0];
														echo $sum2;
															?>
													</div>
													<div class="total" style="width:65%; float:left; font-size:22px;">Goal</div>
													<div class="totalamount" style="width:35%; float:left; font-size:22px; font-weight:bold;">	<?php 	
													  $sql = " ";
														$res2 = mysqli_query($conn,"SELECT SUM(payamount) FROM payment WHERE paymonth = '$month'");
														$row2 = mysqli_fetch_row($res2);
														$sum2 = $row2[0];
														echo $sum2;
															?>
													</div>
													<?php } ?>
										<div class="clear" style="clear:both;"></div>
									</div>
								  </div>
								</div>
											</div>
			</div>
		</div>
	</div>

<?php
	}
$year =date("Y");
$month = date("F");
$monthnum = date("n");
$day = date("d");
?>

<div class="month">      
  <ul>
    <li class="prev">&#10094;</li>
    <li class="next">&#10095;</li>
    <li style="text-align:center">
      <?php echo $month; ?><br>
      <span style="font-size:18px"><?php echo $year; ?></span>
    </li>
  </ul>
</div>

<ul class="days">  
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=01">01</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=02">02</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=03">03</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=04">04</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=05">05</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=06">06</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=07">07</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=08">08</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=09">09</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=10">10</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=11">11</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=12">12</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=13">13</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=14">14</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=15">15</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=16">16</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=17">17</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=18">18</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=19">19</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=20">20</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=21">21</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=22">22</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=23">23</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=24">24</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=25">25</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=26">26</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=27">27</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=28">28</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=29">29</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=30">30</a></li>
  <li><a href="calendar.php?year=<?php echo $year; ?>&month=<?php echo $monthnum; ?>&day=31">31</a></li>
</ul>
<?php
}
	}
 else {
 header('Location: /netpay/index.php');
 } 
ob_end_flush(); 
include 'footer.php'; ?>
<script>
    $(function(){
      // bind change event to select
      $('#dynamic_select').on('change', function () {
          var url = $(this).val(); // get selected value
          if (url) { // require a URL
              window.location = url; // redirect
          }
          return false;
      });
    });
</script>