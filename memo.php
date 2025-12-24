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
			<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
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
    max-width: 300px;
    border: 1px solid;
    height: 445px;
    margin: 1% auto;
    padding-left: 15px;" onload="window.print()">
    

			    		<p class="sidtechno" style="font-size:8px; text-align:left;">
						&nbsp;</p>
						<h1 class="skyfast internet" style="text-align:center;padding-top:0 !important; margin-top:0 !important;     margin-bottom: 10px !important;     ">
						Cash Memo.</h2>
						
						<table border="1" width="95%">
							<tr>
								<td width="125">Date:</td>
								<td><?php echo $row['paytime']; ?></td>
							</tr>

							

							<tr>
								<td width="125">S.NO:</td>
								<td> <?php echo $row['payid']; ?> </td>
							</tr>

							

							<tr>
								<td width="125">Name:</td>
								<td> <?php echo $row['cusname']; ?></td>
							</tr>
							
							

							<tr>
								<td width="125"> <b>Login ID: </b></td>
								<td>  <b> <?php echo $row['cususerid']; ?>   </b></td>
							</tr>
							
							

							<tr>
								<td width="125">Monthly Charges:</td>
								<td> <?php echo $row['payamount']; ?> 
								x <?php echo $row['paymonth']; ?> <?php if ($row['paytomonth'] == 'None') {
							 } else { ?>
								- <?php echo $row['paytomonth']; ?>
							<?php } ?>
							</td>
							</tr>
							
							

							<tr>
								<td width="125">Installation Charges:</td>
								<td><?php if ($row['payinstall'] != '0' AND $row['payinstall'] != '') { ?> 
								: <?php echo $row['payinstall']; ?> <br> <?php } ?> <?php $totalpay = $row['payamount'] + $row['payinstall']; ?><br>




							</td>
							</tr>
							


							<tr>
								<td width="125">Total Pay:</td>
								<td> <?php echo $totalpay; ?></td>
							</tr>
														
							
							

	
 
						</table>
						
						 
	
</div>

				
				</p>

				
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