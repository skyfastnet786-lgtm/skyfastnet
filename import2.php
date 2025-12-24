<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' || $_SESSION['group'] == '1') {
	if ( isset($_POST["uploadcsv"]) ) {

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
            $storagename = "uploaded_file.csv";
            move_uploaded_file($_FILES["file"]["tmp_name"], "uploads/" . $storagename);
            echo "Stored in: " . "uploads/" . $_FILES["file"]["name"] . "<br />";

			define('CSV_PATH','uploads/'); // specify CSV file path
			$csv_file = CSV_PATH . "uploaded_file.csv"; // Name of your CSV file
			$csvfile = fopen($csv_file, 'r');
			$theData = fgets($csvfile);
			$i = 0;
				$fieldval = $_POST['field'];

			while (!feof($csvfile))
			{
			   $csv_data[] = fgets($csvfile, 1024);
			   echo "<pre>";
			   print($csv_data);
			   echo "</pre>";
			   $csv_array = explode(",", $csv_data[$i]);
			   echo "<pre>";
			   print($csv_array);
			   echo "</pre>";
			   $insert_csv = array();
			   if(isset($csv_array[0])) {
			   		$insert_csv['id'] = $csv_array[0];
				}
			   if(isset($csv_array[1])) {
			   		$insert_csv['pass'] = $csv_array[1];
				}

				// $sql6 = "INSERT INTO `card` (`cardnum`, `cardscratch`, `cardpack`, `cardstatus`) 
				// VALUES 
				// ('$name', '$address', '$contact', '$expiry')";
				// $result6 = $conn->query($sql6);
			   $i++;
			}
			echo "File data successfully imported to database!!"; 
            }
        }
     } else {
             echo "No file selected <br />";
     }
	}?>
	<form action="" name="uploadcsv" class="form-horizontal" method="post" enctype="multipart/form-data">
		<div class="row">
			<div class="col-lg-12">
				<h4>File Upload</h4>
				<input type="file" name="file" id="file" class="form-control" />
			</div>
			<div class="col-lg-12">
				<h4>Select Filed</h4>
				<select name="field">
					<option value="cusstatus">cusstatus</option>
					<option name="cussno">cussno</option>
					<option name="cususerid">cususerid</option>
					<option name="cusname">cusname</option>
					<option name="cusfathername">cusfathername</option>
					<option name="cuscnic">cuscnic</option>
					<option name="cusaddress">cusaddress</option>
					<option name="cuscontact">cuscontact</option>
					<option name="cusip">cusip</option>
					<option name="cusexpiry">cusexpiry</option>
					<option name="cusrouterip">cusrouterip</option>
					<option name="cusidpass">cusidpass</option>
					<option name="cuswirepass">cuswirepass</option>
					<option name="cusbalance">cusbalance</option>
					<option name="cusbalance">cusinstall</option>
					<option name="cusbalance">cuspackage</option>
					<option name="cusbalance">custype</option>
				</select>
			</div>
			<div class="col-lg-12">
				<button class="btn btn-primary pull-right" type="submit" name="uploadcsv">Save</button>
			
		</div>
	</form>
<?php
}
 }
 else {
 header('Location: /skyfast');
 } 
ob_end_flush(); 
include 'footer.php'; ?>