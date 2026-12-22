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
		$subPageName = "DM Organization Report";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title><?php echo $subPageName;?> | Lenstax</title>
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
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									 <div class="card-header">
	                                    <h4 class="card-title">New Status Organization Report</h4>
	                                </div> 
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-striped dataex-html5-selectors"> 
													<thead>
														<tr>
															<th>Serial No.</th> 
															<th>Created On</th> 
															<th>Organization Id</th>
															<th>Organization Name</th>
															<th>Dedicated Manager Name</th>
															<th>Relationship Manager Name</th>
															<th>Organization Address</th>
															<th>Customer Name</th>
															<th>Customer Contact No.</th>
															<th>Status</th> 
														</tr>
													</thead>
	                                                <tbody>
														<?php
															$counter = 1;
															$userId = $function->dataDecryption($_GET['value']);
															$fromDate = $function->dataDecryption($_GET['fromDate']);
															$endDate = $function->dataDecryption($_GET['endDate']);
															$totalCommissionAmount = 0;
															$totalDueAmount = 0;

															if($fromDate == "" && $endDate == "")
															{
																$selectorganizationName = mysqli_query($conn,"select * from organization_master where dedicated_manager = '".$userId."' and based_on_lead!='New' and status='1'"); 
															}
															else
															{
																$selectorganizationName = mysqli_query($conn,"select * from organization_master where dedicated_manager = '".$userId."' and based_on_lead!='New' and status='1' and create_on between '".$fromDate."' and '".$endDate."'"); 
															}
															
															while($rowOrganizationName = mysqli_fetch_array($selectorganizationName))
	                                                		{
	                                                			$selectDm = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$rowOrganizationName['dedicated_manager']."'");
	                                                			$rowDm = mysqli_fetch_array($selectDm);

	                                                			$selectUser = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$rowOrganizationName['relationship_manager']."'");
	                                                			$rowUser = mysqli_fetch_array($selectUser);

	                                                			$full_name = $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];
	                                                			$full_Dm_name = $rowDm['first_name']." ".$rowDm['middle_name']." ".$rowDm['last_name'];
						                                ?>
															<tr> 
																<th><?php echo $counter;?></th>
																<th><?php echo $rowOrganizationName['create_on'];?></th>
			                                                	<th><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganizationName['organization_id']); ?>" target="_blank"><?php echo $rowOrganizationName['organization_id'];?></a></th>
			                                                	<th><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganizationName['organization_id']); ?>" target="_blank"><?php echo $rowOrganizationName['organization_name'];?></a></th>
			                                                	<th><?php echo $full_Dm_name;?></th>
			                                                	<th><?php echo $full_name;?></th>
			                                                	<th><?php echo $rowOrganizationName['organization_address'];?></th>
			                                                	<th><?php echo $rowOrganizationName['customer_id'];?></th>
			                                                	<?php
			                                                		$selectCustomer = mysqli_query($conn,"select * from customer_master where status='ACTIVE' and customer_id='".$rowOrganizationName['customer_id']."'");
			                                                		$rowCustomer = mysqli_fetch_array($selectCustomer);

			                                                		$customer_full_name = $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];
			                                                	?>
			                                                	<th><?php echo $customer_full_name;?></th>
			                                                	<th>
			                                                		<?php
			                                                			if($rowOrganizationName['status']==1)
			                                                			{
			                                                				echo "Active";
			                                                			}
			                                                			else
			                                                			{
			                                                				echo "Inactive";
			                                                			}
			                                                		?>
		                                                	 	</th>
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