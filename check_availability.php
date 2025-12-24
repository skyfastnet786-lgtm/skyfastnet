<?php
include 'connect.php';

if(!empty($_POST["cuscnic"])) {
	$cuscnic = $_POST["cuscnic"];
	$sql = "SELECT * FROM customer WHERE cuscnic='$cuscnic'";
	$result = $conn->query($sql);
	if ($result->num_rows >= 1) {
		echo "<span class='status-not-available'>N.I.C Already Entered --- Use another N.I.C.</span>";
	} else { echo "<span class='status-available'>N.I.C Available.</span>"; }
}
?>