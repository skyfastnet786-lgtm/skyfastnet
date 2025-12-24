<?php
date_default_timezone_set("Asia/Karachi");
$conn = mysqli_connect("localhost","skyfast_payment","PakPanhwar786***","skyfast_payment");

// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }
?> 