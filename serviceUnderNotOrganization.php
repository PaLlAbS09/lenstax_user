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
		$subPageName = "Organizations Without Active Services"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Organizations Without Active Services | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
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
										<h4 class="card-title">Organizations Without Active Services</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<?php if($_SESSION['userDataLenstaxCrm']['user_role'] == '1') { ?>
											<div class="row mb-2">
												<div class="col-md-4">
													<form method="GET" action="">
														<?php
														foreach($_GET as $name => $value) {
															if($name !== 'manager_filter') {
																echo '<input type="hidden" name="'.htmlspecialchars($name).'" value="'.htmlspecialchars($value).'">';
															}
														}
														?>
														<select name="manager_filter" class="form-control select2" onchange="this.form.submit()">
															<option value="">-- Filter by Dedicated Manager --</option>
															<?php
															$managerQuery = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name FROM user_table WHERE status='ACTIVE' AND user_roll IN ('3','4') ORDER BY first_name ASC");
															while($mRow = mysqli_fetch_array($managerQuery)) {
																$mName = trim($mRow['first_name'] . ' ' . $mRow['middle_name'] . ' ' . $mRow['last_name']);
																$selected = (isset($_GET['manager_filter']) && $_GET['manager_filter'] == $mRow['user_id']) ? 'selected' : '';
																echo '<option value="'.$mRow['user_id'].'" '.$selected.'>'.$mName.'</option>';
															}
															?>
														</select>
													</form>
												</div>
											</div>
											<?php } ?>
											<div class="table-responsive">
												<table class="table zero-configuration">
													<thead>
														<tr class="table-primary">
															<th>Org ID</th>
															<th>Organization Name</th>
															<th>GST Number</th>
															<th>Dedicated Manager</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
														if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1') {
															$managerFilterQuery = "";
															if (isset($_GET['manager_filter']) && $_GET['manager_filter'] != "") {
																$managerId = mysqli_real_escape_string($conn, $_GET['manager_filter']);
																$managerFilterQuery = " AND dedicated_manager = '".$managerId."' ";
															}
															$query = "SELECT organization_id, organization_name, organization_gst, dedicated_manager FROM organization_master WHERE status='1' AND organization_id NOT IN (SELECT DISTINCT organization_id FROM service_subscribe) AND organization_id NOT IN (SELECT DISTINCT organization_id FROM order_master)" . $managerFilterQuery;
														} else {
															$query = "SELECT organization_id, organization_name, organization_gst, dedicated_manager FROM organization_master WHERE status='1' AND dedicated_manager = '".$_SESSION['userDataLenstaxCrm']['user_id']."' AND organization_id NOT IN (SELECT DISTINCT organization_id FROM service_subscribe) AND organization_id NOT IN (SELECT DISTINCT organization_id FROM order_master WHERE create_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "')";
														}
														$result = mysqli_query($conn, $query);
														
														while($row = mysqli_fetch_array($result)) {
															$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'");
															$rowUserName = mysqli_fetch_array($selectUserName);
															$userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name'];
														?>
															<tr>
																<td><?php echo $row['organization_id']; ?></td>
																<td><?php echo $row['organization_name']; ?></td>
																<td><?php echo empty($row['organization_gst']) ? 'N/A' : $row['organization_gst']; ?></td>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
		<script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
		<script src="app-assets/js/core/app-menu.js"></script>
		<script src="app-assets/js/core/app.js"></script>
		<script src="app-assets/js/scripts/datatables/datatable.js"></script>
		<script>
			$(document).ready(function() {
				$('.select2').select2();
			});
		</script>
	</body>
</html>
<?php
	}
?>