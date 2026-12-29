<?php
	ob_start(); 
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>"; 
	}
	else
	{ 
		include 'base/databaseConnection.php'; 
    			
		$mainPageName = "Dashboard";
		$subPageName = ""; 

		$financial_year = "";
		if ( date('m') > 3 )
		{
			$year = date('y') + 1;
			$financial_year = date("Y").'-'.$year; 
		}
		else
		{
			$year = date('Y')-1;
			$financial_year = $year.'-'.date('y');
		}
		if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
		{
			$q = mysqli_query($conn, "SELECT sm.service_group, COUNT(subscription_log.log_id) as cnt FROM service_subscribe_log subscription_log JOIN service_master sm ON subscription_log.service_id = sm.id WHERE subscription_log.status='6' AND subscription_log.financial_year='$financial_year' GROUP BY sm.service_group");
			$groupCounts = [];
			while($r = mysqli_fetch_assoc($q)) $groupCounts[$r['service_group']] = $r['cnt'];
			$selectQueryIndexGSTReguler = $groupCounts['1'] ?? 0;
			$selectQueryIndexGSTComposition = $groupCounts['2'] ?? 0;
			$selectQueryIndexIncomeTax = $groupCounts['3'] ?? 0;
			$selectQueryIndexPFReturn = $groupCounts['4'] ?? 0;
			$selectQueryIndexESICReturn = $groupCounts['5'] ?? 0;
			$selectQueryIndexCompanyCompliances = $groupCounts['6'] ?? 0;
			$selectQueryIndexPTaxQuarterly = $groupCounts['7'] ?? 0;
			$selectQueryIndexAudit = $groupCounts['8'] ?? 0;
			$selectQueryIndexPTaxAnnual = $groupCounts['9'] ?? 0;
			$selectQueryIndexOthers = $groupCounts['10'] ?? 0;
		}
		else
		{
			$q = mysqli_query($conn, "SELECT sm.service_group, COUNT(subscription_log.log_id) as cnt FROM service_subscribe_log subscription_log JOIN service_master sm ON subscription_log.service_id = sm.id WHERE subscription_log.status='6' AND subscription_log.assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' AND subscription_log.financial_year='$financial_year' GROUP BY sm.service_group");
			$groupCounts = [];
			while($r = mysqli_fetch_assoc($q)) $groupCounts[$r['service_group']] = $r['cnt'];
			$selectQueryIndexGSTReguler = $groupCounts['1'] ?? 0;
			$selectQueryIndexGSTComposition = $groupCounts['2'] ?? 0;
			$selectQueryIndexIncomeTax = $groupCounts['3'] ?? 0;
			$selectQueryIndexPFReturn = $groupCounts['4'] ?? 0;
			$selectQueryIndexESICReturn = $groupCounts['5'] ?? 0;
			$selectQueryIndexCompanyCompliances = $groupCounts['6'] ?? 0;
			$selectQueryIndexPTaxQuarterly = $groupCounts['7'] ?? 0;
			$selectQueryIndexAudit = $groupCounts['8'] ?? 0;
			$selectQueryIndexPTaxAnnual = $groupCounts['9'] ?? 0;
			$selectQueryIndexOthers = $groupCounts['10'] ?? 0;
		}
?>
<!DOCTYPE html>
	<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Dashboard | Lenxtax</title>
        <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet"> 
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/extensions/swiper.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/charts/apexcharts.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css"> 
        <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/pages/knowledge-base.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/plugins/extensions/swiper.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/pages/dashboard-ecommerce.css">  
        <link rel="stylesheet" type="text/css" href="assets/css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.7/css/bootstrap.min.css" /> -->
        <style>
        	.newImage{
        		height: 366px;
        	}
        	.carousel-control-prev,
        	.carousel-control-next
        	{
        		border: none;
        		background: transparent !important;
        	}
			.footer-card
			{
				z-index: 999;
			}
			.inner-item
			{
				height: 412px;
			}
			.badge-light-tanmoy{
				color: #aa00ccff;
				background-color: #f6d0ffff;
			}
			.table-tanmoy{
				color: #626262;
				background-color: #edb9f9ff;
			}
			.carousel-item {
				position: relative; 
				display: none;
				float: left;
				width: 100%;
				margin-right: -100%;
				backface-visibility: hidden;
				transition: transform 3s 
				ease-in-out;
			}

			/* Ensure that all images inside the carousel have a fixed height */
			/* Ensure all images inside the carousel are the same size */
			.notification-image {
				width: 100%;          /* Makes the image fill the entire container */
				height: 200px;        /* Fixed height for all images */
				object-fit: cover;    /* Ensures the image covers the container without distortion */
				object-position: center;  /* Centers the image within the container */
				max-width: 100%;      /* Prevents image from overflowing */
			}
			.table-tanmoy th,.table-tanmoy thead th, .table-tanmoy td {
			    padding: 1rem;
			    vertical-align: middle;
				border: 1px solid #000 !important;
			}
			/*.table tbody th {
			    vertical-align: bottom;
			    border: 2px solid #121111 !important;
			}*/
			.blinking-div {
				animation: blinker 1.5s linear infinite;
			}
			@keyframes blinker {
				50% {
					opacity: 0;
				}
			}
        </style>
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>  
			<div class="content-wrapper">
				<div class="content-header row"></div> 
				<div class="content-body">
			<?php
				if($_SESSION['userDataLenstaxCrm']['user_role']=="1") 
				{
					include "indexAdminDashboard.php";
				}
				else
				{
					include "indexEmployeeDashboard.php";
				}
			?>
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div> 
		<div class="drag-target"></div> 
		<?php include 'base/footer.php'; ?> 
        <script src="app-assets/vendors/js/vendors.min.js"></script> 
		<script src="app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
        <script src="app-assets/vendors/js/extensions/swiper.min.js"></script>
        <script src="app-assets/vendors/js/charts/apexcharts.min.js"></script> 
        <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script> 
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script src="app-assets/js/scripts/components.js"></script>
        <script src="app-assets/js/scripts/pages/faq-kb.js"></script>
        <script src="app-assets/js/scripts/extensions/swiper.js"></script>
        <script src="app-assets/js/scripts/pages/app-chat.js"></script>
        <script src="app-assets/js/scripts/pages/dashboard-ecommerce.js"></script>
        <script src="app-assets/js/scripts/datatables/datatable.js"></script>
        <script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.7/js/bootstrap.bundle.min.js" ></script>
        <script>
        	function submitHotLinkDetails()
			{
				document.getElementById("submitHotLinkDetailsButton").style.display = "none";
				document.getElementById("loadingSubmitHotLinkDetailsButton").style.display = "block";

			    selectEmployee=document.getElementById("selectEmployee").value;
				selectOrganization=document.getElementById("selectOrganization").value;
				hotLinkDate=document.getElementById("hotLinkDate").value;				
				instructionDetails=document.getElementById("instructionDetails").value;
				instructionDetails = instructionDetails.replaceAll("&","~");

			    if(selectEmployee=="")
				{
					alert("Please Select Employee Befor Submit");
					document.getElementById("submitHotLinkDetailsButton").style.display = "block";
					document.getElementById("loadingSubmitHotLinkDetailsButton").style.display = "none";
					return;
				}
			    else if(selectOrganization=="")
				{
					alert("Please Select Organization Befor Submit");
					document.getElementById("submitHotLinkDetailsButton").style.display = "block";
					document.getElementById("loadingSubmitHotLinkDetailsButton").style.display = "none";
					return;
				}
			    else if(hotLinkDate=="")
				{
					alert("Please Select Date Befor Submit");
					document.getElementById("submitHotLinkDetailsButton").style.display = "block";
					document.getElementById("loadingSubmitHotLinkDetailsButton").style.display = "none";
					return;
				}
			    else if(instructionDetails=="")
				{
					alert("Please Provide Instruction Befor Submit");
					document.getElementById("submitHotLinkDetailsButton").style.display = "block";
					document.getElementById("loadingSubmitHotLinkDetailsButton").style.display = "none";
					return;
				}
			    else
			    {
			    	var datastring="selectEmployee="+selectEmployee+"&selectOrganization="+selectOrganization+"&hotLinkDate="+hotLinkDate+"&instructionDetails="+instructionDetails;
					$.ajax({
						url: "backendFilesFolders/indexHotLinkManageBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			} 
        	function closeHotLinkDetails(x)
			{
				document.getElementById("submitHotLinkDetailsButton"+x).style.display = "none";
				document.getElementById("loadingSubmitHotLinkDetailsButton"+x).style.display = "block"; 

				hotLinkId=document.getElementById("hotLinkId"+x).value;				
				instructionDetails=document.getElementById("closeRemarksDetails"+x).value;
				instructionDetails = instructionDetails.replaceAll("&","~");

			    if(instructionDetails=="")
				{
					alert("Please Provide Instruction Befor Submit");
					document.getElementById("submitHotLinkDetailsButton").style.display = "block";
					document.getElementById("loadingSubmitHotLinkDetailsButton").style.display = "none";
					return;
				}
			    else
			    {
			    	var datastring="hotLinkId="+hotLinkId+"&instructionDetails="+instructionDetails;
					$.ajax({
						url: "backendFilesFolders/indexHotListCloseBackend", 
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
        	function acceptRequest(x)
			{
			    if(confirm("Want to Accept The Request?"))
			    {
					var datastring="status=acceptRequest&requestId="+x;
					$.ajax({
						url: "backendFilesFolders/updateRequestStatus",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
        	function deleteHotListDetails(x)
			{
			    if(confirm("Want to Delete The Hot List?"))
			    {
					var datastring="status=deleteHotListDetails&requestId="+x;
					$.ajax({
						url: "backendFilesFolders/deleteHotListDetailsBackend",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
        	function getDashboardOrganization()
			{
				selectEmployee=document.getElementById("selectEmployee").value;

			    var datastring="selectEmployee="+selectEmployee;
				$.ajax({
					url: "backendFilesFolders/getDashboardOrganization",
					type:"post",
					catch:false,
					data:datastring,
					success: function(result)
					{
						document.getElementById("selectOrganization").innerHTML=result;
					}
				});
			}
			function declinedRequest(x)
			{
			    if(confirm("Want to Declined The Request?"))
			    {
					var datastring="status=declineRequest&requestId="+x;
					$.ajax({
						url: "backendFilesFolders/updateRequestStatus",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
			    }
			}
			function approveOrganization(x)
			{
				if(confirm("Are You Sure You Want To Approve?"))
				{
					valueId = document.getElementById("valueId"+x).value;
					var datastring="statusRole=approveOrganizationbyAdmin&valueId="+valueId; 
					$.ajax({
						url: "backendFilesFolders/updateStatusOrganization", 
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
				}
			}
			function declineOrganization(x)
			{
				if(confirm("Are You Sure You Want To Approve?"))
				{
					valueId = document.getElementById("valueId"+x).value;
					var datastring="statusRole=declineOrganizationbyAdmin&valueId="+valueId;
					$.ajax({
						url: "backendFilesFolders/updateStatusOrganization",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
				}
			}
			function updateManager(x)
			{
				var managerId = $('#selectManager'+x).val(); 
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateDedicatedManager",
					data:'managerId='+managerId+'&org_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						location.reload();
					}
				});
			}
			function updateRelationshipManager(x)
			{
				var managerId = $('#selectRelationshipManager'+x).val(); 
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateRelationshipManager",
					data:'managerId='+managerId+'&org_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						location.reload();
					}
				});
			}
			function updateWorkStatus(w, x, y, z, i, j) 
			{
				statusDetails = x;
				workAssignId = y;
				userId = z;
				pageName = i;
				const workDetailsByEmployee = document.getElementById(j).value;

				// Capture individual slots if they exist
				let slot1 = document.getElementById('slot1_' + pageName + w) ? document.getElementById('slot1_' + pageName + w).value : '';
				let slot2 = document.getElementById('slot2_' + pageName + w) ? document.getElementById('slot2_' + pageName + w).value : '';
				let slot3 = document.getElementById('slot3_' + pageName + w) ? document.getElementById('slot3_' + pageName + w).value : '';
				let slot4 = document.getElementById('slot4_' + pageName + w) ? document.getElementById('slot4_' + pageName + w).value : '';
				let slot5 = document.getElementById('slot5_' + pageName + w) ? document.getElementById('slot5_' + pageName + w).value : '';

				if(workDetailsByEmployee == "")
				{
					alert("Please Provide Work Details");
				}
				else
				{
					let dataString = "statusDetails="+statusDetails+"&workAssignId="+workAssignId+"&workDetailsByEmployee="+encodeURIComponent(workDetailsByEmployee)+"&userId="+userId+"&pageName="+pageName+"&role=updateStatus" +
					"&slot1="+encodeURIComponent(slot1)+"&slot2="+encodeURIComponent(slot2)+"&slot3="+encodeURIComponent(slot3)+"&slot4="+encodeURIComponent(slot4)+"&slot5="+encodeURIComponent(slot5);

					$.ajax({
						url: "backendFilesFolders/workStatusBackend",
						type: "POST",
						data: dataString,
						cache: false,
						success: function(result)
						{
							var str = result.trim();

							if (str === "1") 
							{
								alert("Action taken successfully...");
								location.reload();
							} 
							else if(str === "2") 
							{
								alert("Error in status update...");
								location.reload();
							}
							else
							{
								alert('error in role');
								location.reload();
							}
						}
					});
				}
			}

			function compileWorkDetails(platform, counter) {
				let slot1 = document.getElementById('slot1_' + platform + counter) ? document.getElementById('slot1_' + platform + counter).value.trim() : '';
				let slot2 = document.getElementById('slot2_' + platform + counter) ? document.getElementById('slot2_' + platform + counter).value.trim() : '';
				let slot3 = document.getElementById('slot3_' + platform + counter) ? document.getElementById('slot3_' + platform + counter).value.trim() : '';
				let slot4 = document.getElementById('slot4_' + platform + counter) ? document.getElementById('slot4_' + platform + counter).value.trim() : '';
				let slot5 = document.getElementById('slot5_' + platform + counter) ? document.getElementById('slot5_' + platform + counter).value.trim() : '';
				
				let parts = [];
				if(slot1) parts.push("1st 2 Hours: " + slot1);
				if(slot2) parts.push("2nd 2 Hours: " + slot2);
				if(slot3) parts.push("3rd 2 Hours: " + slot3);
				if(slot4) parts.push("4th 2 Hours: " + slot4);
				if(slot5) parts.push("Final Summary: " + slot5);
				
				document.getElementById('workDetailsByEmployee' + platform + counter).value = parts.join(' / ');
			}

			function updateAssignedWorkStatus(counter, statusRole, valueId, userId, platformName, workDetailsId) {
				let workDetails = document.getElementById(workDetailsId).value;
				let s1 = document.getElementById('slot1_' + platformName + counter) ? document.getElementById('slot1_' + platformName + counter).value : '';
				let s2 = document.getElementById('slot2_' + platformName + counter) ? document.getElementById('slot2_' + platformName + counter).value : '';
				let s3 = document.getElementById('slot3_' + platformName + counter) ? document.getElementById('slot3_' + platformName + counter).value : '';
				let s4 = document.getElementById('slot4_' + platformName + counter) ? document.getElementById('slot4_' + platformName + counter).value : '';
				let s5 = document.getElementById('slot5_' + platformName + counter) ? document.getElementById('slot5_' + platformName + counter).value : '';

				let datastring = "statusRole=" + statusRole + "&valueId=" + valueId + "&userId=" + userId + "&platformName=" + platformName + "&workDetails=" + encodeURIComponent(workDetails) + "&work_slot_1=" + encodeURIComponent(s1) + "&work_slot_2=" + encodeURIComponent(s2) + "&work_slot_3=" + encodeURIComponent(s3) + "&work_slot_4=" + encodeURIComponent(s4) + "&work_slot_5=" + encodeURIComponent(s5);

				$.ajax({
					url: "backendFilesFolders/assignWorkBackend",
					type: "post",
					data: datastring,
					success: function(result) {
						alert(result);
						location.reload();
					}
				});
			}

			function submitTomorrowSchedule(userId) {
				const form = document.getElementById('tmrwForm_' + userId);
				const formData = new FormData(form);
				formData.append('userId', userId);
				formData.append('role', 'submitTomorrowSchedule');

				$.ajax({
					url: "backendFilesFolders/workStatusBackend",
					type: "POST",
					data: Object.fromEntries(formData),
					success: function(result) {
						if(result.trim() == "1") {
							alert("Schedule submitted successfully for tomorrow!");
							location.reload();
						} else {
							alert("Error: " + result);
						}
					}
				});
			}
		</script>
	</body>
</html>
<?php
	}
?> 