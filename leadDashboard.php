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
		if(in_array(78, $user_roles))
		{
			$totalOrganicLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from lead"));
			$unassignedOrganicLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from lead where lead_status='Pending' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
			$totalLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
			$assignedLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where assign_to not like ('') and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
			$pendingLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Pending' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
			$processLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Process' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
			$positiveLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Positive' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
			$wrongLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Wrong Lead' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
			$negetiveLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Negetive' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
			$proceedToCustomerLeadCount = mysqli_num_rows(mysqli_query($conn,"select * from new_lead where status='Proceed To Customer' and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));

			$totalLead = $pendingLeadCount+$processLeadCount+$positiveLeadCount+$wrongLeadCount+$negetiveLeadCount+$proceedToCustomerLeadCount;
			
			$dataPoints = array( 
				array("label"=>"Pending", "y"=>$leadPending),
				array("label"=>"Negative", "y"=>$leadNegative),
				array("label"=>"Convert To Customer", "y"=>$leadProceedToCustomer),
				array("label"=>"Process", "y"=>$leadProcess),
				array("label"=>"Wrong", "y"=>$leadWrong),
				array("label"=>"Positive", "y"=>$leadPositive)
			);

			$mainPageName = "Lead Dashboard";
			$subPageName = "";
?> 
<!DOCTYPE html>
	<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title>Lead Dashboard | Lenxtax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/ag-grid/ag-grid.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/ag-grid/ag-theme-material.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/dashboard-analytics.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/aggrid.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<style>
			/* Custom Dashboard Card Styles */
			.card.dashboard-stat-card {
				border: none;
				color: #fff;
				transition: all 0.3s ease-in-out;
				box-shadow: 0 10px 20px -10px rgba(0,0,0,0.4);
				position: relative;
				overflow: hidden;
			}
			.card.dashboard-stat-card:hover {
				transform: translateY(-5px);
				box-shadow: 0 15px 25px -10px rgba(0,0,0,0.3);
			}
			.card.dashboard-stat-card .card-body {
				padding: 1.5rem 1rem;
				position: relative;
				z-index: 2;
			}
			.card.dashboard-stat-card .avatar {
				background: rgba(255,255,255,0.15) !important;
				box-shadow: 0 4px 10px rgba(0,0,0,0.1);
			}
			.card.dashboard-stat-card .avatar i {
				color: #fff !important;
			}
			.card.dashboard-stat-card h2, .card.dashboard-stat-card p {
				color: #fff;
				text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
			}
			.card.dashboard-stat-card::after {
				content: '';
				position: absolute;
				top: -110%;
				left: -210%;
				width: 200%;
				height: 200%;
				opacity: 0;
				transform: rotate(30deg);
				background: rgba(255, 255, 255, 0.13);
				background: linear-gradient( to right, rgba(255, 255, 255, 0.13) 0%, rgba(255, 255, 255, 0.13) 77%, rgba(255, 255, 255, 0.5) 92%, rgba(255, 255, 255, 0.0) 100% );
				transition: all 0.5s ease-in-out;
			}
			.card.dashboard-stat-card:hover::after {
				opacity: 1;
				top: -30%;
				left: -30%;
			}

			.card.dashboard-summary-card { border: none; color: #fff; transition: all 0.3s ease-in-out; }
			.card.dashboard-summary-card .card-header { padding: 1.5rem; }
			.card.dashboard-summary-card:hover { transform: scale(1.02); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
			.card.dashboard-summary-card h2, .card.dashboard-summary-card p { color: #fff; }
			.card.dashboard-summary-card .avatar { background: rgba(255,255,255,0.2) !important; }
			.card.dashboard-summary-card .avatar i { color: #fff !important; }

			/* Gradients */
			.card-gradient-blue { background-image: linear-gradient(45deg, #3b82f6 0%, #60a5fa 100%); }
			.card-gradient-green { background-image: linear-gradient(45deg, #10b981 0%, #34d399 100%); }
			.card-gradient-orange { background-image: linear-gradient(45deg, #f97316 0%, #fb923c 100%); }
			.card-gradient-red { background-image: linear-gradient(45deg, #ef4444 0%, #f87171 100%); }
			.card-gradient-purple { background-image: linear-gradient(45deg, #8b5cf6 0%, #a78bfa 100%); }
			.card-gradient-cyan { background-image: linear-gradient(45deg, #06b6d4 0%, #22d3ee 100%); }
			.card-gradient-pink { background-image: linear-gradient(45deg, #ec4899 0%, #f472b6 100%); }
			.card-gradient-special { background-image: linear-gradient(45deg, #d946ef 0%, #c084fc 100%); }

			body.glass-dark-mode .ag-theme-material .ag-header-cell:first-of-type:hover{
				background-color: #f2f2f240 !important;
			}
		</style>
		<script>
			/*window.onload = function() {
				var chart = new CanvasJS.Chart("chartContainer", {
					animationEnabled: true,
					title: {
						text: "Total Lead Report"
					},
					subtitles: [{
						text: "This is your performance"
					}],
					data: [{
						type: "pie",
						yValueFormatString: "#,##0",
						indexLabel: "{label} ({y})",
						dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
					}]
				});
				chart.render();
			}*/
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
					<!-- Dashboard Analytics Start -->
					<section id="dashboard-analytics">
						<div class="row">
							<div class="col-lg-10 col-md-12 col-sm-12">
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
												<h1 class="mb-2 text-white">Attention <?php echo $_SESSION['userDataLenstaxCrm']['user_full_name']; ?></h1>
												<p class="m-auto w-75">You have <strong><?php echo $pendingLeadCount;?></strong> Pending leads out of <strong><?php echo $assignedLeadCount;?></strong> today. Check your CRM for pending leads.</p>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-special">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="generateNewLead" target="_blank"><i class="feather icon-user-plus text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700">Add New</h2>
											<p class="mb-0 line-ellipsis">Lead</p>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-sm-3 col-12">
								<div class="card dashboard-summary-card card-gradient-blue">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0"><?php echo $totalLeadCount;?></h2>
											<p>Total Lead</p>
										</div>
										<div class="avatar bg-rgba-danger p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-users text-success font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-sm-3 col-12">
								<div class="card dashboard-summary-card card-gradient-purple">
									<div class="card-header d-flex align-items-start pb-0">
										<div>
											<h2 class="text-bold-700 mb-0"><?php echo $totalLeadCount-$assignedLeadCount;?></h2>
											<p>Unalloted Leads</p>
										</div>
										<div class="avatar bg-rgba-primary p-50 m-0">
											<div class="avatar-content">
												<i class="feather icon-user text-primary font-medium-5"></i>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-blue">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Assign Leads" target="_blank"><i class="feather icon-user text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $assignedLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Assigned</p>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-orange">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Pending Leads" target="_blank"><i class="feather icon-phone-call text-success font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $pendingLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Pending</p>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-cyan">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Process" target="_blank"><i class="feather icon-phone text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $processLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Processed</p>
										</div>
									</div>
								</div>
							</div> 
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-green">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Positive" target="_blank"><i class="feather icon-user-plus text-success font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $positiveLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Positive</p> 
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-red">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Wrong Lead" target="_blank"><i class="feather icon-user-x text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $wrongLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Wrong</p>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-pink">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Negative" target="_blank"><i class="feather icon-user-x text-danger font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $negetiveLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Negative</p>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6"> 
								<div class="card text-center dashboard-stat-card card-gradient-green">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Closed Leads" target="_blank"><i class="feather icon-user-check text-success font-medium-5"></i></a>
												</div>
											</div>
											<h2 class="text-bold-700"><?php echo $proceedToCustomerLeadCount;?></h2>
											<p class="mb-0 line-ellipsis">Closed</p>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-cyan">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<i class="feather icon-phone-call text-primary font-medium-5"></i> 
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												$voiceUploadCount = mysqli_num_rows(mysqli_query($conn,"select * FROM new_lead_call_record WHERE upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' and voice_record not like ('')"));
												echo $voiceUploadCount;
											?>	
											</h2>
											<p class="mb-0 line-ellipsis">Voice Upload</p>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-orange">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Follow Up Count" target="_blank"><i class="feather icon-phone-call text-success font-medium-5"></i></a>  
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												$followUpCount = mysqli_num_rows(mysqli_query($conn,"select * FROM new_lead_call_record WHERE upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
												echo $followUpCount;
											?>	
											</h2>
											<p class="mb-0 line-ellipsis">Follow Up</p>
										</div>
									</div>
								</div>
							</div> 
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-purple">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Assign To Expert" target="_blank"><i class="feather icon-user-plus text-danger font-medium-5"></i></a> 
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												$orgCount11 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM new_lead where assign_expart not in ('') and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'"));
												echo $orgCount11;
											?>
											</h2>
											<p class="mb-0 line-ellipsis">Assign To Expert</p>
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-orange">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Todays Allocation" target="_blank"><i class="feather icon-user-plus text-danger font-medium-5"></i></a> 
												</div>
											</div>
											<h2 class="text-bold-700"> 
											<?php
												$fromDateLead = date("Y-m-d");
												$date = strtotime("+1 day", strtotime($fromDateLead));
												$toDateLead = date("Y-m-d", $date);
												
												$orgCount12 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM new_lead where assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and created_on between '".$fromDateLead."' and '".$toDateLead."'"));
												echo $orgCount12;
											?>
											</h2>
											<p class="mb-0 line-ellipsis">Today's Allocation</p>
										</div>
									</div>
								</div>
							</div> 
							<div class="col-xl-2 col-md-4 col-sm-6">
								<div class="card text-center dashboard-stat-card card-gradient-cyan">
									<div class="card-content">
										<div class="card-body">
											<div class="avatar bg-rgba-info p-50 m-0 mb-1">
												<div class="avatar-content">
													<a href="leadDashboardReport?value=Todays Follow Up" target="_blank"><i class="feather icon-user-x text-danger font-medium-5"></i></a> 
												</div>
											</div>
											<h2 class="text-bold-700">
											<?php
												$orgCount13 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM new_lead where status not in ('Pending') and assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and modify_on between '".$fromDateLead."' and '".$toDateLead."'"));
												echo $orgCount13;
											?>
											</h2>
											<p class="mb-0 line-ellipsis">Today's Follow Up</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!--<section id="chartjs-charts">
						<div class="row">
							<div class="col-md-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Pie Chart</h4>
									</div>
									<div class="card-content">
										<div class="card-body pl-0">
											<div id="chartContainer" style="height: 370px; width: 100%;"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>-->
					<section id="basic-examples">
						<div class="card">
							<div class="card-content">
								<div class="card-body">
									<div class="row">
										<div class="col-12">
											<div class="ag-grid-btns d-flex justify-content-between flex-wrap mb-1">
												<div class="dropdown sort-dropdown mb-1 mb-sm-0">
													<button class="btn btn-white filter-btn dropdown-toggle border text-dark" type="button" id="dropdownMenuButton6" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														1 - 20 of 500
													</button>
													<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton6">
														<a class="dropdown-item" href="#">20</a>
														<a class="dropdown-item" href="#">50</a>
														<a class="dropdown-item" href="#">100</a>
														<a class="dropdown-item" href="#">150</a>
													</div>
												</div>
												<div class="ag-btns d-flex flex-wrap">
													<input type="text" class="ag-grid-filter form-control w-50 mr-1 mb-1 mb-sm-0" id="filter-text-box" placeholder="Search...." />
													<div class="btn-export">
														<button class="btn btn-primary ag-grid-export-btn">
															Export as CSV
														</button>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div id="myGrid" class="aggrid ag-theme-material"></div>
								</div>
							</div>
						</div>
					</section>
				</div>
			</div>
		</div>
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
		<footer class="footer footer-static footer-light">
			<p class="clearfix blue-grey lighten-2 mb-0"><span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with<i class="feather icon-heart pink"></i></span>
				<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
			</p>
		</footer>
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/tables/ag-grid/ag-grid-community.min.noStyle.js"></script>
		<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="leadDashboard.js?val=<?php echo date("Ymdhis");?>"></script>
	</body>
</html>
<?php
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>  