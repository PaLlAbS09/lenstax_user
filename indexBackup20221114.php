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

		$dataPoints1 = array(
				array("label"=> "GST Regular", "y"=> $selectQueryIndexGSTReguler),
				array("label"=> "GST Composition", "y"=> $selectQueryIndexGSTComposition),
				array("label"=> "Income Tax", "y"=> $selectQueryIndexIncomeTax),
				array("label"=> "PF Return", "y"=> $selectQueryIndexPFReturn),
				array("label"=> "ESIC Return", "y"=> $selectQueryIndexESICReturn),
				array("label"=> "Company Compliances", "y"=> $selectQueryIndexCompanyCompliances),
				array("label"=> "P.Tax Quarterly", "y"=> $it_selectQueryIndexPTaxQuarterlyoct_21),
				array("label"=> "Audit", "y"=> $selectQueryIndexAudit),
				array("label"=> "P.Tax Annual", "y"=> $selectQueryIndexPTaxAnnual),
				array("label"=> "Others", "y"=> $selectQueryIndexOthers)
			);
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
		<script>
			window.onload = function () {
				var chart = new CanvasJS.Chart("chartContainer", {
					animationEnabled: true,
					theme: "light2",
					title:{
						text: "Total Service Done By You"
					},
					axisY:{
						includeZero: true
					},
					legend:{
						cursor: "pointer",
						verticalAlign: "center",
						horizontalAlign: "right",
						itemclick: toggleDataSeries
					},
					data: [{
						type: "column",
						name: "GST",
						indexLabel: "{y}",
						yValueFormatString: "#0.##",
						showInLegend: true,
						dataPoints: <?php echo json_encode($dataPoints1, JSON_NUMERIC_CHECK); ?>
					}]
				});
				chart.render();
				 
				function toggleDataSeries(e)
				{
					if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible)
					{
						e.dataSeries.visible = false;
					}
					else
					{
						e.dataSeries.visible = true;
					}
					chart.render();
				}
			}
		</script>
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
							<div class="col-lg-6 col-md-12 col-sm-12">
								<div class="card bg-analytics text-white">
									<div class="card-content">
										<div class="card-body text-center">
											<img src="https://lenstax.com/auth/app-assets/images/elements/decore-left.png" class="img-left" alt="card-img-left">
											<img src="https://lenstax.com/auth/app-assets/images/elements/decore-right.png" class="img-right" alt="card-img-right">
											<div class="avatar avatar-xl bg-primary shadow mt-0">
												<div class="avatar-content">
													<i class="feather icon-award white font-large-1"></i>
												</div>
											</div>
											<div class="text-center">
												<h1 class="mb-2 text-white">Welcome <?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?>,</h1>
												<p class="m-auto w-75">You have done <strong>57.6%</strong> more sales today. Check your new badge in your profile.</p>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-12">
								<div class="card">
									<div class="card-header d-flex flex-column align-items-start pb-0">
										<div class="avatar bg-rgba-primary p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-users text-primary font-medium-5"></i>
											</div>
										</div>
										<h2 class="text-bold-700 mt-1 mb-25">
										<?php
											if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
											{
												$userCount = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM customer_master"));
											}
											else
											{
												$userCount = mysqli_num_rows(mysqli_query($conn,"select * from customer_master where customer_id in (SELECT customer_id FROM organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')"));
											}
											echo $userCount;
										?>
										</h2>
										<p class="mb-0">Active Users</p>
									</div>
									<div class="card-content">
										<div id="subscribe-gain-chart"></div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-12">
								<div class="card">
									<div class="card-header d-flex flex-column align-items-start pb-0">
										<div class="avatar bg-rgba-warning p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-package text-warning font-medium-5"></i>
											</div>
										</div>
										<h2 class="text-bold-700 mt-1 mb-25">
										<?php
											$orgCount = 0;
											if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
											{
												$selectOrganization = mysqli_query($conn,"SELECT * FROM organization_master where status='1'");
											}
											else
											{
												$selectOrganization = mysqli_query($conn,"SELECT * FROM organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status='1'");
											}
											$orgCount = mysqli_num_rows($selectOrganization);
											echo $orgCount;
										?>
										</h2>
										<p class="mb-0">Active Organization</p>
									</div>
									<div class="card-content">
										<div id="orders-received-chart"></div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0">
											<?php
												$orgCount1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
												echo $orgCount1;
											?>
											</h2>
											<p>Organization's DM</p>
										</div>
										<div class="avatar bg-rgba-primary p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-cpu text-primary font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0">
											<?php
												if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
												{
													$countTotalAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log"));
												}
												else
												{
													$countTotalAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where organization_id in (select organization_id from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')"));
												}
												echo $countTotalAsignedService;
											?>
											</h2>
											<p>Total Service</p>
										</div>
										<div class="avatar bg-rgba-success p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-server text-success font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0">
											<?php
												if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
												{
													$countPendingAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status not in ('6')"));
												}
												else
												{
													$countPendingAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status not in ('6') and organization_id in (select organization_id from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')"));
												}
												echo $countPendingAsignedService;
											?>	
											</h2>
											<p>Pending Services</p>
										</div>
										<div class="avatar bg-rgba-danger p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-activity text-danger font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div> 
							<div class="col-lg-3 col-sm-6 col-12">
								<div class="card">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0">
											<?php
												if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
												{
													$countDoneAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status='6'"));
												}
												else
												{
													$countDoneAsignedService = mysqli_num_rows(mysqli_query($conn,"select * from service_subscribe_log where status='6' and organization_id in (select organization_id from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')"));
												}
												echo $countDoneAsignedService;
											?>	
											</h2>
											<p>Done Services</p>
										</div>
										<div class="avatar bg-rgba-warning p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-check-circle text-success font-medium-5"></i> 
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php
						if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
						{
					?>
	                    <div class="row">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="mb-0">Target List - <?php echo date("F, Y")?></h4>
	                                </div>
	                                <div class="card-content">
	                                    <div class="table-responsive mt-1">
	                                        <table class="table table-bordered mb-0">
	                                            <thead>
	                                                <tr>
	                                                    <th>#</th>
	                                                    <th>Employee Name</th>
	                                                    <th>Target Amount By You</th>
	                                                    <th>Target Amount By Employee</th>
	                                                    <th>Received Amount</th>
	                                                </tr>
	                                            </thead>
	                                            <tbody> 
                                            	<?php 
                                            		$totalTargetByAdmin = 0.00; 
                                            		$totalTargetByUser = 0.00;
                                            		$totalAchivementAmountUser = 0.00;
                                            		$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001') order by user_id asc");
                                            		while($rowUser = mysqli_fetch_array($selectUser))
                                            		{
                                            			$selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$rowUser['user_id']."' and target_year='".date("Y")."' and target_month='".date("m")."'");
                                            			$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);

                                            			$achivementAmountUser = "0.00";
                                                    		
                                                		$selectOrganization = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$rowUser['user_id']."' and create_on<'".date("Y-m")."-06'");
                                        				if(mysqli_num_rows($selectOrganization)>0)
                                        				{
															while($rowOrganization = mysqli_fetch_array($selectOrganization)) 
															{
																$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where organization_id='".$rowOrganization['organization_id']."' and payment_date like '".date("Y-m")."-%'");
																while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
																{
																	$achivementAmountUser = $achivementAmountUser+$rowInvoiceDetails['total_professional_fees'];
																}
															}
														}

														$selectOrganizationUpcoming = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$rowUser['user_id']."' and create_on>'".date("Y-m")."-05'");
	                                    				if(mysqli_num_rows($selectOrganizationUpcoming)>0)
	                                    				{
															while($rowOrganizationUpcoming = mysqli_fetch_array($selectOrganizationUpcoming)) 
															{
																$selectInvoiceDetailsUpcoming = mysqli_query($conn,"select * from invoice_payment_details where organization_id='".$rowOrganizationUpcoming['organization_id']."' and payment_date like '".date("Y-m")."-%'");
																while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) 
																{
																	$achivementAmountUser = $achivementAmountUser+$rowInvoiceDetailsUpcoming['total_professional_fees'];
																}
															}
														}

                                            			$selectAgentData = mysqli_query($conn,"select * from agent_data_table where user_id='".$rowUser['user_id']."' and invoice_date like '".date("Y-m")."-%'");
	                                    				if(mysqli_num_rows($selectAgentData)>0)
	                                    				{
															while($rowAgentData = mysqli_fetch_array($selectAgentData)) 
															{
	                                        					$achivementAmountUser = $achivementAmountUser+$rowAgentData['income_amount'];
															}
														}
                                            			$totalAchivementAmountUser = $totalAchivementAmountUser+$achivementAmountUser;
                                    			?>
                                    				<tr>
                                					<?php
                                						if($rowUser['image_file']=="")
														{
                                        			?>
	                                                    <td class="p-1">
	                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
	                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
	                                                                <img class="media-object rounded-circle" src="../../../app-assets/images/portrait/small/avatar-s-11.jpg" alt="Avatar" height="30" width="30">
	                                                            </li>
	                                                        </ul>
	                                                    </td>
                                                    <?php
                                                    	}
                                                    	else
                                                    	{
                                                    ?>
	                                                    <td class="p-1">
	                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
	                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
	                                                                <img class="media-object rounded-circle" src="userImage/<?php echo $rowUser['image_file'];?>" alt="Avatar" height="30" width="30">
	                                                            </li>
	                                                        </ul>
	                                                    </td>
                                                    <?php
                                                		}
                                                	?>
	                                                    <td><a href="#" target="_blank"><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></a></td> 
                                                    	<td><a href="setTargetPresentMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank" data-toggle="popover" data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_org'];?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_admin_agent'];?>" data-trigger="hover" data-original-title="Target Set By You"><?php echo number_format($rowMonthlyTarget['target_amount_by_admin_org']+$rowMonthlyTarget['target_amount_by_admin_upcoming_org']+$rowMonthlyTarget['target_amount_by_admin_agent'],2,".","");?></a></td>
	                                                    <td><a href="setTargetPresentMonthForOrganization?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank" data-toggle="popover" data-content="From Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_org'];?>. From Upcoming Organization - <?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org'];?>. From Agent - <?php echo $rowMonthlyTarget['target_amount_by_user_agent'];?>" data-trigger="hover" data-original-title="Target Set By Employee"><?php echo number_format($rowMonthlyTarget['target_amount_by_user_org']+$rowMonthlyTarget['target_amount_by_user_upcoming_org']+$rowMonthlyTarget['target_amount_by_user_agent'],2,".","");?></a></td>
	                                                    <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($achivementAmountUser,2,".","");?></a></td>
	                                                </tr>
                                    			<?php
                                            		}
                                            	?> 
	                                            </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th></th>
	                                                    <th>Total </th>
	                                                    <th><?php echo number_format($totalTargetByAdmin,2,".","");?></th>
	                                                    <th><?php echo number_format($totalTargetByUser,2,".","");?></th>
	                                                    <th><?php echo number_format($totalAchivementAmountUser,2,".","");?></th>
                                                    </tr>
                                                </tfoot>
	                                        </table>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
                    <?php 
                    	}
                    	else
                    	{
            		?>
	                    <div class="row">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="mb-0">Target List For - <?php echo date("F, Y")?></h4>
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
                                            		$totalAchivementAmountUser = 0;
                                            		$totalAchivementAmountUserUpcoming = 0;
                                            		$totalAchivementAmountUserAgent = 0;

                                            		$selectMonthlyTarget = mysqli_query($conn,"select * from set_monthly_target where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and target_year='".date('Y')."' and target_month='".date('m')."'");
                                            		$rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget);

                                            		$selectOrganization = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' and create_on<'".date("Y-m")."-06'");
                                    				if(mysqli_num_rows($selectOrganization)>0)
                                    				{
														while($rowOrganization = mysqli_fetch_array($selectOrganization)) 
														{
															$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where organization_id='".$rowOrganization['organization_id']."' and payment_date like '".date("Y-m")."-%'");
															while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
															{
																$achivementAmountUser = $achivementAmountUser+$rowInvoiceDetails['total_professional_fees'];
															}
														}
													}
                                        			$totalAchivementAmountUser = $totalAchivementAmountUser+$achivementAmountUser;

                                            		$selectOrganizationUpcoming = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' and create_on>'".date("Y-m")."-05'");
                                    				if(mysqli_num_rows($selectOrganizationUpcoming)>0)
                                    				{
														while($rowOrganizationUpcoming = mysqli_fetch_array($selectOrganizationUpcoming)) 
														{
															$selectInvoiceDetailsUpcoming = mysqli_query($conn,"select * from invoice_payment_details where organization_id='".$rowOrganizationUpcoming['organization_id']."' and payment_date like '".date("Y-m")."-%'");
															while ($rowInvoiceDetailsUpcoming = mysqli_fetch_array($selectInvoiceDetailsUpcoming)) 
															{
																$achivementAmountUserUpcoming = $achivementAmountUserUpcoming+$rowInvoiceDetailsUpcoming['total_professional_fees'];
															}
														}
													}
                                        			$totalAchivementAmountUserUpcoming = $totalAchivementAmountUserUpcoming+$achivementAmountUserUpcoming;

                                            		$selectAgentData = mysqli_query($conn,"select * from agent_data_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and invoice_date like '".date("Y-m")."-%'");
                                    				if(mysqli_num_rows($selectAgentData)>0)
                                    				{
														while($rowAgentData = mysqli_fetch_array($selectAgentData)) 
														{
                                        					$totalAchivementAmountUserAgent = $totalAchivementAmountUserAgent+$rowAgentData['income_amount'];
														}
													}
                                            	?>
                                            		<tr>
	                                                    <td>Target Set By Admin</td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_org'];?></td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_upcoming_org'];?></td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_admin_agent'];?></td>
	                                                </tr>
	                                                <tr>
	                                                    <td>Target Set By You</td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_user_org'];?></td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_user_upcoming_org'];?></td>
	                                                    <td><?php echo $rowMonthlyTarget['target_amount_by_user_agent'];?></td>
	                                                </tr>
	                                                <tr>
	                                                    <td>Achivement</td>
	                                                    <td><?php echo number_format($totalAchivementAmountUser,2,".","")?></td>
	                                                    <td><?php echo number_format($totalAchivementAmountUserUpcoming,2,".","")?></td>
	                                                    <td><?php echo number_format($totalAchivementAmountUserAgent,2,".","")?></td>
	                                                </tr>
	                                            </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th>Total</th>
                                                        <th></th>
	                                                    <th></th>
	                                                    <th></th>
                                                    </tr>
                                                </tfoot>
	                                        </table>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
            		<?php
                    	}
                    ?>
	                    <div class="row">
	                        <div class="col-12">
	                            <div class="card">
	                                <div class="card-header">
	                                    <h4 class="mb-0">Collection/Expense Dtails</h4>
	                                </div>
	                                <div class="card-content">
	                                    <div class="table-responsive mt-1">
	                                        <table class="table table-hover-animation mb-0">
	                                            <thead>
	                                                <tr>
                                                	<?php 
                                                		if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
                                                		{
                                        			?>
	                                                    <th>#</th>
	                                                    <th>Name</th>
                                        			<?php
                                                		}
                                                	?>
	                                                    <th>For Month</th>
	                                                    <th>Professional Fees</th>
	                                                    <th>Government Fees</th>
	                                                    <th>Other Fees</th>
	                                                    <th>Expense For Organization</th>
	                                                    <th>Profit</th>
	                                                </tr>
	                                            </thead>
	                                            <tbody>
                                            	<?php 
                                            		if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
                                        			{
                                            			$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('".$_SESSION['userDataLenstaxCrm']['user_id']."')");
                                        			}
                                        			else
                                        			{
                                        				$selectUser = $selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                        			}
                                        			while($rowUser = mysqli_fetch_array($selectUser))
                                        			{
                                        				$totalProfessionalFees = 0.00;
                                        				$totalGovernmentFees = 0.00;
                                        				$totalOtherFees = 0.00;
                                        				$totalExpense = 0.00;

                                        				$selectOrganization = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$rowUser['user_id']."'");
                                        				if(mysqli_num_rows($selectOrganization)>0)
                                        				{
                                        					/*$previousMonthDate = date("Y-m-d",strtotime('-1 month'));*/
                                        					$previousMonthDate = date("Y-m-d");
															$previousMonthDateArray = explode("-",$previousMonthDate);
															$year = $previousMonthDateArray[0];
															$month = $previousMonthDateArray[1];

															while($rowOrganization = mysqli_fetch_array($selectOrganization)) 
															{
																$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where organization_id='".$rowOrganization['organization_id']."' and payment_date like '".date("Y-m")."-%'");
																while ($rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails)) 
																{
																	$totalProfessionalFees = $totalProfessionalFees+$rowInvoiceDetails['total_professional_fees'];
																	$totalGovernmentFees = $totalGovernmentFees+$rowInvoiceDetails['total_government_fees'];
																	$totalOtherFees = $totalOtherFees+$rowInvoiceDetails['total_other_fees'];
																}

																$selectExpenseDetails = mysqli_query($conn,"select * from expense_details where expense_for_type='Organization' and expense_for_id='".$rowOrganization['organization_id']."' and expense_date like '".date("Y-m")."-%'");
																while ($rowExpenseDetails = mysqli_fetch_array($selectExpenseDetails))
																{
																	$totalExpense = $totalExpense+$rowExpenseDetails['expense_amount'];
																}
															}
                                            	?>
	                                                <tr>
                                                	<?php 
                                                		if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
                                                		{
                                                			if($rowUser['image_file']=="")
															{
                                        			?>
	                                                    <td class="p-1">
	                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
	                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
	                                                                <img class="media-object rounded-circle" src="../../../app-assets/images/portrait/small/avatar-s-11.jpg" alt="Avatar" height="30" width="30">
	                                                            </li>
	                                                        </ul>
	                                                    </td>
	                                                    <?php
	                                                    	}
	                                                    	else
	                                                    	{
	                                                    ?>
	                                                    <td class="p-1">
	                                                        <ul class="list-unstyled users-list m-0  d-flex align-items-center">
	                                                            <li data-toggle="tooltip" data-popup="tooltip-custom" data-placement="bottom" data-original-title="<?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?>" class="avatar pull-up">
	                                                                <img class="media-object rounded-circle" src="userImage/<?php echo $rowUser['image_file'];?>" alt="Avatar" height="30" width="30">
	                                                            </li>
	                                                        </ul>
	                                                    </td>
	                                                    <?php
	                                                		}
	                                                	?>
	                                                    <td><?php echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];?></td>
                                        			<?php
                                                		}
                                                	?>
	                                                    <td><?php echo $month.", ".$year;?></td>
	                                                    <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($totalProfessionalFees,2,".","");?></a></td>
	                                                    <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($totalGovernmentFees,2,".","");?></a></td>
	                                                    <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($totalOtherFees,2,".","");?></a></td>
	                                                    <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format($totalExpense,2,".","");?></a></td>
	                                                    <td><a href="reportCollectionForPreviousMonth?id=<?php echo $function->dataEncryption($rowUser['user_id']);?>" target="_blank"><?php echo number_format((($totalProfessionalFees+$totalGovernmentFees+$totalOtherFees)-$totalExpense),2,".","");?></a></td>
	                                                </tr>
                                                <?php
                                            			}
                                            		}
                                            	?>
	                                            </tbody>
	                                        </table>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
					</section>
					<section id="chartjs-charts">
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Line Chart</h4>
									</div>
									<div class="card-content">
										<div class="card-body pl-0">
											<div class="height-300" id="chartContainer">
												
											</div>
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