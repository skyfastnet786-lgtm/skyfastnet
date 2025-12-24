<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {

if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
	if (isset($_POST['formadd'])) {

		$pkid = $_POST['pkid'];
		$cardnum = $_POST['cardnum'];
		$cardsattus = $_POST['cardsattus'];
		$scratchcode = $_POST['scratchcode'];

		$sql6 = "INSERT INTO `card` (`cardpack`, `cardnum`, `cardstatus`, `cardscratch`) 
		VALUES 
		('$pkid', '$cardnum', '$cardsattus', '$scratchcode')";
		$result6 = $conn->query($sql6);
		echo '<h2 style="text-align:center;">New Card Inserted</h2>';
	}
	if (isset($_POST['updateform'])) {
		$cardid = $_POST['cardid'];
		$pkid = $_POST['pkid'];
		$cardnum = $_POST['cardnum'];
		$cardsattus = $_POST['cardsattus'];
		$scratchcode = $_POST['scratchcode'];

		$sql6 = "UPDATE `card` SET  `cardpack` =  '$pkid', `cardnum` =  '$cardnum', `cardstatus` =  '$cardsattus', `cardscratch` =  '$scratchcode' WHERE cardid = '$cardid'";
			$result6 = $conn->query($sql6);
			if ($result6) {

			}	

	}
?>

<div class="row">
   <div class="col-lg-12">
	  <div class=" padded" >
			<h3>card form</h3>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<h2>Card Example</h2>
<table border="1" width="100%" bordercolorlight="#06607991" bordercolordark="#06607991">
	<tr>
		<td>SERIAL NUMBER</td>
		<td>SCRATCH CODE</td>
		<td>CARD PACKAGE ID</td>
		<td>CARD STATUS</td>
	</tr>
	<tr>
		<td>1234567</td>
		<td>1 2 3 4 5 6 7 8 9 10 11 12</td>
		<td>00</td>
		<td>unused</td>
	</tr>
</table>

<h2>Save as type : CSV (Comma delimited) (*.csv)  </h2>


		</div>
		<?php if ($_GET['import'] == 'yes') {  ?>
			<?php if(isset($_POST['submitcsv'])) {

				   if ( isset($_FILES["file"])) {

			            //if there was an error uploading the file
			        if ($_FILES["file"]["error"] > 0) {
			            echo "Return Code: " . $_FILES["file"]["error"] . "<br />";

			        }
			        else {
                 		//if file already exists
			             if (file_exists("upload/" . $_FILES["file"]["name"])) {
			            echo $_FILES["file"]["name"] . " already exists. ";
			             }
			             else {
						//Store file in directory "upload" with the name of "uploaded_file.txt"
			           	$random = md5(time().uniqid());
			            $storagename = $random.$_FILES["file"]['name'];
			            move_uploaded_file($_FILES["file"]["tmp_name"], "uploads/" . $storagename);
			            echo "Stored in: " . "uploads/" . $random.$_FILES["file"]['name'] . "<br />";
						define('CSV_PATH','uploads/'); // specify CSV file path
						$csv_file = CSV_PATH . $random.$_FILES["file"]['name']; // Name of your CSV file
						$csvfile = fopen($csv_file, 'r');
						$theData = fgets($csvfile);
						$i = 0;
						$fieldval = $_POST['field'];
						$fh = fopen($csv_file, 'r'); // 1

						if ($fh) { // 2
						  while ( ($row = fgetcsv($fh)) !== false ) { // 3
						    $row1 = $row["0"];
						    $row2 = $row["1"];
						    $row3 = $row["2"];
						    $row4 = $row["3"];
							$sql6 = "INSERT INTO `card` (`cardnum`, `cardscratch`, `cardpack`, `cardstatus`) 
							VALUES 
							('$row1', '$row2', '$row3', '$row4')";
							$result6 = $conn->query($sql6);
						  }
						}

						fclose($fh); // 5
						
						echo "File data successfully imported to database!!"; 
			            }
			        }
			     } else {
			             echo "No file selected <br />";
			     }
			} ?>
			<div class="widget-container fluid-height">
				<div class="widget-content padded">
					<form action="" method="post" enctype="multipart/form-data" name="uploadcsv" id="uploadcsv">

						<label>Upload File</label>			
						<input name="file" type="file" id="ufile" size="50" />	
						<input type="submit" name="submitcsv" value="Submit">
					</form>
				</div>
			</div>
		<?php } else {?>
			<div class="widget-container fluid-height">
				<div class="widget-content padded">
				<?php
					if( isset($_GET['delete'])!="") { 
						$delete = $_GET['delete'];
						$sql = "DELETE FROM card WHERE cardid = $delete" ;
						$result = $conn->query($sql);
						if (isset($result)) {
							echo '<h1>Delete Successfully</h1>';
							header('Location: /netpay/card.php');
						} else {
							echo 'Sorry could not delete because id is not correct';
						}

					}
					if( isset($_GET['id'])!="") { 
						$getid = $_GET['id'];

						$sql = "SELECT * FROM card WHERE cardid = $getid";

						$result = $conn->query($sql);
						if ($result->num_rows != '1') {
							header('Location: /netpay/card.php');
						}
						while($row = $result->fetch_assoc()) { ?>
								<form action="" name="updateform" class="form-horizontal" method="post">
									<div class="row">
										<div class="col-lg-12">
											<h4>Card</h4>
											<input class="form-control" type="hidden" name="cardid" placeholder="card I.D" id="it_prc1" value="<?php echo $row['cardid'];?>">
											<select name="pkid">
												<?php $packsql = "SELECT * FROM package"; 
												$packresult = $conn->query($packsql);
												while($packrow = $packresult->fetch_assoc()) { ?>
													<option value="<?php echo $packrow['packageid'];?>"><?php echo $packrow['packagename'];?></option>
												<?php } ?>
											</select>
											<input class="form-control" type="text" name="cardnum" placeholder="Card Number" id="it_prc1" value="<?php echo $row['cardnum'];?>">
											<input class="form-control" type="text" name="scratchcode" placeholder="Scratch Code" id="it_prc1" value="<?php echo $row['cardscratch'];?>">
											<select name="cardsattus">
												<option value="Unused">Unused</option>
												<option value="Used">Used</option>
											</select>

										</div>
										<div class="col-lg-12">
											<button class="btn btn-primary pull-right" type="submit" name="updateform">Save</button>
										</div>
								<?php
									}
								}
								else {
								?>
						<form action="" name="formadd" class="form-horizontal" method="post">
							<div class="row">
								<div class="col-lg-12">
									<h4>card</h4>
									<select name="pkid">
										<?php $packsql = "SELECT * FROM package"; 
										$packresult = $conn->query($packsql);
										while($packrow = $packresult->fetch_assoc()) { ?>
											<option value="<?php echo $packrow['packageid'];?>"><?php echo $packrow['packagename'];?></option>
										<?php } ?>
									</select>
									<input class="form-control" type="text" name="cardnum" placeholder="Card Number" id="it_prc1">
											<input class="form-control" type="text" name="scratchcode" placeholder="Scratch Code" id="it_prc1">
									<input type="hidden" value="Unused" name="cardsattus">
								</div>
								<div class="col-lg-12">
									<button class="btn btn-primary pull-right" type="submit" name="formadd">Save</button>
								</div>


							</div>
						</form> 
					<?php } ?>
				 </div>
			  </div>
		   </div>
		<?php } ?>
	</div>
</div>
<?php
}
 }
 else {
 header('Location: /skyfast');
 } 
ob_end_flush(); 
include 'footer.php'; ?>