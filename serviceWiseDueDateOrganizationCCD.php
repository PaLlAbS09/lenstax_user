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
		$selectServiceMaster = mysqli_query($conn, "select * from service_master where id='".$_GET['valueIds']."'");
		$rowServiceMaster = mysqli_fetch_array($selectServiceMaster);

    	$mainPageName = "Due Date";
		$subPageName = $rowServiceMaster['service_name'];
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
										<h4 class="card-title"><?php echo $mainPageName." - ".$subPageName;?></h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-striped dataex-html5-selectors" id="user_table">
													<thead>
														<tr>
															<th>Organization Id</th>
															<th>Organization Name</th>
															<th>Customer Name</th>
															<th>Contact</th>
															<th>Director Name</th>
															<th>DIN Number</th>
															<th>DM</th>
														</tr>
													</thead>
													<tbody>
													<?php
														if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
														{
															$selectOrganization = mysqli_query($conn,"select organization_master.organization_id,organization_master.dedicated_manager,organization_master.organization_name,organization_master.customer_id,organization_din_number_details.director_name,organization_din_number_details.din_number from organization_master join organization_din_number_details on organization_master.organization_id=organization_din_number_details.organization_id where organization_master.status='1' ORDER BY organization_master.organization_id DESC");
														}
														else
														{
															$selectOrganization = mysqli_query($conn,"select organization_master.organization_id,organization_master.dedicated_manager,organization_master.organization_name,organization_master.customer_id,organization_din_number_details.director_name,organization_din_number_details.din_number from organization_master join organization_din_number_details on organization_master.organization_id=organization_din_number_details.organization_id where organization_master.status='1' and organization_master.dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' ORDER BY organization_master.organization_id DESC");
														}
														while($rowOrganization = mysqli_fetch_assoc($selectOrganization))
														{
															$spoc_select = mysqli_query($conn, "select * from customer_master where customer_id='".$rowOrganization['customer_id']."'");
															$spoc_data = mysqli_fetch_array($spoc_select);

															$selectDM = mysqli_query($conn, "select * from user_table where user_id='".$rowOrganization['dedicated_manager']."'");
															$rowDM = mysqli_fetch_array($selectDM);														
													?>
														<tr>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_id']; ?></a></td>
															<td><a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrganization['organization_id']); ?>" target="_blank"><?php echo $rowOrganization['organization_name']; ?></a></td>
															<td><?php echo $spoc_data['first_name'].' '.$spoc_data['middle_name'].' '.$spoc_data['last_name']; ?></td>
															<td><?php echo $spoc_data['mobile']; ?></td>
															<td><?php echo $rowOrganization['director_name']; ?></td>
															<td><?php echo $rowOrganization['din_number']; ?></td>
															<td><?php echo $rowDM['first_name'].' '.$rowDM['middle_name'].' '.$rowDM['last_name']; ?></td>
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
?> 