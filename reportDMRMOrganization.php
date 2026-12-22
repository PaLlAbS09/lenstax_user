<?php 
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") 
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
	}
	else
	{
		include 'base/databaseConnection.php';

    	$mainPageName = "Report Details";
		$subPageName = "DM & RM Organization Report";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>DM & RM Organization Report | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">New Status Organization Report</h4> 
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="reportDMRMOrganization" method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>From Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control" name="fromDate" value="<?php echo $_POST['fromDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>To Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left"> 
																		<input type="date" class="form-control" name="toDate" value="<?php echo $_POST['toDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div> 	
													<div class="row">
														<div class="col-md-8 offset-md-4">
															<button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button> 
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>  
				<?php
					if(isset($_POST['fromDate']) && $_POST['fromDate']!="" && isset($_POST['toDate']) && $_POST['toDate']!="") 
					{
				?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									 <div class="card-header">
									 <?php
									 	$startDate = $_POST['fromDate'];
	                					$endDate = $_POST['toDate'];
									 ?>
	                                    <h4 class="card-title">Organization Report <b class="text-info"><?php echo $startDate;?></b> to <b class="text-info"><?php echo $endDate;?></b></h4>
	                                </div> 
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-striped dataex-html5-selectors"> 
													<thead>
														<tr>
															<th>Serial No.</th> 
															<th>User ID</th> 
															<th>User Name</th>
															<th>No. of Lenstax Status Organization as DM</th>
															<th>No. of New Status Organization as DM</th>
															<th>No. of Lenstax Status Organization as RM</th>
															<th>No. of New Status Organization as RM</th>
														</tr>
													</thead>
	                                                <tbody>
													<?php
														$counter = 1;

														$startDate = $_POST['fromDate']." 00:00:00";
                                    					$endDate = $_POST['toDate']." 23:59:59";

														$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029') order by user_id asc"); 
														while($rowUser = mysqli_fetch_array($selectUser)) 
														{
															$full_name = $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];
															$selectDMLenstaxOrganizationName = mysqli_query($conn,"select * from organization_master where dedicated_manager = '".$rowUser['user_id']."' and based_on_lead!='New' and status='1' and create_on between '".$startDate."' and '".$endDate."'"); 
															$rowDMLenstaxOrganizationCount = mysqli_num_rows($selectDMLenstaxOrganizationName);

															$selectDMNewOrganizationName = mysqli_query($conn,"select * from organization_master where dedicated_manager = '".$rowUser['user_id']."' and based_on_lead='New' and status='1' and create_on between '".$startDate."' and '".$endDate."'"); 
															$rowDMNewOrganizationCount = mysqli_num_rows($selectDMNewOrganizationName);

															$selectRMLenstaxOrganizationName = mysqli_query($conn,"select * from organization_master where relationship_manager = '".$rowUser['user_id']."' and based_on_lead!='New' and status='1' and create_on between '".$startDate."' and '".$endDate."'"); 
															$rowRMLenstaxOrganizationCount = mysqli_num_rows($selectRMLenstaxOrganizationName);

															$selectRMNewOrganizationName = mysqli_query($conn,"select * from organization_master where relationship_manager = '".$rowUser['user_id']."' and based_on_lead='New' and status='1' and create_on between '".$startDate."' and '".$endDate."'"); 
															$rowRMNewOrganizationCount = mysqli_num_rows($selectRMNewOrganizationName);
													?>
														<tr>
															<th><?php echo $counter;?></th>
		                                                	<th><?php echo $rowUser['user_id'];?></th>
		                                                	<th><?php echo strtoupper($full_name);?></th>
		                                                	<th><a href="reportDMLenstaxOrganizationDetails?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>&fromDate=<?php echo $function->dataEncryption($startDate);?>&endDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $rowDMLenstaxOrganizationCount;?></a></th>
		                                                	<th><a href="reportDMNewOrganizationDetails?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>&fromDate=<?php echo $function->dataEncryption($startDate);?>&endDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $rowDMNewOrganizationCount;?></a></th>
		                                                	<th><a href="reportRMLenstaxOrganizationDetails?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>&fromDate=<?php echo $function->dataEncryption($startDate);?>&endDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $rowRMLenstaxOrganizationCount;?></a></th>
		                                                	<th><a href="reportRMNewOrganizationDetails?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>&fromDate=<?php echo $function->dataEncryption($startDate);?>&endDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $rowRMNewOrganizationCount;?></a></th>
		                                                </tr>
	                                                <?php
	                                                	$counter++;
	                                                	}
	                                                ?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
				<?php 
					}
					else
					{
				?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									 <div class="card-header">
	                                    <h4 class="card-title">Organization Report <b class="text-info">Till Date</b></h4> 
	                                </div> 
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-striped dataex-html5-selectors"> 
													<thead>
														<tr>
															<th>Serial No.</th> 
															<th>User ID</th> 
															<th>User Name</th>
															<th>No. of Lenstax Status Organization as DM</th>
															<th>No. of New Status Organization as DM</th>
															<th>No. of Lenstax Status Organization as RM</th>
															<th>No. of New Status Organization as RM</th>
														</tr>
													</thead>
	                                                <tbody>
													<?php
														$counter = 1;

														$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029') order by user_id asc"); 
														while($rowUser = mysqli_fetch_array($selectUser)) 
														{
															$full_name = $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];
															$selectDMLenstaxOrganizationName = mysqli_query($conn,"select * from organization_master where dedicated_manager = '".$rowUser['user_id']."' and based_on_lead!='New' and status='1'"); 
															$rowDMLenstaxOrganizationCount = mysqli_num_rows($selectDMLenstaxOrganizationName);

															$selectDMNewOrganizationName = mysqli_query($conn,"select * from organization_master where dedicated_manager = '".$rowUser['user_id']."' and based_on_lead='New' and status='1'"); 
															$rowDMNewOrganizationCount = mysqli_num_rows($selectDMNewOrganizationName);

															$selectRMLenstaxOrganizationName = mysqli_query($conn,"select * from organization_master where relationship_manager = '".$rowUser['user_id']."' and based_on_lead!='New' and status='1'"); 
															$rowRMLenstaxOrganizationCount = mysqli_num_rows($selectRMLenstaxOrganizationName);

															$selectRMNewOrganizationName = mysqli_query($conn,"select * from organization_master where relationship_manager = '".$rowUser['user_id']."' and based_on_lead='New' and status='1'"); 
															$rowRMNewOrganizationCount = mysqli_num_rows($selectRMNewOrganizationName);
													?>
														<tr>
															<th><?php echo $counter;?></th>
		                                                	<th><?php echo $rowUser['user_id'];?></th>
		                                                	<th><?php echo strtoupper($full_name);?></th>
		                                                	<th><a href="reportDMLenstaxOrganizationDetails?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>&fromDate=<?php echo $function->dataEncryption($startDate);?>&endDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $rowDMLenstaxOrganizationCount;?></a></th>
		                                                	<th><a href="reportDMNewOrganizationDetails?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>&fromDate=<?php echo $function->dataEncryption($startDate);?>&endDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $rowDMNewOrganizationCount;?></a></th>
		                                                	<th><a href="reportRMLenstaxOrganizationDetails?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>&fromDate=<?php echo $function->dataEncryption($startDate);?>&endDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $rowRMLenstaxOrganizationCount;?></a></th>
		                                                	<th><a href="reportRMNewOrganizationDetails?value=<?php echo $function->dataEncryption($rowUser['user_id']); ?>&fromDate=<?php echo $function->dataEncryption($startDate);?>&endDate=<?php echo $function->dataEncryption($endDate);?>" target="_blank"><?php echo $rowRMNewOrganizationCount;?></a></th>
		                                                </tr>
	                                                <?php
	                                                	$counter++;
	                                                	}
	                                                ?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
				<?php
					}
				?>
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
		<script src="app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/components.js"></script>
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>
	</body>
</html>
<?php
	}
?> 