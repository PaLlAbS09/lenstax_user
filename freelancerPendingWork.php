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
    	if(in_array(34, $user_roles))
		{		
			$mainPageName = "Manage Freelancer";
			$subPageName = "Pending Work"; 
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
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
		<style>
		  .ajax-result {
		  position: absolute;
		  top: 60px;
		  left: 0;
		  /* transform: translate(7%, 69%); */
		  z-index: 3;
		  min-height: 125px;
		  max-height: 500px;
		  overflow-y: scroll;
		  min-width: 178px;
		  }
		  .list-group-item {
		  border: 0;
		  }
		</style>
	</head>
	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-header row"></div>
				<div class="content-body">
					<!-- Dashboard Analytics Start -->
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Pending Work</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped table-bordered complex-headers">
													<thead>
	                                                    <tr>
	                                                        <th rowspan="2">Log Id</th>
	                                                        <th rowspan="2">Type</th>
	                                                        <th colspan="4">Organization Details</th>
	                                                        <th colspan="2">Work Details</th>
	                                                        <th rowspan="2">Action</th>
	                                                    </tr>
	                                                    <tr>
	                                                        <th>ID</th>
	                                                        <th>Name</th>
	                                                        <th>Customer</th>
	                                                        <th>Dedicated Manager</th>
	                                                        <th>Name</th>
	                                                        <th>Assign To</th>
	                                                    </tr>
	                                                </thead>
													<tbody>  
													<?php 
														if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{
															$selectWork = mysqli_query($conn,"select * from freelancer_charge_details where status='1'");
														}
														else
														{
															$selectWork = mysqli_query($conn,"select * from freelancer_charge_details where status='1' and organization_id in (select organization_id from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."')");
														}
														while($rowWork = mysqli_fetch_assoc($selectWork))
														{
															$selectOrganization = mysqli_query($conn, "select * from organization_master where organization_id='".$rowWork['organization_id']."'");
															$rowOrganization = mysqli_fetch_array($selectOrganization);
															$selectCustomer = mysqli_query($conn, "select * from customer_master where customer_id='".$rowWork['customer_id']."'");
															$rowCustomer = mysqli_fetch_assoc($selectCustomer);
															$customerName = $rowCustomer['first_name']." ".$rowCustomer['last_name']." ".$rowCustomer['middle_name'];

															$productServiceName = "";
															$assignTo = "";
															if($rowWork['transaction_type']=="Order")
															{
																$selectOrderProductDetails = mysqli_query($conn,"select * from order_product_details where id='".$rowWork['transaction_id']."'");
																$rowOrderProductDetails = mysqli_fetch_array($selectOrderProductDetails);
																$assignTo = $rowOrderProductDetails['assign_to'];
																$selectProductMaster = mysqli_query($conn,"select * from product_master where product_id='".$rowOrderProductDetails['product_id']."'");
																$rowProductMaster = mysqli_fetch_array($selectProductMaster);
																$productServiceName = $rowProductMaster['product_name'];
															}
															else
															{
																$selectServiceDetails = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$rowWork['transaction_id']."'");
																$rowServiceDetails = mysqli_fetch_array($selectServiceDetails);
																$assignTo = $rowServiceDetails['assign_to'];
																$selectServiceMaster = mysqli_query($conn,"select * from service_master where id='".$rowServiceDetails['service_id']."'");
																$rowServiceMaster = mysqli_fetch_array($selectServiceMaster);
																$productServiceName = $rowServiceMaster['service_name'];
															}
													?> 
														<tr>
															<td><?php echo $rowWork['transaction_id'];?></td>
															<td><?php echo $rowWork['transaction_type'];?></td>
															<td><?php echo $rowOrganization['organization_id']; ?></td>
															<td><?php echo $rowOrganization['organization_name']; ?></td>
															<td><?php echo $customerName;?></td>
															<td>
																<?php
																	$selectDirectManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$rowOrganization['dedicated_manager']."' and status='ACTIVE'");
																	$rowDirectManager = mysqli_fetch_array($selectDirectManager);
																	echo $rowDirectManager['first_name']." ".$rowDirectManager['last_name'];
																?>
															</td>
															<td><?php echo $productServiceName;?></td>
															<td>
																<?php
																	$selectAssignTo = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$assignTo."' and status='ACTIVE'");
																	$rowAssignTo = mysqli_fetch_array($selectAssignTo);
																	echo $rowAssignTo['first_name']." ".$rowAssignTo['last_name'];
																?>
															</td>
															<td><input type="button" onclick="approveFreelancer('<?php echo $function->dataEncryption($rowWork['id']); ?>');" class="btn btn-danger" value="Approve"></td>
														</tr>
													<?php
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
		<script>
			function approveFreelancer(x) 
			{
				if(confirm("Are You Sure You Want To Approve This Log?"))
				{
					var datastring="role=approveFreelancer&counter="+x;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/freelancerUpdateWorkBackend',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Work Status Updated Successfully !!!");
								location.reload();
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
				}
			}
		</script>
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