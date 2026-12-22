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
		$subPageName = "About Organizations Status"; 
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>Active Organizations | Lenstax</title>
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
										<h4 class="card-title">About Organizations Status</h4>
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
												<table class="table zero-configuration" id="customer_table">
													<thead>
														<tr class="table-primary">
															<th>#</th>
															<th>DEDICATED MANAGER</th>
															<th>ORGANIZATION ID</th>
															<th>ORGANIZATION NAME</th>
															<th>LAST UPDATE ON</th>
															<th>WHAT IS WRITTEN</th>
                                                            <th>STATUS</th>
                                                            <th>ACTION</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$counter = 1;
														
														if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1') {
															$managerFilterQuery = "";
															if (isset($_GET['manager_filter']) && $_GET['manager_filter'] != "") {
																$managerId = mysqli_real_escape_string($conn, $_GET['manager_filter']);
																$managerFilterQuery = " AND dedicated_manager = '".$managerId."' ";
															}
															$query = "SELECT organization_id, organization_name, dedicated_manager, organization_remarks, remark_modify_on, client_profession, client_future_target, client_needs_loan, client_direct_call FROM organization_master WHERE status='1' AND based_on_lead NOT IN ('Upcoming New')" . $managerFilterQuery;
														} else {
															$query = "SELECT organization_id, organization_name, dedicated_manager, organization_remarks, remark_modify_on, client_profession, client_future_target, client_needs_loan, client_direct_call FROM organization_master WHERE status='1' AND dedicated_manager = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'";
														}
		
														$selectOrganizations = mysqli_query($conn, $query);
														
														while ($row = mysqli_fetch_array($selectOrganizations)) {
															$selectUserName = mysqli_query($conn, "select last_name,first_name,middle_name from user_table where user_id='" . $row['dedicated_manager'] . "'");
															$rowUserName = mysqli_fetch_array($selectUserName);
															$userName = $rowUserName['first_name'] . " " . $rowUserName['middle_name'] . " " . $rowUserName['last_name'];
															?>
															<tr>
																<td><?php echo $counter; ?></td>
																<td><?php echo $userName; ?></td>
																<td><?php echo htmlspecialchars($row['organization_id']); ?></td>
																<td><?php echo htmlspecialchars($row['organization_name']); ?></td>
                                                                <td>
                                                                    <?php
                                                                    if (!empty($row['remark_modify_on']) && $row['remark_modify_on'] != '0000-00-00 00:00:00' && $row['remark_modify_on'] != '0000-00-00' && date('Y-m', strtotime($row['remark_modify_on'])) == date('Y-m')) {
                                                                        echo date('d-m-Y', strtotime($row['remark_modify_on']));
                                                                    } else {
                                                                        echo "<span class='badge badge-danger'>NO UPDATE LAST 30 DAYS</span>";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td><?php echo htmlspecialchars($row['organization_remarks']); ?></td>
                                                                <td>
                                                                     <?php
                                                                    if (!empty($row['remark_modify_on']) && $row['remark_modify_on'] != '0000-00-00 00:00:00' && $row['remark_modify_on'] != '0000-00-00' && date('Y-m', strtotime($row['remark_modify_on'])) == date('Y-m')) {
                                                                        ?>
                                                                        <div class="d-flex">
                                                                            <span class='badge badge-success'>Updated</span>
                                                                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#clientDetails<?php echo $counter; ?>" class="text-info ml-1" style="font-size:20px" title="View Details">
                                                                                <i class="feather icon-eye"></i>
                                                                            </a>
                                                                        </div>
                                                                        <div id="clientDetails<?php echo $counter; ?>" class="collapse mt-1 text-left" style="font-size:12px; border:1px solid #ddd; padding:8px; border-radius:4px; min-width: 230px; background-color: #f8f9fa; color: #333;">
                                                                            <strong>Client ki kore:</strong> <?php echo !empty($row['client_profession']) ? htmlspecialchars($row['client_profession']) : 'N/A'; ?><br>
                                                                            <strong>Future Target:</strong> <?php echo !empty($row['client_future_target']) ? htmlspecialchars($row['client_future_target']) : 'N/A'; ?><br>
                                                                            <strong>Needs Loan:</strong> <?php echo !empty($row['client_needs_loan']) ? htmlspecialchars($row['client_needs_loan']) : 'N/A'; ?><br>
                                                                            <strong>Direct Call:</strong> <?php echo !empty($row['client_direct_call']) ? htmlspecialchars($row['client_direct_call']) : 'N/A'; ?>
                                                                        </div>
                                                                        <?php
                                                                    } else {
                                                                        if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1') {
                                                                            echo "<span class='badge badge-warning'>Need To Be Update</span>";
                                                                        } else {
                                                                            ?>
                                                                            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#updateRemarkModal<?php echo $counter; ?>" title="Click To Update">Update</button>
                                                                            <div class="modal fade text-left" id="updateRemarkModal<?php echo $counter; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                    <div class="modal-content">
                                                                                        <div class="modal-header">
                                                                                            <h4 class="modal-title">Update Remark</h4>
                                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                                <span aria-hidden="true">&times;</span>
                                                                                            </button>
                                                                                        </div>
                                                                                        <form action="backendFilesFolders/aboutOrganizationFileBackend" method="POST">
                                                                                            <div class="modal-body">
                                                                                                <input type="hidden" name="organization_id" value="<?php echo $row['organization_id']; ?>">
                                                                                                
                                                                                                <div class="form-group">
                                                                                                    <label>Client ki kore (Profession/Business)</label>
                                                                                                    <input type="text" class="form-control" name="client_profession" value="<?php echo isset($row['client_profession']) ? htmlspecialchars($row['client_profession']) : ''; ?>" placeholder="Enter details...">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <label>Client er future terget ki (Future Target)</label>
                                                                                                    <input type="text" class="form-control" name="client_future_target" value="<?php echo isset($row['client_future_target']) ? htmlspecialchars($row['client_future_target']) : ''; ?>" placeholder="Enter future target...">
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <label class="d-block">Client er loan er dorkaar ache ki na (Needs Loan?)</label>
                                                                                                    <div class="custom-control custom-radio custom-control-inline">
                                                                                                        <input type="radio" id="loanYes<?php echo $counter; ?>" name="client_needs_loan" class="custom-control-input" value="Yes" <?php echo (isset($row['client_needs_loan']) && $row['client_needs_loan'] == 'Yes') ? 'checked' : ''; ?>>
                                                                                                        <label class="custom-control-label" for="loanYes<?php echo $counter; ?>">Yes</label>
                                                                                                    </div>
                                                                                                    <div class="custom-control custom-radio custom-control-inline">
                                                                                                        <input type="radio" id="loanNo<?php echo $counter; ?>" name="client_needs_loan" class="custom-control-input" value="No" <?php echo (isset($row['client_needs_loan']) && $row['client_needs_loan'] == 'No') ? 'checked' : ''; ?>>
                                                                                                        <label class="custom-control-label" for="loanNo<?php echo $counter; ?>">No</label>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="form-group">
                                                                                                    <label class="d-block">Client toke direct call kore kina (Calls directly?)</label>
                                                                                                    <div class="custom-control custom-radio custom-control-inline">
                                                                                                        <input type="radio" id="callYes<?php echo $counter; ?>" name="client_direct_call" class="custom-control-input" value="Yes" <?php echo (isset($row['client_direct_call']) && $row['client_direct_call'] == 'Yes') ? 'checked' : ''; ?>>
                                                                                                        <label class="custom-control-label" for="callYes<?php echo $counter; ?>">Yes</label>
                                                                                                    </div>
                                                                                                    <div class="custom-control custom-radio custom-control-inline">
                                                                                                        <input type="radio" id="callNo<?php echo $counter; ?>" name="client_direct_call" class="custom-control-input" value="No" <?php echo (isset($row['client_direct_call']) && $row['client_direct_call'] == 'No') ? 'checked' : ''; ?>>
                                                                                                        <label class="custom-control-label" for="callNo<?php echo $counter; ?>">No</label>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="form-group">
                                                                                                    <label>Remark</label>
                                                                                                    <textarea class="form-control" name="organization_remarks" rows="4" required><?php echo htmlspecialchars($row['organization_remarks']); ?></textarea>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="modal-footer">
                                                                                                <button type="submit" class="btn btn-primary" name="submitUpdateRemark">Save changes</button>
                                                                                            </div>
                                                                                        </form>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <?php
                                                                        }
                                                                    }
                                                                    ?>
                                                                </td>
																<td>
																	<a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" class="btn btn-sm btn-info" target="_blank">
																		<i class="feather icon-eye"></i> View
																	</a>
																</td>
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
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/vendors/js/forms/validation/jqBootstrapValidation.js"></script>
		<script src="app-assets/vendors/js/pickers/pickadate/picker.js"></script>
		<script src="app-assets/vendors/js/pickers/pickadate/picker.date.js"></script>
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
		<script src="app-assets/js/scripts/pages/app-user.js"></script>
		<script src="app-assets/js/scripts/navs/navs.js"></script> 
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