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
		$mainPageName = "Organization Master";
		$subPageName = "Organizations With Active Services"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Organizations With Active Services | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
		<link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-user.css">
		<link rel="stylesheet" type="text/css" href="assets/css/style.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
										<h4 class="card-title">Organizations With Active Services</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration">
													<thead>
														<tr class="table-primary">
															<th>Org ID</th>
															<th>Organization Name</th>
															<th>Active Services</th>
															<th>Dedicated Manager</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$query = "SELECT DISTINCT om.organization_id, om.organization_name, om.organization_gst, om.dedicated_manager FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id WHERE om.status='1' AND om.dedicated_manager = '".$_SESSION['userDataLenstaxCrm']['user_id']."'";
														$result = mysqli_query($conn, $query);
														
														while($row = mysqli_fetch_array($result)) {
															$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'");
															$rowUserName = mysqli_fetch_array($selectUserName);
															$userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name'];
														?>
															<tr>
																<td><?php echo $row['organization_id']; ?></td>
																<td><?php echo $row['organization_name']; ?></td>
																<td>
																	<?php
																	$serviceQuery = mysqli_query($conn, "SELECT sm.service_name FROM service_subscribe ss JOIN service_master sm ON ss.service_id = sm.id WHERE ss.organization_id = '".$row['organization_id']."'");
																	$services = array();
																	while($sRow = mysqli_fetch_assoc($serviceQuery)) {
																		$services[] = $sRow['service_name'];
																	}
																	echo !empty($services) ? implode(", <br>", $services) : 'N/A';
																	?>
																</td>
																<td><?php echo $userName; ?></td>
																<td>
																	<a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="feather icon-eye"></i> View Details</a>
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
		<script src="app-assets/vendors/js/vendors.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>
	</body>
</html>
<?php
	}
?>