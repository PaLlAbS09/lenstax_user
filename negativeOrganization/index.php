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
			$selectQueryIndexGSTReguler = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='1') and status='6' and financial_year='".$financial_year."'")); 
			$selectQueryIndexGSTComposition = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='2') and status='6' and financial_year='".$financial_year."'"));
			$selectQueryIndexIncomeTax = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='3') and status='6' and financial_year='".$financial_year."'"));
			$selectQueryIndexPFReturn = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='4') and status='6' and financial_year='".$financial_year."'"));
			$selectQueryIndexESICReturn = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='5') and status='6' and financial_year='".$financial_year."'"));
			$selectQueryIndexCompanyCompliances = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='6') and status='6' and financial_year='".$financial_year."'"));
			$selectQueryIndexPTaxQuarterly = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='7') and status='6' and financial_year='".$financial_year."'"));
			$selectQueryIndexAudit = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='8') and status='6' and financial_year='".$financial_year."'"));
			$selectQueryIndexPTaxAnnual = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='9') and status='6' and financial_year='".$financial_year."'"));
			$selectQueryIndexOthers = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='10') and status='6' and financial_year='".$financial_year."'"));
		}
		else
		{
			$selectQueryIndexGSTReguler = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='1') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexGSTComposition = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='2') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexIncomeTax = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='3') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexPFReturn = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='4') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexESICReturn = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='5') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexCompanyCompliances = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='6') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexPTaxQuarterly = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='7') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexAudit = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='8') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexPTaxAnnual = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='9') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
			$selectQueryIndexOthers = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where service_id in (select id from service_master where service_group='10') and status='6' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and financial_year='".$financial_year."'"));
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
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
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
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script src="app-assets/js/scripts/components.js"></script>
        <script src="app-assets/js/scripts/pages/faq-kb.js"></script>
        <script src="app-assets/js/scripts/extensions/swiper.js"></script>
        <script src="app-assets/js/scripts/pages/app-chat.js"></script>
        <script src="app-assets/js/scripts/pages/dashboard-ecommerce.js"></script>
        <script src="app-assets/js/scripts/datatables/datatable.js"></script>
	</body>
</html>
<?php
	}
?> 