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
		$subPageName = "Unfinished Service Profiles Organization"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Unfinished Service Profiles Organization | Lenstax</title>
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
						<?php
						// Fetch MSME Pending Organizations
						if($_SESSION['userDataLenstaxCrm']['user_role'] == '1') {
							$msmeQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='53')";
						} else {
							$msmeQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND dedicated_manager = '".$_SESSION['userDataLenstaxCrm']['user_id']."' AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='53')";
						}
						$msmeResult = mysqli_query($conn, $msmeQuery);
						$msmeCount = mysqli_num_rows($msmeResult);

						// Fetch Trade License Pending Organizations
						if($_SESSION['userDataLenstaxCrm']['user_role'] == '1') {
							$tradeLicenseQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='73')";
						} else {
							$tradeLicenseQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND dedicated_manager = '".$_SESSION['userDataLenstaxCrm']['user_id']."' AND organization_id NOT IN (SELECT organization_id FROM order_product_details WHERE product_id='73')";
						}
						$tradeLicenseResult = mysqli_query($conn, $tradeLicenseQuery);
						$tradeLicenseCount = mysqli_num_rows($tradeLicenseResult);

						// Fetch P-TAX Pending Organizations
						if($_SESSION['userDataLenstaxCrm']['user_role'] == '1') {
							$ptaxQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND organization_ptax=''";
						} else {
							$ptaxQuery = "SELECT * FROM organization_master WHERE status='1' and based_on_lead not in ('Upcoming New') AND dedicated_manager = '".$_SESSION['userDataLenstaxCrm']['user_id']."' AND organization_ptax=''";
						}
						$ptaxResult = mysqli_query($conn, $ptaxQuery);
						$ptaxCount = mysqli_num_rows($ptaxResult);
						?>
						<div class="row">
							<div class="col-12">
								<!-- Summary Card -->
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Pending Services Summary</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<div class="table-responsive">
												<table class="table table-bordered text-center">
													<thead>
														<tr class="table-primary">
															<th>Sl No</th>
															<th>Service Name</th>
															<th>Count</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<tr>
															<td>1</td>
															<td><span class="font-weight-bold">MSME Registration Pending</span></td>
															<td><h4 class="mb-0"><span class="badge badge-pill badge-light-danger"><?php echo $msmeCount; ?></span></h4></td>
															<td>
																<button type="button" class="btn btn-sm btn-info" onclick="$('.detail-card').not('#detailedOrgList').hide(); $('#detailedOrgList').toggle();">
																	<i class="feather icon-eye"></i> View Organizations
																</button>
															</td>
														</tr>
														<tr>
															<td>2</td>
															<td><span class="font-weight-bold">TRADE LICENSE Pending</span></td>
															<td><h4 class="mb-0"><span class="badge badge-pill badge-light-danger"><?php echo $tradeLicenseCount; ?></span></h4></td>
															<td>
																<button type="button" class="btn btn-sm btn-info" onclick="$('.detail-card').not('#detailedOrgListTrade').hide(); $('#detailedOrgListTrade').toggle();">
																	<i class="feather icon-eye"></i> View Organizations
																</button>
															</td>
														</tr>
														<tr>
															<td>3</td>
															<td><span class="font-weight-bold">P-TAX Pending</span></td>
															<td><h4 class="mb-0"><span class="badge badge-pill badge-light-danger"><?php echo $ptaxCount; ?></span></h4></td>
															<td>
																<button type="button" class="btn btn-sm btn-info" onclick="$('.detail-card').not('#detailedOrgListPtax').hide(); $('#detailedOrgListPtax').toggle();">
																	<i class="feather icon-eye"></i> View Organizations
																</button>
															</td>
														</tr>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
								
								<!-- Detailed List Card -->
								<div class="card detail-card" id="detailedOrgList" style="display:none;">
									<div class="card-header">
										<h4 class="card-title">Pending MSME Registration - Organizations List</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration">
													<thead>
														<tr class="table-primary">
															<th>Org ID</th>
															<th>Organization Name</th>
															<th>Dedicated Manager</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
														mysqli_data_seek($msmeResult, 0); // Reset pointer
														while($row = mysqli_fetch_array($msmeResult)) {
															$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'");
															$rowUserName = mysqli_fetch_array($selectUserName);
															$userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name'];
														?>
															<tr>
																<td><?php echo $row['organization_id']; ?></td>
																<td><?php echo $row['organization_name']; ?></td>
                                                                <td><?php echo $userName; ?></td>
																<td>
																	<a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="feather icon-eye"></i> View</a>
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
								
								<!-- Trade License Detailed List Card -->
								<div class="card detail-card" id="detailedOrgListTrade" style="display:none;">
									<div class="card-header">
										<h4 class="card-title">Pending TRADE LICENSE - Organizations List</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration">
													<thead>
														<tr class="table-primary">
															<th>Org ID</th>
															<th>Organization Name</th>
															<th>Dedicated Manager</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
														if($tradeLicenseCount > 0) {
															mysqli_data_seek($tradeLicenseResult, 0); // Reset pointer
															while($row = mysqli_fetch_array($tradeLicenseResult)) {
																$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'");
																$rowUserName = mysqli_fetch_array($selectUserName);
																$userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name'];
															?>
																<tr>
																	<td><?php echo $row['organization_id']; ?></td>
																	<td><?php echo $row['organization_name']; ?></td>
																	<td><?php echo $userName; ?></td>
																	<td>
																		<a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="feather icon-eye"></i> View</a>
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
								
								<!-- P-TAX Detailed List Card -->
								<div class="card detail-card" id="detailedOrgListPtax" style="display:none;">
									<div class="card-header">
										<h4 class="card-title">Pending P-TAX - Organizations List</h4>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table zero-configuration">
													<thead>
														<tr class="table-primary">
															<th>Org ID</th>
															<th>Organization Name</th>
															<th>Dedicated Manager</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
														if($ptaxCount > 0) {
															mysqli_data_seek($ptaxResult, 0); // Reset pointer
															while($row = mysqli_fetch_array($ptaxResult)) {
																$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'");
																$rowUserName = mysqli_fetch_array($selectUserName);
																$userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name'];
															?>
																<tr>
																	<td><?php echo $row['organization_id']; ?></td>
																	<td><?php echo $row['organization_name']; ?></td>
																	<td><?php echo $userName; ?></td>
																	<td>
																		<a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="feather icon-eye"></i> View</a>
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