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
		$subPageName = "GST Composition File Organizations"; 
?> 
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>GST Composition File Organizations | Lenstax</title>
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
		<style>
			.blink-text {
				animation: blinker 3s linear infinite;
				color: #ea5455; /* Bootstrap danger red */
				font-weight: 600;
			}
			@keyframes blinker {
				50% { opacity: 0; }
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
				<div class="content-body">
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">GST Composition File Organizations</h4>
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
                                                            <th>CMP-08 Last Filing</th>
                                                            <th>Pending Count CMP-08</th>
                                                            <th>CMP-08 Filing Due Date</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
                                                        if($_SESSION['userDataLenstaxCrm']['user_role']=='1')
                                                        {
                                                            $managerFilterQuery = "";
                                                            if (isset($_GET['manager_filter']) && $_GET['manager_filter'] != "") {
                                                                $managerId = mysqli_real_escape_string($conn, $_GET['manager_filter']);
                                                                $managerFilterQuery = " AND om.dedicated_manager = '".$managerId."' ";
                                                            }
                                                            $query = "SELECT DISTINCT om.organization_id, om.organization_name, om.organization_gst, om.dedicated_manager FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1'  AND sg.id IN('2')" . $managerFilterQuery;
                                                        }
                                                        else
                                                        {
                                                            $query = "SELECT DISTINCT om.organization_id, om.organization_name, om.organization_gst, om.dedicated_manager FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND om.dedicated_manager = '".$_SESSION['userDataLenstaxCrm']['user_id']."' AND sg.id IN('2')";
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
																<td><?php echo $row['organization_gst']; ?></td>
                                                                <td><?php echo $userName; ?></td>
                                                                <td>
                                                                    <?php
                                                                    $cmp08PendingCount = "N/A";
                                                                    // Update `service_id` below with your actual service_id for CMP-08 filing
                                                                    $selectCmp08LastDate = mysqli_query($conn, "select for_period from service_subscribe_log where organization_id='" . $row['organization_id'] . "' and service_id='13' ORDER BY log_id DESC LIMIT 1");
                                                                    if($rowCmp08LastDate = mysqli_fetch_array($selectCmp08LastDate)) {
                                                                        if($rowCmp08LastDate['for_period'] != null ) {
                                                                            echo $rowCmp08LastDate['for_period'];
                                                                            $periodVal = $rowCmp08LastDate['for_period'];
                                                                            
                                                                            $months = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
                                                                            $foundMonth = '';
                                                                            $foundYear = date('Y');

                                                                            if (preg_match_all('/\b(20\d{2})\b/', $periodVal, $matches)) {
                                                                                $foundYear = end($matches[1]);
                                                                            }

                                                                            $lastMonthPos = -1;
                                                                            foreach ($months as $m) {
                                                                                $pos = strripos($periodVal, $m);
                                                                                if ($pos !== false && $pos > $lastMonthPos) {
                                                                                    $lastMonthPos = $pos;
                                                                                    $foundMonth = $m;
                                                                                }
                                                                            }

                                                                            if ($foundMonth != '') {
                                                                                $periodStr = $foundMonth . ' ' . $foundYear;
                                                                            } else {
                                                                                $periodStr = str_replace(array(',', '-'), ' ', $periodVal);
                                                                            }
                                                                            
                                                                            $periodDate = strtotime($periodStr);
                                                                            if($periodDate) {
                                                                                $year1 = date('Y', $periodDate);
                                                                                $year2 = date('Y');
                                                                                $q1 = ceil(date('m', $periodDate) / 3);
                                                                                $q2 = ceil(date('m') / 3);
                                                                                $cmp08PendingCount = (($year2 - $year1) * 4) + ($q2 - $q1);
                                                                                if($cmp08PendingCount < 0) $cmp08PendingCount = 0;
                                                                            }
                                                                        } else {
                                                                            echo "CMP-08 has not yet been filed.";
                                                                        }
                                                                    } else {
                                                                        echo "CMP-08 has not yet been filed";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo $cmp08PendingCount; ?>
                                                                </td>
                                                                <td>
                                                                    <?php
                                                                    $currentMonth = date('m');
                                                                    $currentYear = date('Y');
                                                                    if ($currentMonth >= 4 && $currentMonth <= 6) {
                                                                        $dueDate = "13-07-" . $currentYear;
                                                                    } elseif ($currentMonth >= 7 && $currentMonth <= 9) {
                                                                        $dueDate = "13-10-" . $currentYear;
                                                                    } elseif ($currentMonth >= 10 && $currentMonth <= 12) {
                                                                        $dueDate = "13-01-" . ($currentYear + 1);
                                                                    } else {
                                                                        $dueDate = "13-04-" . $currentYear;
                                                                    }
                                                                    if (strtotime(date('d-m-Y')) > strtotime($dueDate)) {
                                                                        echo "<span class='blink-text'>" . $dueDate . "</span>";
                                                                    } else {
                                                                        echo $dueDate;
                                                                    }
                                                                    ?>
                                                                </td>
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