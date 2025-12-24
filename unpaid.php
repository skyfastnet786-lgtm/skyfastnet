<?php
ob_start();
session_start();
 include_once 'connect.php';
if (isset($_SESSION['user'])) {
if (isset($_GET['id'])) {
	$getappid = $_GET['id'];
	$sql = "SELECT * FROM payment LEFT JOIN customer ON payment.payuser = cusid WHERE payid=$getappid";
	$result = $conn->query($sql);
	if ($result->num_rows == 1) {
		while($row = $result->fetch_assoc()) {
		?>
			<html>
			<head>
			<title></title>
			
					<link rel="stylesheet" href="assets/frontend/css/bootstrap.min.css">
				<style>
				body {
					font-size: 20px;
					text-align : left;
				}
				h3 { padding: 0 !important; margin : 0 !important;}
				b, strong {  font-weigth: normal !important;}
				</style>
				
			</head>
				<body style="
    max-width: 600px;
    border: 1px solid;
    height: 345px;
    margin: 1% auto;
    padding-left: 15px;" onload="window.print()">
						
						<p>&nbsp;</p>
						<h1 class="skyfast internet" style="text-align:center;padding-top:0 !important; margin-top:0 !important;     margin-bottom: 10px !important;     ">Fariya Network (Pvt)Ltd.</h2>
						
						
						
						
						
				<div class="row">
					<div class="col-sm-6" style="text-align:right;width: 300px;float: left;margin: 0 !important;">
						<h4 class="Date"><div class="Date" style="text-align: left;width: 140%;">Date:</div></h4>
						<h4 class="S.NO"><div class="Sno" style="text-align: left;width: 140%;">S.NO:</div> </h4>
						<h4 class="Name" style=""><div class="Name" style="text-align: left;width: 140%;">Name</div></h4>
						<h4 class="Login" style=""><div class="Login" style="text-align: left;width: 140%;">Login </div></h4>
						<h4 class="monthly prize" style=""><div class="Total" style="text-align: left;width: 161%;">Monthly Charges</div></h4>
						<?php if ($row['payinstall'] != '0' AND $row['payinstall'] != '') { ?><h4 class="monthly prize" style=""><div class="Total" style="text-align: left;width: 161%;">Installation Charges</div></h4><?php } ?>
					<h4 class="Total payment" style=""><div class="Total" style="text-align: left;width: 155%;">Total Pay</div></h4>
						<h4 class="sign up" style=""><div class="signup" style="text-align: left;width: 147%;">Signature</div></h4>
					</div>
					<div class="col-sm-6" style="text-align:left;width: 290px;float: left;margin: 6px !important;">
							<span class="id" style="font-weight:normal;">:<span style="margin-left: 5px;text-decoration: underline;"><?php echo $row['paytime']; ?></span></span><br>
							<span class="id" style="font-weight:normal;">:<span style="margin-left: 5px;text-decoration: underline;"><?php echo $row['payid']; ?></span></span><br>
							<span class="Name" style="line-height:140%;font-weight:normal;">:<span style="margin-left: 5px;line-height:109%;text-decoration: underline;"><?php echo $row['cusname']; ?></span></span><br>
							<span class="id" style="line-height:165%;font-weight:normal;">:<span style="line-height:162%;margin-left: 5px;text-decoration: underline;"><?php echo $row['cususerid']; ?></span></span><br>

							<span class="amount" style="line-height:140%;font-weight:normal;">:<span style="margin-left: 5px;line-height:114%;text-decoration: underline;"><?php echo $row['payamount']; ?> x <?php echo $row['paymonth']; ?> <?php if ($row['paytomonth'] == 'None') {
							 } else { ?>
							- <?php echo $row['paytomonth']; ?>
							<?php } ?>
							</span></span><br>
						<?php if ($row['payinstall'] != '0' AND $row['payinstall'] != '') { ?><span class="amount" style="line-height:170%;font-weight:normal;">:<span style="line-height:162%;margin-left: 5px;text-decoration: underline;"><?php echo $row['payinstall']; ?></span></span><br><?php } ?>
							<?php $totalpay = $row['payamount'] + $row['payinstall']; ?>
							<span class="amount" style="font-weight:normal;">:<span style="text-decoration: underline;margin-left: 5px;    text-transform: uppercase;"><?php echo $totalpay; ?></span></span><br>
							
							
							<?php
							$adduser = $row['payadmin'];
							$sqls = "SELECT * FROM user WHERE userid=$adduser";
							$results = $conn->query($sqls);
							while($rows = $results->fetch_assoc()) {
							?>
							<span class="Name" style="line-height:130%;font-weight:normal;">:<span style="line-height:125%;margin-left: 5px;text-decoration: underline;"><?php echo $rows['username']; ?></span></span>
							
							<p> <img border="0" src="/netpay/images/Unpaid.png" width="148" height="52"> </p>
							
							<br>
							<?php } ?>
					</div>
				</div>
				<div>
                                  
				</div>
				</body>
			</html>

<?php
		}
	}
	else {
		$html = '<h2 style="text-aling: left;">Your link is incorrect</h2> ';
	}
}
else {
	$html = '<h2 style="text-aling: left;">Your link is incorrect</h2> ';
}
 }
 else {
 header('Location: /netpay/index.php');
 } 

ob_end_flush();?>