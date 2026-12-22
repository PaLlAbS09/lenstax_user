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
		if(in_array(57, $user_roles))
		{
			$mainPageName = "Requisition Management";
			$subPageName = "List Requisition";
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
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">List Requisition View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped table-bordered complex-headers dataTable">
													<thead>
														<tr>
															<th rowspan="2">Requisition Id</th>
															<th rowspan="2">Requisition Date & Time</th>
															<th colspan="4">Customer Details</th>
															<th colspan="3">Approval Details</th>
														</tr>
														<tr>
															<th>Customer Name</th>
															<th>Customer Contact</th>
															<th>Description</th>
															<th>Organization</th>
															<th>Action By</th>
															<th>Action Date</th>
															<th>Status</th>
														</tr>
													</thead>
													<tbody> 
													<?php
														$requisitionDetailsquery = mysqli_query($conn,"select * from customer_requisition_details");
														if (mysqli_num_rows($requisitionDetailsquery) > 0) 
														{
															while($requisitionDetailsrow = mysqli_fetch_assoc($requisitionDetailsquery)) 
															{		
													?>
													<tr>
														<td><?php echo $requisitionDetailsrow['requisition_id']; ?></td>
														<td><?php echo $requisitionDetailsrow['requisition_date']; ?></td>
														<?php
															$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$requisitionDetailsrow['customer_id']."'");
															$rowCustomer = mysqli_fetch_array($selectCustomer);
														?>
														<td><?php echo $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name']; ?></td>
														<td><?php echo $rowCustomer['mobile']."<br>".$rowCustomer['whatsapp']; ?></td>
														<td><?php echo $requisitionDetailsrow['description_details']; ?></td>
														<td>
															<?php 
																if($requisitionDetailsrow['organization_id']=="0")
																{
																	echo "No Organization";
																}
																else
																{
																	$organizationDetailsQuery = mysqli_query($conn,"select organization_name from organization_master where organization_id= '".$requisitionDetailsrow['organization_id']."'");
																	$organizationDetailsrow = mysqli_fetch_assoc($organizationDetailsQuery);

																	echo $organizationDetailsrow['organization_name'];
																}
															?>
														</td>
														<?php
															$userDetailsQuery = mysqli_query($conn,"select * from user_table where user_id= '".$requisitionDetailsrow['approve_by']."'");
															$userDetailsrow = mysqli_fetch_assoc($userDetailsQuery);
														?>
														<td><?php echo $userDetailsrow['name_prefix']." ".$userDetailsrow['first_name']." ".$userDetailsrow['middle_name']." ".$userDetailsrow['last_name']; ?></td>
														<td><?php echo $requisitionDetailsrow['approve_date']; ?></td>
														<td>
															<?php 
																if($requisitionDetailsrow['status']=="1")
																{
																	echo "Approved";
																}
																else if($requisitionDetailsrow['status']=="2")
																{
																	echo "Declined";
																}
																else
																{
																	echo "Pending";
																}
															?>	
														</td>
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
						</div>
					</section>
				</div>
			</div>
		</div> 
		<div class="sidenav-overlay"></div>
		<div class="drag-target"></div>
	   <!-- BEGIN: Footer-->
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
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		} 
	}
?> 