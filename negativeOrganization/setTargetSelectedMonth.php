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
?> 
<!DOCTYPE html>
	<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Dashboard | Lenxtax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet"> 
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/charts/apexcharts.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/dashboard-analytics.css">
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
					<section id="dashboard-analytics">
	                    <div class="row">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="mb-0">Target List</h4>
	                                </div>
	                                <div class="card-content">
	                                    <div class="table-responsive mt-1">
	                                        <table class="table table-bordered mb-0">
	                                            <thead>
	                                                <tr>
	                                                    <th>#</th>
	                                                    <th>From Organization</th>
	                                                    <th>From Upcoming Organization</th>
	                                                    <th>From Agent</th>
	                                                </tr>
	                                            </thead>
	                                            <tbody> 
                                            	<?php
                                            		$dateMonth = $_GET['selectYear']."-".$_GET['selectMonth'];

                                            		$selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$function->dataDecryption($_GET['id'])."' and target_year='".$_GET['selectYear']."' and target_month='".$_GET['selectMonth']."'");
                                            		$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);
                                            	?>
                                            		<tr>
	                                                    <td>Target Set By Admin</td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_org'];?></td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];?></td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_agent'];?></td>
	                                                </tr>
	                                                <tr>
	                                                    <td>Target Set By Employee</td>
	                                                    <td><a href="setTargetPresentMonthForOrganization?id=<?php echo $function->dataEncryption($rowMonthlyTarget['user_id']);?>" target="_blank"><?php echo $rowMonthlyTarget['target_amount_by_user_org'];?></a></td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org'];?></td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_user_agent'];?></td>
	                                                </tr>
                                                <?php 
                                                	$achivementAmountUser = "0.00";
                                                	$achivementAmount1 = "0.00";
                                                	$achivementAmount2 = "0.00";
                                                	$achivementAmount3 = "0.00";
                                                    		
                                            		$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$function->dataDecryption($_GET['id'])."' and payment_date like '".$dateMonth."-%'");
													while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
													{
														$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetails['organization_id']."' and create_on<'".$dateMonth."-06'");
														if(mysqli_num_rows($selectOrganization)>0)
														{
															$achivementAmount1 = $achivementAmount1+$rowInvoiceDetails['total_professional_fees'];
														}
													}
													$achivementAmountUser = $achivementAmountUser+$achivementAmount1;

													$selectInvoiceDetailsUpcoming = mysqli_query($conn,"select * from invoice_payment_details where received_by='".$function->dataDecryption($_GET['id'])."' and payment_date like '".$dateMonth."-%'");
													while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) 
													{
														$selectOrganizationUpcoming = mysqli_query($conn,"select * from organization_master where organization_id='".$rowInvoiceDetailsUpcoming['organization_id']."' and create_on>'".$dateMonth."-05'");
														if(mysqli_num_rows($selectOrganizationUpcoming)>0)
														{
															$achivementAmount2 = $achivementAmount2+$rowInvoiceDetailsUpcoming['total_professional_fees'];
														}
													}
													$achivementAmountUser = $achivementAmountUser+$achivementAmount2;

                                        			$selectAgentData = mysqli_query($conn,"select * from agent_data_table where user_id='".$function->dataDecryption($_GET['id'])."' and invoice_date like '".$dateMonth."-%'");
                                    				if(mysqli_num_rows($selectAgentData)>0)
                                    				{
														while($rowAgentData = mysqli_fetch_array($selectAgentData)) 
														{
                                        					$achivementAmount3 = $achivementAmount3+$rowAgentData['income_amount'];
														}
													}
													$achivementAmountUser = $achivementAmountUser+$achivementAmount3;
                                                ?> 
	                                                <tr>
	                                                    <td>Achivement</td>
	                                                    <td><a href="reportCollectionForPreviousMonthOrganization?id=<?php echo $function->dataEncryption($rowMonthlyTarget['user_id']);?>" target="_blank"><?php echo number_format($achivementAmount1,2,".","");?></a></td> 
	                                                    <td><a href="reportCollectionForPreviousMonthUpcomingOrganization?id=<?php echo $function->dataEncryption($rowMonthlyTarget['user_id']);?>" target="_blank"><?php echo number_format($achivementAmount2,2,".","");?></a></td>
	                                                    <td><a href="reportCollectionForPreviousMonthAgent?id=<?php echo $_GET['id'];?>" target="_blank"><?php echo number_format($achivementAmount3,2,".","");?></a></td>
	                                                </tr>
	                                            </tbody>
	                                        </table>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
					</section>
				</div>
			</div>
		</div> 
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<?php include 'base/footer.php'; ?>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/charts/apexcharts.min.js"></script>
		<script src="app-assets/vendors/js/extensions/tether.min.js"></script>
		<script src="app-assets/vendors/js/extensions/shepherd.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/pages/dashboard-analytics.js"></script>
		<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
		<script src="app-assets/js/scripts/popover/popover.js"></script>
	</body>
</html>
<?php
	}
?> 