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
    	if(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles))
		{		
			$mainPageName = "Organization Master";
			$subPageName = "New Lead Organization";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Organization List | Lenstax</title>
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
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
										<h4 class="card-title">Organization List View</h4>  
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration table-bordered" id="customer_table">
													<thead>
														<tr>
															<th>Org. ID</th>
															<th>Org. Name</th>
															<th>Customer Name</th>
															<th>PAN Card</th>
															<th>PAN Card</th>
															<th>Dedicated Manager</th>
														</tr>
													</thead>
													<tbody> 
													<?php
														$cate = mysqli_query($conn,"SELECT * FROM organization_master where based_on_lead='New' and status='1' ORDER BY organization_id DESC");
														
														while($order = mysqli_fetch_assoc($cate))
														{
															$spoc_select = mysqli_query($conn, "SELECT * FROM customer_master WHERE customer_id='".$order['customer_id']."'"); 
															while($spoc_data = mysqli_fetch_assoc($spoc_select))
															{
																$first_name = $spoc_data['first_name'];
																$last_name = $spoc_data['last_name'];
																$middle_name = $spoc_data['middle_name'];
															}
													?>
														<tr>
															<td class="product-name"><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($order['organization_id']); ?>" target="_blank"><?php echo $order['organization_id']; ?></a></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($order['organization_id']); ?>" target="_blank"><?php echo $order['organization_name']; ?></a></td>
															<td id="payment_amount"><?php echo $first_name.' '.$middle_name.' '.$last_name;?></td>
															<td><?php echo $order['organization_pan']; ?></td>
															<td><?php echo substr_replace($order['organization_pan'], 'xxxxxx', 2, -2); ?></td>
															<td>
																<?php
																	$selectDirectManager = mysqli_query($conn,"select user_id,first_name,last_name from user_table where user_id='".$order['dedicated_manager']."' and status='ACTIVE'");
																	$rowDirectManager = mysqli_fetch_array($selectDirectManager);
																	echo $rowDirectManager['first_name']." ".$rowDirectManager['last_name'];
																?>
															</td>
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