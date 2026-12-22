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
		if(in_array(46, $user_roles))
		{		
			$mainPageName = "Quotation Management";
			$subPageName = "List Quotation";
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
		<script>
			function viewPageOrder(x)
			{
				window.open("orderQuotationPrint?value="+x).focus();
			}
			function viewPageService(x)
			{
				window.open("serviceQuotationPrint?value="+x).focus();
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
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Quotation List View</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped table-bordered complex-headers dataTable">
													<thead>
														<tr>
															<th rowspan="2">Quotation Id</th>
															<th colspan="3">Customer Information</th>
															<th colspan="4">Details</th>
															<th rowspan="2">Date</th>
															<th rowspan="2">Created By</th>
															<th rowspan="2">Action</th>
														</tr>
														<tr>
															<th>Customer Name</th>
															<th>Customer Contact</th>
															<th>Organization Name</th>
															<th>Product Name</th>
															<th>Professional Fees</th>
															<th>Government Fees</th>
															<th>Other Fees</th>
														</tr>
													</thead>
													<tbody> 
												<?php
														if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{
															$selectQuotationMaster = mysqli_query($conn,"SELECT * FROM quotation_master ORDER BY quotation_id DESC");
														}
														else
														{
															$selectQuotationMaster = mysqli_query($conn,"SELECT * FROM quotation_master WHERE create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' ORDER BY quotation_id DESC");
														}
														while($rowQuotationMaster = mysqli_fetch_assoc($selectQuotationMaster))
														{
															if($rowQuotationMaster['quotation_type']=="Service")
															{
																$selectQuotationProductDetails = mysqli_query($conn,"SELECT * FROM quotation_service_product_details WHERE quotation_id='".$rowQuotationMaster['quotation_id']."'");
															}
															else
															{
																$selectQuotationProductDetails = mysqli_query($conn,"SELECT * FROM quotation_order_product_details WHERE quotation_id='".$rowQuotationMaster['quotation_id']."'");
															}
															while($rowQuotationProductDetails = mysqli_fetch_assoc($selectQuotationProductDetails))
															{
												?>
														<tr>
															<td class="product-name">#<?php echo $rowQuotationMaster['quotation_id']; ?></td>
															<td><?php echo $rowQuotationMaster['customer_name']; ?></td>
															<td><?php echo $rowQuotationMaster['customer_contact']; ?></td>
															<td><?php echo $rowQuotationMaster['organization_name']; ?></td>
															<td>
																<?php
																	if($rowQuotationMaster['quotation_type']=="Service")
																	{
																		$selectServiceMaster = mysqli_query($conn,"select * from service_master where id='".$rowQuotationProductDetails['service_id']."'");
																		$rowServiceMaster = mysqli_fetch_array($selectServiceMaster);
																		echo $rowServiceMaster['service_name'];
																	}
																	else
																	{
																		$selectProductMaster = mysqli_query($conn,"select * from product_master where product_id='".$rowQuotationProductDetails['product_id']."'");
																		$rowProductMaster = mysqli_fetch_array($selectProductMaster);
																		echo $rowProductMaster['product_name'];
																	}
																?>
															</td>
															<td><?php echo $rowQuotationProductDetails['professional_fees']; ?></td>
															<td><?php echo $rowQuotationProductDetails['government_fees']; ?></td>
															<td><?php echo $rowQuotationProductDetails['others_fees']; ?></td>
															<td><?php echo $rowQuotationMaster['create_on']; ?></td>
															<td>
																<?php
																	$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowQuotationMaster['create_by']."'");
																	$rowUser = mysqli_fetch_array($selectUser);
																	echo $rowUser['first_name']." ".$rowUser['middle_name']." ".$rowUser['last_name'];
																?>
															</td>
														<?php
															if($rowQuotationMaster['quotation_type']=="Service")
															{
														?>
															<td><span class="action-view" onclick="viewPageService('<?php echo $function->dataEncryption($rowQuotationMaster['quotation_id']); ?>');"><i class="feather icon-eye"></i></span></td>
														<?php
															}
															else
															{
														?>
															<td><span class="action-view" onclick="viewPageOrder('<?php echo $function->dataEncryption($rowQuotationMaster['quotation_id']); ?>');"><i class="feather icon-eye"></i></span></td>
														<?php
															}
														?>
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
		<script>
			function updateStatusApprove(x)
			{
				values = $('#value'+x).val();
				
				if(confirm("Are You sure You Want To Update The Status ???"))
				{
					var datastring = "orderStatus=Approve&values="+values;
					alert(datastring);
					$.ajax({
						type: 'POST',
						url: 'module/updateQuotationStatus',
						data: datastring,
						success: function (result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Status Updated Successfully !!!");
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
			function updateStatusReject(x)
			{
				values = $('#value'+x).val();
				
				if(confirm("Are You sure You Want To Update The Status ???"))
				{
					var datastring = "orderStatus=Reject&values="+values;
					alert(datastring);
					$.ajax({
						type: 'POST',
						url: 'module/updateQuotationStatus',
						data: datastring,
						success: function (result)
						{
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Status Updated Successfully !!!");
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