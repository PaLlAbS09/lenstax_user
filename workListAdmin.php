<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
	include 'base/databaseConnection.php';
	$mainPageName = "Admin Approval";
	$subPageName = "List Approval Work";

	$pendingSlotCondition = " AND ((work_slot_1_approval = '0') OR (work_slot_2_approval = '0') OR (work_slot_3_approval = '0') OR (work_slot_4_approval = '0') OR (work_slot_5_approval = '0')) ";
	// $pendingSlotCondition = " AND (( work_slot_1_approval = '0') OR (work_slot_2 != '' AND work_slot_2_approval = '0') OR (work_slot_3 != '' AND work_slot_3_approval = '0') OR (work_slot_4 != '' AND work_slot_4_approval = '0') OR (work_slot_5 != '' AND work_slot_5_approval = '0')) ";

	if (!function_exists('parseWorkSlots')) {
		function parseWorkSlots($row, $field = 'work_details_by_employee')
		{
			$slots = ['slot1' => '', 'slot2' => '', 'slot3' => '', 'slot4' => '', 'slot5' => ''];

			// Prioritize individual columns only for default employee work field
			if ($field == 'work_details_by_employee' && isset($row['work_slot_1']) && !empty($row['work_slot_1'])) {
				return [
					'slot1' => $row['work_slot_1'],
					'slot2' => $row['work_slot_2'],
					'slot3' => $row['work_slot_3'],
					'slot4' => $row['work_slot_4'],
					'slot5' => $row['work_slot_5']
				];
			}

			$text = isset($row[$field]) ? $row[$field] : '';
			$text = trim($text);
			if (empty($text))
				return $slots;

			$s1 = "1st 2 Hours: ";
			$s2 = "2nd 2 Hours: ";
			$s3 = "3rd 2 Hours: ";
			$s4 = "4th 2 Hours: ";
			$s5 = "Final Summary: ";

			$pos1 = strpos($text, $s1);
			$pos2 = strpos($text, $s2);
			$pos3 = strpos($text, $s3);
			$pos4 = strpos($text, $s4);
			$pos5 = strpos($text, $s5);

			if ($pos1 === false && $pos2 === false && $pos3 === false && $pos4 === false && $pos5 === false) {
				$slots['slot1'] = $text;
				return $slots;
			}

			$getPart = function ($startStr, $nextPos, $text) {
				$startPos = strpos($text, $startStr);
				if ($startPos === false)
					return '';
				$startPos += strlen($startStr);
				$val = ($nextPos === false) ? substr($text, $startPos) : substr($text, $startPos, $nextPos - $startPos);
				return trim($val, " / \n\r\t");
			};

			$slots['slot1'] = $getPart($s1, $pos2 !== false ? $pos2 : ($pos3 !== false ? $pos3 : ($pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false))), $text);
			$slots['slot2'] = $getPart($s2, $pos3 !== false ? $pos3 : ($pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false)), $text);
			$slots['slot3'] = $getPart($s3, $pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false), $text);
			$slots['slot4'] = $getPart($s4, $pos5 !== false ? $pos5 : false, $text);
			$slots['slot5'] = $getPart($s5, false, $text);

			return $slots;
		}
	}

	if (!function_exists('displayWorkSlotsWithApproval')) {
		function displayWorkSlotsWithApproval($row, $platform, $encryptionFunc)
		{
			if (!$row)
				return 'N/A';
			$slots = parseWorkSlots($row);
			$labels = ['1st 2 Hrs', '2nd 2 Hrs', '3rd 2 Hrs', '4th 2 Hrs', 'Summary'];
			$html = '<div class="work-approval-container" style="min-width: 350px;">';
			$hasContent = false;
			$isFiltered = !empty($_POST['selectEmployee']) || !empty($_POST['selectDate']);
			for ($i = 1; $i <= 5; $i++) {
				$text = $slots['slot' . $i];
				$approval = $row['work_slot_' . $i . '_approval'];
				if ($isFiltered || (!empty($text) && $approval == '0')) {
					$hasContent = true;
					$slotReason = isset($row['work_slot_' . $i . '_reason']) ? $row['work_slot_' . $i . '_reason'] : '';
					$encId = $encryptionFunc($row['id']);
					$buttons = '';
					$statusBadge = '';

					if ($approval == 1) {
						$statusBadge = ' <span class="badge badge-sm badge-success" style="cursor: pointer;" onclick="updateSlotStatus(\'' . $platform . '\', \'' . $encId . '\', ' . $i . ', 2, this)" title="Click to Reject slot">Approved <i class="feather icon-repeat" style="font-size:10px;"></i></span>';
						$buttons = ' <div class="d-inline-flex ml-1">
								<button type="button" class="btn btn-sm btn-outline-danger" onclick="updateSlotStatus(\'' . $platform . '\', \'' . $encId . '\', ' . $i . ', 2, this)" title="Reject slot" style="padding: 1px 6px; font-size: 11px;">Reject</button>
							</div>';
					} else if ($approval == 2) {
						$statusBadge = ' <span class="badge badge-sm badge-danger" style="cursor: pointer;" onclick="updateSlotStatus(\'' . $platform . '\', \'' . $encId . '\', ' . $i . ', 1, this)" title="Click to Approve slot">Rejected <i class="feather icon-repeat" style="font-size:10px;"></i></span>';
						if (!empty($slotReason))
							$statusBadge .= '<div class="mt-25 text-danger" style="font-size:10px; text-align:right;">Reason: ' . htmlspecialchars($slotReason) . '</div>';
						$buttons = ' <div class="d-inline-flex ml-1">
								<button type="button" class="btn btn-sm btn-outline-success" onclick="updateSlotStatus(\'' . $platform . '\', \'' . $encId . '\', ' . $i . ', 1, this)" title="Approve slot" style="padding: 1px 6px; font-size: 11px;">Approve</button>
							</div>';
					} else {
						$buttons = ' <div class="d-inline-flex ml-1">
								<button type="button" class="btn btn-icon btn-sm btn-success rounded-circle waves-effect waves-light mr-50" onclick="updateSlotStatus(\'' . $platform . '\', \'' . $encId . '\', ' . $i . ', 1, this)" title="Approve Slot" style="width: 24px; height: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i class="feather icon-check" style="font-size: 12px;"></i></button>
								<button type="button" class="btn btn-icon btn-sm btn-danger rounded-circle waves-effect waves-light" onclick="updateSlotStatus(\'' . $platform . '\', \'' . $encId . '\', ' . $i . ', 2, this)" title="Reject Slot" style="width: 24px; height: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i class="feather icon-x" style="font-size: 12px;"></i></button>
							</div>';
					}

					$displayText = empty($text) ? '<span class="text-muted" style="font-style: italic;">No details provided</span>' : htmlspecialchars($text);

					$html .= '<div class="mb-1 p-50 rounded" style="background: rgba(0,0,0,0.03); border-left: 3px solid #7367f0;">
									<div class="d-flex justify-content-between align-items-center mb-25">
										<small class="text-primary font-weight-bold">' . $labels[$i - 1] . '</small>
										<div class="text-right">' . $statusBadge . $buttons . '</div>
									</div>
									<div class="text-dark" style="font-size: 12px; line-height: 1.4;">' . $displayText . '</div>
								  </div>';
				}
			}
			$html .= '</div>';
			return $hasContent ? $html : '<span class="text-muted">No details submitted</span>';
		}
	}

	if (!function_exists('displayWorkSlotsReadOnly')) {
		function displayWorkSlotsReadOnly($row, $field = 'tomorrow_schedule')
		{
			if (!$row || empty($row[$field]))
				return '<span class="text-muted">No details submitted</span>';
			$slots = parseWorkSlots($row, $field);
			$labels = ['1st 2 Hrs', '2nd 2 Hrs', '3rd 2 Hrs', '4th 2 Hrs', 'Summary'];
			$html = '<div class="work-approval-container" style="min-width: 350px;">';
			$hasContent = false;
			for ($i = 1; $i <= 5; $i++) {
				$text = $slots['slot' . $i];
				if (!empty($text)) {
					$hasContent = true;
					$html .= '<div class="mb-1 p-50 rounded" style="background: rgba(0,0,0,0.03); border-left: 3px solid #7367f0;">
									<div class="d-flex justify-content-between align-items-center mb-25">
										<small class="text-primary font-weight-bold">' . $labels[$i - 1] . '</small>
									</div>
									<div class="text-dark" style="font-size: 12px; line-height: 1.4;">' . htmlspecialchars($text) . '</div>
								  </div>';
				}
			}
			$html .= '</div>';
			return $hasContent ? $html : '<span class="text-muted">No details submitted</span>';
		}
	}

	if (!function_exists('getYesterdaySchedule')) {
		function getYesterdaySchedule($conn, $tableName, $userId, $currentDate)
		{
			$q = mysqli_query($conn, "SELECT tomorrow_schedule FROM $tableName WHERE assign_to='$userId' AND target_date < '$currentDate' AND status='1' ORDER BY target_date DESC LIMIT 1");
			if ($r = mysqli_fetch_assoc($q)) {
				return (string) $r['tomorrow_schedule'];
			}
			return '';
		}
	}
	?>
	<!DOCTYPE html>
	<html class="loading" lang="en" data-textdirection="ltr">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
		<title><?php echo $subPageName; ?> | Lenstax</title>
		<link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
		<link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
		<link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
		<link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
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

			.badge-light-tanmoy {
				color: #aa00ccff;
				background-color: #f6d0ffff;
			}

			.table-tanmoy {
				color: #626262;
				background-color: #edb9f9ff;
			}

			.table th,
			.table td {
				padding: 1rem;
				vertical-align: middle;
				border-color: #000 !important;
			}

			.col-work-details-admin {
				width: 200px !important;
				min-width: 230px !important;
				max-width: 250px !important;
				word-break: break-all !important;
				overflow-wrap: anywhere !important;
				white-space: pre-wrap !important;
			}

			th.col-work-details-admin {
				white-space: normal !important;
			}

			.admin-work-content {
				width: 200px !important;
				max-width: 200px !important;
				word-break: break-all !important;
				overflow-wrap: anywhere !important;
				white-space: pre-wrap !important;
				display: block;
			}
		</style>
	</head>

	<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click"
		data-menu="vertical-menu-modern" data-col="2-columns">
		<?php include 'base/header.php'; ?>
		<?php include 'base/menubar.php'; ?>
		<div class="app-content content">
			<div class="content-overlay"></div>
			<div class="header-navbar-shadow"></div>
			<div class="content-wrapper">
				<?php include 'base/breadcrumb.php'; ?>
				<div class="content-body">
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<h4 class="card-title">Work Filter | Select Either Date and Employe OR Only Date
										</h4>
									</div>
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="workListAdmin"
												method="POST" enctype="multipart/form-data">
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Employee</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectEmployee" name="selectEmployee"
																			class="select2 form-control">
																			<option value="">
																				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select
																				Employee</option>
																			<option value="ALL" <?php if (isset($_POST['selectEmployee']) && $_POST['selectEmployee'] == 'ALL') {
																				echo "Selected";
																			} ?>>
																				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;All
																				Employees</option>
																			<?php
																			if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1' || $_SESSION['userDataLenstaxCrm']['user_role'] == '7') {
																				$userDetails = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063') order by first_name asc");
																			} else {
																				$userDetails = mysqli_query($conn, "select * from user_table where status='ACTIVE' and user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
																			}
																			while ($rowUserDetails = mysqli_fetch_array($userDetails)) {
																				?>
																				<option
																					value="<?php echo $rowUserDetails['user_id'] ?>"
																					<?php if (isset($_POST['selectEmployee']) && $_POST['selectEmployee'] == $rowUserDetails['user_id']) {
																						echo "Selected";
																					} ?>>
																					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name'] . " " . $rowUserDetails['middle_name'] . " " . $rowUserDetails['last_name'] ?>
																				</option>
																				<?php
																			}
																			?>
																		</select>
																		<div class="form-control-position">
																			<i class="feather icon-map"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="divider">
														<div class="divider-text">OR</div>
													</div>
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Date</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<input type="date" class="form-control"
																			name="selectDate"
																			value="<?php echo $_POST['selectDate'] ?>">
																		<div class="form-control-position">
																			<i class="feather icon-calender"></i>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="row">
														<div class="col-md-8 offset-md-5">
															<button type="submit"
																class="btn btn-success mr-1 mb-1">Submit</button>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<?php
					if (!empty($_POST['selectEmployee']) && $_POST['selectEmployee'] != 'ALL' && !empty($_POST['selectDate'])) {
						$selectedEmpName = $_POST['selectEmployee'];
						$empQuery = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id='" . $_POST['selectEmployee'] . "'");
						if ($empRow = mysqli_fetch_array($empQuery)) {
							$selectedEmpName = $empRow['first_name'] . " " . $empRow['middle_name'] . " " . $empRow['last_name'];
						}
						?>
						<section id="dashboard-ecommerce">
							<div class="row">
								<div class="col-12">
									<div class="card">
										<div class="card-header">
											<h4 class="card-title">Assigned Work Review of <b
													class="text-info"><?php echo $selectedEmpName; ?>
													(<?php echo $_POST['selectEmployee']; ?>)</b> on <b
													class="text-info"><?php echo $_POST['selectDate']; ?></b></h4>
										</div>
										<div class="card-content">
											<div class="table-responsive mt-1">
												<div class="color-indicator">
													<p><strong>Color Legend:</strong>
														<span class="badge badge-pill badge-light-info">Lenstax</span> |
														<span class="badge badge-pill badge-light-warning">Lenspedia</span> |
														<span class="badge badge-pill badge-light-danger">Lenspediamemes</span>
														|
														<span class="badge badge-pill badge-light-success">Purifylooks</span> |
														<span class="badge badge-pill badge-light-primary">Ticto</span> |
														<span class="badge badge-pill badge-light-tanmoy">Gaaoo</span> |
														<span class="badge badge-pill badge-light-secondary">Eveningdesk</span>
														|
														<span class="badge badge-pill badge-light-info">Revobin</span> |
														<span class="badge badge-pill badge-light-tanmoy">Solardharti</span> |
														<span class="badge badge-pill badge-light-danger">Floorsathi</span> |
														<span class="badge badge-pill badge-light-success">Chakraplus</span> |
														<span class="badge badge-pill badge-light-primary">Wheelslap</span>
													</p>
												</div>
												<table class="table table-bordered mb-0">
													<thead>
														<tr class="table-primary">
															<!-- <th>Action</th>
															<th>Employee ID</th>
															<th>Employee Name</th> -->
															<th>Details</th>
															<th>Target Date</th>
															<th>Work Assign For</th>
															<th>Today's Schedule (Submitted Yesterday)</th>
															<th class="col-work-details-admin">Work Details (Given by Admin)
															</th>
															<th>Work Details (Updated by System)</th>
															<th>Work Details (Updated by Employee)</th>
															<th>Work Details for tomorrow (Updated by Employee)</th>
															<th>Status of the Work (Updated by User)</th>
															<th>Status change (by Employee) date</th>
														</tr>
													</thead>
													<?php
													$assignWorkCounter = 1;

													$date = date('Y-m-d');
													$selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id='" . $_POST['selectEmployee'] . "' ");
													while ($rowUser = mysqli_fetch_array($selectuser)) {
														$userId = $rowUser['user_id'];
														$userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];

														$fetchDate = date('d/m/Y', strtotime($_POST['selectDate']));
														$isPreviousDate = (!empty($_POST['selectDate']) && strtotime($_POST['selectDate']) < strtotime(date('Y-m-d')));

														$selectAttendanceDetails = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '" . $userId . "' AND fetched_date = '" . $fetchDate . "' ");
														$countAttendanceDetails = mysqli_num_rows($selectAttendanceDetails);

														// Fetch work details for Lenstax
														$selectWorkAssignForLenstax = mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForLenstax = mysqli_fetch_array($selectWorkAssignForLenstax);
														$yestLenstax = getYesterdaySchedule($conn, 'lenstax_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Lenspedia
														$selectWorkAssignForLenspedia = mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForLenspedia = mysqli_fetch_array($selectWorkAssignForLenspedia);
														$yestLenspedia = getYesterdaySchedule($conn, 'lenspedia_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Lenspediamemes
														$selectWorkAssignForLenspediamemes = mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForLenspediamemes = mysqli_fetch_array($selectWorkAssignForLenspediamemes);
														$yestLenspediamemes = getYesterdaySchedule($conn, 'lenspediamemes_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Purifylooks
														$selectWorkAssignForPurifylooks = mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForPurifylooks = mysqli_fetch_array($selectWorkAssignForPurifylooks);
														$yestPurifylooks = getYesterdaySchedule($conn, 'purifylooks_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Ticto
														$selectWorkAssignForTicto = mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForTicto = mysqli_fetch_array($selectWorkAssignForTicto);
														$yestTicto = getYesterdaySchedule($conn, 'ticto_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Gaaoo
														$selectWorkAssignForGaaoo = mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForGaaoo = mysqli_fetch_array($selectWorkAssignForGaaoo);
														$yestGaaoo = getYesterdaySchedule($conn, 'gaaoo_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Eveningdesk
														$selectWorkAssignForEveningdesk = mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForEveningdesk = mysqli_fetch_array($selectWorkAssignForEveningdesk);
														$yestEveningdesk = getYesterdaySchedule($conn, 'eveningdesk_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Revobin
														$selectWorkAssignForRevobin = mysqli_query($conn, "SELECT * FROM revobin_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForRevobin = mysqli_fetch_array($selectWorkAssignForRevobin);
														$yestRevobin = getYesterdaySchedule($conn, 'revobin_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Solardharti
														$selectWorkAssignForSolardharti = mysqli_query($conn, "SELECT * FROM solardharti_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForSolardharti = mysqli_fetch_array($selectWorkAssignForSolardharti);
														$yestSolardharti = getYesterdaySchedule($conn, 'solardharti_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Floorsathi
														$selectWorkAssignForFloorsathi = mysqli_query($conn, "SELECT * FROM floorsathi_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForFloorsathi = mysqli_fetch_array($selectWorkAssignForFloorsathi);
														$yestFloorsathi = getYesterdaySchedule($conn, 'floorsathi_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Chakraplus
														$selectWorkAssignForChakraplus = mysqli_query($conn, "SELECT * FROM chakraplus_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForChakraplus = mysqli_fetch_array($selectWorkAssignForChakraplus);
														$yestChakraplus = getYesterdaySchedule($conn, 'chakraplus_work_details_table', $userId, $_POST['selectDate']);

														// Fetch work details for Wheelslap
														$selectWorkAssignForWheelslap = mysqli_query($conn, "SELECT * FROM wheelslap_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForWheelslap = mysqli_fetch_array($selectWorkAssignForWheelslap);
														$yestWheelslap = getYesterdaySchedule($conn, 'wheelslap_work_details_table', $userId, $_POST['selectDate']);

														// Check if there is any work assigned in any of the tables
														if (mysqli_num_rows($selectWorkAssignForLenstax) > 0 || mysqli_num_rows($selectWorkAssignForLenspedia) > 0 || mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0 || mysqli_num_rows($selectWorkAssignForPurifylooks) > 0 || mysqli_num_rows($selectWorkAssignForTicto) > 0 || mysqli_num_rows($selectWorkAssignForGaaoo) > 0 || mysqli_num_rows($selectWorkAssignForEveningdesk) > 0 || mysqli_num_rows($selectWorkAssignForRevobin) > 0 || mysqli_num_rows($selectWorkAssignForSolardharti) > 0 || mysqli_num_rows($selectWorkAssignForFloorsathi) > 0 || mysqli_num_rows($selectWorkAssignForChakraplus) > 0 || mysqli_num_rows($selectWorkAssignForWheelslap) > 0) {
															if ($countAttendanceDetails > 0) {
																$tbodyId = "work-block-" . $userId . "-" . str_replace('-', '', $_POST['selectDate']);
																?>
																<!-- Render row if there is data -->
																<tbody id="<?php echo $tbodyId; ?>">
																	<tr>
																		<td rowspan="12" class="table-secondary">
																			<?php
																			echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br><br>";

																			$isApproved = ($rowWorkAssignForLenstax['work_status_approval'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1 || $rowWorkAssignForRevobin['work_status_approval'] == 1 || $rowWorkAssignForSolardharti['work_status_approval'] == 1 || $rowWorkAssignForFloorsathi['work_status_approval'] == 1 || $rowWorkAssignForChakraplus['work_status_approval'] == 1 || $rowWorkAssignForWheelslap['work_status_approval'] == 1);

																			$isRejected = ($rowWorkAssignForLenstax['work_status_approval'] == 2 || $rowWorkAssignForLenspedia['work_status_approval'] == 2 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 2 || $rowWorkAssignForPurifylooks['work_status_approval'] == 2 || $rowWorkAssignForTicto['work_status_approval'] == 2 || $rowWorkAssignForGaaoo['work_status_approval'] == 2 || $rowWorkAssignForEveningdesk['work_status_approval'] == 2 || $rowWorkAssignForRevobin['work_status_approval'] == 2 || $rowWorkAssignForSolardharti['work_status_approval'] == 2 || $rowWorkAssignForFloorsathi['work_status_approval'] == 2 || $rowWorkAssignForChakraplus['work_status_approval'] == 2 || $rowWorkAssignForWheelslap['work_status_approval'] == 2);

																			if ($isApproved) {
																				?>
																				<div class="status-action-container mb-1">
																					<div class="badge badge-pill badge-success badge-md mr-50 mb-50"
																						style="cursor: pointer;"
																						onclick="toggleOverallStatus('reject', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																						title="Click to change status to Rejected">
																						Approved <i class="feather icon-repeat"
																							style="font-size: 11px;"></i>
																					</div>
																					<div class="d-inline-flex mt-25">
																						<button type="button"
																							class="btn btn-sm btn-outline-danger waves-effect"
																							onclick="toggleOverallStatus('reject', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																							title="Change status to Rejected"
																							style="padding: 2px 8px; font-size: 11px;">
																							<i class="feather icon-x"></i> Reject
																						</button>
																					</div>
																				</div>
																				<?php
																			} else if ($isRejected) {
																				?>
																					<div class="status-action-container mb-1">
																						<div class="badge badge-pill badge-danger badge-md mr-50 mb-50"
																							style="cursor: pointer;"
																							onclick="toggleOverallStatus('approve', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																							title="Click to change status to Approved">
																							Rejected <i class="feather icon-repeat"
																								style="font-size: 11px;"></i>
																						</div>
																						<div class="d-inline-flex mt-25">
																							<button type="button"
																								class="btn btn-sm btn-outline-success waves-effect"
																								onclick="toggleOverallStatus('approve', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																								title="Change status to Approved"
																								style="padding: 2px 8px; font-size: 11px;">
																								<i class="feather icon-check"></i> Approve
																							</button>
																						</div>
																						<?php
																						$rejectionReason = '';
																						if ($rowWorkAssignForLenstax && !empty($rowWorkAssignForLenstax['reason'])) {
																							$rejectionReason = $rowWorkAssignForLenstax['reason'];
																						} else if ($rowWorkAssignForLenspedia && !empty($rowWorkAssignForLenspedia['reason'])) {
																							$rejectionReason = $rowWorkAssignForLenspedia['reason'];
																						} else if ($rowWorkAssignForLenspediamemes && !empty($rowWorkAssignForLenspediamemes['reason'])) {
																							$rejectionReason = $rowWorkAssignForLenspediamemes['reason'];
																						} else if ($rowWorkAssignForPurifylooks && !empty($rowWorkAssignForPurifylooks['reason'])) {
																							$rejectionReason = $rowWorkAssignForPurifylooks['reason'];
																						} else if ($rowWorkAssignForTicto && !empty($rowWorkAssignForTicto['reason'])) {
																							$rejectionReason = $rowWorkAssignForTicto['reason'];
																						} else if ($rowWorkAssignForGaaoo && !empty($rowWorkAssignForGaaoo['reason'])) {
																							$rejectionReason = $rowWorkAssignForGaaoo['reason'];
																						} else if ($rowWorkAssignForEveningdesk && !empty($rowWorkAssignForEveningdesk['reason'])) {
																							$rejectionReason = $rowWorkAssignForEveningdesk['reason'];
																						} else if ($rowWorkAssignForRevobin && !empty($rowWorkAssignForRevobin['reason'])) {
																							$rejectionReason = $rowWorkAssignForRevobin['reason'];
																						} else if ($rowWorkAssignForSolardharti && !empty($rowWorkAssignForSolardharti['reason'])) {
																							$rejectionReason = $rowWorkAssignForSolardharti['reason'];
																						} else if ($rowWorkAssignForFloorsathi && !empty($rowWorkAssignForFloorsathi['reason'])) {
																							$rejectionReason = $rowWorkAssignForFloorsathi['reason'];
																						} else if ($rowWorkAssignForChakraplus && !empty($rowWorkAssignForChakraplus['reason'])) {
																							$rejectionReason = $rowWorkAssignForChakraplus['reason'];
																						} else if ($rowWorkAssignForWheelslap && !empty($rowWorkAssignForWheelslap['reason'])) {
																							$rejectionReason = $rowWorkAssignForWheelslap['reason'];
																						}

																						if (!empty($rejectionReason)) {
																							echo '<div class="badge badge-light-danger mt-1 rejection-reason-text" style="white-space: normal; text-align: left;"><b>Reason:</b> ' . htmlspecialchars($rejectionReason) . '</div><br>';
																						}
																						?>
																					</div>
																				<?php
																			} else {
																				?>
																					<div class="status-action-container mb-1">
																						<button type="button"
																							class="btn btn-sm btn-success waves-effect mr-50 mb-50"
																							onclick="toggleOverallStatus('approve', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																							title="Approve Work"
																							style="padding: 4px 10px; font-size: 12px;">
																							<i class="feather icon-check"></i> Approve
																						</button>
																						<button type="button"
																							class="btn btn-sm btn-danger waves-effect mb-50"
																							onclick="toggleOverallStatus('reject', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																							title="Reject Work"
																							style="padding: 4px 10px; font-size: 12px;">
																							<i class="feather icon-x"></i> Reject
																						</button>
																					</div>
																				<?php
																			}
																			?>
																		</td> <!-- Rowspan for employee ID -->
																		<td rowspan="12" class="table-secondary">
																			<?php echo $_POST['selectDate']; ?>
																		</td>
																		<!-- Rowspan for target date -->

																		<!-- Lenstax Work -->
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForLenstax) > 0) {
																			?>
																			<td class="table-info">Lenstax</td>
																			<td class="table-info" style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenstax)); ?>
																			</td>
																			<td class="table-info col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenstax['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenstax['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenstax['work_status'] == 1 || $rowWorkAssignForLenstax['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>&platform=Lenstax"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td class="table-info" style="width: 500px !important;">
																				<?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?>
																			</td>
																			<td class="table-info" style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenstax, 'Lenstax', array($function, 'dataEncryption')); ?>
																			</td>
																			<td class="table-info" style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenstax); ?>
																			</td>
																			<td class="table-info">
																				<?php
																				if ($rowWorkAssignForLenstax['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForLenstax['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td class="table-info">
																			<td class="table-info">
																				<?php echo $rowWorkAssignForLenstax['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Lenstax Work -->

																	<!-- Lenspedia Work -->
																	<tr class="table-warning">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForLenspedia) > 0) {
																			?>
																			<td>Lenspedia</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenspedia)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenspedia['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenspedia['work_status'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>&platform=Lenspedia"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenspedia, 'Lenspedia', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenspedia); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForLenspedia['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForLenspedia['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForLenspedia['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Lenspedia Work -->

																	<!-- Lenspediamemes Work -->
																	<tr class="table-danger">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0) {
																			?>
																			<td>Lenspediamemes</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenspediamemes)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenspediamemes['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenspediamemes['work_status'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>&platform=Lenspediamemes"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenspediamemes, 'Lenspediamemes', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenspediamemes); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForLenspediamemes['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForLenspediamemes['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForLenspediamemes['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Lenspediamemes Work -->

																	<!-- Purifylooks Work -->
																	<tr class="table-success">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForPurifylooks) > 0) {
																			?>
																			<td>PurifyLooks</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestPurifylooks)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForPurifylooks['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForPurifylooks['work_status'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>&platform=PurifyLooks"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForPurifylooks, 'Purifylooks', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForPurifylooks); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForPurifylooks['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForPurifylooks['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForPurifylooks['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Purifylooks Work -->

																	<!-- Ticto Work -->
																	<tr class="table-primary">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForTicto) > 0) {
																			?>
																			<td>Ticto</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestTicto)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForTicto['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForTicto['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForTicto['work_status'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>&platform=Ticto"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForTicto['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForTicto, 'Ticto', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForTicto); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForTicto['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForTicto['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForTicto['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Ticto Work -->

																	<!-- Gaaoo Work -->
																	<tr class="table-tanmoy">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForGaaoo) > 0) {
																			?>
																			<td>Gaaoo</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestGaaoo)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForGaaoo['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForGaaoo['work_status'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>&platform=Gaaoo"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForGaaoo, 'Gaaoo', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForGaaoo); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForGaaoo['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForGaaoo['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForGaaoo['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Gaaoo Work -->

																	<!-- Eveningdesk Work -->
																	<tr class="table-secondary">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForEveningdesk) > 0) {
																			?>
																			<td>Eveningdesk</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestEveningdesk)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForEveningdesk['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForEveningdesk['work_status'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>&platform=Eveningdesk"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForEveningdesk, 'Eveningdesk', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForEveningdesk); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForEveningdesk['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForEveningdesk['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForEveningdesk['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Eveningdesk Work -->

																	<!-- Revobin Work -->
																	<tr class="table-info">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForRevobin) > 0) {
																			?>
																			<td>Revobin</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestRevobin)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForRevobin['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForRevobin['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForRevobin['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForRevobin['work_status'] == 1 || $rowWorkAssignForRevobin['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>&platform=Revobin"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForRevobin['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForRevobin, 'Revobin', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForRevobin); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForRevobin['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForRevobin['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForRevobin['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Revobin Work -->

																	<!-- Solardharti Work -->
																	<tr class="table-tanmoy">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForSolardharti) > 0) {
																			?>
																			<td>Solardharti</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestSolardharti)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForSolardharti['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForSolardharti['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForSolardharti['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForSolardharti['work_status'] == 1 || $rowWorkAssignForSolardharti['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>&platform=Solardharti"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForSolardharti['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForSolardharti, 'Solardharti', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForSolardharti); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForSolardharti['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForSolardharti['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForSolardharti['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Solardharti Work -->

																	<!-- Floorsathi Work -->
																	<tr class="table-danger">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForFloorsathi) > 0) {
																			?>
																			<td>Floorsathi</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestFloorsathi)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForFloorsathi['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForFloorsathi['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForFloorsathi['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForFloorsathi['work_status'] == 1 || $rowWorkAssignForFloorsathi['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>&platform=Floorsathi"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForFloorsathi['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForFloorsathi, 'Floorsathi', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForFloorsathi); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForFloorsathi['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForFloorsathi['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForFloorsathi['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Floorsathi Work -->

																	<!-- Chakraplus Work -->
																	<tr class="table-success">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForChakraplus) > 0) {
																			?>
																			<td>Chakraplus</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestChakraplus)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForChakraplus['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForChakraplus['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForChakraplus['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForChakraplus['work_status'] == 1 || $rowWorkAssignForChakraplus['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>&platform=Chakraplus"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForChakraplus['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForChakraplus, 'Chakraplus', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForChakraplus); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForChakraplus['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForChakraplus['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForChakraplus['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Chakraplus Work -->

																	<!-- Wheelslap Work -->
																	<tr class="table-primary">
																		<?php
																		if (mysqli_num_rows($selectWorkAssignForWheelslap) > 0) {
																			?>
																			<td>Wheelslap</td>
																			<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestWheelslap)); ?>
																			</td>
																			<td class="col-work-details-admin">
																				<div class="admin-work-content">
																					<?php echo $rowWorkAssignForWheelslap['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForWheelslap['work_pdf'])) { ?><br><a
																							href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForWheelslap['work_pdf']); ?>"
																							target="_blank"
																							class="btn btn-sm btn-outline-danger mt-50"
																							style="padding: 2px 6px; font-size: 11px;"><i
																								class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																				</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForWheelslap['work_status'] == 1 || $rowWorkAssignForWheelslap['work_status_approval'] == 1)) { ?>
																					<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>&platform=Wheelslap"
																						target="_blank"
																						class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																							class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForWheelslap['work_details_by_api']; ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForWheelslap, 'Wheelslap', array($function, 'dataEncryption')); ?>
																			</td>
																			<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForWheelslap); ?>
																			</td>
																			<td>
																				<?php
																				if ($rowWorkAssignForWheelslap['work_status'] == 0) {
																					echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																				} elseif ($rowWorkAssignForWheelslap['work_status'] == 1) {
																					echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																				} else {
																					echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																				}
																				?>
																			</td>
																			<td><?php echo $rowWorkAssignForWheelslap['work_status_change_date_time']; ?>
																			</td>
																			<?php
																		}
																		?>
																	</tr>
																	<!-- End of Wheelslap Work -->

																</tbody>
																<?php
															} // end if attendance
															$assignWorkCounter++;
														} // end if work assigned
													} // end user loop
													if ($assignWorkCounter == 1) {
														echo '<tbody><tr><td colspan="10" class="text-center text-muted">No assigned work found for the selected criteria.</td></tr></tbody>';
													}
													?>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</section>
						<?php
					} else if (!empty($_POST['selectDate'])) {
						?>
							<section id="dashboard-ecommerce">
								<div class="row">
									<div class="col-12">
										<div class="card">
											<div class="card-header">
												<h4 class="card-title">Assigned Work Review on <b
														class="text-info"><?php echo $_POST['selectDate']; ?></h4>
											</div>
											<div class="card-content">
												<div class="table-responsive mt-1">
													<div class="color-indicator">
														<p><strong>Color Legend:</strong>
															<span class="badge badge-pill badge-light-info">Lenstax</span> |
															<span class="badge badge-pill badge-light-warning">Lenspedia</span> |
															<span class="badge badge-pill badge-light-danger">Lenspediamemes</span>
															|
															<span class="badge badge-pill badge-light-success">Purifylooks</span> |
															<span class="badge badge-pill badge-light-primary">Ticto</span> |
															<span class="badge badge-pill badge-light-tanmoy">Gaaoo</span> |
															<span class="badge badge-pill badge-light-secondary">Eveningdesk</span>
															|
															<span class="badge badge-pill badge-light-info">Revobin</span> |
															<span class="badge badge-pill badge-light-tanmoy">Solardharti</span> |
															<span class="badge badge-pill badge-light-danger">Floorsathi</span> |
															<span class="badge badge-pill badge-light-success">Chakraplus</span> |
															<span class="badge badge-pill badge-light-primary">Wheelslap</span>
														</p>
													</div>
													<table class="table table-bordered mb-0">
														<thead>
															<tr class="table-primary">
																<!-- <th>Action</th>
															<th>Employee ID</th>
															<th>Employee Name</th> -->
																<th>Details</th>
																<th>Target Date</th>
																<th>Work Assign For</th>
																<th>Today's Schedule (Submitted Yesterday)</th>
																<th class="col-work-details-admin">Work Details (Given by Admin)
																</th>
																<th>Work Details (Updated by System)</th>
																<th>Work Details (Updated by Employee)</th>
																<th>Work Details for tomorrow (Updated by Employee)</th>
																<th>Status of the Work (Updated by User)</th>
																<th>Status change (by Employee) date</th>
															</tr>
														</thead>
														<?php
														$assignWorkCounter = 1;

														$date = date('Y-m-d');
														$selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029') ");
														while ($rowUser = mysqli_fetch_array($selectuser)) {
															$userId = $rowUser['user_id'];
															$userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];

															$fetchDate = date('d/m/Y', strtotime($_POST['selectDate']));
															$isPreviousDate = (!empty($_POST['selectDate']) && strtotime($_POST['selectDate']) < strtotime(date('Y-m-d')));

															$selectAttendanceDetails = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '" . $userId . "' AND fetched_date = '" . $fetchDate . "' ");
															$countAttendanceDetails = mysqli_num_rows($selectAttendanceDetails);

															// Fetch work details for Lenstax
															$selectWorkAssignForLenstax = mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForLenstax = mysqli_fetch_array($selectWorkAssignForLenstax);
															$yestLenstax = getYesterdaySchedule($conn, 'lenstax_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Lenspedia
															$selectWorkAssignForLenspedia = mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForLenspedia = mysqli_fetch_array($selectWorkAssignForLenspedia);
															$yestLenspedia = getYesterdaySchedule($conn, 'lenspedia_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Lenspediamemes
															$selectWorkAssignForLenspediamemes = mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForLenspediamemes = mysqli_fetch_array($selectWorkAssignForLenspediamemes);
															$yestLenspediamemes = getYesterdaySchedule($conn, 'lenspediamemes_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Purifylooks
															$selectWorkAssignForPurifylooks = mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForPurifylooks = mysqli_fetch_array($selectWorkAssignForPurifylooks);
															$yestPurifylooks = getYesterdaySchedule($conn, 'purifylooks_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Ticto
															$selectWorkAssignForTicto = mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForTicto = mysqli_fetch_array($selectWorkAssignForTicto);
															$yestTicto = getYesterdaySchedule($conn, 'ticto_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Gaaoo
															$selectWorkAssignForGaaoo = mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForGaaoo = mysqli_fetch_array($selectWorkAssignForGaaoo);
															$yestGaaoo = getYesterdaySchedule($conn, 'gaaoo_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Eveningdesk
															$selectWorkAssignForEveningdesk = mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForEveningdesk = mysqli_fetch_array($selectWorkAssignForEveningdesk);
															$yestEveningdesk = getYesterdaySchedule($conn, 'eveningdesk_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Revobin
															$selectWorkAssignForRevobin = mysqli_query($conn, "SELECT * FROM revobin_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForRevobin = mysqli_fetch_array($selectWorkAssignForRevobin);
															$yestRevobin = getYesterdaySchedule($conn, 'revobin_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Solardharti
															$selectWorkAssignForSolardharti = mysqli_query($conn, "SELECT * FROM solardharti_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForSolardharti = mysqli_fetch_array($selectWorkAssignForSolardharti);
															$yestSolardharti = getYesterdaySchedule($conn, 'solardharti_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Floorsathi
															$selectWorkAssignForFloorsathi = mysqli_query($conn, "SELECT * FROM floorsathi_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForFloorsathi = mysqli_fetch_array($selectWorkAssignForFloorsathi);
															$yestFloorsathi = getYesterdaySchedule($conn, 'floorsathi_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Chakraplus
															$selectWorkAssignForChakraplus = mysqli_query($conn, "SELECT * FROM chakraplus_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForChakraplus = mysqli_fetch_array($selectWorkAssignForChakraplus);
															$yestChakraplus = getYesterdaySchedule($conn, 'chakraplus_work_details_table', $userId, $_POST['selectDate']);

															// Fetch work details for Wheelslap
															$selectWorkAssignForWheelslap = mysqli_query($conn, "SELECT * FROM wheelslap_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $_POST['selectDate'] . "' AND status='1' ORDER BY target_date DESC");
															$rowWorkAssignForWheelslap = mysqli_fetch_array($selectWorkAssignForWheelslap);
															$yestWheelslap = getYesterdaySchedule($conn, 'wheelslap_work_details_table', $userId, $_POST['selectDate']);

															// Check if there is any work assigned in any of the tables
															if (mysqli_num_rows($selectWorkAssignForLenstax) > 0 || mysqli_num_rows($selectWorkAssignForLenspedia) > 0 || mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0 || mysqli_num_rows($selectWorkAssignForPurifylooks) > 0 || mysqli_num_rows($selectWorkAssignForTicto) > 0 || mysqli_num_rows($selectWorkAssignForGaaoo) > 0 || mysqli_num_rows($selectWorkAssignForEveningdesk) > 0 || mysqli_num_rows($selectWorkAssignForRevobin) > 0 || mysqli_num_rows($selectWorkAssignForSolardharti) > 0 || mysqli_num_rows($selectWorkAssignForFloorsathi) > 0 || mysqli_num_rows($selectWorkAssignForChakraplus) > 0 || mysqli_num_rows($selectWorkAssignForWheelslap) > 0) {
																if ($countAttendanceDetails > 0) {
																	$tbodyId = "work-block-" . $userId . "-" . str_replace('-', '', $_POST['selectDate']);
																	?>
																	<!-- Render row if there is data -->
																	<tbody id="<?php echo $tbodyId; ?>">
																		<tr>

																			<td rowspan="12" class="table-secondary">
																				<?php
																				echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br><br>";

																				$isApproved = ($rowWorkAssignForLenstax['work_status_approval'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1 || $rowWorkAssignForRevobin['work_status_approval'] == 1 || $rowWorkAssignForSolardharti['work_status_approval'] == 1 || $rowWorkAssignForFloorsathi['work_status_approval'] == 1 || $rowWorkAssignForChakraplus['work_status_approval'] == 1 || $rowWorkAssignForWheelslap['work_status_approval'] == 1);

																				$isRejected = ($rowWorkAssignForLenstax['work_status_approval'] == 2 || $rowWorkAssignForLenspedia['work_status_approval'] == 2 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 2 || $rowWorkAssignForPurifylooks['work_status_approval'] == 2 || $rowWorkAssignForTicto['work_status_approval'] == 2 || $rowWorkAssignForGaaoo['work_status_approval'] == 2 || $rowWorkAssignForEveningdesk['work_status_approval'] == 2 || $rowWorkAssignForRevobin['work_status_approval'] == 2 || $rowWorkAssignForSolardharti['work_status_approval'] == 2 || $rowWorkAssignForFloorsathi['work_status_approval'] == 2 || $rowWorkAssignForChakraplus['work_status_approval'] == 2 || $rowWorkAssignForWheelslap['work_status_approval'] == 2);

																				if ($isApproved) {
																					?>
																					<div class="status-action-container mb-1">
																						<div class="badge badge-pill badge-success badge-md mr-50 mb-50"
																							style="cursor: pointer;"
																							onclick="toggleOverallStatus('reject', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																							title="Click to change status to Rejected">
																							Approved <i class="feather icon-repeat"
																								style="font-size: 11px;"></i>
																						</div>
																						<div class="d-inline-flex mt-25">
																							<button type="button"
																								class="btn btn-sm btn-outline-danger waves-effect"
																								onclick="toggleOverallStatus('reject', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																								title="Change status to Rejected"
																								style="padding: 2px 8px; font-size: 11px;">
																								<i class="feather icon-x"></i> Reject
																							</button>
																						</div>
																					</div>
																				<?php
																				} else if ($isRejected) {
																					?>
																						<div class="status-action-container mb-1">
																							<div class="badge badge-pill badge-danger badge-md mr-50 mb-50"
																								style="cursor: pointer;"
																								onclick="toggleOverallStatus('approve', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																								title="Click to change status to Approved">
																								Rejected <i class="feather icon-repeat"
																									style="font-size: 11px;"></i>
																							</div>
																							<div class="d-inline-flex mt-25">
																								<button type="button"
																									class="btn btn-sm btn-outline-success waves-effect"
																									onclick="toggleOverallStatus('approve', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																									title="Change status to Approved"
																									style="padding: 2px 8px; font-size: 11px;">
																									<i class="feather icon-check"></i> Approve
																								</button>
																							</div>
																						<?php
																						$rejectionReason = '';
																						if ($rowWorkAssignForLenstax && !empty($rowWorkAssignForLenstax['reason'])) {
																							$rejectionReason = $rowWorkAssignForLenstax['reason'];
																						} else if ($rowWorkAssignForLenspedia && !empty($rowWorkAssignForLenspedia['reason'])) {
																							$rejectionReason = $rowWorkAssignForLenspedia['reason'];
																						} else if ($rowWorkAssignForLenspediamemes && !empty($rowWorkAssignForLenspediamemes['reason'])) {
																							$rejectionReason = $rowWorkAssignForLenspediamemes['reason'];
																						} else if ($rowWorkAssignForPurifylooks && !empty($rowWorkAssignForPurifylooks['reason'])) {
																							$rejectionReason = $rowWorkAssignForPurifylooks['reason'];
																						} else if ($rowWorkAssignForTicto && !empty($rowWorkAssignForTicto['reason'])) {
																							$rejectionReason = $rowWorkAssignForTicto['reason'];
																						} else if ($rowWorkAssignForGaaoo && !empty($rowWorkAssignForGaaoo['reason'])) {
																							$rejectionReason = $rowWorkAssignForGaaoo['reason'];
																						} else if ($rowWorkAssignForEveningdesk && !empty($rowWorkAssignForEveningdesk['reason'])) {
																							$rejectionReason = $rowWorkAssignForEveningdesk['reason'];
																						} else if ($rowWorkAssignForRevobin && !empty($rowWorkAssignForRevobin['reason'])) {
																							$rejectionReason = $rowWorkAssignForRevobin['reason'];
																						} else if ($rowWorkAssignForSolardharti && !empty($rowWorkAssignForSolardharti['reason'])) {
																							$rejectionReason = $rowWorkAssignForSolardharti['reason'];
																						} else if ($rowWorkAssignForFloorsathi && !empty($rowWorkAssignForFloorsathi['reason'])) {
																							$rejectionReason = $rowWorkAssignForFloorsathi['reason'];
																						} else if ($rowWorkAssignForChakraplus && !empty($rowWorkAssignForChakraplus['reason'])) {
																							$rejectionReason = $rowWorkAssignForChakraplus['reason'];
																						} else if ($rowWorkAssignForWheelslap && !empty($rowWorkAssignForWheelslap['reason'])) {
																							$rejectionReason = $rowWorkAssignForWheelslap['reason'];
																						}

																						if (!empty($rejectionReason)) {
																							echo '<div class="badge badge-light-danger mt-1 rejection-reason-text" style="white-space: normal; text-align: left;"><b>Reason:</b> ' . htmlspecialchars($rejectionReason) . '</div><br>';
																						}
																						?>
																						</div>
																				<?php
																				} else {
																					?>
																						<div class="status-action-container mb-1">
																							<button type="button"
																								class="btn btn-sm btn-success waves-effect mr-50 mb-50"
																								onclick="toggleOverallStatus('approve', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																								title="Approve Work"
																								style="padding: 4px 10px; font-size: 12px;">
																								<i class="feather icon-check"></i> Approve
																							</button>
																							<button type="button"
																								class="btn btn-sm btn-danger waves-effect mb-50"
																								onclick="toggleOverallStatus('reject', '<?php echo $userId; ?>', '<?php echo $_POST['selectDate']; ?>', this)"
																								title="Reject Work"
																								style="padding: 4px 10px; font-size: 12px;">
																								<i class="feather icon-x"></i> Reject
																							</button>
																						</div>
																				<?php
																				}
																				?>
																			</td> <!-- Rowspan for employee ID -->
																			<td rowspan="12" class="table-secondary">
																			<?php echo $_POST['selectDate']; ?>
																			</td>
																			<!-- Rowspan for target date -->

																			<!-- Lenstax Work -->
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForLenstax) > 0) {
																				?>
																				<td class="table-info">Lenstax</td>
																				<td class="table-info" style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenstax)); ?>
																				</td>
																				<td class="table-info col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenstax['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenstax['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenstax['work_status'] == 1 || $rowWorkAssignForLenstax['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>&platform=Lenstax"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td class="table-info" style="width: 500px !important;">
																				<?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?>
																				</td>
																				<td class="table-info" style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenstax, 'Lenstax', array($function, 'dataEncryption')); ?>
																				</td>
																				<td class="table-info" style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenstax); ?>
																				</td>
																				<td class="table-info">
																					<?php
																					if ($rowWorkAssignForLenstax['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForLenstax['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td class="table-info">
																				<td class="table-info">
																				<?php echo $rowWorkAssignForLenstax['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Lenstax Work -->

																		<!-- Lenspedia Work -->
																		<tr class="table-warning">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForLenspedia) > 0) {
																				?>
																				<td>Lenspedia</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenspedia)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenspedia['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenspedia['work_status'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>&platform=Lenspedia"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenspedia, 'Lenspedia', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenspedia); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForLenspedia['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForLenspedia['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForLenspedia['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Lenspedia Work -->

																		<!-- Lenspediamemes Work -->
																		<tr class="table-danger">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0) {
																				?>
																				<td>Lenspediamemes</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenspediamemes)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenspediamemes['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenspediamemes['work_status'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>&platform=Lenspediamemes"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenspediamemes, 'Lenspediamemes', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenspediamemes); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForLenspediamemes['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForLenspediamemes['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForLenspediamemes['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Lenspediamemes Work -->

																		<!-- Purifylooks Work -->
																		<tr class="table-success">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForPurifylooks) > 0) {
																				?>
																				<td>PurifyLooks</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestPurifylooks)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForPurifylooks['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForPurifylooks['work_status'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>&platform=PurifyLooks"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForPurifylooks, 'Purifylooks', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForPurifylooks); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForPurifylooks['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForPurifylooks['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForPurifylooks['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Purifylooks Work -->

																		<!-- Ticto Work -->
																		<tr class="table-primary">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForTicto) > 0) {
																				?>
																				<td>Ticto</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestTicto)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForTicto['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForTicto['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForTicto['work_status'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>&platform=Ticto"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForTicto['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForTicto, 'Ticto', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForTicto); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForTicto['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForTicto['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForTicto['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Ticto Work -->

																		<!-- Gaaoo Work -->
																		<tr class="table-tanmoy">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForGaaoo) > 0) {
																				?>
																				<td>Gaaoo</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestGaaoo)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForGaaoo['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForGaaoo['work_status'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>&platform=Gaaoo"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForGaaoo, 'Gaaoo', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForGaaoo); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForGaaoo['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForGaaoo['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForGaaoo['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Gaaoo Work -->

																		<!-- Eveningdesk Work -->
																		<tr class="table-secondary">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForEveningdesk) > 0) {
																				?>
																				<td>Eveningdesk</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestEveningdesk)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForEveningdesk['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForEveningdesk['work_status'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>&platform=Eveningdesk"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForEveningdesk, 'Eveningdesk', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForEveningdesk); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForEveningdesk['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForEveningdesk['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForEveningdesk['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Eveningdesk Work -->

																		<!-- Revobin Work -->
																		<tr class="table-info">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForRevobin) > 0) {
																				?>
																				<td>Revobin</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestRevobin)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForRevobin['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForRevobin['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForRevobin['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForRevobin['work_status'] == 1 || $rowWorkAssignForRevobin['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>&platform=Revobin"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForRevobin['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForRevobin, 'Revobin', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForRevobin); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForRevobin['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForRevobin['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForRevobin['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Revobin Work -->

																		<!-- Solardharti Work -->
																		<tr class="table-tanmoy">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForSolardharti) > 0) {
																				?>
																				<td>Solardharti</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestSolardharti)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForSolardharti['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForSolardharti['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForSolardharti['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForSolardharti['work_status'] == 1 || $rowWorkAssignForSolardharti['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>&platform=Solardharti"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForSolardharti['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForSolardharti, 'Solardharti', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForSolardharti); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForSolardharti['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForSolardharti['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForSolardharti['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Solardharti Work -->

																		<!-- Floorsathi Work -->
																		<tr class="table-danger">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForFloorsathi) > 0) {
																				?>
																				<td>Floorsathi</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestFloorsathi)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForFloorsathi['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForFloorsathi['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForFloorsathi['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForFloorsathi['work_status'] == 1 || $rowWorkAssignForFloorsathi['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>&platform=Floorsathi"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForFloorsathi['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForFloorsathi, 'Floorsathi', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForFloorsathi); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForFloorsathi['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForFloorsathi['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForFloorsathi['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Floorsathi Work -->

																		<!-- Chakraplus Work -->
																		<tr class="table-success">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForChakraplus) > 0) {
																				?>
																				<td>Chakraplus</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestChakraplus)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForChakraplus['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForChakraplus['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForChakraplus['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForChakraplus['work_status'] == 1 || $rowWorkAssignForChakraplus['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>&platform=Chakraplus"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForChakraplus['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForChakraplus, 'Chakraplus', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForChakraplus); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForChakraplus['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForChakraplus['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForChakraplus['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Chakraplus Work -->

																		<!-- Wheelslap Work -->
																		<tr class="table-primary">
																			<?php
																			if (mysqli_num_rows($selectWorkAssignForWheelslap) > 0) {
																				?>
																				<td>Wheelslap</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestWheelslap)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForWheelslap['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForWheelslap['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForWheelslap['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForWheelslap['work_status'] == 1 || $rowWorkAssignForWheelslap['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>&platform=Wheelslap"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo $rowWorkAssignForWheelslap['work_details_by_api']; ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForWheelslap, 'Wheelslap', array($function, 'dataEncryption')); ?>
																				</td>
																				<td style="width: 500px !important;">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForWheelslap); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForWheelslap['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForWheelslap['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForWheelslap['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Wheelslap Work -->

																	</tbody>
																<?php
																} // end if attendance
																$assignWorkCounter++;
															} // end if work assigned
														} // end user loop
														if ($assignWorkCounter == 1) {
															echo '<tbody><tr><td colspan="10" class="text-center text-muted">No assigned work found for the selected criteria.</td></tr></tbody>';
														}
														?>
													</table>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
						<?php
					} else {
						$selectedEmpTitle = "";
						if (!empty($_POST['selectEmployee']) && $_POST['selectEmployee'] != 'ALL') {
							$selectUserHeader = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='" . $_POST['selectEmployee'] . "'");
							if ($rowUserHeader = mysqli_fetch_array($selectUserHeader)) {
								$selectedEmpTitle = " of <b class='text-info'>" . $rowUserHeader['first_name'] . " " . $rowUserHeader['middle_name'] . " " . $rowUserHeader['last_name'] . "</b>";
							}
						}
						?>
							<section id="basic-datatable">
								<div class="row">
									<div class="col-12">
										<div class="card">
											<div class="card-header">
												<h4 class="card-title">Pending Assigned Work
													Approval<?php echo $selectedEmpTitle; ?>
												</h4>
											</div>
											<div class="card-content">
												<div class="table-responsive mt-1">
													<div class="color-indicator" style="padding-left: 22px;">
														<p><strong>Color Legend:</strong>
															<span class="badge badge-pill badge-light-info">Lenstax</span> |
															<span class="badge badge-pill badge-light-warning">Lenspedia</span> |
															<span class="badge badge-pill badge-light-danger">Lenspediamemes</span>
															|
															<span class="badge badge-pill badge-light-success">Purifylooks</span> |
															<span class="badge badge-pill badge-light-primary">Ticto</span> |
															<span class="badge badge-pill badge-light-tanmoy">Gaaoo</span> |
															<span class="badge badge-pill badge-light-secondary">Eveningdesk</span>
															|
															<span class="badge badge-pill badge-light-info">Revobin</span> |
															<span class="badge badge-pill badge-light-tanmoy">Solardharti</span> |
															<span class="badge badge-pill badge-light-danger">Floorsathi</span> |
															<span class="badge badge-pill badge-light-success">Chakraplus</span> |
															<span class="badge badge-pill badge-light-primary">Wheelslap</span>
														</p>
													</div>
													<table class="table table-bordered mb-0">
														<thead>
															<tr class="table-primary">
																<th>Details</th>
																<th>Target Date</th>
																<th>Work Assign For</th>
																<th>Today's Schedule (Submitted Yesterday)</th>
																<th class="col-work-details-admin">Work Details (Given by Admin)
																</th>
																<th>Work Details (Updated by System)</th>
																<th>Work Details (Updated by Employee)</th>
																<th>Work Details for tomorrow (Updated by Employee)</th>
																<th>Status of the Work (Updated by User)</th>
																<th>Status change (by Employee) date</th>
															</tr>
														</thead>
														<?php
														$assignWorkCounter = 1;

														if (!empty($_POST['selectEmployee']) && $_POST['selectEmployee'] != 'ALL') {
															$selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id='" . $_POST['selectEmployee'] . "'");
														} else {
															$selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')");
														}
														while ($rowUser = mysqli_fetch_array($selectuser)) { // User loop starts
															$userId = $rowUser['user_id'];
															$userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];

															$pending_dates = [];
															$tables = ['lenstax_work_details_table', 'lenspedia_work_details_table', 'lenspediamemes_work_details_table', 'purifylooks_work_details_table', 'ticto_work_details_table', 'gaaoo_work_details_table', 'eveningdesk_work_details_table', 'revobin_work_details_table', 'solardharti_work_details_table', 'floorsathi_work_details_table', 'chakraplus_work_details_table', 'wheelslap_work_details_table'];

															$pendingSubmittedSlotCondition = " AND ( (work_slot_1 IS NOT NULL AND work_slot_1 != '' AND work_slot_1_approval = '0') OR (work_slot_2 IS NOT NULL AND work_slot_2 != '' AND work_slot_2_approval = '0') OR (work_slot_3 IS NOT NULL AND work_slot_3 != '' AND work_slot_3_approval = '0') OR (work_slot_4 IS NOT NULL AND work_slot_4 != '' AND work_slot_4_approval = '0') OR (work_slot_5 IS NOT NULL AND work_slot_5 != '' AND work_slot_5_approval = '0') ) ";

															foreach ($tables as $table) {
																$date_query = mysqli_query($conn, "SELECT DISTINCT target_date FROM $table WHERE assign_to='$userId' AND work_status='1' and target_date != '" . $_POST['selectDate'] . "' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																while ($date_row = mysqli_fetch_assoc($date_query)) {
																	if (!in_array($date_row['target_date'], $pending_dates)) {
																		$pending_dates[] = $date_row['target_date'];
																	}
																}
															}
															rsort($pending_dates); // Sort dates descending
												
															foreach ($pending_dates as $targetDate) {
																$tbodyId = "work-block-" . $userId . "-" . str_replace('-', '', $targetDate);
																$isPreviousDate = (!empty($targetDate) && strtotime($targetDate) < strtotime(date('Y-m-d')));

																// --- Fetch work details for this specific user and target_date ---
																$selectWorkAssignForLenstax = mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForLenstax = mysqli_fetch_array($selectWorkAssignForLenstax);
																$yestLenstax = getYesterdaySchedule($conn, 'lenstax_work_details_table', $userId, $targetDate);

																$selectWorkAssignForLenspedia = mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForLenspedia = mysqli_fetch_array($selectWorkAssignForLenspedia);
																$yestLenspedia = getYesterdaySchedule($conn, 'lenspedia_work_details_table', $userId, $targetDate);

																$selectWorkAssignForLenspediamemes = mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForLenspediamemes = mysqli_fetch_array($selectWorkAssignForLenspediamemes);
																$yestLenspediamemes = getYesterdaySchedule($conn, 'lenspediamemes_work_details_table', $userId, $targetDate);

																$selectWorkAssignForPurifylooks = mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForPurifylooks = mysqli_fetch_array($selectWorkAssignForPurifylooks);
																$yestPurifylooks = getYesterdaySchedule($conn, 'purifylooks_work_details_table', $userId, $targetDate);

																$selectWorkAssignForTicto = mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForTicto = mysqli_fetch_array($selectWorkAssignForTicto);
																$yestTicto = getYesterdaySchedule($conn, 'ticto_work_details_table', $userId, $targetDate);

																$selectWorkAssignForGaaoo = mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForGaaoo = mysqli_fetch_array($selectWorkAssignForGaaoo);
																$yestGaaoo = getYesterdaySchedule($conn, 'gaaoo_work_details_table', $userId, $targetDate);

																$selectWorkAssignForEveningdesk = mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForEveningdesk = mysqli_fetch_array($selectWorkAssignForEveningdesk);
																$yestEveningdesk = getYesterdaySchedule($conn, 'eveningdesk_work_details_table', $userId, $targetDate);

																$selectWorkAssignForRevobin = mysqli_query($conn, "SELECT * FROM revobin_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForRevobin = mysqli_fetch_array($selectWorkAssignForRevobin);
																$yestRevobin = getYesterdaySchedule($conn, 'revobin_work_details_table', $userId, $targetDate);

																$selectWorkAssignForSolardharti = mysqli_query($conn, "SELECT * FROM solardharti_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForSolardharti = mysqli_fetch_array($selectWorkAssignForSolardharti);
																$yestSolardharti = getYesterdaySchedule($conn, 'solardharti_work_details_table', $userId, $targetDate);

																$selectWorkAssignForFloorsathi = mysqli_query($conn, "SELECT * FROM floorsathi_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForFloorsathi = mysqli_fetch_array($selectWorkAssignForFloorsathi);
																$yestFloorsathi = getYesterdaySchedule($conn, 'floorsathi_work_details_table', $userId, $targetDate);

																$selectWorkAssignForChakraplus = mysqli_query($conn, "SELECT * FROM chakraplus_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForChakraplus = mysqli_fetch_array($selectWorkAssignForChakraplus);
																$yestChakraplus = getYesterdaySchedule($conn, 'chakraplus_work_details_table', $userId, $targetDate);

																$selectWorkAssignForWheelslap = mysqli_query($conn, "SELECT * FROM wheelslap_work_details_table WHERE assign_to='" . $userId . "' AND target_date='" . $targetDate . "' and target_date != '" . $_POST['selectDate'] . "' AND work_status='1' AND work_status_approval='0' AND status='1' $pendingSubmittedSlotCondition");
																$rowWorkAssignForWheelslap = mysqli_fetch_array($selectWorkAssignForWheelslap);
																$yestWheelslap = getYesterdaySchedule($conn, 'wheelslap_work_details_table', $userId, $targetDate);

																$fetchDate = date('d/m/Y', strtotime($targetDate));

																$selectAttendanceDetails = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '" . $userId . "' AND fetched_date = '" . $fetchDate . "' ");
																$countAttendanceDetails = mysqli_num_rows($selectAttendanceDetails);

																if ($countAttendanceDetails > 0) {
																	?>
																	<!-- Render row if there is data -->
																	<tbody id="<?php echo $tbodyId; ?>">
																		<tr>
																			<td rowspan="12" class="table-secondary" style="width: 250px;">
																				<?php
																				echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br><br>";

																				$workRecords = [
																					'Lenstax' => $rowWorkAssignForLenstax,
																					'Lenspedia' => $rowWorkAssignForLenspedia,
																					'Lenspediamemes' => $rowWorkAssignForLenspediamemes,
																					'Purifylooks' => $rowWorkAssignForPurifylooks,
																					'Ticto' => $rowWorkAssignForTicto,
																					'Gaaoo' => $rowWorkAssignForGaaoo,
																					'Eveningdesk' => $rowWorkAssignForEveningdesk,
																					'Revobin' => $rowWorkAssignForRevobin,
																					'Solardharti' => $rowWorkAssignForSolardharti,
																					'Floorsathi' => $rowWorkAssignForFloorsathi,
																					'Chakraplus' => $rowWorkAssignForChakraplus,
																					'Wheelslap' => $rowWorkAssignForWheelslap
																				];

																				$statusGroups = [
																					'Pending Approval' => [],
																					'Pending Submission' => [],
																				];

																				$waMsg = "Work Report for " . date('d/m/Y', strtotime($targetDate)) . " - " . $userName . "\n";
																				foreach ($workRecords as $platform => $record) {
																					if ($record) {
																						$status = ($record['work_status'] == 1) ? "Completed" : "Pending";
																						$waMsg .= $platform . ": " . strip_tags($record['work_details_by_admin']) . " [" . $status . "]\n";

																						if ($record['work_status'] == '1') {
																							$statusGroups['Pending Approval'][] = $platform;
																						} else {
																							$statusGroups['Pending Submission'][] = $platform;
																						}
																					}
																				}
																				$waLink = "https://wa.me/91" . $rowUser['mobile'] . "?text=" . urlencode($waMsg);
																				echo '<a href="' . $waLink . '" target="_blank" class="btn btn-icon btn-sm btn-success mb-1"><i class="fa-brands fa-whatsapp"></i></a><br><br>';

																				if (!empty($statusGroups['Pending Submission'])) {
																					echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Submission: " . implode(', ', $statusGroups['Pending Submission']) . "</div><br>";
																					echo "<div class='badge badge-pill badge-info badge-md mr-1 mb-1'> No need to take action</div>";
																				} else if (!empty($statusGroups['Pending Approval'])) {
																					echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Approval: " . implode(', ', $statusGroups['Pending Approval']) . "</div><br>";
																				}
																				?>
																			</td> <!-- Rowspan for employee ID -->
																			<!-- Rowspan for target date -->

																			<!-- Lenstax Work -->
																			<?php
																			if ($rowWorkAssignForLenstax) {
																				?>
																				<td class="table-info" style="width: 120px;">
																				<?php echo $rowWorkAssignForLenstax['target_date']; ?>
																				</td>
																				<td class="table-info">Lenstax</td>
																				<td class="table-info" style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenstax)); ?>
																				</td>
																				<td class="table-info col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenstax['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenstax['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenstax['work_status'] == 1 || $rowWorkAssignForLenstax['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>&platform=Lenstax"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td class="table-info">
																				<?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?>
																				</td>
																				<td class="table-info">
																				<?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenstax, 'Lenstax', array($function, 'dataEncryption')); ?>
																				</td>
																				<td class="table-info">
																				<?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenstax); ?>
																				</td>
																				<td class="table-info">
																					<?php
																					if ($rowWorkAssignForLenstax['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForLenstax['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td class="table-info">
																				<td class="table-info">
																				<?php echo $rowWorkAssignForLenstax['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Lenstax Work -->

																		<!-- Lenspedia Work -->
																		<tr class="table-warning">
																			<?php
																			if ($rowWorkAssignForLenspedia) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForLenspedia['target_date']; ?>
																				</td>
																				<td>Lenspedia</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenspedia)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenspedia['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenspedia['work_status'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>&platform=Lenspedia"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenspedia, 'Lenspedia', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenspedia); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForLenspedia['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForLenspedia['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForLenspedia['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Lenspedia Work -->

																		<!-- Lenspediamemes Work -->
																		<tr class="table-danger">
																			<?php
																			if ($rowWorkAssignForLenspediamemes) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForLenspediamemes['target_date']; ?>
																				</td>
																				<td>Lenspediamemes</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestLenspediamemes)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForLenspediamemes['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForLenspediamemes['work_status'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>&platform=Lenspediamemes"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenspediamemes, 'Lenspediamemes', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenspediamemes); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForLenspediamemes['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForLenspediamemes['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForLenspediamemes['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Lenspediamemes Work -->

																		<!-- Purifylooks Work -->
																		<tr class="table-success">
																			<?php
																			if ($rowWorkAssignForPurifylooks) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForPurifylooks['target_date']; ?>
																				</td>
																				<td>PurifyLooks</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestPurifylooks)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForPurifylooks['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForPurifylooks['work_status'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>&platform=PurifyLooks"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForPurifylooks, 'Purifylooks', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForPurifylooks); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForPurifylooks['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForPurifylooks['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForPurifylooks['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Purifylooks Work -->

																		<!-- Ticto Work -->
																		<tr class="table-primary">
																			<?php
																			if ($rowWorkAssignForTicto) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForTicto['target_date']; ?>
																				</td>
																				<td>Ticto</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestTicto)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForTicto['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForTicto['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForTicto['work_status'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>&platform=Ticto"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForTicto['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForTicto, 'Ticto', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForTicto); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForTicto['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForTicto['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForTicto['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Ticto Work -->

																		<!-- Gaaoo Work -->
																		<tr class="table-tanmoy">
																			<?php
																			if ($rowWorkAssignForGaaoo) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForGaaoo['target_date']; ?>
																				</td>
																				<td>Gaaoo</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestGaaoo)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForGaaoo['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForGaaoo['work_status'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>&platform=Gaaoo"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForGaaoo, 'Gaaoo', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForGaaoo); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForGaaoo['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForGaaoo['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForGaaoo['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Gaaoo Work -->

																		<!-- Eveningdesk Work -->
																		<tr class="table-secondary">
																			<?php
																			if ($rowWorkAssignForEveningdesk) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForEveningdesk['target_date']; ?>
																				</td>
																				<td>Eveningdesk</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestEveningdesk)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForEveningdesk['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForEveningdesk['work_status'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>&platform=Eveningdesk"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForEveningdesk, 'Eveningdesk', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForEveningdesk); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForEveningdesk['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForEveningdesk['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForEveningdesk['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Eveningdesk Work -->

																		<!-- Revobin Work -->
																		<tr class="table-info">
																			<?php
																			if ($rowWorkAssignForRevobin) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForRevobin['target_date']; ?>
																				</td>
																				<td>Revobin</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestRevobin)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForRevobin['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForRevobin['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForRevobin['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForRevobin['work_status'] == 1 || $rowWorkAssignForRevobin['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>&platform=Revobin"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForRevobin['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForRevobin, 'Revobin', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForRevobin); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForRevobin['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForRevobin['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForRevobin['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Revobin Work -->

																		<!-- Solardharti Work -->
																		<tr class="table-tanmoy">
																			<?php
																			if ($rowWorkAssignForSolardharti) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForSolardharti['target_date']; ?>
																				</td>
																				<td>Solardharti</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestSolardharti)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForSolardharti['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForSolardharti['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForSolardharti['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForSolardharti['work_status'] == 1 || $rowWorkAssignForSolardharti['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>&platform=Solardharti"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForSolardharti['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForSolardharti, 'Solardharti', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForSolardharti); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForSolardharti['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForSolardharti['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForSolardharti['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Solardharti Work -->

																		<!-- Floorsathi Work -->
																		<tr class="table-danger">
																			<?php
																			if ($rowWorkAssignForFloorsathi) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForFloorsathi['target_date']; ?>
																				</td>
																				<td>Floorsathi</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestFloorsathi)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForFloorsathi['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForFloorsathi['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForFloorsathi['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForFloorsathi['work_status'] == 1 || $rowWorkAssignForFloorsathi['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>&platform=Floorsathi"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForFloorsathi['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForFloorsathi, 'Floorsathi', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForFloorsathi); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForFloorsathi['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForFloorsathi['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForFloorsathi['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Floorsathi Work -->

																		<!-- Chakraplus Work -->
																		<tr class="table-success">
																			<?php
																			if ($rowWorkAssignForChakraplus) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForChakraplus['target_date']; ?>
																				</td>
																				<td>Chakraplus</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestChakraplus)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForChakraplus['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForChakraplus['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForChakraplus['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForChakraplus['work_status'] == 1 || $rowWorkAssignForChakraplus['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>&platform=Chakraplus"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForChakraplus['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForChakraplus, 'Chakraplus', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForChakraplus); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForChakraplus['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForChakraplus['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForChakraplus['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Chakraplus Work -->

																		<!-- Wheelslap Work -->
																		<tr class="table-primary">
																			<?php
																			if ($rowWorkAssignForWheelslap) {
																				?>
																				<td style="width: 120px;">
																				<?php echo $rowWorkAssignForWheelslap['target_date']; ?>
																				</td>
																				<td>Wheelslap</td>
																				<td style="width: 250px !important;">
																				<?php echo nl2br(htmlspecialchars($yestWheelslap)); ?>
																				</td>
																				<td class="col-work-details-admin">
																					<div class="admin-work-content">
																					<?php echo $rowWorkAssignForWheelslap['work_details_by_admin']; ?>
																					<?php if (!empty($rowWorkAssignForWheelslap['work_pdf'])) { ?><br><a
																								href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForWheelslap['work_pdf']); ?>"
																								target="_blank"
																								class="btn btn-sm btn-outline-danger mt-50"
																								style="padding: 2px 6px; font-size: 11px;"><i
																									class="fa fa-file-pdf"></i> View PDF</a><?php } ?>
																					</div>
																				<?php if (!$isPreviousDate && !($rowWorkAssignForWheelslap['work_status'] == 1 || $rowWorkAssignForWheelslap['work_status_approval'] == 1)) { ?>
																						<a href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>&platform=Wheelslap"
																							target="_blank"
																							class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
																								class="feather icon-edit editIcon"></i></a>
																				<?php } ?>
																				</td>
																				<td><?php echo $rowWorkAssignForWheelslap['work_details_by_api']; ?>
																				</td>
																				<td><?php echo displayWorkSlotsWithApproval($rowWorkAssignForWheelslap, 'Wheelslap', array($function, 'dataEncryption')); ?>
																				</td>
																				<td><?php echo displayWorkSlotsReadOnly($rowWorkAssignForWheelslap); ?>
																				</td>
																				<td>
																					<?php
																					if ($rowWorkAssignForWheelslap['work_status'] == 0) {
																						echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
																					} elseif ($rowWorkAssignForWheelslap['work_status'] == 1) {
																						echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
																					} else {
																						echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
																					}
																					?>
																				</td>
																				<td><?php echo $rowWorkAssignForWheelslap['work_status_change_date_time']; ?>
																				</td>
																			<?php
																			}
																			?>
																		</tr>
																		<!-- End of Wheelslap Work -->

																	</tbody>
																<?php
																} // end if attendance
																$assignWorkCounter++;
															} // End of loop for each pending date
														} // End of user loop
														if ($assignWorkCounter == 1) {
															echo '<tbody><tr><td colspan="10" class="text-center text-muted">No pending assigned work found for the selected criteria.</td></tr></tbody>';
														}
														?>
													</table>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
						<?php
					}
					?>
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
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
		<script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
		<script src="app-assets/js/scripts/forms/select/form-select2.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<!-- CSV -->
		<script>
			function promptForRejection(status, userId, date, btnElement) {
				Swal.fire({
					title: 'Reason for Rejection',
					input: 'textarea',
					inputPlaceholder: 'Type your reason here...',
					inputAttributes: {
						'aria-label': 'Type your reason here'
					},
					showCancelButton: true,
					confirmButtonText: 'Reject',
					showLoaderOnConfirm: true,
					preConfirm: (reason) => {
						return reason;
					},
					allowOutsideClick: () => !Swal.isLoading()
				}).then((result) => {
					if (result.isConfirmed) {
						let reason = result.value;
						if (!reason) { reason = 'NA'; }
						changeWorkStatus(status, userId, date, reason, btnElement);
					}
				});
			}

			function promptForRejectionForUser(status, userId, date, btnElement) {
				Swal.fire({
					title: 'Reason for Rejection',
					input: 'textarea',
					inputPlaceholder: 'Type your reason here...',
					inputAttributes: {
						'aria-label': 'Type your reason here'
					},
					showCancelButton: true,
					confirmButtonText: 'Reject',
					showLoaderOnConfirm: true,
					preConfirm: (reason) => {
						return reason;
					},
					allowOutsideClick: () => !Swal.isLoading()
				}).then((result) => {
					if (result.isConfirmed) {
						let reason = result.value;
						if (!reason) { reason = 'NA'; }
						changeWorkStatusForUser(status, userId, date, reason, btnElement);
					}
				});
			}

			function changeWorkStatus(statusDetails, userId, date, reason = '', btnElement) {
				var datastring = "statusDetails=" + statusDetails + "&userId=" + userId + "&date=" + date + "&role=adminAction" + "&reason=" + encodeURIComponent(reason);

				$.ajax({
					url: "backendFilesFolders/workStatusBackend",
					type: "post",
					data: datastring,
					success: function (result) {
						var str = result.trim();
						if (str === "1") {
							Swal.fire({
								title: 'Success!',
								text: 'Action taken successfully.',
								icon: 'success',
								timer: 2000,
								showConfirmButton: false
							});
							if (btnElement) {
								$(btnElement).closest('tbody').fadeOut(500, function () { $(this).remove(); });
							} else {
								location.reload();
							}
						} else {
							Swal.fire('Error!', 'An error occurred while updating the status.', 'error');
						}
					}
				});
			}

			function changeWorkStatusForUser(statusDetails, userId, date, reason = '', btnElement) {
				var datastring = "statusDetails=" + statusDetails + "&userId=" + userId + "&date=" + date + "&role=adminActionForUser" + "&reason=" + encodeURIComponent(reason);

				$.ajax({
					url: "backendFilesFolders/workStatusBackend",
					type: "post",
					data: datastring,
					success: function (result) {
						var str = result.trim();
						if (str === "1") {
							Swal.fire({
								title: 'Success!',
								text: 'Action taken successfully.',
								icon: 'success',
								timer: 2000,
								showConfirmButton: false
							});
							if (btnElement) {
								$(btnElement).closest('tbody').fadeOut(500, function () { $(this).remove(); });
							} else {
								location.reload();
							}
						} else {
							Swal.fire('Error!', 'An error occurred while updating the status.', 'error');
						}
					}
				});
			}

			function toggleOverallStatus(action, userId, date, btnElement) {
				if (action === 'reject') {
					Swal.fire({
						title: 'Reason for Rejection',
						input: 'textarea',
						inputPlaceholder: 'Type your reason here...',
						showCancelButton: true,
						confirmButtonText: 'Reject',
						allowOutsideClick: () => !Swal.isLoading(),
						preConfirm: (reason) => {
							if (!reason || reason.trim() === '') {
								Swal.showValidationMessage('Please provide a reason for rejection');
								return false;
							}
							return reason.trim();
						}
					}).then((result) => {
						if (result.isConfirmed) {
							executeOverallStatusUpdate('rejectOverallWork', userId, date, result.value, btnElement);
						}
					});
				} else if (action === 'approve') {
					Swal.fire({
						title: 'Approve Work?',
						text: 'Are you sure you want to approve this work?',
						icon: 'question',
						showCancelButton: true,
						confirmButtonColor: '#28c76f',
						cancelButtonColor: '#d33',
						confirmButtonText: 'Yes, Approve'
					}).then((result) => {
						if (result.isConfirmed) {
							executeOverallStatusUpdate('approveOverallWork', userId, date, '', btnElement);
						}
					});
				}
			}

			function executeOverallStatusUpdate(role, userId, date, reason, btnElement) {
				var datastring = {
					role: role,
					userId: userId,
					date: date,
					reason: reason
				};
				var reviewFilters = <?php echo json_encode(['selectEmployee' => isset($_POST['selectEmployee']) ? $_POST['selectEmployee'] : '', 'selectDate' => isset($_POST['selectDate']) ? $_POST['selectDate'] : ''], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
				var tbodyId = $(btnElement).closest('tbody').attr('id');
				var container = $(btnElement).closest('.status-action-container');
				var parentTd = $(btnElement).closest('td');

				$.ajax({
					url: "backendFilesFolders/workStatusBackend",
					type: "post",
					data: datastring,
					success: function (result) {
						if (result.trim() === "1") {
							Swal.fire({
								title: 'Success!',
								text: role === 'approveOverallWork' ? 'Work approved successfully.' : 'Work rejected successfully.',
								icon: 'success',
								timer: 1500,
								showConfirmButton: false
							});

							if (role === 'approveOverallWork') {
								var newHtml = '<div class="badge badge-pill badge-success badge-md mr-50 mb-50" style="cursor: pointer;" onclick="toggleOverallStatus(\'reject\', \'' + userId + '\', \'' + date + '\', this)" title="Click to change status to Rejected">' +
									'Approved <i class="feather icon-repeat" style="font-size: 11px;"></i>' +
									'</div>' +
									'<div class="d-inline-flex mt-25">' +
									'<button type="button" class="btn btn-sm btn-outline-danger waves-effect" onclick="toggleOverallStatus(\'reject\', \'' + userId + '\', \'' + date + '\', this)" title="Change status to Rejected" style="padding: 2px 8px; font-size: 11px;">' +
									'<i class="feather icon-x"></i> Reject' +
									'</button>' +
									'</div>';
								if (container.length) {
									container.html(newHtml);
								} else {
									parentTd.find('.status-action-container').html(newHtml);
								}
								parentTd.find('.rejection-reason-text').remove();

								if (tbodyId) {
									$('#' + tbodyId).find('.work-approval-container .badge-danger').each(function () {
										$(this).removeClass('badge-danger').addClass('badge-success').html('Approved <i class="feather icon-repeat" style="font-size:10px;"></i>');
									});
									$('#' + tbodyId).find('.work-approval-container .text-danger').remove();
									$('#' + tbodyId).find('.work-approval-container .btn-outline-success').each(function () {
										$(this).removeClass('btn-outline-success').addClass('btn-outline-danger').text('Reject');
									});
								}
							} else if (role === 'rejectOverallWork') {
								var escapedReason = $('<div>').text(reason).html();
								var newHtml = '<div class="badge badge-pill badge-danger badge-md mr-50 mb-50" style="cursor: pointer;" onclick="toggleOverallStatus(\'approve\', \'' + userId + '\', \'' + date + '\', this)" title="Click to change status to Approved">' +
									'Rejected <i class="feather icon-repeat" style="font-size: 11px;"></i>' +
									'</div>' +
									'<div class="d-inline-flex mt-25">' +
									'<button type="button" class="btn btn-sm btn-outline-success waves-effect" onclick="toggleOverallStatus(\'approve\', \'' + userId + '\', \'' + date + '\', this)" title="Change status to Approved" style="padding: 2px 8px; font-size: 11px;">' +
									'<i class="feather icon-check"></i> Approve' +
									'</button>' +
									'</div>' +
									'<div class="badge badge-light-danger mt-1 rejection-reason-text" style="white-space: normal; text-align: left;"><b>Reason:</b> ' + escapedReason + '</div><br>';
								if (container.length) {
									container.html(newHtml);
								} else {
									parentTd.find('.status-action-container').html(newHtml);
								}

								if (tbodyId) {
									$('#' + tbodyId).find('.work-approval-container .badge-success').each(function () {
										$(this).removeClass('badge-success').addClass('badge-danger').html('Rejected <i class="feather icon-repeat" style="font-size:10px;"></i>');
									});
									$('#' + tbodyId).find('.work-approval-container .btn-outline-danger').each(function () {
										$(this).removeClass('btn-outline-danger').addClass('btn-outline-success').text('Approve');
									});
								}
							}

							if (tbodyId) {
								$.post(window.location.href, reviewFilters, function (data) {
									var newDoc = new DOMParser().parseFromString(data, "text/html");
									var newTbody = newDoc.getElementById(tbodyId);
									if (newTbody) {
										$('#' + tbodyId).html(newTbody.innerHTML);
									}
								});
							}
						} else {
							Swal.fire('Error!', 'An error occurred: ' + result, 'error');
						}
					},
					error: function () {
						Swal.fire('Error!', 'Failed to communicate with server.', 'error');
					}
				});
			}
			function updateSlotStatus(platformName, rowId, slotNumber, status, btnElement) {
				if (status === 2) {
					Swal.fire({
						title: 'Reason for Rejection',
						input: 'textarea',
						inputPlaceholder: 'Type your reason here (optional)...',
						showCancelButton: true,
						confirmButtonText: 'Reject',
						allowOutsideClick: () => !Swal.isLoading()
					}).then((result) => {
						if (result.isConfirmed) {
							executeSlotUpdate(platformName, rowId, slotNumber, status, btnElement, result.value || '');
						}
					});
				} else {
					executeSlotUpdate(platformName, rowId, slotNumber, status, btnElement, '');
				}
			}

			function executeSlotUpdate(platformName, rowId, slotNumber, status, btnElement, reason) {
				var datastring = { role: 'updateSlotStatus', platformName: platformName, rowId: rowId, slotNumber: slotNumber, status: status, reason: reason };
				var reviewFilters = <?php echo json_encode(['selectEmployee' => isset($_POST['selectEmployee']) ? $_POST['selectEmployee'] : '', 'selectDate' => isset($_POST['selectDate']) ? $_POST['selectDate'] : ''], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
				var tbodyId = $(btnElement).closest('tbody').attr('id');
				$.ajax({
					url: "backendFilesFolders/workStatusBackend",
					type: "post",
					data: datastring,
					success: function (result) {
						if (result.trim() === "1") {
							Swal.fire({
								title: 'Success!',
								text: 'Slot status updated successfully.',
								icon: 'success',
								timer: 1500,
								showConfirmButton: false
							});

							var badgeHtml = '';
							if (status === 1) {
								badgeHtml = ' <span class="badge badge-sm badge-success" style="cursor: pointer;" onclick="updateSlotStatus(\'' + platformName + '\', \'' + rowId + '\', ' + slotNumber + ', 2, this)" title="Click to Reject slot">Approved <i class="feather icon-repeat" style="font-size:10px;"></i></span>' +
									' <div class="d-inline-flex ml-1"><button type="button" class="btn btn-sm btn-outline-danger" onclick="updateSlotStatus(\'' + platformName + '\', \'' + rowId + '\', ' + slotNumber + ', 2, this)" title="Reject slot" style="padding: 1px 6px; font-size: 11px;">Reject</button></div>';
							} else {
								badgeHtml = ' <span class="badge badge-sm badge-danger" style="cursor: pointer;" onclick="updateSlotStatus(\'' + platformName + '\', \'' + rowId + '\', ' + slotNumber + ', 1, this)" title="Click to Approve slot">Rejected <i class="feather icon-repeat" style="font-size:10px;"></i></span>' +
									' <div class="d-inline-flex ml-1"><button type="button" class="btn btn-sm btn-outline-success" onclick="updateSlotStatus(\'' + platformName + '\', \'' + rowId + '\', ' + slotNumber + ', 1, this)" title="Approve slot" style="padding: 1px 6px; font-size: 11px;">Approve</button></div>';
								if (reason && reason.trim() !== '') {
									badgeHtml += '<div class="mt-25 text-danger" style="font-size:10px; text-align:right;">Reason: ' + $('<div>').text(reason).html() + '</div>';
								}
							}
							$(btnElement).closest('.text-right').html(badgeHtml);

							if (tbodyId) {
								$.post(window.location.href, reviewFilters, function (data) {
									var newDoc = new DOMParser().parseFromString(data, "text/html");
									var newTbody = newDoc.getElementById(tbodyId);
									if (newTbody) {
										$('#' + tbodyId).html(newTbody.innerHTML);
									}
								});
							}
						} else {
							Swal.fire('Error!', 'Could not update slot: ' + result, 'error');
						}
					}
				});
			}
		</script>
	</body>

	</html>
	<?php
}
?>