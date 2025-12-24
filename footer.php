<div class="copywright" style="text-align:center;"><a href="http://sidtechno.com.pk/">Design and Develop by Sid Techno</a></div>
</body>

  <!-- used for show calendar -->
   <script src="assets/frontend/js/bootstrap.min.js" type="text/javascript"></script>
  <script src="assets/frontend/js/jquery.bootstrap.wizard.js" type="text/javascript"></script>
 <!-- ****************************** -->

  <script src="assets/frontend/js/datatable-editable.js" type="text/javascript"></script>


	<script type="text/javascript" language="javascript" src="assets/frontend/js/jquery.dataTables.js">
	</script>
	<script type="text/javascript" language="javascript" src="assets/frontend/js/shCore.js">
	</script>
	<script type="text/javascript" language="javascript" src="assets/frontend/js/demo.js">
	</script>
	<script type="text/javascript" language="javascript" class="init">
	

$(document).ready(function() {
	var selected = [];

	$("#customertab").DataTable({
        "processing": true,
        "serverSide": true,
		"ajax": "scripts/ids-arrays.php",
		"rowCallback": function( row, data ) {
			if ( $.inArray(data.DT_RowId, selected) !== -1 ) {
				$(row).addClass('selected');
			}
		}
	});
	$("#cardtab").DataTable({
		"processing": true,
		"serverSide": true,
		"ajax": "scripts/card.php",
		"rowCallback": function( row, data ) {
			if ( $.inArray(data.DT_RowId, selected) !== -1 ) {
				$(row).addClass('selected');
			}
		}
	});
	$("#paymenttab1").DataTable({
		"processing": true,
		"serverSide": true,
		"ajax": "scripts/payment1.php",
		"rowCallback": function( row, data ) {
			if ( $.inArray(data.DT_RowId, selected) !== -1 ) {
				$(row).addClass('selected');
			}
		}
	});
	$("#paymenttab2").DataTable({
		"processing": true,
		"serverSide": true,
		"ajax": "scripts/payment2.php",
		"rowCallback": function( row, data ) {
			if ( $.inArray(data.DT_RowId, selected) !== -1 ) {
				$(row).addClass('selected');
			}
		}
	});
	$("#paymenttab3").DataTable({
		"processing": true,
		"serverSide": true,
		"ajax": "scripts/payment3.php",
		"rowCallback": function( row, data ) {
			if ( $.inArray(data.DT_RowId, selected) !== -1 ) {
				$(row).addClass('selected');
			}
		}
	});
	$("#paymenttab4").DataTable({
		"processing": true,
		"serverSide": true,
		"ajax": "scripts/payment4.php",
		"rowCallback": function( row, data ) {
			if ( $.inArray(data.DT_RowId, selected) !== -1 ) {
				$(row).addClass('selected');
			}
		}
	});
	$("#statusofftab").DataTable({
		"processing": true,
		"serverSide": true,
		"ajax": "scripts/idss-arrays.php",
		"rowCallback": function( row, data ) {
			if ( $.inArray(data.DT_RowId, selected) !== -1 ) {
				$(row).addClass('selected');
			}
		}
	});
$( "#stutusid" ).click(function() {
	for ( var i = 0, l = selected.length; i < l; i++ ) {
		var urlList = "/netpay/statusfariya.php?userid="+selected[i]+""
		$.each( urlList.split( "," ), function( index, item ) {
			window.open( item, "_blank" )
		});
	}
			window.location.replace("/netpay/formlist.php");
});
	$('#customertab tbody').on('click', 'tr td:nth-child(1),tr td:nth-child(2),tr td:nth-child(3),tr td:nth-child(4),tr td:nth-child(5),tr td:nth-child(6),tr td:nth-child(7),tr td:nth-child(8),tr td:nth-child(9),tr td:nth-child(10),tr td:nth-child(11),tr td:nth-child(12),tr td:nth-child(13),tr td:nth-child(14)', function () {
		var id = this.closest('tr').id;
		var index = $.inArray(id, selected);
		if ( index === -1 ) {
			selected.push( id );
		} else {
			selected.splice( index, 1 );
		}

		$(this).closest('tr').toggleClass('selected');
	} );
	$('#statusofftab tbody').on('click', 'tr', function () {
		var id = this.id;
		var index = $.inArray(id, selected);
		if ( index === -1 ) {
			selected.push( id );
		} else {
			selected.splice( index, 1 );
		}

		$(this).toggleClass('selected');
	} );
} );

	</script>
  <!-- used for calendar -->
 <script src="assets/frontend/js/jquery.easy-pie-chart.js" type="text/javascript"></script>
 <!-- ******************************* -->

  <script src="assets/frontend/js/bootstrap-fileupload.js" type="text/javascript"></script>
<script src="assets/frontend/js/bootstrap-datepicker.js" type="text/javascript"></script>

  <script src="assets/frontend/js/bootstrap-timepicker.js" type="text/javascript"></script>
   <script src="assets/frontend/js/jquery.fancybox.pack.js" type="text/javascript"></script>
<script type="">

function checkAvailability() {
$("#loaderIcon").show();
jQuery.ajax({
url: "check_availability.php",
data:'appnic='+$("#appnic").val(),
type: "POST",
success:function(data){
$("#user-availability-status").html(data);
	$("#loaderIcon").hide();
},
error:function (){}
});
}

function checkAvailabilitypass() {
$("#loaderIconpass").show();
jQuery.ajax({
url: "check_availability_passport.php",
data:'passport='+$("#passport").val(),
type: "POST",
success:function(data){
$("#pass-availability-status").html(data);
	$("#loaderIconpass").hide();
},
error:function (){}
});
}


$(document).ready(function(){ 
$(".cnic").mask("99999-9999999-9"); 
$(".nocnic").mask("99999-9999999-9"); });</script>
<script>
/*  for mobile navigation
     $('.navbar-toggle').click(function() {
         return $('body, html').toggleClass("nav-open");
       });
*/
</script>

<!-- --- Date Pick --- -->
<script src="assets/frontend/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script src="assets/frontend/js/main.js" type="text/javascript"></script>
<script src="assets/frontend/js/jquery.sparkline.min.js" type="text/javascript"></script>
<script src="assets/frontend/js/jquery.inputmask.min.js" type="text/javascript"></script>
<script src="assets/frontend/js/jquery.validate.js" type="text/javascript"></script>
<script src="assets/frontend/js/jquery.isotope.min.js" type="text/javascript"></script>
<script src="assets/frontend/js/isotope_extras.js" type="text/javascript"></script>
 <script src="assets/frontend/js/select2.js" type="text/javascript"></script>
 <script src="assets/frontend/js/fullcalendar.min.js" type="text/javascript"></script>

<!-- --------Time Picker----- -->
<script src="assets/frontend/js/daterange-picker.js" type="text/javascript"></script>
<script src="assets/frontend/js/date.js" type="text/javascript"></script>

	<!-- --- Script for Loader --- -->
	<script>

		$(window).load(function() {
			$(".se-pre-con").fadeOut("slow");
		});


	</script>
	<!-- --- close Script for Loader --- -->

</html>