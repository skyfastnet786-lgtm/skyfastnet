<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {

if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {

	if (isset($_GET['loginid'])) {
	$loginid = $_GET['loginid'];
	$packsql = "SELECT * FROM customer LEFT JOIN package ON customer.cuspackage = package.packageid LEFT JOIN card ON customer.cuspackage = card.cardpack WHERE cusid = '$loginid' AND cardstatus = 'Unused' LIMIT 1";
	$packresult = $conn->query($packsql);
	while($packrow = $packresult->fetch_assoc()) { 
		$cardnumber = $packrow['cardnum'];
		$cusuuniqid = $packrow['cussno'];
		$userlogin = $packrow['cususerid'];
		$cardscratch = $packrow['cardscratch'];
		$cusid = $_GET['loginid'];
		if ($packrow['packagecompany'] == 'fiberish') { ?>
			<?php
					$sql6 = "UPDATE `card` SET  `cardstatus` =  'Used', carduser = '$cusid'  WHERE cardnum = $cardnumber";
					$result6 = $conn->query($sql6);
					if ($result6) {

					}	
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
								<a  href="#"><i class="fa fa-database"></i><span>Notepad Months</span></a>
							  </li>

							 </ul>

						  </div>

								<div class="row">
								  <div class="col-lg-12">
									<div class="widget-container fluid-height clearfix">

									  <div class="widget-content padded clearfix">
									<table border="0" cellpadding="0" cellspacing="0" width="100%" height="100%">
	
<p>&nbsp;</p>



		
		
				<form id="formABC" action="https://partner.fiberish.net.pk/user/user/all/<?php echo $cusuuniqid; ?>" method="POST" target="_blank">
				<input type="hidden" id="__viewstate" name="__viewstate" value="/mL6eVv5M46WjVYP0lMjrmK+ZEEb6E0LnsygV8ZfVVWqf5l99jEphgfFTVtnO5o8RkgZkP65bdYHXOMDFLJX9Q==">							
				<input type="hidden" name="form_timestamp" value="<?php echo date('Y-m-d G:i:s'); ?>">
				<input type="hidden" name="do_action" value="charge">
				<input type="hidden" name="data-userid=" value="<?php echo $cusuuniqid; ?>">
				<input type="hidden" name="STAGE" value="TWO">
				  <button>

	<span data-toggle="tooltip" title="" data-original-title="Mass Recharge">
				  <a class="btn btn-sm btn-icon btn-danger d-md-inline-block auto-renew-confirm" href="https://partner.fiberish.net.pk/user/user/view/<?php echo $cusuuniqid; ?>" style="padding-bottom:0px;" jc-attached="true"><i class="icon-refresh"></i></a>
				  </span>
				  
				  </button>

				  
				<div class="custom-control custom-checkbox">
					<input class="custom-control-input" type="checkbox" name="checkbox[]" id="https://partner.fiberish.net.pk/user/user/view/<?php echo $cusuuniqid; ?>" value="https://partner.fiberish.net.pk/user/user/view/<?php echo $cusuuniqid; ?>">
					<label class="custom-control-label" for="https://partner.fiberish.net.pk/user/user/view/<?php echo $cusuuniqid; ?>"></label>
					</div>
	
			</form>
			<script>
					$(document).ready(function() {	
						document.forms["myform"].submit();
					});
			</script>
		<?php } else { ?>
			<?php
				$cusid = $_GET['loginid'];
				$sql6 = "UPDATE `card` SET  `cardstatus` =  'Used', carduser = '$cusid' WHERE cardnum = '$cardnumber'";
				$result6 = $conn->query($sql6);
				if ($result6) {
					echo "please note <br>Card Number : ".$cardnumber ."<br> Card scatch : ".$cardscratch."<br> has been update used, if there is any issue in updating card than please change status from status page";
				}	
			?>
			<form id="formABC" action="https://panel.fariya.com/dealer_charge.php" method="POST" target="_blank">
				<input type="hidden" name="STAGE" value="TWO">
				<input type="text" name="loginname" value="<?php if (isset($_GET['loginid'])) { echo $userlogin; } ?>">
				<input type="text" name="cardcode" value="<?php if (isset($_GET['loginid'])) { echo $cardscratch; } ?>">
				<button id="btnSubmit" type="submit" class="button button5"><span>LOAD CARD</span></button>
			</form>
			
	
	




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
}
}
}
 else {
 header('Location: /netpay/index.php');
 } 
ob_end_flush(); 
include 'footer.php'; ?>