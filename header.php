<!DOCTYPE html>
<html>
<head>
    <title> Skyfast Payment Software   </title>
<?php //    <link href="//fonts.googleapis.com/css?family=Lato:100,300,400,700" media="all" rel="stylesheet" type="text/css" /> 	
?>

      <!-- ***** <link href="assets/frontend/css/datatables.min2.css" media="all" rel="stylesheet" type="text/css" /> ****** -->


    
    <link href="assets/frontend/css/bootstrap.min.css" media="all" rel="stylesheet" type="text/css" />

	<link rel="stylesheet" type="text/css" href="assets/frontend/js/shCore.css">
	<link rel="stylesheet" href="assets/font-awesome/css/font-awesome.min.css">
    <link href="assets/frontend/css/jquery.fancybox.css" media="all" rel="stylesheet" type="text/css" />
    <link href="assets/frontend/css/fullcalendar.css" media="all" rel="stylesheet" type="text/css" />
    <link href="assets/frontend/css/datatables.css" media="all" rel="stylesheet" type="text/css" />
    <link href="assets/frontend/css/datepicker.css" media="all" rel="stylesheet" type="text/css" />
    <link href="assets/frontend/css/timepicker.css" media="all" rel="stylesheet" type="text/css" />
    <link href="assets/frontend/css/style.css" media="all" rel="stylesheet" type="text/css" />
    <link href="assets/frontend/css/fancy-style.css" media="all" rel="stylesheet" type="text/css" />
    <link href="assets/frontend/css/jquery.fancybox-1.3.4.css" media="all" rel="stylesheet" type="text/css" />
    <!-- for mark_leave date design -->
    <link href="assets/frontend/css/jquery-ui.min.css" media="all" rel="stylesheet" type="text/css" />
    <!-- *********************************************************** -->

    <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport">
    <script src="assets/frontend/js/jquery-1.10.2.min.js" type="text/javascript">  </script>
     <!-- for mark_leave date  -->
  <script src="assets/frontend/js/jquery-ui.min.js" type="text/javascript"></script>
  <script src="assets/frontend/js/jquery.fancybox-1.3.4.js" type="text/javascript"></script>
  <script src="assets/frontend/js/web.js" type="text/javascript"></script>
  <!-- *************************************************************************** -->

	<style type="text/css" class="init">
		.statuson td, .statusoff td {
		}
		.sorting_1 {
			color: #000 !important;
		}
		.statuson td:nth-child(14) {

      box-shadow: inset -7px 7px 22px 0px rgba(50, 50, 50, 0.76);
      background : #23BF2B !important;
        font-size: 19px;
        clear: both;
        font-weight: bold;
        text-align: center;
		
		}
			
		.statusoff td:nth-child(14) {
			
  
      box-shadow: inset -7px 7px 22px 0px rgba(50, 50, 50, 0.8);
      background : #F72B00 !important;
        font-size: 19px;
        clear: both;
        font-weight: bold;
        text-align: center;
      
			
		}
		.selected {
		}
		.even {
			background: #E6E6E6;
		}
		.selected td:nth-child(14) {
			background : #000 !important;
			color : #fff;
		    font-size: 19px;
		    font-weight: bold;
		    text-align: center;
			box-shadow: inset -5px 5px 10px 2px rgba(252, 252, 252, 0.62);
		}
	</style>

<style>

/* Dropdown Button */
.dropbtn {
    background-color: #007aff;
    color: #85919fc4;
    border: none;
}

/* The container <div> - needed to position the dropdown content */
.dropdown {
    position: relative;
    display: inline-block;
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f1f1f1;
    min-width: 90px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
}

/* Links inside the dropdown */
.dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    
    
 
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #ddd}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
    display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
    background-color: #09a0ca;
}

</style>




  </head>
  <body class="default">
<div class="se-pre-con"></div>

    <div class="modal-shiftfix">
      <!-- Navigation -->
      <div class="navbar navbar-fixed-top scroll-hide">
        <div class="container-fluid top-bar">
          <div class="pull-right">
            <ul class="nav navbar-nav pull-right">	

            </ul>
          </div>
          <button class="navbar-toggle"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button>
          

			<p><a href="index.php?users=home">
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <img alt="SkyFast" src="../netpay/assets/frontend/images/logo.png" width="180" height="60" /></a>

          </div>
        <div class="container-fluid main-nav clearfix">
          <div class="nav-collapse">
          <ul class="nav">
              <li>
                <a class="<?php if (basename($_SERVER['PHP_SELF'])=='formlist.php' || basename($_SERVER['PHP_SELF'])=='form.php') { 
                  echo 'current';
                 } ?>" href="index.php?users=home">
                <span aria-hidden="true" class="fa fa-home fa-fw"></span>Customer</a>
              </li>
            <li>
                <a class="<?php if (basename($_SERVER['PHP_SELF']) =='package.php' || basename($_SERVER['PHP_SELF'])=='packageform.php') {
                  echo 'current';
                 } ?>" href="package.php">
                <span aria-hidden="true" class="fa fa-usd"></span>Package</a>
            </li>
            <li>
                <a class="<?php if (basename($_SERVER['PHP_SELF'])=='calendar.php') {
                  echo 'current';
                 } ?>" href="calendar.php">
                <span aria-hidden="true" class="fa fa-calendar"></span>Calendar</a>
            </li>
            <li>
                <a class="<?php if (basename($_SERVER['PHP_SELF'])=='card.php') {
                  echo 'current';
                 } ?>" href="card.php">
                <span aria-hidden="true" class="fa fa-credit-card"></span>Card</a>
            </li>
            <li>
                <a class="<?php if (basename($_SERVER['PHP_SELF'])=='payment.php' || basename($_SERVER['PHP_SELF'])=='paymentform.php') {
                  echo 'current';
                 } ?>" href="payment.php">
                <span aria-hidden="true" class="fa fa-cc-paypal"></span>Payment</a>
            </li>
            <li>
                <a class="<?php if (basename($_SERVER['PHP_SELF'])=='import2.php') {
                  echo 'current';
                 } ?>" href="import2.php">
                <span aria-hidden="true" class="fa fa-upload"></span>Import 2</a>
            </li>
            
            
            <li>
                <a class="<?php if (basename($_SERVER['PHP_SELF'])=='view.php') {
                  echo 'current';
                 } ?>" href="view.php">
                <span aria-hidden="true" class="fa fa-user-o"></span>View List</a>
            </li>
            
            
				<li>
					<a class="<?php if (basename($_SERVER['PHP_SELF'])=='user.php' || basename($_SERVER['PHP_SELF'])=='adduser.php') {
                  echo 'current';
                 } ?>" href="user.php">
                <span aria-hidden="true" class="fa fa-user-o"></span>User</a>
				</li>





            <li>

<div class="dropdown">
<button onclick="myFunction()" class="btn btn-primary:hover"> <span aria-hidden="true" class="fa fa-sticky-note" style="font-size:20px;color:red"></span>Notepad</a>
 </button>
  <div id="myDropdown" class="dropdown-content">
   		<a <span class=""><input type="button" class="btn btn-primary" value="January" href="january.php" onclick="window.open('january.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="February" href="february.php" onclick="window.open('february.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="March" href="march.php" onclick="window.open('march.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="April" href="april.php" onclick="window.open('april.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="May" href="may.php" onclick="window.open('may.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="June" href="june.php" onclick="window.open('june.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="July" href="july.php" onclick="window.open('july.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="August" href="august.php" onclick="window.open('august.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="September" href="september.php" onclick="window.open('september.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="October" href="october.php" onclick="window.open('october.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="November" href="november.php" onclick="window.open('november.php', 'newwindow');"></span> </a>
		<a <span class=""><input type="button" class="btn btn-primary" value="December" href="december.php" onclick="window.open('december.php', 'newwindow');"></span> </a>
		
  </div>
</div>

            </li>





            <li>
                <a class="" href="logout.php">
                <span aria-hidden="true" class="fa fa-sign-out"></span>Logout</a>
            </li>



            </ul>
          </div>
        </div>
      </div>
      </div><style>
.number1 {
    font-size: 1.5em;
    font-weight: 100;
    color: #007aff;
    line-height: 1.4em;
    padding-top: 8px;
    letter-spacing: -0.06em;
}
.number1 a {

    color: #999;

}
.widget-container .heading {
   font-size: 25px;
   color: #ff4c00;

}

.text_new{
    font-weight: 600;

}
</style>