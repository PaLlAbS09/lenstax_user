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
			$mainPageName = "Manage Organization";
			$subPageName = "Pending Order"; 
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
										<h4 class="card-title">Pending Order</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped table-bordered complex-headers">
													<thead>
	                                                    <tr>
	                                                        <th rowspan="2">Log Id</th>
	                                                        <th colspan="4">Organization Details</th>
	                                                        <th colspan="2">Order Details</th>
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
															$selectPendingOrder = mysqli_query($conn,"select * from order_product_details where status not in ('6')");
														}
														else
														{
															$selectPendingOrder = mysqli_query($conn,"select * from order_product_details where assign_to='".$_SESSION['userDataLenstaxCrm']['user_id']."' and status not in ('6')");
														}
														while($rowPendingOrder = mysqli_fetch_assoc($selectPendingOrder))
														{
															$selectOrganization = mysqli_query($conn, "SELECT * FROM organization_master WHERE organization_id='".$rowPendingOrder['organization_id']."'");
															$rowOrganization = mysqli_fetch_array($selectOrganization);
															$selectCustomer = mysqli_query($conn, "SELECT * FROM customer_master WHERE customer_id='".$rowOrganization['customer_id']."'");
															$rowCustomer = mysqli_fetch_assoc($selectCustomer);
															$customerName = $rowCustomer['first_name']." ".$rowCustomer['last_name']." ".$rowCustomer['middle_name'];

															if(mysqli_num_rows($selectOrganization)>0)
															{
													?> 
														<tr class="dark-Text table-Background">
															<td class="product-name"><span onclick="organizationFetch(<?php echo "'".$rowPendingOrder['id']."'"; ?>);" style="cursor: pointer"><?php echo $rowPendingOrder['id']; ?></span></td>
															<td class="product-name"><span onclick="organizationFetch(<?php echo "'".$rowPendingOrder['organization_id']."'"; ?>);" style="cursor: pointer"><?php echo $rowPendingOrder['organization_id']; ?></span></td>
															<td><?php echo $rowOrganization['organization_name']; ?></td>
															<td id="payment_amount"><?php echo $customerName;?></td>
															<td>
																<?php
																	$selectDirectManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$rowOrganization['dedicated_manager']."' and status='ACTIVE'");
																	$rowDirectManager = mysqli_fetch_array($selectDirectManager);
																	echo $rowDirectManager['first_name']." ".$rowDirectManager['last_name'];
																?>
															</td>
															<td>
																<?php
																	$selectProductMaster = mysqli_query($conn,"select * from product_master where product_id='".$rowPendingOrder['product_id']."'");
																	$rowProductMaster = mysqli_fetch_array($selectProductMaster);
																	echo $rowProductMaster['product_name'];
																?>
															</td>
															<td>
																<?php
																	$selectAssignTo = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$rowPendingOrder['assign_to']."' and status='ACTIVE'");
																	$rowAssignTo = mysqli_fetch_array($selectAssignTo);
																	echo $rowAssignTo['first_name']." ".$rowAssignTo['last_name'];
																?>
															</td>
															<td class="product-action">
																<a href="editOrder?value=<?php echo $function->dataEncryption($rowPendingOrder['id']); ?>" target="_blank" class="btn bg-gradient-success mr-1 mb-1 waves-effect waves-light">Manage Order</a>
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
			function deleteOrderLog(x) 
			{
				if(confirm("Are You Sure You Want To Delete This Order Log?"))
				{
					var datastring="counter="+x;
					$.ajax({
						type: "POST",
						url: 'backendFilesFolders/deleteOrderLogDetails',
						catch:false,
						data:datastring,
						success: function(result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Deleted Successfully !!!");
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