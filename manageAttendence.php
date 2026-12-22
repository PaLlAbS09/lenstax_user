<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
	include 'base/databaseConnection.php';

	if (in_array(129, $user_roles)) {
		$mainPageName = "Manage Attendence";
		$subPageName = "Manage Attendence";
		?>
		<!DOCTYPE html>
		<html class="loading" lang="en" data-textdirection="ltr">

		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
			<meta http-equiv="X-UA-Compatible" content="IE=edge">
			<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
			<meta name="author" content="">
			<title><?php echo $subPageName; ?> | Lenstax</title>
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
			<link rel="stylesheet" type="text/css" href="app-assets/vendors/croppie/croppie.css">
			<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
			<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
			<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/extensions/sweetalert2.min.css">
			<style>
				.geofence-hero-card {
					background: linear-gradient(125deg, rgba(18, 22, 48, 0.98) 0%, rgba(1, 175, 252, 0.85) 50%, rgba(255, 89, 29, 0.92) 100%);
					border-radius: 16px;
					border: none;
					color: #fff;
				}

				.punch-card-wrapper {
					background: rgba(255, 255, 255, 0.08);
					backdrop-filter: blur(12px);
					-webkit-backdrop-filter: blur(12px);
					border: 1px solid rgba(255, 255, 255, 0.18);
					border-radius: 14px;
					padding: 1rem 1.25rem;
					box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
				}

				.pulse-dot-live {
					display: inline-block;
					width: 9px;
					height: 9px;
					border-radius: 50%;
					background: #ea5455;
					box-shadow: 0 0 0 rgba(234, 84, 85, 0.7);
					animation: pulseRedDot 1.8s infinite;
				}

				@keyframes pulseRedDot {
					0% {
						transform: scale(0.95);
						box-shadow: 0 0 0 0 rgba(234, 84, 85, 0.7);
					}

					70% {
						transform: scale(1);
						box-shadow: 0 0 0 8px rgba(234, 84, 85, 0);
					}

					100% {
						transform: scale(0.95);
						box-shadow: 0 0 0 0 rgba(234, 84, 85, 0);
					}
				}

				.punch-btn {
					border-radius: 10px !important;
					font-weight: 600 !important;
					letter-spacing: 0.3px;
					transition: all 0.25s ease-in-out !important;
					display: inline-flex;
					align-items: center;
					justify-content: center;
				}

				.punch-btn:hover:not(:disabled) {
					transform: translateY(-2px);
					box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25) !important;
				}

				.punch-btn-in {
					background: linear-gradient(135deg, #28c76f 0%, #1d9752 100%) !important;
					border: none !important;
					color: #fff !important;
				}

				.punch-btn-out {
					background: linear-gradient(135deg, #ea5455 0%, #c52021 100%) !important;
					border: none !important;
					color: #fff !important;
				}

				.punch-stat-pill {
					background: rgba(0, 0, 0, 0.25);
					border: 1px solid rgba(255, 255, 255, 0.12);
					border-radius: 8px;
					padding: 6px 10px;
					text-align: center;
					flex: 1;
					margin: 0 3px;
				}

				.punch-stat-pill small {
					display: block;
					font-size: 0.72rem;
					color: rgba(255, 255, 255, 0.75);
					text-transform: uppercase;
					letter-spacing: 0.4px;
				}

				.punch-stat-pill strong {
					font-size: 0.95rem;
					color: #ffffff;
					font-family: 'Montserrat', sans-serif;
				}

				@media (max-width: 767.98px) {
					.punch-card-wrapper {
						padding: 0.85rem 0.75rem !important;
					}

					.punch-btn {
						min-height: 44px !important;
						font-size: 0.85rem !important;
					}

					.punch-stat-pill small {
						font-size: 0.65rem !important;
					}

					.punch-stat-pill strong {
						font-size: 0.82rem !important;
					}
				}
			</style>
		</head>

		<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click"
			data-menu="vertical-menu-modern" data-col="2-columns">
			<?php include 'base/header.php'; ?>
			<?php include 'base/menubar.php'; ?>
			<div class="app-content content">
				<div class="content-overlay"></div>
				<div class="header-navbar-shadow"></div>
				<div class="content-wrapper">
					<?php include 'base/breadcrumb.php'; ?>
					<div class="content-header row"></div>
					<div class="content-body">
						<?php
						$loggedInUserId = (string) $_SESSION['userDataLenstaxCrm']['user_id'];
						$loggedInUserIdEsc = mysqli_real_escape_string($conn, $loggedInUserId);
						$todayDateStr = date("d/m/Y");

						$myPunchRow = [];
						$checkMyPunch = @mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id='" . $loggedInUserIdEsc . "' AND fetched_date='" . $todayDateStr . "' LIMIT 1");
						if ($checkMyPunch) {
							$myPunchRow = mysqli_fetch_assoc($checkMyPunch) ?: [];
						}

						$myInTime = (isset($myPunchRow['in_time']) && $myPunchRow['in_time'] != '--:--' && trim($myPunchRow['in_time']) != '') ? trim($myPunchRow['in_time']) : '';
						$myOutTime = (isset($myPunchRow['out_time']) && $myPunchRow['out_time'] != '--:--' && trim($myPunchRow['out_time']) != '') ? trim($myPunchRow['out_time']) : '';
						$myWorkTime = (isset($myPunchRow['work_time']) && trim($myPunchRow['work_time']) != '') ? trim($myPunchRow['work_time']) : '';
						$myInDistance = (isset($myPunchRow['in_distance_meters']) && is_numeric($myPunchRow['in_distance_meters'])) ? round((float) $myPunchRow['in_distance_meters']) : null;
						$myOutDistance = (isset($myPunchRow['out_distance_meters']) && is_numeric($myPunchRow['out_distance_meters'])) ? round((float) $myPunchRow['out_distance_meters']) : null;

						$loggedUserRow = [];
						$uqSelf = @mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='" . $loggedInUserIdEsc . "' LIMIT 1");
						if ($uqSelf) {
							$loggedUserRow = mysqli_fetch_assoc($uqSelf) ?: [];
						}
						$myFullName = trim(($loggedUserRow['first_name'] ?? '') . ' ' . ($loggedUserRow['middle_name'] ?? '') . ' ' . ($loggedUserRow['last_name'] ?? ''));
						if ($myFullName === '') {
							$myFullName = (string) ($_SESSION['userDataLenstaxCrm']['user_full_name'] ?? $loggedInUserId);
						}

						$myBranchId = !empty($loggedUserRow['branch_id'])
							? (int) $loggedUserRow['branch_id']
							: (isset($_SESSION['userDataLenstaxCrm']['branch_id']) ? (int) $_SESSION['userDataLenstaxCrm']['branch_id'] : 0);

						$branchTableCheck = @mysqli_query($conn, "SHOW TABLES LIKE 'master_branch_details'");
						$hasBranchTable = ($branchTableCheck && mysqli_num_rows($branchTableCheck) > 0);
						$myBranchRow = null;
						$branchesList = [];
						$configuredBranches = [];

						if ($hasBranchTable) {
							$bqAll = @mysqli_query($conn, "SELECT * FROM master_branch_details ORDER BY branch_id ASC");
							if ($bqAll === false) {
								$bqAll = @mysqli_query($conn, "SELECT * FROM master_branch_details");
							}
							if ($bqAll) {
								while ($bItem = mysqli_fetch_assoc($bqAll)) {
									$rowBId = isset($bItem['branch_id']) ? (int) $bItem['branch_id'] : (isset($bItem['id']) ? (int) $bItem['id'] : 0);
									$bItem['branch_id'] = $rowBId;
									$bItem['branch_name'] = $bItem['branch_name'] ?? ($bItem['name'] ?? ('Branch #' . $rowBId));
									$branchesList[] = $bItem;
									if (is_numeric($bItem['branch_latitude'] ?? null) && is_numeric($bItem['branch_longitude'] ?? null)) {
										$configuredBranches[] = $bItem;
									}
									if ($myBranchId > 0 && $rowBId === $myBranchId) {
										$myBranchRow = $bItem;
									}
								}
							}
						}

						if ($myBranchId <= 0 && count($configuredBranches) === 1) {
							$myBranchRow = $configuredBranches[0];
							$myBranchId = (int) $myBranchRow['branch_id'];
						}

						$myBranchName = $myBranchRow['branch_name'] ?? ($myBranchId > 0 ? ('Branch #' . $myBranchId) : 'Not Assigned');
						$myBranchConfigured = ($myBranchRow && is_numeric($myBranchRow['branch_latitude'] ?? null) && is_numeric($myBranchRow['branch_longitude'] ?? null));
						$myBranchRadius = ($myBranchRow && is_numeric($myBranchRow['geofence_radius_meters'] ?? null)) ? (int) $myBranchRow['geofence_radius_meters'] : 100;
						$isAdminUser = ($loggedInUserId === '1000001' || (string) ($_SESSION['userDataLenstaxCrm']['user_role'] ?? '') === '1' || (string) ($loggedUserRow['user_roll'] ?? '') === '1');
						$isGeofenceManagement = ($isAdminUser || in_array(70, $user_roles));
						$isEmployeeForGeofence = !$isAdminUser && !in_array($loggedInUserId, ['1000001', '1000029', '1000123'], true) && !in_array((string) ($loggedUserRow['user_roll'] ?? ''), ['1', '17', '18'], true);
						?>

						<?php if ($isEmployeeForGeofence) { ?>
							<!-- Geofence Attendance Self-Punch Card (Employees Only) -->
							<section id="geofence-punch-section">
								<div class="row mb-2">
									<div class="col-12">
										<div class="card geofence-hero-card shadow-lg">
											<div class="card-body p-2">
												<div class="row align-items-center">
													<div class="col-12 col-lg-6 mb-2 mb-lg-0">
														<h4 class="text-white font-weight-bolder mb-50">
															<i class="fa-solid fa-location-crosshairs mr-50 text-warning"></i>
															Geofence Attendance
														</h4>
														<p class="mb-1 text-white-50 font-small-3">
															Logged in as <strong
																class="text-white"><?php echo htmlspecialchars($myFullName); ?></strong>
															(ID: <?php echo htmlspecialchars($loggedInUserId); ?>)
														</p>
														<div class="d-flex flex-wrap align-items-center mb-1" style="gap: 8px;">
															<span class="badge badge-pill"
																style="background: rgba(255,255,255,0.16); color: #fff; border: 1px solid rgba(255,255,255,0.28); padding: 6px 12px;">
																<i class="fa-solid fa-building mr-50 text-info"></i> Branch:
																<?php echo htmlspecialchars($myBranchName); ?>
															</span>
															<?php if ($myBranchConfigured) { ?>
																<span class="badge badge-pill"
																	style="background: rgba(40,199,111,0.22); color: #d8ffe9; border: 1px solid rgba(40,199,111,0.5); padding: 6px 12px;">
																	<i class="fa-solid fa-bullseye mr-50"></i> Geofence Radius:
																	<?php echo (int) $myBranchRadius; ?>m
																</span>
															<?php } else { ?>
																<span class="badge badge-pill"
																	style="background: rgba(255,159,67,0.25); color: #ffe3c2; border: 1px solid rgba(255,159,67,0.55); padding: 6px 12px;">
																	<i class="fa-solid fa-triangle-exclamation mr-50"></i> Branch GPS
																	Not Configured
																</span>
															<?php } ?>
														</div>
														<?php if ($myBranchId <= 0 && count($configuredBranches) > 1) { ?>
															<div class="mt-50" style="max-width: 280px;">
																<select id="empBranchSelect" class="form-control form-control-sm">
																	<option value="">-- Select Your Branch --</option>
																	<?php foreach ($configuredBranches as $cbOpt) { ?>
																		<option value="<?php echo (int) $cbOpt['branch_id']; ?>">
																			<?php echo htmlspecialchars($cbOpt['branch_name']); ?>
																		</option>
																	<?php } ?>
																</select>
															</div>
														<?php } ?>
													</div>

													<div class="col-12 col-lg-6">
														<div class="punch-card-wrapper">
															<div class="d-flex justify-content-between align-items-center mb-1 flex-wrap"
																style="gap: 8px;">
																<div class="d-flex align-items-center">
																	<span class="pulse-dot-live mr-1"
																		title="Real-time synchronized"></span>
																	<div>
																		<div id="dashLiveClock"
																			style="font-size: 1.35rem; font-weight: 800; letter-spacing: 1px; line-height: 1.2; font-family: 'Montserrat', monospace;">
																			--:--:--
																		</div>
																		<small class="text-white-50"
																			id="dashLiveDate"><?php echo date('l, d M Y'); ?></small>
																	</div>
																</div>
																<div id="punchStatusBadgeContainer">
																	<?php if (empty($myInTime)) { ?>
																		<span class="badge badge-pill font-weight-bold"
																			style="background: rgba(255, 159, 67, 0.25); color: #ff9f43; border: 1px solid rgba(255, 159, 67, 0.5); font-size: 0.82rem; padding: 6px 12px;">
																			<i class="fa-solid fa-clock mr-50"></i> Not Punched In
																		</span>
																	<?php } else if (!empty($myInTime) && empty($myOutTime)) { ?>
																			<span class="badge badge-pill font-weight-bold"
																				style="background: rgba(40, 199, 111, 0.25); color: #28c76f; border: 1px solid rgba(40, 199, 111, 0.6); font-size: 0.82rem; padding: 6px 12px;">
																				<i class="fa-solid fa-circle-check mr-50"></i> Punched In
																				(Active)
																			</span>
																	<?php } else { ?>
																			<span class="badge badge-pill font-weight-bold"
																				style="background: rgba(0, 207, 232, 0.25); color: #00cfe8; border: 1px solid rgba(0, 207, 232, 0.6); font-size: 0.82rem; padding: 6px 12px;">
																				<i class="fa-solid fa-flag-checkered mr-50"></i> Shift
																				Completed
																			</span>
																	<?php } ?>
																</div>
															</div>

															<div class="d-flex justify-content-between mb-1" style="gap: 10px;">
																<?php if (empty($myInTime)) { ?>
																	<button type="button" id="btnPunchIn"
																		class="btn punch-btn punch-btn-in flex-fill py-1 waves-effect waves-light shadow"
																		onclick="handlePunchIn()">
																		<i class="fa-solid fa-fingerprint mr-50 font-medium-1"></i>
																		Punch In
																	</button>
																	<button type="button" id="btnPunchOut"
																		class="btn punch-btn btn-outline-light flex-fill py-1 disabled"
																		disabled
																		style="opacity: 0.45; border-color: rgba(255,255,255,0.3);">
																		<i
																			class="fa-solid fa-right-from-bracket mr-50 font-medium-1"></i>
																		Punch Out
																	</button>
																<?php } else if (!empty($myInTime) && empty($myOutTime)) { ?>
																		<button type="button" id="btnPunchIn"
																			class="btn punch-btn btn-outline-success flex-fill py-1 disabled"
																			disabled
																			style="opacity: 0.85; border-color: #28c76f; color: #28c76f; background: rgba(40,199,111,0.1);">
																			<i class="fa-solid fa-check mr-50 font-medium-1"></i> Punched In
																		</button>
																		<button type="button" id="btnPunchOut"
																			class="btn punch-btn punch-btn-out flex-fill py-1 waves-effect waves-light shadow"
																			onclick="handlePunchOut()">
																			<i
																				class="fa-solid fa-right-from-bracket mr-50 font-medium-1"></i>
																			Punch Out
																		</button>
																<?php } else { ?>
																		<button type="button" id="btnPunchIn"
																			class="btn punch-btn btn-outline-success flex-fill py-1 disabled"
																			disabled
																			style="opacity: 0.85; border-color: #28c76f; color: #28c76f; background: rgba(40,199,111,0.1);">
																			<i class="fa-solid fa-check mr-50 font-medium-1"></i> Punched In
																		</button>
																		<button type="button" id="btnPunchOut"
																			class="btn punch-btn btn-outline-danger flex-fill py-1 disabled"
																			disabled
																			style="opacity: 0.85; border-color: #ea5455; color: #ea5455; background: rgba(234,84,85,0.1);">
																			<i class="fa-solid fa-check-double mr-50 font-medium-1"></i>
																			Punched Out
																		</button>
																<?php } ?>
															</div>

															<div class="d-flex justify-content-between align-items-center">
																<div class="punch-stat-pill">
																	<small><i
																			class="fa-solid fa-arrow-right-to-bracket mr-25 text-success"></i>
																		In Time</small>
																	<strong
																		id="dispInTime"><?php echo !empty($myInTime) ? date("h:i A", strtotime($myInTime)) : '--:--'; ?></strong>
																	<?php if ($myInDistance !== null) { ?>
																		<small class="text-info"><?php echo $myInDistance; ?>m
																			away</small>
																	<?php } ?>
																</div>
																<div class="punch-stat-pill">
																	<small><i
																			class="fa-solid fa-arrow-right-from-bracket mr-25 text-danger"></i>
																		Out Time</small>
																	<strong
																		id="dispOutTime"><?php echo !empty($myOutTime) ? date("h:i A", strtotime($myOutTime)) : '--:--'; ?></strong>
																	<?php if ($myOutDistance !== null) { ?>
																		<small class="text-info"><?php echo $myOutDistance; ?>m
																			away</small>
																	<?php } ?>
																</div>
																<div class="punch-stat-pill">
																	<small><i class="fa-solid fa-business-time mr-25 text-info"></i>
																		Work Time</small>
																	<strong
																		id="dispWorkTime"><?php echo !empty($myWorkTime) ? htmlspecialchars($myWorkTime) . ' hrs' : '--:--'; ?></strong>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
						<?php } ?>

						<section id="headers">
							<div class="row" id="table-contexual">
								<div class="col-12">
									<div class="card">
										<div class="card-header d-flex justify-content-between align-items-center flex-wrap">
											<?php
											$previousMonthLastDate = date('t', strtotime(date('Y-m-d') . "-1 month"));
											$previousMonth = date('m', strtotime(date('Y-m-d') . "-1 month"));
											$previousMonthLetter = date('F', strtotime(date('Y-m-d') . "-1 month"));

											$presentMonthLastDate = date('t', strtotime(date('Y-m-d') . "-0 month"));
											$presentMonth = date('m', strtotime(date('Y-m-d') . "-0 month"));
											$presentMonthLetter = date('F', strtotime(date('Y-m-d') . "-0 month"));

											$previousYear = date('Y', strtotime(date('Y-m-d') . "-0 month"));
											$previousMonthLastDate = date('t', strtotime(date('Y-m-d') . "-1 month"));

											$firstDate = $previousYear . "-" . $previousMonth . "-01 00:00:00";
											$lastDate = $previousYear . "-" . $previousMonth . "-" . $previousMonthLastDate . " 23:59:59";

											$firstDateWithoutTime = $previousYear . "-" . $presentMonth . "-01";
											$lastDateWithoutTime = $previousYear . "-" . $presentMonth . "-" . $presentMonthLastDate;

											function formatTimeHM($timeString)
											{
												// Split into hours and minutes
												list($h, $m) = explode(":", $timeString);
												$h = (int) $h;
												$m = (int) $m;

												if ($h > 0 && $m > 0) {
													return $h . " hour " . $m . " minute";
												} elseif ($h > 0) {
													return $h . " hour";
												} else {
													return $m . " minute";
												}
											}
											?>
											<h4 class="card-title mb-0">Attendence - <b
													class="text-info"><?php echo date('d-m-Y') ?></b></h4>
											<?php if ($isGeofenceManagement) { ?>
												<button type="button" class="btn btn-sm btn-primary waves-effect waves-light"
													onclick="openBranchGeofenceModal()">
													<i class="fa-solid fa-sliders mr-50"></i> Configure Branch Geofence
												</button>
											<?php } ?>
										</div>
										<div class="card-content">
											<div class="card-body card-dashboard">
												<div class="table-responsive">
													<table class="table table-bordered mb-0">
														<thead>
															<tr class="table-info">
																<th>Employee ID</th>
																<th>Employee Name</th>
																<th>Today's Date</th>
																<th>Today's Intime</th>
																<th>Inactive Start</th>
																<th>Inactive End</th>
																<th>Today's Outtime</th>
																<th>Today's Workhour</th>
																<th></th>
																<th></th>
															</tr>
														</thead>
														<tbody>
															<?php
															$counter = 1;
															if ($_SESSION['userDataLenstaxCrm']['user_id'] == '1000001') {
																$selectEmployee = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000123') and user_roll not in ('17','18') order by first_name asc");
															} else {
																$selectEmployee = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "' and user_roll not in ('17','18')");
															}
															while ($rowEmployee = mysqli_fetch_array($selectEmployee)) {
																$full_name = $rowEmployee['first_name'] . " " . $rowEmployee['middle_name'] . " " . $rowEmployee['last_name'];
																$countAttendence = mysqli_num_rows(mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='" . $rowEmployee['user_id'] . "' and fetched_date between '" . date("d/m/Y", strtotime($firstDateWithoutTime)) . "' and '" . date("d/m/Y", strtotime($lastDateWithoutTime)) . "'"));

																$selectAttendenceDetails = mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='" . $rowEmployee['user_id'] . "' and fetched_date='" . date("d/m/Y") . "'");
																// $selectAttendenceDetails = mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='".$rowEmployee['user_id']."' and fetched_date='".date("d/m/Y", strtotime('-1 day'))."'");
																$rowAttendenceDetails = mysqli_fetch_array($selectAttendenceDetails);

																if ($rowAttendenceDetails['in_time'] == "" || $rowAttendenceDetails['in_time'] == "--:--") {
																	$intimeStatus = 'Intime Not Generated';
																	$intimeClass = 'badge badge-sm badge-pill badge-danger';
																} else {
																	$intimeStatus = 'Intime Generated';
																	$intimeClass = 'badge badge-sm badge-pill badge-success';
																}

																if ($rowAttendenceDetails['out_time'] == "" || $rowAttendenceDetails['out_time'] == "--:--") {
																	$outtimeStatus = 'Outtime Not Generated';
																	$outtimeClass = 'badge badge-sm badge-pill badge-danger';
																} else {
																	$outtimeStatus = 'Outtime Generated';
																	$outtimeClass = 'badge badge-sm badge-pill badge-success';
																}
																?>
																<tr>
																	<th>
																		<?php echo $rowEmployee['user_id']; ?>
																		<input type="hidden" id="valueId<?php echo $counter; ?>"
																			value="<?php echo $rowEmployee['user_id']; ?>">
																	</th>
																	<th><b style="color: #ea5455;"><?php echo $full_name; ?></b>
																	</th>
																	<th><input type="text" id="todayDate<?php echo $counter; ?>"
																			value="<?php echo date('d/m/Y'); ?>" disabled></th>
																	<!-- <th><input type="text" id="todayDate<?php echo $counter; ?>" value="<?php echo date('d/m/Y', strtotime('-1 day')); ?>" disabled></th> -->
																	<!-- <th><input type="time" id="todayIntime<?php echo $counter; ?>" onchange="putInTime('<?php echo $counter; ?>');" value="<?php echo $rowAttendenceDetails['in_time']; ?>" <?php echo ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || ($_SESSION['userDataLenstaxCrm']['user_id'] == '1000252' && $rowAttendenceDetails['in_time'] == "")) ? '' : 'disabled'; ?>></th>
															<th><input type="time" id="todayOuttime<?php echo $counter; ?>" onchange="putOutTime('<?php echo $counter; ?>');" value="<?php echo $rowAttendenceDetails['out_time']; ?>" <?php echo ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || ($_SESSION['userDataLenstaxCrm']['user_id'] == '1000252' && $rowAttendenceDetails['out_time'] == "")) ? '' : 'disabled'; ?>></th> -->
																	<th><input type="time" id="todayIntime<?php echo $counter; ?>"
																			onchange="putInTime('<?php echo $counter; ?>');"
																			value="<?php echo $rowAttendenceDetails['in_time']; ?>"
																			<?php echo ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role'] == '15') ? '' : 'disabled'; ?>></th>
																	<th><input type="time" id="inactiveStart<?php echo $counter; ?>"
																			onchange="putOutTime('<?php echo $counter; ?>');"
																			value="<?php echo $rowAttendenceDetails['inactive_start_time'] ?? ''; ?>"
																			<?php echo (($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || ($rowAttendenceDetails['inactive_start_time'] ?? '') == "") && $rowAttendenceDetails['in_time'] != "" && $rowAttendenceDetails['in_time'] != "--:--") ? '' : 'disabled'; ?>></th>
																	<th><input type="time" id="inactiveEnd<?php echo $counter; ?>"
																			onchange="putOutTime('<?php echo $counter; ?>');"
																			value="<?php echo $rowAttendenceDetails['inactive_end_time'] ?? ''; ?>"
																			<?php echo (($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || ($rowAttendenceDetails['inactive_end_time'] ?? '') == "") && $rowAttendenceDetails['in_time'] != "" && $rowAttendenceDetails['in_time'] != "--:--") ? '' : 'disabled'; ?>></th>
																	<th><input type="time" id="todayOuttime<?php echo $counter; ?>"
																			onchange="putOutTime('<?php echo $counter; ?>');"
																			value="<?php echo $rowAttendenceDetails['out_time']; ?>"
																			<?php echo ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role'] == '15') ? '' : 'disabled'; ?>></th>
																	<th><input type="text" id="todayWorktime<?php echo $counter; ?>"
																			value="<?php echo formatTimeHM($rowAttendenceDetails['work_time']); ?>"
																			disabled></th>
																	<th>
																		<div id="intimeStatus<?php echo $counter; ?>"
																			class="<?php echo $intimeClass; ?>" disabled>
																			<?php echo $intimeStatus; ?>
																		</div>
																	</th>
																	<th>
																		<div id="outtimeStatus<?php echo $counter; ?>"
																			class="<?php echo $outtimeClass; ?>" disabled>
																			<?php echo $outtimeStatus; ?>
																		</div>
																	</th>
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

						<?php if ($isGeofenceManagement) { ?>
							<!-- Management Modal: Configure Branch Geofence -->
							<div class="modal fade" id="branchGeofenceModal" tabindex="-1" role="dialog"
								aria-labelledby="branchGeofenceModalLabel" aria-hidden="true">
								<div class="modal-dialog modal-dialog-centered" role="document">
									<div class="modal-content">
										<div class="modal-header bg-primary text-white">
											<h5 class="modal-title text-white" id="branchGeofenceModalLabel"><i
													class="fa-solid fa-map-pin mr-50"></i> Configure Branch Geofence</h5>
											<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<div class="modal-body">
											<div class="form-group">
												<label for="gfBranchSelect" class="font-weight-bold">Branch</label>
												<select id="gfBranchSelect" class="form-control" onchange="onBranchSelectChange()">
													<?php foreach ($branchesList as $bOpt) { ?>
														<option value="<?php echo (int) $bOpt['branch_id']; ?>"
															data-name="<?php echo htmlspecialchars($bOpt['branch_name'] ?? ''); ?>"
															data-lat="<?php echo htmlspecialchars($bOpt['branch_latitude'] ?? ''); ?>"
															data-lng="<?php echo htmlspecialchars($bOpt['branch_longitude'] ?? ''); ?>"
															data-radius="<?php echo htmlspecialchars($bOpt['geofence_radius_meters'] ?? '100'); ?>"
															<?php if ((int) $bOpt['branch_id'] === $myBranchId)
																echo 'selected'; ?>>
															<?php echo htmlspecialchars($bOpt['branch_name']); ?> (ID:
															<?php echo (int) $bOpt['branch_id']; ?>)
														</option>
													<?php } ?>
													<option value="0">+ Create New Branch</option>
												</select>
											</div>
											<div class="form-group">
												<label for="gfBranchName" class="font-weight-bold">Branch Name</label>
												<input type="text" id="gfBranchName" class="form-control"
													placeholder="e.g. Head Office">
											</div>
											<div class="form-row">
												<div class="form-group col-md-6">
													<label for="gfBranchLat" class="font-weight-bold">Latitude</label>
													<input type="text" id="gfBranchLat" class="form-control"
														placeholder="e.g. 22.572646">
												</div>
												<div class="form-group col-md-6">
													<label for="gfBranchLng" class="font-weight-bold">Longitude</label>
													<input type="text" id="gfBranchLng" class="form-control"
														placeholder="e.g. 88.363895">
												</div>
											</div>
											<div class="mb-1">
												<button type="button" class="btn btn-sm btn-outline-info"
													onclick="fillCurrentGpsForBranch()">
													<i class="fa-solid fa-location-crosshairs mr-50"></i> Use My Current GPS
													Coordinates
												</button>
											</div>
											<div class="form-group">
												<label for="gfBranchRadius" class="font-weight-bold">Allowed Radius (meters,
													20–2000)</label>
												<input type="number" id="gfBranchRadius" class="form-control" min="20" max="2000"
													value="100">
											</div>
											<div class="custom-control custom-checkbox mb-50">
												<input type="checkbox" class="custom-control-input" id="gfAssignUnassigned" checked>
												<label class="custom-control-label" for="gfAssignUnassigned">Assign this branch to
													all employees without a branch</label>
											</div>
											<div class="custom-control custom-checkbox">
												<input type="checkbox" class="custom-control-input" id="gfAssignSelf" <?php if ($myBranchId <= 0)
													echo 'checked'; ?>>
												<label class="custom-control-label" for="gfAssignSelf">Assign this branch to my user
													account</label>
											</div>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
											<button type="button" class="btn btn-primary"
												onclick="saveBranchGeofenceSettings()">Save Geofence</button>
										</div>
									</div>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
			</div>
			<div class="sidenav-overlay"></div>
			<div class="drag-target"></div>
			<?php include 'base/footer.php'; ?>
			<script src="app-assets/vendors/js/vendors.min.js"></script>
			<script src="app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>
			<script>
				if (typeof Swal === 'undefined') {
					document.write('<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8.19.0/dist/sweetalert2.all.min.js"><\/script>');
				}
			</script>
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
				function putInTime(x) {
					valueId = document.getElementById("valueId" + x).value;
					todayDate = document.getElementById("todayDate" + x).value;
					todayIntime = document.getElementById("todayIntime" + x).value;

					var datastring = "status=generateInTime&userId=" + valueId + "&todayDate=" + todayDate + "&todayIntime=" + todayIntime;
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/manageAttendenceBackend',
						data: datastring,
						success: function (result) {
							str1 = result;
							str1 = str1.trim();

							if (!(str1.localeCompare("1"))) {
								document.getElementById("intimeStatus" + x).className = 'badge badge-sm badge-pill badge-success';
								document.getElementById("intimeStatus" + x).innerHTML = 'Intime Generated';
							}
							else if (!(str1.localeCompare("3"))) {
								// Row deleted, reset UI
								document.getElementById("intimeStatus" + x).className = 'badge badge-sm badge-pill badge-danger';
								document.getElementById("intimeStatus" + x).innerHTML = 'Intime Not Generated';
								document.getElementById("outtimeStatus" + x).className = 'badge badge-sm badge-pill badge-danger';
								document.getElementById("outtimeStatus" + x).innerHTML = 'Outtime Not Generated';
								document.getElementById("todayOuttime" + x).value = '';
								document.getElementById("todayWorktime" + x).value = '';
							}
							else if (!(str1.localeCompare("0"))) {
								alert("Error in Attendence status !!!");
								location.reload();
							}
							else if (!(str1.localeCompare("2"))) {
								alert("Time exceed for Official Intime !!!");
								location.reload();
							}
						}
					});
				}
				function putOutTime(x) {
					valueId = document.getElementById("valueId" + x).value;
					todayDate = document.getElementById("todayDate" + x).value;
					todayIntime = document.getElementById("todayIntime" + x).value;
					todayOuttime = document.getElementById("todayOuttime" + x).value;

					var inactiveStartEl = document.getElementById("inactiveStart" + x);
					var inactiveEndEl = document.getElementById("inactiveEnd" + x);
					if (inactiveStartEl && inactiveStartEl.value === '') {
						if (inactiveEndEl) inactiveEndEl.value = '';
					}

					var inactiveStart = inactiveStartEl ? inactiveStartEl.value : '';
					var inactiveEnd = inactiveEndEl ? inactiveEndEl.value : '';

					var datastring = "status=generateOutTime&userId=" + valueId + "&todayDate=" + todayDate + "&todayIntime=" + todayIntime + "&todayOuttime=" + todayOuttime + "&inactiveStart=" + inactiveStart + "&inactiveEnd=" + inactiveEnd;
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/manageAttendenceBackend',
						data: datastring,
						success: function (result) {
							var arrValue = result.split("|");
							response = arrValue[0].trim();
							workTime = arrValue[1];

							if (response == "1" || response == "4") {
								if (response == "1") {
									document.getElementById("outtimeStatus" + x).className = 'badge badge-sm badge-pill badge-success';
									document.getElementById("outtimeStatus" + x).innerHTML = 'Outtime Generated';
									if (workTime) {
										document.getElementById("todayWorktime" + x).value = formatTimeHMJS(workTime);
									}
								} else {
									document.getElementById("outtimeStatus" + x).className = 'badge badge-sm badge-pill badge-danger';
									document.getElementById("outtimeStatus" + x).innerHTML = 'Outtime Not Generated';
									document.getElementById("todayWorktime" + x).value = '';
								}

								<?php if ($_SESSION['userDataLenstaxCrm']['user_role'] != '1') { ?>
									if (inactiveStart !== '') {
										var inStartEl = document.getElementById("inactiveStart" + x);
										if (inStartEl) inStartEl.disabled = true;
									}
									if (inactiveEnd !== '') {
										var inEndEl = document.getElementById("inactiveEnd" + x);
										if (inEndEl) inEndEl.disabled = true;
									}
									if (todayOuttime !== '') {
										var outEl = document.getElementById("todayOuttime" + x);
										if (outEl) outEl.disabled = true;
									}
								<?php } ?>

								if (valueId == '<?php echo $_SESSION['userDataLenstaxCrm']['user_id']; ?>') {
									var todayStr = '<?php echo date("d/m/Y"); ?>';
									if (todayDate === todayStr) {
										if (inactiveStart !== '' && inactiveEnd === '') {
											var timerEl = document.getElementById('work-timer');
											if (timerEl) {
												timerEl.innerHTML = '<i class="fa-solid fa-mug-hot icon warning" style="color: #FF9F43 !important;"></i><span class="warning font-weight-bold">On Break</span>';
												timerEl.removeAttribute('id'); // Disconnects the live counter
												timerEl.classList.add('on-break-indicator');
											}

											var dtDisplay = document.querySelector('#attendance-present-block .datetime-display');
											if (dtDisplay && !dtDisplay.querySelector('[title="Inactive Start"], [data-original-title="Inactive Start"]')) {
												var parts = inactiveStart.split(':');
												var h = parseInt(parts[0]);
												var m = parts[1];
												var ampm = h >= 12 ? 'PM' : 'AM';
												h = h % 12;
												h = h ? h : 12;
												var formattedTime = (h < 10 ? '0' + h : h) + ':' + m + ' ' + ampm;

												var span = document.createElement('span');
												span.className = 'time';
												span.setAttribute('data-toggle', 'tooltip');
												span.setAttribute('title', 'Inactive Start');
												span.innerHTML = '<i class="fa-solid fa-mug-hot icon warning" style="color: #FF9F43 !important;"></i>' + formattedTime;

												var workTimerNode = dtDisplay.querySelector('.warning.font-weight-bold');
												if (workTimerNode && workTimerNode.parentNode) {
													dtDisplay.insertBefore(span, workTimerNode.parentNode);
												} else {
													dtDisplay.appendChild(span);
												}
											}
										}
										else if (inactiveStart !== '' && inactiveEnd !== '') {
											var timerEl = document.querySelector('.on-break-indicator');
											var workTimerEl = document.getElementById('work-timer');
											var targetEl = timerEl || workTimerEl;

											if (targetEl) {
												// Calculate new endtime
												var inTimeParts = todayIntime.split(':');
												var inTimeDate = new Date();
												inTimeDate.setHours(parseInt(inTimeParts[0]), parseInt(inTimeParts[1]), 0, 0);

												var limitStart = new Date();
												limitStart.setHours(10, 59, 0, 0);
												var limitEnd = new Date();
												limitEnd.setHours(11, 59, 0, 0);

												var workHours = (inTimeDate > limitStart && inTimeDate <= limitEnd) ? 9 : 8;

												var expectedOutDate = new Date(inTimeDate.getTime() + workHours * 3600 * 1000);

												var inactiveStartParts = inactiveStart.split(':');
												var inactiveStartDate = new Date();
												inactiveStartDate.setHours(parseInt(inactiveStartParts[0]), parseInt(inactiveStartParts[1]), 0, 0);

												var inactiveEndParts = inactiveEnd.split(':');
												var inactiveEndDate = new Date();
												inactiveEndDate.setHours(parseInt(inactiveEndParts[0]), parseInt(inactiveEndParts[1]), 0, 0);

												var inactiveDiff = inactiveEndDate.getTime() - inactiveStartDate.getTime();
												if (inactiveDiff < 0) inactiveDiff += 24 * 3600 * 1000;

												expectedOutDate = new Date(expectedOutDate.getTime() + inactiveDiff);

												var newEndTime = Math.floor(expectedOutDate.getTime() / 1000);

												// Restore the element to be a timer
												if (timerEl) {
													targetEl.classList.remove('on-break-indicator');
													targetEl.id = 'work-timer';
													targetEl.innerHTML = ''; // Clear "On Break" text, interval will fill it
												}
												targetEl.setAttribute('data-endtime', newEndTime);

												var dtDisplay = document.querySelector('#attendance-present-block .datetime-display');
												if (dtDisplay) {
													// Also, add the "Inactive Start" time display to the header if it doesn't exist
													var inactiveStartDisplay = dtDisplay.querySelector('[title="Inactive Start"], [data-original-title="Inactive Start"]');
													if (!inactiveStartDisplay) {
														var parts = inactiveStart.split(':');
														var h = parseInt(parts[0]);
														var m = parts[1];
														var ampm = h >= 12 ? 'PM' : 'AM';
														h = h % 12;
														h = h ? h : 12;
														var formattedTime = (h < 10 ? '0' + h : h) + ':' + m + ' ' + ampm;

														var span = document.createElement('span');
														span.className = 'time';
														span.setAttribute('data-toggle', 'tooltip');
														span.setAttribute('title', 'Inactive Start');
														span.innerHTML = '<i class="fa-solid fa-mug-hot icon warning" style="color: #FF9F43 !important;"></i>' + formattedTime;

														dtDisplay.insertBefore(span, targetEl);
													}

													// Also, add the "Inactive End" time display to the header.
													var inactiveEndDisplay = dtDisplay.querySelector('[title="Inactive End"], [data-original-title="Inactive End"]');
													if (!inactiveEndDisplay) {
														var h = parseInt(inactiveEndParts[0]);
														var m = inactiveEndParts[1];
														var ampm = h >= 12 ? 'PM' : 'AM';
														h = h % 12; h = h ? h : 12;
														var formattedTime = (h < 10 ? '0' + h : h) + ':' + m + ' ' + ampm;

														var span = document.createElement('span');
														span.className = 'time';
														span.setAttribute('data-toggle', 'tooltip'); span.setAttribute('title', 'Inactive End');
														span.innerHTML = '<i class="fa-solid fa-briefcase icon success" style="color: #28C76F !important;"></i>' + formattedTime;
														dtDisplay.insertBefore(span, targetEl);
													}

													var expectedOutDisplay = dtDisplay.querySelector('[title="Expected Out Time"], [data-original-title="Expected Out Time"]');
													if (expectedOutDisplay) {
														var eoH = expectedOutDate.getHours();
														var eoM = expectedOutDate.getMinutes();
														var eoAmpm = eoH >= 12 ? 'PM' : 'AM';
														eoH = eoH % 12; eoH = eoH ? eoH : 12;
														var formattedEOTime = (eoH < 10 ? '0' + eoH : eoH) + ':' + (eoM < 10 ? '0' + eoM : eoM) + ' ' + eoAmpm;
														expectedOutDisplay.innerHTML = '<i class="ficon feather icon-log-out icon danger"></i>' + formattedEOTime;
													}
												}
											}
										}
										else if (inactiveStart === '' && inactiveEnd === '') {
											var dtDisplay = document.querySelector('#attendance-present-block .datetime-display');
											if (dtDisplay) {
												var inactiveStartDisplay = dtDisplay.querySelector('[title="Inactive Start"], [data-original-title="Inactive Start"]');
												if (inactiveStartDisplay) inactiveStartDisplay.remove();

												var inactiveEndDisplay = dtDisplay.querySelector('[title="Inactive End"], [data-original-title="Inactive End"]');
												if (inactiveEndDisplay) inactiveEndDisplay.remove();

												var expectedOutDisplay = dtDisplay.querySelector('[title="Expected Out Time"], [data-original-title="Expected Out Time"]');
												var timerEl = document.querySelector('.on-break-indicator') || document.getElementById('work-timer');

												if (expectedOutDisplay || timerEl) {
													var inTimeParts = todayIntime.split(':');
													var inTimeDate = new Date();
													inTimeDate.setHours(parseInt(inTimeParts[0]), parseInt(inTimeParts[1]), 0, 0);

													var limitStart = new Date();
													limitStart.setHours(10, 59, 0, 0);
													var limitEnd = new Date();
													limitEnd.setHours(11, 59, 0, 0);

													var workHours = (inTimeDate > limitStart && inTimeDate <= limitEnd) ? 9 : 8;
													var expectedOutDate = new Date(inTimeDate.getTime() + workHours * 3600 * 1000);

													if (expectedOutDisplay) {
														var eoH = expectedOutDate.getHours();
														var eoM = expectedOutDate.getMinutes();
														var eoAmpm = eoH >= 12 ? 'PM' : 'AM';
														eoH = eoH % 12; eoH = eoH ? eoH : 12;
														var formattedEOTime = (eoH < 10 ? '0' + eoH : eoH) + ':' + (eoM < 10 ? '0' + eoM : eoM) + ' ' + eoAmpm;
														expectedOutDisplay.innerHTML = '<i class="ficon feather icon-log-out icon danger"></i>' + formattedEOTime;
													}

													if (timerEl) {
														timerEl.classList.remove('on-break-indicator');
														timerEl.id = 'work-timer';
														timerEl.setAttribute('data-endtime', Math.floor(expectedOutDate.getTime() / 1000));
														timerEl.innerHTML = '';
													}
												}
											}
										}
									}
								}
							}
							else if (response == "0") {
								alert("Error in Attendence status !!!");
								location.reload();
							}
						}
					});
				}
				function calculateTime(x) {
					valueId = document.getElementById("valueId" + x).value;
					todayDate = document.getElementById("todayDate" + x).value;
					actualIntime = document.getElementById("actualIntime" + x).value;
					todayIntime = document.getElementById("todayIntime" + x).value;

					// Parse time strings into Date objects
					const actualTime = parseTime(actualIntime);
					const todayTime = parseTime(todayIntime);

					// Calculate difference in milliseconds
					const difference = todayTime - actualTime;

					// Convert milliseconds to hours and minutes
					const lateHours = Math.floor(difference / (1000 * 60 * 60));
					const lateMinutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));

					// Display the result
					const lateTime = difference > 0 ? `${lateHours}h ${lateMinutes}m` : `On time`;
					document.getElementById("lateTime" + x).value = lateTime;

					var datastring = "status=lockAttendence&userId=" + valueId + "&todayDate=" + todayDate + "&actualIntime=" + actualIntime + "&todayIntime=" + todayIntime + "&lateTime=" + lateTime;
					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/manageAttendenceBackend',
						data: datastring,
						success: function (result) {
							// alert(result);
							// document.getElementById('test').value=result;
							str1 = result;
							str1 = str1.trim();

							if (!(str1.localeCompare("1"))) {
								document.getElementById("tdSubmitStatus" + x).innerHTML = '<div class="chip chip-success mr-1"><div class="chip-body"><div class="avatar"><i class="feather icon-check-circle"></i></div><span class="chip-text">Locked</span></div></div>';
							}
							else if (!(str1.localeCompare("3"))) {
								alert("Error in Attendence status !!!");
								location.reload();
							}
							else {
								alert("Database error " + result + " !!!");
								return;
							}
						}
					});
				}
				function formatTimeHMJS(timeString) {
					if (!timeString || timeString === "") return "";
					var parts = timeString.split(":");
					if (parts.length < 2) return timeString;
					var h = parseInt(parts[0], 10);
					var m = parseInt(parts[1], 10);
					if (h > 0 && m > 0) {
						return h + " hour " + m + " minute";
					} else if (h > 0) {
						return h + " hour";
					} else {
						return m + " minute";
					}
				}
				function parseTime(timeStr) {
					const [time, modifier] = timeStr.split(' '); // Split time and AM/PM
					let [hours, minutes] = time.split(':').map(Number);

					if (modifier === 'PM' && hours !== 12) {
						hours += 12; // Convert PM hours to 24-hour format
					}
					if (modifier === 'AM' && hours === 12) {
						hours = 0; // Adjust midnight
					}

					// Create a Date object with today's date and parsed time
					const now = new Date();
					return new Date(now.getFullYear(), now.getMonth(), now.getDate(), hours, minutes);
				}
			</script>
			<script type="text/javascript">
				$(document).ready(function () {
					$('#myTable').DataTable({
						paging: false
					});

					// Silently warm up GPS only if location permission is already granted.
					if (navigator.geolocation && navigator.permissions && navigator.permissions.query) {
						try {
							navigator.permissions.query({ name: 'geolocation' }).then(function (perm) {
								if (perm && perm.state === 'granted') {
									navigator.geolocation.getCurrentPosition(
										function () { },
										function () { },
										{ enableHighAccuracy: true, maximumAge: 15000, timeout: 8000 }
									);
								}
							}).catch(function () { });
						} catch (e) { }
					}
				});

				function updateLiveClock() {
					var now = new Date();
					var hours = now.getHours();
					var minutes = String(now.getMinutes()).padStart(2, '0');
					var seconds = String(now.getSeconds()).padStart(2, '0');
					var ampm = hours >= 12 ? 'PM' : 'AM';
					var dispHours = hours % 12;
					dispHours = dispHours ? String(dispHours).padStart(2, '0') : '12';
					var clockEl = document.getElementById('dashLiveClock');
					if (clockEl) {
						clockEl.textContent = dispHours + ':' + minutes + ':' + seconds + ' ' + ampm;
					}
				}
				setInterval(updateLiveClock, 1000);
				updateLiveClock();

				function formatTime12Hour(timeStr) {
					if (!timeStr || timeStr === '--:--') return '--:--';
					var parts = timeStr.split(':');
					var h = parseInt(parts[0], 10);
					var m = parts[1] || '00';
					var ampm = h >= 12 ? 'PM' : 'AM';
					h = h % 12;
					h = h ? h : 12;
					return (h < 10 ? '0' + h : h) + ':' + m + ' ' + ampm;
				}

				function gpsSampleDistanceMeters(a, b) {
					if (!a || !b) return Infinity;
					var R = 6371000;
					var toRad = function (v) { return v * Math.PI / 180; };
					var dLat = toRad(b.latitude - a.latitude);
					var dLng = toRad(b.longitude - a.longitude);
					var lat1 = toRad(a.latitude);
					var lat2 = toRad(b.latitude);
					var h = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
						Math.cos(lat1) * Math.cos(lat2) *
						Math.sin(dLng / 2) * Math.sin(dLng / 2);
					h = Math.max(0, Math.min(1, h));
					return R * (2 * Math.atan2(Math.sqrt(h), Math.sqrt(1 - h)));
				}

				function getPunchGeolocation(callback, statusUpdateFn) {
					if (window.isSecureContext === false &&
						window.location.hostname !== 'localhost' &&
						window.location.hostname !== '127.0.0.1') {
						callback({
							error: 'GPS attendance requires HTTPS. Please open this website through a secure https:// address.'
						});
						return;
					}

					if (!navigator.geolocation) {
						callback({
							error: 'Geolocation is not supported by your browser or device.'
						});
						return;
					}

					var TARGET_ACCURACY = 35;
					var ACCEPTABLE_ACCURACY = 80;
					var MAX_WAIT_MS = 18000;
					var startTime = Date.now();
					var samples = [];
					var bestPosition = null;
					var bestFreshPosition = null;
					var bestRankAcc = Infinity;
					var bestFreshRankAcc = Infinity;
					var watchId = null;
					var timeoutId = null;
					var reprobeTimer1 = null;
					var reprobeTimer2 = null;
					var reprobeTimer3 = null;
					var lastGeoError = null;
					var finished = false;

					function clearTracking() {
						if (watchId !== null) {
							try { navigator.geolocation.clearWatch(watchId); } catch (e) { }
							watchId = null;
						}
						if (timeoutId !== null) {
							clearTimeout(timeoutId);
							timeoutId = null;
						}
						if (reprobeTimer1 !== null) {
							clearTimeout(reprobeTimer1);
							reprobeTimer1 = null;
						}
						if (reprobeTimer2 !== null) {
							clearTimeout(reprobeTimer2);
							reprobeTimer2 = null;
						}
						if (reprobeTimer3 !== null) {
							clearTimeout(reprobeTimer3);
							reprobeTimer3 = null;
						}
					}

					function finishWithPosition(position, quality) {
						if (finished) return;
						finished = true;
						clearTracking();

						if (!position || !position.coords) {
							callback({ error: 'Could not obtain a valid GPS position.' });
							return;
						}

						var rawAcc = position.coords.accuracy;
						var reportedAcc = (rawAcc !== null && rawAcc !== undefined && isFinite(Number(rawAcc)) && Number(rawAcc) > 0)
							? Number(rawAcc)
							: 0;

						callback({
							latitude: Number(position.coords.latitude),
							longitude: Number(position.coords.longitude),
							accuracy: reportedAcc,
							quality: quality || 'GPS',
							sampleCount: samples.length
						});
					}

					function finishWithError(message, code) {
						if (finished) return;
						finished = true;
						clearTracking();
						callback({ error: message, code: code || 0 });
					}

					function errorMessage(err) {
						if (!err) return 'Unable to retrieve your GPS location.';
						if (err.code === 1) return 'Location permission was denied. Please allow Precise/Exact Location for this site in browser & device settings, then try again.';
						if (err.code === 2) return 'Device location is currently unavailable. Please turn on Location/GPS in your phone or Windows/Mac settings and try again.';
						if (err.code === 3) return 'GPS signal timed out before a location was received. Please turn on Location/GPS (and Wi-Fi) and retry.';
						return err.message || 'Unable to retrieve your GPS location.';
					}

					function isFreshSample(position) {
						if (!position || !position.timestamp || position.timestamp < 1000000000000) return true;
						return (Date.now() - position.timestamp) <= 60000;
					}

					function processPosition(position) {
						if (finished || !position || !position.coords) return;

						var lat = Number(position.coords.latitude);
						var lng = Number(position.coords.longitude);
						var rawAcc = position.coords.accuracy;
						var hasValidAcc = (rawAcc !== null && rawAcc !== undefined && isFinite(Number(rawAcc)) && Number(rawAcc) > 0);
						var rankAcc = hasValidAcc ? Number(rawAcc) : 9999;

						if (!isFinite(lat) || !isFinite(lng) ||
							lat < -90 || lat > 90 || lng < -180 || lng > 180 ||
							(lat === 0 && lng === 0)) {
							return;
						}

						var fresh = isFreshSample(position);
						var sample = {
							latitude: lat,
							longitude: lng,
							accuracy: rankAcc,
							hasValidAcc: hasValidAcc,
							fresh: fresh,
							timestamp: position.timestamp || Date.now(),
							position: position
						};

						samples.push(sample);
						if (samples.length > 15) samples.shift();

						if (!bestPosition || rankAcc < bestRankAcc) {
							bestPosition = position;
							bestRankAcc = rankAcc;
						}
						if (fresh && (!bestFreshPosition || rankAcc < bestFreshRankAcc)) {
							bestFreshPosition = position;
							bestFreshRankAcc = rankAcc;
						}

						var activeBest = bestFreshPosition || bestPosition;
						var bestAcc = bestFreshPosition ? bestFreshRankAcc : bestRankAcc;
						if (typeof statusUpdateFn === 'function') {
							statusUpdateFn(rankAcc, samples.length, bestAcc);
						}

						var usable = samples.filter(function (s) { return s.hasValidAcc && s.accuracy <= 60; });
						if (bestAcc <= TARGET_ACCURACY && usable.length >= 2) {
							var a = usable[usable.length - 2];
							var b = usable[usable.length - 1];
							var drift = gpsSampleDistanceMeters(a, b);
							var allowedDrift = Math.max(15, Math.min(35, Math.max(a.accuracy, b.accuracy)));
							if (drift <= allowedDrift) {
								finishWithPosition(activeBest, 'STABLE_HIGH_ACCURACY');
								return;
							}
						}

						var elapsed = Date.now() - startTime;
						if (elapsed >= 6000 && bestAcc <= ACCEPTABLE_ACCURACY && samples.length >= 2) {
							finishWithPosition(activeBest, 'GOOD_ACCURACY');
						}
					}

					function probePosition(highAccuracy, timeoutMs, maxAgeMs, onDone) {
						if (finished || !navigator.geolocation.getCurrentPosition) {
							if (typeof onDone === 'function') onDone(false);
							return;
						}
						try {
							navigator.geolocation.getCurrentPosition(
								function (pos) {
									processPosition(pos);
									if (typeof onDone === 'function') onDone(true);
								},
								function (err) {
									if (err) lastGeoError = err;
									if (err && err.code === 1) {
										finishWithError(errorMessage(err), err.code);
									}
									if (typeof onDone === 'function') onDone(false, err);
								},
								{
									enableHighAccuracy: highAccuracy,
									maximumAge: (typeof maxAgeMs === 'number') ? maxAgeMs : 0,
									timeout: timeoutMs || 8000
								}
							);
						} catch (e) {
							if (typeof onDone === 'function') onDone(false, e);
						}
					}

					timeoutId = setTimeout(function () {
						var activeBest = bestFreshPosition || bestPosition;
						if (activeBest) {
							var bestAcc = bestFreshPosition ? bestFreshRankAcc : bestRankAcc;
							finishWithPosition(
								activeBest,
								bestAcc <= ACCEPTABLE_ACCURACY ? 'BEST_AVAILABLE' : 'COARSE_FALLBACK'
							);
							return;
						}

						// Final last-resort fallback accepting any cached OS/Wi-Fi location before failing.
						if (navigator.geolocation.getCurrentPosition) {
							probePosition(false, 5000, Infinity, function (ok, err) {
								if (finished) return;
								var finalBest = bestFreshPosition || bestPosition;
								if (finalBest) {
									finishWithPosition(finalBest, 'CACHED_NETWORK_FALLBACK');
								} else {
									var errToShow = err || lastGeoError;
									finishWithError(
										errToShow ? errorMessage(errToShow) : 'No GPS coordinates were received. Please allow location permission and make sure device Location/GPS is enabled.',
										errToShow && errToShow.code ? errToShow.code : 'NO_POSITION'
									);
								}
							});
							return;
						}

						finishWithError(
							lastGeoError ? errorMessage(lastGeoError) : 'No GPS coordinates were received. Please allow location permission and make sure device Location/GPS is enabled.',
							lastGeoError && lastGeoError.code ? lastGeoError.code : 'NO_POSITION'
						);
					}, MAX_WAIT_MS);

					// Progressive probing: high-accuracy nudge -> Wi-Fi/network -> recent OS cache.
					reprobeTimer1 = setTimeout(function () {
						if (finished) return;
						var bestAcc = bestFreshPosition ? bestFreshRankAcc : bestRankAcc;
						if (!bestPosition || bestAcc > ACCEPTABLE_ACCURACY) {
							probePosition(true, 9000, 15000);
						}
					}, 2500);

					reprobeTimer2 = setTimeout(function () {
						if (finished) return;
						var bestAcc = bestFreshPosition ? bestFreshRankAcc : bestRankAcc;
						if (!bestPosition || bestAcc > 120) {
							probePosition(false, 8000, 60000);
						}
					}, 6000);

					reprobeTimer3 = setTimeout(function () {
						if (finished) return;
						if (!bestPosition) {
							probePosition(false, 6000, 300000);
						}
					}, 11000);

					try {
						watchId = navigator.geolocation.watchPosition(
							processPosition,
							function (err) {
								if (!err) return;
								lastGeoError = err;
								if (err.code === 1) {
									finishWithError(errorMessage(err), err.code);
									return;
								}
								if (!bestPosition) {
									probePosition(false, 7000, 120000);
								}
							},
							{
								enableHighAccuracy: true,
								maximumAge: 10000,
								timeout: 15000
							}
						);
					} catch (e) {
						probePosition(true, 10000, 10000, function (ok) {
							if (!ok && !finished && !bestPosition) {
								probePosition(false, 7000, 120000);
							}
						});
					}
				}

				function showGeofenceRejectedModal(type, parts, retryFn) {
					var dist = parts[1] || '0';
					var allowedRadius = parts[2] || '0';
					var branchName = parts[3] || 'Assigned Branch';
					var userLat = parts[4] || '';
					var userLng = parts[5] || '';
					var branchLat = parts[6] || '';
					var branchLng = parts[7] || '';
					var accuracy = parts[8] || '0';
					var targetBranchId = parts[10] || '';
					var isManagement = parts[11] === '1';
					var actionLabel = (type === 'IN') ? 'Punch In' : 'Punch Out';

					var mapsUrl = (userLat && userLng && branchLat && branchLng)
						? 'https://www.google.com/maps/dir/?api=1&origin=' + encodeURIComponent(userLat + ',' + userLng) + '&destination=' + encodeURIComponent(branchLat + ',' + branchLng)
						: '#';

					var html = '<div style="text-align:left; font-size:13.5px; line-height:1.6;">' +
						'<p class="mb-50 text-danger font-weight-bold"><i class="fa-solid fa-triangle-exclamation mr-50"></i> Current GPS position is outside the configured branch geofence.</p>' +
						'<table class="table table-bordered table-sm mt-1 mb-1" style="font-size:12.8px;">' +
						'<tr><th class="bg-light" style="width:42%;">Branch</th><td><strong>' + branchName + '</strong></td></tr>' +
						'<tr><th class="bg-light">Raw GPS Distance</th><td><strong class="text-danger">' + dist + ' meters</strong></td></tr>' +
						'<tr><th class="bg-light">Configured Radius</th><td><strong class="text-success">' + allowedRadius + ' meters</strong></td></tr>' +
						'<tr><th class="bg-light">GPS Accuracy</th><td><strong class="text-info">±' + accuracy + ' meters</strong></td></tr>' +
						'</table>' +
						'<div class="alert alert-info py-50 px-1 mb-1" style="font-size:12.5px;">' +
						'<i class="fa-solid fa-circle-info mr-50"></i> If this distance is wrong while you are physically at the branch, management should verify the saved branch latitude/longitude.' +
						'</div>';

					if (targetBranchId) {
						html += '<div class="text-muted small mb-1">Branch ID: <strong>' + targetBranchId + '</strong></div>';
					}

					if (isManagement) {
						html += '<button type="button" id="btnManagerOverrideNow" class="btn btn-outline-danger btn-block mb-1 font-weight-bold" style="font-size:12.5px; padding:7px 12px;">' +
							'<i class="fa-solid fa-bolt mr-50"></i> Management Override: ' + actionLabel + ' Anyway' +
							'</button>';
					}

					html += '<div class="d-flex justify-content-between mt-1" style="gap:6px;">' +
						(mapsUrl !== '#' ? '<a href="' + mapsUrl + '" target="_blank" class="btn btn-outline-info btn-sm flex-fill font-weight-bold" style="font-size:12px;"><i class="fa-solid fa-map-location-dot mr-50"></i> View Route</a>' : '') +
						'<button type="button" id="btnRetryPunchNow" class="btn btn-secondary btn-sm flex-fill font-weight-bold" style="font-size:12px;"><i class="fa-solid fa-rotate-right mr-50"></i> Retry GPS</button>' +
						'</div></div>';

					Swal.fire({
						type: 'error',
						title: 'Geofence Verification Failed',
						html: html,
						showConfirmButton: false,
						showCancelButton: true,
						cancelButtonColor: '#7367f0',
						cancelButtonText: 'Close',
						onOpen: function () {
							var overrideBtn = document.getElementById('btnManagerOverrideNow');
							if (overrideBtn) {
								overrideBtn.onclick = function () {
									Swal.close();
									if (typeof retryFn === 'function') retryFn(true);
								};
							}
							var retryBtn = document.getElementById('btnRetryPunchNow');
							if (retryBtn) {
								retryBtn.onclick = function () {
									Swal.close();
									if (typeof retryFn === 'function') retryFn(false);
								};
							}
						}
					});
				}

				function showGeofenceServerError(code, parts, type, retryFn) {
					if (code === 'GEOFENCE_LOW_ACCURACY') {
						var acc = parts[1] || 'unknown';
						var maxAcc = parts[2] || '100';
						var dist = parts[3] || '';
						var allowedRadius = parts[4] || '';
						var branchName = parts[5] || 'Assigned Branch';
						var userLat = parts[6] || '';
						var userLng = parts[7] || '';
						var branchLat = parts[8] || '';
						var branchLng = parts[9] || '';
						var isManagement = parts[11] === '1';
						var actionLabel = (type === 'OUT') ? 'Punch Out' : 'Punch In';

						var mapsUrl = (userLat && userLng && branchLat && branchLng)
							? 'https://www.google.com/maps/dir/?api=1&origin=' + encodeURIComponent(userLat + ',' + userLng) + '&destination=' + encodeURIComponent(branchLat + ',' + branchLng)
							: '#';

						var html = '<div style="text-align:left; font-size:13.5px; line-height:1.6;">' +
							'<p class="mb-50 text-warning font-weight-bold"><i class="fa-solid fa-satellite-dish mr-50"></i> Coarse GPS signal (±' + acc + 'm) landed outside your branch geofence.</p>';
						if (dist !== '' && allowedRadius !== '') {
							html += '<table class="table table-bordered table-sm mt-1 mb-1" style="font-size:12.8px;">' +
								'<tr><th class="bg-light" style="width:42%;">Branch</th><td><strong>' + branchName + '</strong></td></tr>' +
								'<tr><th class="bg-light">Detected Distance</th><td><strong class="text-danger">' + dist + ' meters</strong></td></tr>' +
								'<tr><th class="bg-light">Configured Radius</th><td><strong class="text-success">' + allowedRadius + ' meters</strong></td></tr>' +
								'<tr><th class="bg-light">GPS Accuracy</th><td><strong class="text-warning">±' + acc + ' meters</strong> (ideal ≤ ±' + maxAcc + 'm)</td></tr>' +
								'</table>';
						} else {
							html += '<p>Current GPS accuracy is <strong>±' + acc + 'm</strong> (ideal ≤ ±' + maxAcc + 'm).</p>';
						}
						html += '<div class="alert alert-info py-50 px-1 mb-1" style="font-size:12.5px;">' +
							'<i class="fa-solid fa-circle-info mr-50"></i> Enable <strong>Precise / High Accuracy Location</strong> (and Wi-Fi scanning) or step near a window/entrance and retry.' +
							'</div>';

						if (isManagement && typeof retryFn === 'function') {
							html += '<button type="button" id="btnLowAccOverrideNow" class="btn btn-outline-danger btn-block mb-1 font-weight-bold" style="font-size:12.5px; padding:7px 12px;">' +
								'<i class="fa-solid fa-bolt mr-50"></i> Management Override: ' + actionLabel + ' Anyway' +
								'</button>';
						}

						html += '<div class="d-flex justify-content-between mt-1" style="gap:6px;">' +
							(mapsUrl !== '#' ? '<a href="' + mapsUrl + '" target="_blank" class="btn btn-outline-info btn-sm flex-fill font-weight-bold" style="font-size:12px;"><i class="fa-solid fa-map-location-dot mr-50"></i> View Route</a>' : '') +
							(typeof retryFn === 'function' ? '<button type="button" id="btnLowAccRetryNow" class="btn btn-primary btn-sm flex-fill font-weight-bold" style="font-size:12px;"><i class="fa-solid fa-rotate-right mr-50"></i> Retry GPS</button>' : '') +
							'</div></div>';

						Swal.fire({
							type: 'warning',
							title: 'GPS Signal Needs Refinement',
							html: html,
							showConfirmButton: typeof retryFn !== 'function',
							showCancelButton: typeof retryFn === 'function',
							confirmButtonColor: '#7367f0',
							cancelButtonColor: '#7367f0',
							cancelButtonText: 'Close',
							onOpen: function () {
								var overrideBtn = document.getElementById('btnLowAccOverrideNow');
								if (overrideBtn) {
									overrideBtn.onclick = function () {
										Swal.close();
										retryFn(true);
									};
								}
								var retryBtn = document.getElementById('btnLowAccRetryNow');
								if (retryBtn) {
									retryBtn.onclick = function () {
										Swal.close();
										retryFn(false);
									};
								}
							}
						});
						return true;
					}
					if (code === 'GEOFENCE_BRANCH_NOT_CONFIGURED') {
						var branchName = parts[1] || 'Assigned Branch';
						var branchId = parts[2] || '';
						Swal.fire({
							type: 'error',
							title: 'Branch GPS Not Configured',
							html: '<strong>' + branchName + '</strong> does not have valid latitude/longitude saved.' +
								(branchId ? '<br><small class="text-muted">Branch ID: ' + branchId + '</small>' : '') +
								'<br><br>Please configure the branch coordinates and geofence radius before using geofence attendance.',
							confirmButtonColor: '#7367f0'
						});
						return true;
					}
					if (code === 'GEOFENCE_GPS_REQUIRED' || code === 'GEOFENCE_INVALID_GPS') {
						Swal.fire({
							type: 'warning',
							title: 'Valid GPS Required',
							text: 'A fresh, valid GPS location is required for attendance. Please enable Precise/Exact Location and retry.',
							confirmButtonColor: '#7367f0'
						});
						return true;
					}
					if (code === 'ADMIN_NOT_ALLOWED') {
						Swal.fire({
							type: 'info',
							title: 'Employees Only',
							text: 'Geofence attendance punching is only for employees, not Admin accounts.',
							confirmButtonColor: '#7367f0'
						});
						return true;
					}
					if (code === 'BRANCH_NOT_ASSIGNED') {
						Swal.fire({
							type: 'warning',
							title: 'Branch Not Assigned',
							text: 'No branch is assigned to your user account yet. Please select your branch (if shown) or ask Admin to assign your branch in Configure Branch Geofence.',
							confirmButtonColor: '#7367f0'
						});
						return true;
					}
					if (code === 'BRANCH_NOT_FOUND') {
						var missingBranchId = parts[1] || 'unknown';
						var missingTable = parts[2] || 'master_branch_details';
						Swal.fire({
							type: 'error',
							title: 'Branch Record Missing',
							html: 'Looking for <code>branch_id = ' + missingBranchId + '</code> in table <code>' + missingTable + '</code>, but no matching row was found.<br><small class="text-muted">Check that <code>user_table.branch_id</code> matches an existing <code>' + missingTable + '.branch_id</code>.</small>',
							confirmButtonColor: '#7367f0'
						});
						return true;
					}
					if (code === 'BRANCH_QUERY_ERROR') {
						Swal.fire({
							type: 'error',
							title: 'Branch Query Error',
							html: 'Failed querying table <code>' + (parts[2] || 'master_branch_details') + '</code> for branch ID <code>' + (parts[1] || '') + '</code>.<br><small class="text-danger">' + (parts[3] || '') + '</small>',
							confirmButtonColor: '#7367f0'
						});
						return true;
					}
					if (code === 'USER_NOT_FOUND') {
						Swal.fire({
							type: 'error',
							title: 'User Record Not Found',
							text: 'Your logged-in user ID could not be found in user_table. Please log out and log in again.',
							confirmButtonColor: '#7367f0'
						});
						return true;
					}
					if (code === 'DB_ERROR') {
						Swal.fire({
							type: 'error',
							title: 'Database Error',
							text: 'Attendance could not be saved. Please contact the administrator.',
							confirmButtonColor: '#7367f0'
						});
						return true;
					}
					return false;
				}

				function getSelectedEmployeeBranchId() {
					var sel = document.getElementById('empBranchSelect');
					if (sel && sel.value) {
						return sel.value;
					}
					return '<?php echo (int) $myBranchId; ?>';
				}

				function handlePunchIn(isOverride) {
					isOverride = (isOverride === true);

					var now = new Date();
					var currentTime24 = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
					var todayDate = '<?php echo date("d/m/Y"); ?>';
					var userId = '<?php echo htmlspecialchars($loggedInUserId, ENT_QUOTES); ?>';
					var branchId = getSelectedEmployeeBranchId();

					function startPunchIn() {
						Swal.fire({
							title: 'Verifying GPS Location...',
							html: '<i class="fa-solid fa-satellite-dish fa-spin fa-2x text-primary mb-1"></i><br><span id="gpsAcquireText">Waiting for a stable high-accuracy GPS fix...</span>',
							allowOutsideClick: false,
							showConfirmButton: false,
							onBeforeOpen: function () { Swal.showLoading(); }
						});

						getPunchGeolocation(function (geo) {
							if (geo.error) {
								Swal.fire({
									type: 'error',
									title: 'Location Verification Failed',
									html: '<p class="text-danger mb-50"><i class="fa-solid fa-location-crosshairs mr-50"></i>' + geo.error + '</p><small class="text-muted">Attendance cannot be punched without a reliable GPS fix.</small>',
									showCancelButton: true,
									confirmButtonColor: '#7367f0',
									cancelButtonColor: '#6e7881',
									confirmButtonText: '<i class="fa-solid fa-rotate-right mr-50"></i> Retry GPS',
									cancelButtonText: 'Close'
								}).then(function (retryRes) {
									if (retryRes.value) startPunchIn();
								});
								return;
							}

							$.ajax({
								type: 'POST',
								url: 'backendFilesFolders/manageAttendenceBackend',
								data: {
									status: 'generateInTimeGeofence',
									userId: userId,
									branchId: branchId,
									todayDate: todayDate,
									todayIntime: currentTime24,
									latitude: geo.latitude,
									longitude: geo.longitude,
									accuracy: geo.accuracy,
									override: isOverride ? 1 : 0,
									deviceName: navigator.userAgent
								},
								success: function (response) {
									var res = String(response || '').trim();
									var parts = res.split('|');
									var code = parts[0];

									if (code === '1') {
										var distance = parts[1] || '0';
										var accuracy = parts[2] || Math.round(geo.accuracy);
										var radius = parts[3] || '';
										var status = parts[4] || 'ALLOWED';
										var recordedTime = parts[5] || currentTime24;
										var extra = '<br><small class="text-muted"><i class="fa-solid fa-circle-check text-success mr-50"></i> Distance: <strong>' + distance + 'm</strong> &nbsp;|&nbsp; GPS: <strong>±' + accuracy + 'm</strong>' + (radius ? ' &nbsp;|&nbsp; Radius: <strong>' + radius + 'm</strong>' : '') + '</small>';
										if (status === 'ALLOWED_OVERRIDE') {
											extra += '<br><small class="text-warning font-weight-bold">Management override used.</small>';
										}

										Swal.fire({
											type: 'success',
											title: 'Punched In Successfully!',
											html: 'In-time recorded: <strong class="text-success">' + formatTime12Hour(recordedTime) + '</strong>' + extra,
											timer: 2600,
											showConfirmButton: false
										});
										setTimeout(function () { location.reload(); }, 1800);
										return;
									}

									if (code === 'GEOFENCE_REJECTED') {
										showGeofenceRejectedModal('IN', parts, handlePunchIn);
										return;
									}

									if (code === 'ALREADY_PUNCHED_IN') {
										Swal.fire({
											type: 'info',
											title: 'Already Punched In',
											text: 'Your in-time is already recorded at ' + formatTime12Hour(parts[1] || '--:--') + '.',
											confirmButtonColor: '#7367f0'
										}).then(function () { location.reload(); });
										return;
									}

									if (showGeofenceServerError(code, parts, 'IN', handlePunchIn)) return;

									Swal.fire({
										type: 'error',
										title: 'Punch In Failed',
										text: 'Server response: ' + (res || 'No response'),
										confirmButtonColor: '#7367f0'
									});
								},
								error: function () {
									Swal.fire({
										type: 'error',
										title: 'Network Error',
										text: 'Could not connect to the attendance server. Please check your internet connection and try again.',
										confirmButtonColor: '#7367f0'
									});
								}
							});
						}, function (acc, sampleCount, bestAcc) {
							var el = document.getElementById('gpsAcquireText');
							if (el) {
								el.innerHTML = 'Sampling GPS... current <strong>±' + Math.round(acc) + 'm</strong>, best <strong>±' + Math.round(bestAcc) + 'm</strong>, samples <strong>' + sampleCount + '</strong>';
							}
						});
					}

					if (isOverride) {
						startPunchIn();
						return;
					}

					Swal.fire({
						title: 'Confirm Punch In',
						html: 'Do you want to punch in now at <strong class="text-success">' + formatTime12Hour(currentTime24) + '</strong>?<br><small class="text-muted"><i class="fa-solid fa-location-dot mr-50"></i> A stable GPS fix will be checked against your assigned branch.</small>',
						type: 'question',
						showCancelButton: true,
						confirmButtonColor: '#28c76f',
						cancelButtonColor: '#7367f0',
						confirmButtonText: '<i class="fa-solid fa-fingerprint mr-50"></i> Yes, Punch In',
						cancelButtonText: 'Cancel',
						reverseButtons: true
					}).then(function (result) {
						if (result.value) startPunchIn();
					});
				}

				function handlePunchOut(isOverride) {
					isOverride = (isOverride === true);

					var now = new Date();
					var currentTime24 = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');
					var todayDate = '<?php echo date("d/m/Y"); ?>';
					var userId = '<?php echo htmlspecialchars($loggedInUserId, ENT_QUOTES); ?>';
					var todayIntime = '<?php echo htmlspecialchars($myInTime, ENT_QUOTES); ?>';
					var branchId = getSelectedEmployeeBranchId();

					function startPunchOut() {
						Swal.fire({
							title: 'Verifying GPS Location...',
							html: '<i class="fa-solid fa-satellite-dish fa-spin fa-2x text-danger mb-1"></i><br><span id="gpsAcquireTextOut">Waiting for a stable high-accuracy GPS fix...</span>',
							allowOutsideClick: false,
							showConfirmButton: false,
							onBeforeOpen: function () { Swal.showLoading(); }
						});

						getPunchGeolocation(function (geo) {
							if (geo.error) {
								Swal.fire({
									type: 'error',
									title: 'Location Verification Failed',
									html: '<p class="text-danger mb-50"><i class="fa-solid fa-location-crosshairs mr-50"></i>' + geo.error + '</p><small class="text-muted">Attendance cannot be punched without a reliable GPS fix.</small>',
									showCancelButton: true,
									confirmButtonColor: '#7367f0',
									cancelButtonColor: '#6e7881',
									confirmButtonText: '<i class="fa-solid fa-rotate-right mr-50"></i> Retry GPS',
									cancelButtonText: 'Close'
								}).then(function (retryRes) {
									if (retryRes.value) startPunchOut();
								});
								return;
							}

							$.ajax({
								type: 'POST',
								url: 'backendFilesFolders/manageAttendenceBackend',
								data: {
									status: 'generateOutTimeGeofence',
									userId: userId,
									branchId: branchId,
									todayDate: todayDate,
									todayIntime: todayIntime,
									todayOuttime: currentTime24,
									latitude: geo.latitude,
									longitude: geo.longitude,
									accuracy: geo.accuracy,
									override: isOverride ? 1 : 0,
									deviceName: navigator.userAgent
								},
								success: function (response) {
									var res = String(response || '').trim();
									var parts = res.split('|');
									var code = parts[0];

									if (code === '1') {
										var workHours = parts[1] || '';
										var distance = parts[2] || '0';
										var accuracy = parts[3] || Math.round(geo.accuracy);
										var radius = parts[4] || '';
										var status = parts[5] || 'ALLOWED';
										var recordedTime = parts[6] || currentTime24;
										var msg = 'Out-time recorded: <strong class="text-danger">' + formatTime12Hour(recordedTime) + '</strong>';
										if (workHours) msg += '<br><strong>Total Work Time: ' + workHours + ' hrs</strong>';
										msg += '<br><small class="text-muted"><i class="fa-solid fa-circle-check text-success mr-50"></i> Distance: <strong>' + distance + 'm</strong> &nbsp;|&nbsp; GPS: <strong>±' + accuracy + 'm</strong>' + (radius ? ' &nbsp;|&nbsp; Radius: <strong>' + radius + 'm</strong>' : '') + '</small>';
										if (status === 'ALLOWED_OVERRIDE') msg += '<br><small class="text-warning font-weight-bold">Management override used.</small>';

										Swal.fire({
											type: 'success',
											title: 'Punched Out Successfully!',
											html: msg,
											timer: 2900,
											showConfirmButton: false
										});
										setTimeout(function () { location.reload(); }, 1800);
										return;
									}

									if (code === 'GEOFENCE_REJECTED') {
										showGeofenceRejectedModal('OUT', parts, handlePunchOut);
										return;
									}

									if (code === 'NO_PUNCH_IN') {
										Swal.fire({
											type: 'warning',
											title: 'Punch In Required',
											text: 'No punch-in record was found for today, so punch-out cannot be recorded.',
											confirmButtonColor: '#7367f0'
										});
										return;
									}

									if (code === 'ALREADY_PUNCHED_OUT') {
										Swal.fire({
											type: 'info',
											title: 'Already Punched Out',
											text: 'Your out-time is already recorded at ' + formatTime12Hour(parts[1] || '--:--') + '.',
											confirmButtonColor: '#7367f0'
										}).then(function () { location.reload(); });
										return;
									}

									if (showGeofenceServerError(code, parts, 'OUT', handlePunchOut)) return;

									Swal.fire({
										type: 'error',
										title: 'Punch Out Failed',
										text: 'Server response: ' + (res || 'No response'),
										confirmButtonColor: '#7367f0'
									});
								},
								error: function () {
									Swal.fire({
										type: 'error',
										title: 'Network Error',
										text: 'Could not connect to the attendance server. Please check your internet connection and try again.',
										confirmButtonColor: '#7367f0'
									});
								}
							});
						}, function (acc, sampleCount, bestAcc) {
							var el = document.getElementById('gpsAcquireTextOut');
							if (el) {
								el.innerHTML = 'Sampling GPS... current <strong>±' + Math.round(acc) + 'm</strong>, best <strong>±' + Math.round(bestAcc) + 'm</strong>, samples <strong>' + sampleCount + '</strong>';
							}
						});
					}

					if (isOverride) {
						startPunchOut();
						return;
					}

					Swal.fire({
						title: 'Confirm Punch Out',
						html: 'Do you want to punch out now at <strong class="text-danger">' + formatTime12Hour(currentTime24) + '</strong>?<br><small class="text-muted"><i class="fa-solid fa-location-dot mr-50"></i> A stable GPS fix will be checked against your assigned branch.</small>',
						type: 'warning',
						showCancelButton: true,
						confirmButtonColor: '#ea5455',
						cancelButtonColor: '#7367f0',
						confirmButtonText: '<i class="fa-solid fa-right-from-bracket mr-50"></i> Yes, Punch Out',
						cancelButtonText: 'Cancel',
						reverseButtons: true
					}).then(function (result) {
						if (result.value) startPunchOut();
					});
				}

				function onBranchSelectChange() {
					var sel = document.getElementById('gfBranchSelect');
					if (!sel) return;
					var opt = sel.options[sel.selectedIndex];
					if (!opt) return;
					if (sel.value === '0') {
						document.getElementById('gfBranchName').value = '';
						document.getElementById('gfBranchLat').value = '';
						document.getElementById('gfBranchLng').value = '';
						document.getElementById('gfBranchRadius').value = '100';
					} else {
						document.getElementById('gfBranchName').value = opt.getAttribute('data-name') || '';
						document.getElementById('gfBranchLat').value = opt.getAttribute('data-lat') || '';
						document.getElementById('gfBranchLng').value = opt.getAttribute('data-lng') || '';
						document.getElementById('gfBranchRadius').value = opt.getAttribute('data-radius') || '100';
					}
				}

				function openBranchGeofenceModal() {
					onBranchSelectChange();
					$('#branchGeofenceModal').modal('show');
				}

				function fillCurrentGpsForBranch() {
					getPunchGeolocation(function (geo) {
						if (geo.error) {
							Swal.fire({ type: 'error', title: 'GPS Error', text: geo.error, confirmButtonColor: '#7367f0' });
							return;
						}
						document.getElementById('gfBranchLat').value = geo.latitude.toFixed(6);
						document.getElementById('gfBranchLng').value = geo.longitude.toFixed(6);
						var accRounded = Math.round(geo.accuracy);
						if (accRounded > 150) {
							Swal.fire({
								type: 'warning',
								title: 'Coordinates Captured (Low Accuracy)',
								text: 'GPS accuracy is ±' + accRounded + 'm. Please verify the latitude/longitude on Google Maps before saving the branch pin.',
								confirmButtonColor: '#7367f0'
							});
						} else {
							Swal.fire({
								type: 'success',
								title: 'Coordinates Captured',
								text: 'GPS accuracy: ±' + accRounded + 'm',
								timer: 1800,
								showConfirmButton: false
							});
						}
					});
				}

				function saveBranchGeofenceSettings() {
					var branchId = document.getElementById('gfBranchSelect').value;
					var branchName = document.getElementById('gfBranchName').value.trim();
					var lat = document.getElementById('gfBranchLat').value.trim();
					var lng = document.getElementById('gfBranchLng').value.trim();
					var radius = document.getElementById('gfBranchRadius').value.trim();
					var assignUnassigned = document.getElementById('gfAssignUnassigned') && document.getElementById('gfAssignUnassigned').checked ? '1' : '0';
					var assignSelf = document.getElementById('gfAssignSelf').checked ? '1' : '0';

					$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/manageAttendenceBackend',
						dataType: 'json',
						data: {
							status: 'saveBranchGeofence',
							branch_id: branchId,
							branch_name: branchName,
							branch_latitude: lat,
							branch_longitude: lng,
							geofence_radius_meters: radius,
							assign_unassigned: assignUnassigned,
							assign_self: assignSelf
						},
						success: function (res) {
							if (res && res.status === 1) {
								$('#branchGeofenceModal').modal('hide');
								Swal.fire({
									type: 'success',
									title: 'Saved',
									text: res.message || 'Branch geofence updated.',
									timer: 1800,
									showConfirmButton: false
								});
								setTimeout(function () { location.reload(); }, 1500);
							} else {
								Swal.fire({
									type: 'error',
									title: 'Save Failed',
									text: (res && res.message) ? res.message : 'Unable to save branch geofence.',
									confirmButtonColor: '#7367f0'
								});
							}
						},
						error: function () {
							Swal.fire({
								type: 'error',
								title: 'Network Error',
								text: 'Could not save branch geofence settings.',
								confirmButtonColor: '#7367f0'
							});
						}
					});
				}
			</script>
		</body>

		</html>
		<?php
	} else {
		echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
	}
}

?>