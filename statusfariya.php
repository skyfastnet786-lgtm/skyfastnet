<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
$userid = $_GET['userid'];

$sql = "SELECT * FROM customer LEFT JOIN package ON customer.cuspackage = package.packageid WHERE cusid=$userid";
$result = $conn->query($sql);
	while($row = $result->fetch_assoc()) {
		$skynic = $row['cuscnic'];
		$cususerid = $row['cususerid'];
		$cusuuniqid = $row['cussno'];
		$packageunqid = $row['packunique'];
		if (isset($_GET['bulk'])) {
			if ($row['cusstatus'] == '1' ) {
				$status = 'YES';
			}
			else {
				$status = 'NO';
			}


		} else {
			if ($row['cusstatus'] == '1' ) {
				$status = 'YES';
				$sql6 = "UPDATE `customer` SET  `cusstatus` =  '2' WHERE cusid = $userid";
				$result6 = $conn->query($sql6);
				if ($result6) {		
				}	
			}
			else {
				$status = 'NO';
				$sql6 = "UPDATE `customer` SET  `cusstatus` =  '1' WHERE cusid = $userid";
				$result6 = $conn->query($sql6);
				if ($result6) {		
				}	
			}
		}
		if ($row['packagecompany'] == 'fiberish') { ?>
			<?php if ($status == 'NO') { ?>
				<form name="redirection_form" id="redirection_form"  method="POST" action="https://partner.fiberish.net.pk/user/user/enableconnection/<?php echo $cusuuniqid; ?>" onSubmit="$('#message_block1').html('');var valRes = checkValidSimplePage('redirection_form','users'); return valRes;">
	
					<input class="ng-untouched ng-pristine ng-valid ng-star-inserted" type="checkbox" value="1" /></td>
				</form>
			<?php } else { ?>
				<form name="redirection_form" id="redirection_form" method="POST" action="https://partner.fiberish.net.pk/user/user/disableconnection/<?php echo $cusuuniqid; ?>" onSubmit="$('#message_block1').html('');var valRes = checkValidSimplePage('redirection_form','users'); return valRes;">

					<input class="ng-valid ng-star-inserted ng-dirty ng-touched" type="checkbox" value="false" /></td>
				</form>
			<?php } ?>
			<script>
					$(document).ready(function() {	
						document.forms["redirection_form"].submit();
					});
			</script>

		<?php } else {
			?>
			<form name="editform1" id="editform1" encType="multipart/form-data" method="post" action="https://panel.fariya.com/users_edit.php?editid1=<?php echo $cususerid; ?>" onSubmit="$('#message_block1').html('');var valRes = checkValidSimplePage('editform1','users'); return valRes;">
			<input type="hidden" name="a" value="edited">
			<input type="hidden" name="editid1" value="<?php echo $cususerid; ?>">
			<input type="hidden" name="value_nic_1" value="<?php echo $skynic; ?>">

			<input type="hidden" name="ACCOUNTSUSPENDED" value="<?php echo $status; ?>">
			 <span class="buttonborder" style="display:none;"><input id="savebutton1" class=button type=submit value="Save" onmouseover="this.focus();"></span>
			</form>
			</form>
			<script>
					$(document).ready(function() {	
						document.forms["editform1"].submit();
					});
			</script>
			<?php
		}
	} 
}
}
 else {
 header('Location: /netpay/index.php');
 } 
ob_end_flush(); 
include 'footer.php'; ?>