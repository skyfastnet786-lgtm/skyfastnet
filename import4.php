<?php
ob_start();
session_start();
include 'header.php';
include 'connect.php';
if (isset($_SESSION['user'])) {
if($_SESSION['group'] == '2' AND $_SESSION['group'] == '1') {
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
			while (!feof($csvfile))
			{
			   $csv_data[] = fgets($csvfile, 1024);
			   $csv_array = explode(",", $csv_data[$i]);
			   $insert_csv = array();
			   if(isset($csv_array[0])) {
						$name = $csv_array[0];
				}
			   if(isset($csv_array[1])) {
						$wifipass = '123';
				}	
			   if(isset($csv_array[2])) {
						$address = $csv_array[2];
				}
			   if(isset($csv_array[3])) {
						$contact = $csv_array[3];
				}
			   if(isset($csv_array[4])) {
						$expiry = $csv_array[4];
				}
			   if(isset($csv_array[5])) {
						$userid = $csv_array[5];
				}
			   if(isset($csv_array[6])) {
						$ip = $csv_array[6];
				}
			   if(isset($csv_array[7])) {
						$pack = $csv_array[7];
				}	

					$sql = "SELECT * FROM package WHERE packagename = '$pack'";	
					$result = $conn->query($sql);
					while($row = $result->fetch_assoc()) { 
						$packid = $row['packageid'];
					}
					$packid  = '123';
					$sql6 = "INSERT INTO `customer` (`cusname`, `cusaddress`, `cuscontact`, `cusexpiry`, `cususerid`, `cusip`, `cuspackage`, `cuswirepass`) 
					VALUES 
					('$name', '$address', '$contact', '$expiry', '$userid', '$ip', '$packid', '$wifipass')";
					$result6 = $conn->query($sql6);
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
				<button class="btn btn-primary pull-right" type="submit" name="uploadcsv">Save</button>
			</div>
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