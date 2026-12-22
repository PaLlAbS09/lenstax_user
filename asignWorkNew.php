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
			$mainPageName = "Asign Work";
			$subPageName = "Asign Work";
?> 
<!DOCTYPE html> 
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<title>ASign Work | Lenstax</title>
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
		<style>
			.employee-block { border-left: 5px solid #7367f0; margin-bottom: 2rem; padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 4px 20px 0 rgba(0,0,0,.05); }
			.schedule-block { background: #f8f8f8; padding: 15px; border-radius: 8px; height: 100%; }
			.slot-label { font-size: 11px; font-weight: bold; color: #7367f0; text-transform: uppercase; margin-bottom: 2px; display: block; }
			.employee-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ebe9f1; margin-bottom: 15px; padding-bottom: 10px; }
			.platform-badge { font-size: 10px; padding: 3px 8px; border-radius: 4px; background: #eee; color: #666; }
			.status-indicator { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
			.status-done { background-color: #28c76f; }
			.status-pending { background-color: #ff9f43; }
			.input-group-text { min-width: 100px; justify-content: center; font-weight: 600; font-size: 11px; }
			.bg-tomorrow { background: #f0f4f8; }
		</style>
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
					<section id="dashboard-ecommerce">
						<div class="row">
							<div class="col-12">
								<div class="card">
									<div class="card-content">
										<div class="table-responsive mt-1">
											<div class="color-indicator">
												<p><strong>Color Legend:</strong>
													<span class="badge badge-pill badge-light-info">Lenstax</span> |
													<span class="badge badge-pill badge-light-warning">Lenspedia</span> |
													<span class="badge badge-pill badge-light-danger">Lenspediamemes</span> |
													<span class="badge badge-pill badge-light-success">Purifylooks</span> |
													<span class="badge badge-pill badge-light-primary">Ticto</span> |
													<span class="badge badge-pill badge-light-tanmoy">Gaaoo</span> |
													<span class="badge badge-pill badge-light-secondary">Eveningdesk</span>
												</p>
											</div>
											<table class="table table-tanmoy table-bordered mb-0">
												<thead>
													<tr class="table-primary">
														<th>Details</th>
														<th>Target Date</th>
														<th>Work Assign For</th>
														<th>Work Details (Given by Admin)</th>
														<th>Tomorrow's Schedule (Uploaded Today)</th>
														<th>Work Details (Updated by System)</th>
														<th>Work Details (Updated by Employee)</th>
														<th>Work Schedule for Tomorrow</th>
														<th>Status of the Work (Updated by User)</th>
														<th>Status change (by Employee) date</th>
													</tr>
												</thead>
												<tbody>
													<?php
													if (!function_exists('parseWorkSlots')) {
														function parseWorkSlots($row, $field = 'work_details_by_employee') {
															$slots = ['slot1'=>'', 'slot2'=>'', 'slot3'=>'', 'slot4'=>'', 'slot5'=>''];
															
															// Prioritize individual columns only for default employee work field
															if ($field == 'work_details_by_employee' && isset($row['work_slot_1']) && !empty($row['work_slot_1'])) {
																return [
																	'slot1' => $row['work_slot_1'], 'slot2' => $row['work_slot_2'],
																	'slot3' => $row['work_slot_3'], 'slot4' => $row['work_slot_4'],
																	'slot5' => $row['work_slot_5']
																];
															}

															$text = isset($row[$field]) ? $row[$field] : '';
															$text = trim($text);
															if(empty($text)) return $slots;
															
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
															
															if($pos1 === false && $pos2 === false && $pos3 === false && $pos4 === false && $pos5 === false) {
																$slots['slot1'] = $text;
																return $slots;
															}
															
															$getPart = function($startStr, $nextPos, $text) {
																$startPos = strpos($text, $startStr);
																if($startPos === false) return '';
																$startPos += strlen($startStr);
																$val = ($nextPos === false) ? substr($text, $startPos) : substr($text, $startPos, $nextPos - $startPos);
																// Trim whitespace and the new slash separator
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

													$assignWorkCounter = 1;

													$dateToday = date('Y-m-d');
													$dateTmrw = date('Y-m-d', strtotime('+1 day'));
													$dateYest = date('Y-m-d', strtotime('-1 day'));
													$selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE'  and user_id='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
													while ($rowUser = mysqli_fetch_array($selectuser)) {
														$userId = $rowUser['user_id'];
														$userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];

														// Fetch In-Time for locking logic
														$formattedDateToday = date("d/m/Y");
														$selectAttendance = mysqli_query($conn, "SELECT in_time FROM master_attendance_punch_details WHERE employee_id='$userId' AND fetched_date='$formattedDateToday'");
														$rowAttendance = mysqli_fetch_assoc($selectAttendance);
														$inTime = $rowAttendance['in_time'] ?? '10:00:00';

														$now = time();
														$inTimeSeconds = strtotime($dateToday . ' ' . $inTime);
														// Locking calculation: In-Time + (Slot * 2 Hours) + 15 Minutes
														$isL1 = ($now > ($inTimeSeconds + (2 * 3600) + 900)) ? 'readonly' : '';
														$isL2 = ($now > ($inTimeSeconds + (4 * 3600) + 900)) ? 'readonly' : '';
														$isL3 = ($now > ($inTimeSeconds + (6 * 3600) + 900)) ? 'readonly' : '';
														$isL4 = ($now > ($inTimeSeconds + (8 * 3600) + 900)) ? 'readonly' : '';
														$isL5 = ($now > ($inTimeSeconds + (10 * 3600) + 900)) ? 'readonly' : '';

														// Fetch work details for Lenstax
														$selectWorkAssignForLenstax = mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForLenstax = mysqli_fetch_array($selectWorkAssignForLenstax);
														$rowYestLenstax = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM lenstax_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));
														$rowTmrwLenstax = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lenstax_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND status='1'"));
														$rowAdminTmrwLenstax = mysqli_fetch_assoc(mysqli_query($conn, "SELECT work_details_by_admin FROM lenstax_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND work_given_date='$dateToday'"));

														// Fetch work details for Lenspedia
														$selectWorkAssignForLenspedia = mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForLenspedia = mysqli_fetch_array($selectWorkAssignForLenspedia);
														$rowYestLenspedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM lenspedia_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));
														$rowTmrwLenspedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lenspedia_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND status='1'"));
														$rowAdminTmrwLenspedia = mysqli_fetch_assoc(mysqli_query($conn, "SELECT work_details_by_admin FROM lenspedia_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND work_given_date='$dateToday'"));

														// Fetch work details for Lenspediamemes
														$selectWorkAssignForLenspediamemes = mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForLenspediamemes = mysqli_fetch_array($selectWorkAssignForLenspediamemes);
														$rowYestLenspediaMemes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM lenspediamemes_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));
														$rowTmrwLenspediaMemes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lenspediamemes_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND status='1'"));
														$rowAdminTmrwLenspediaMemes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT work_details_by_admin FROM lenspediamemes_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND work_given_date='$dateToday'"));

														// Fetch work details for Purifylooks
														$selectWorkAssignForPurifylooks = mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForPurifylooks = mysqli_fetch_array($selectWorkAssignForPurifylooks);
														$rowYestPurifyLooks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM purifylooks_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));
														$rowTmrwPurifyLooks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM purifylooks_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND status='1'"));
														$rowAdminTmrwPurifyLooks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT work_details_by_admin FROM purifylooks_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND work_given_date='$dateToday'"));

														// Fetch work details for Ticto
														$selectWorkAssignForTicto = mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForTicto = mysqli_fetch_array($selectWorkAssignForTicto);
														$rowYestTicto = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM ticto_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));
														$rowTmrwTicto = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM ticto_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND status='1'"));
														$rowAdminTmrwTicto = mysqli_fetch_assoc(mysqli_query($conn, "SELECT work_details_by_admin FROM ticto_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND work_given_date='$dateToday'"));

														// Fetch work details for Gaaoo
														$selectWorkAssignForGaaoo = mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForGaaoo = mysqli_fetch_array($selectWorkAssignForGaaoo);
														$rowYestGaaoo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM gaaoo_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));
														$rowTmrwGaaoo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM gaaoo_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND status='1'"));
														$rowAdminTmrwGaaoo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT work_details_by_admin FROM gaaoo_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND work_given_date='$dateToday'"));

														// Fetch work details for Eveningdesk
														$selectWorkAssignForEveningdesk = mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='" . $userId . "' AND target_date='$dateToday' AND status='1' ORDER BY target_date DESC");
														$rowWorkAssignForEveningdesk = mysqli_fetch_array($selectWorkAssignForEveningdesk);
														$rowYestEveningdesk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tomorrow_schedule FROM eveningdesk_work_details_table WHERE assign_to='$userId' AND target_date='$dateYest' AND status='1'"));
														$rowTmrwEveningdesk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM eveningdesk_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND status='1'"));
														$rowAdminTmrwEveningdesk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT work_details_by_admin FROM eveningdesk_work_details_table WHERE assign_to='$userId' AND target_date='$dateTmrw' AND work_given_date='$dateToday'"));

														// Check if there is any work assigned in any of the tables
														// Check if there is any work assigned in any of the tables
														if (mysqli_num_rows($selectWorkAssignForLenstax) > 0 || mysqli_num_rows($selectWorkAssignForLenspedia) > 0 || mysqli_num_rows($selectWorkAssignForLenspediamemes) > 0 || mysqli_num_rows($selectWorkAssignForPurifylooks) > 0 || mysqli_num_rows($selectWorkAssignForTicto) > 0 || mysqli_num_rows($selectWorkAssignForGaaoo) > 0 || mysqli_num_rows($selectWorkAssignForEveningdesk) > 0) {

															// --- New Logic to Group Platforms by Status ---
															$workRecords = [
																'Lenstax' => $rowWorkAssignForLenstax,
																'Lenspedia' => $rowWorkAssignForLenspedia,
																'Lenspediamemes' => $rowWorkAssignForLenspediamemes,
																'Purifylooks' => $rowWorkAssignForPurifylooks,
																'Ticto' => $rowWorkAssignForTicto,
																'Gaaoo' => $rowWorkAssignForGaaoo,
																'Eveningdesk' => $rowWorkAssignForEveningdesk
															];

															$statusGroups = [
																'Approved' => [],
																'Rejected' => [],
																'Pending Approval' => [],
																'Pending Submission' => [],
															];

															foreach ($workRecords as $platform => $record) {
																if ($record) { // Check if a work record exists
																	switch ($record['work_status_approval']) {
																		case '1':
																			$statusGroups['Approved'][] = $platform;
																			break;
																		case '2':
																			$statusGroups['Rejected'][] = $platform;
																			break;
																		default: // work_status_approval is '0'
																			if ($record['work_status'] == '1') {
																				$statusGroups['Pending Approval'][] = $platform;
																			} else {
																				$statusGroups['Pending Submission'][] = $platform;
																			}
																			break;
																	}
																}
															}
															?>
															<tr>
																<td rowspan="7" class="table-secondary">
																	<?php
																	echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br><br><br>";

																	// Display the platforms for each status
																	if (!empty($statusGroups['Approved'])) {
																		echo "<div class='badge badge-pill badge-success badge-md mr-1 mb-1'>Approved: " . implode(', ', $statusGroups['Approved']) . "</div><br>";
																	}
																	if (!empty($statusGroups['Rejected'])) {
																		echo "<div class='badge badge-pill badge-danger badge-md mr-1 mb-1'>Rejected: " . implode(', ', $statusGroups['Rejected']) . "</div><br>";
																	}
																	if (!empty($statusGroups['Pending Approval'])) {
																		echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Approval: " . implode(', ', $statusGroups['Pending Approval']) . "</div><br>";
																	}
																	if (!empty($statusGroups['Pending Submission'])) {
																		echo "<div class='badge badge-pill badge-info badge-md mr-1 mb-1'>Pending Submission: " . implode(', ', $statusGroups['Pending Submission']) . "</div><br>";
																	}

																	if (!empty($statusGroups['Pending Submission'])) {
																		echo '<div class="mt-1"><b>Action:</b> Submit All Work</div>';
																	}
																	?>
																</td> <!-- Rowspan for employee ID -->


																<td rowspan="7" class="table-secondary"><?php echo date('d/m/Y'); ?>
																</td> <!-- Rowspan for target date -->

																<!-- Lenstax Work -->
																<?php
																if (mysqli_num_rows($selectWorkAssignForLenstax) > 0) {
																	?>
																	<td class="table-info">Lenstax</td>
																	<td class="table-info" style="width: 250px !important;">
																		<?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?>
																	</td>
																	<td class="table-info"><?php echo $rowYestLenstax['tomorrow_schedule'] ?? 'N/A'; ?></td>
																	<td class="table-info" style="width: 250px !important;">
																		<?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?>
																	</td>
																	<td class="table-info">
																		<?php
																		if ($rowWorkAssignForLenstax['work_status_approval'] == 0) {
																			$parsed = parseWorkSlots($rowWorkAssignForLenstax);
																			?>
																			<div class="work-slots-container" style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 1st 2 Hrs</span>
																					</div>
																				<textarea class="form-control" id="slot1_Lenstax<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL1; ?>><?php echo htmlspecialchars($parsed['slot1']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 2nd 2 Hrs</span>
																					</div>
																				<textarea class="form-control" id="slot2_Lenstax<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL2; ?>><?php echo htmlspecialchars($parsed['slot2']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 3rd 2 Hrs</span>
																					</div>
																				<textarea class="form-control" id="slot3_Lenstax<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL3; ?>><?php echo htmlspecialchars($parsed['slot3']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 4th 2 Hrs</span>
																					</div>
																				<textarea class="form-control" id="slot4_Lenstax<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL4; ?>><?php echo htmlspecialchars($parsed['slot4']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-dark text-white" style="width: 110px;"><i class="feather icon-file-text mr-1"></i> Summary</span>
																					</div>
																				<textarea class="form-control" id="slot5_Lenstax<?php echo $assignWorkCounter; ?>" rows="2" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL5; ?>><?php echo htmlspecialchars($parsed['slot5']); ?></textarea>
																				</div>
																				<textarea style="display:none;" id="workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>" name="workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForLenstax['work_details_by_employee']); ?></textarea>
																			</div>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenstax','workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>')">
																				<i class="feather icon-check"></i></button>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenstax','workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>')"><i
																					class="feather icon-x"></i></button>
																			<?php
																		} else {
																			echo $rowWorkAssignForLenstax['work_details_by_employee'];
																			echo nl2br(htmlspecialchars($rowWorkAssignForLenstax['work_details_by_employee']));
																		}
																		?>
																	</td>
																	<td class="table-info">
																		<?php if($rowWorkAssignForLenstax) { 
																			$parsedTmrw = parseWorkSlots($rowWorkAssignForLenstax, 'tomorrow_schedule');
																		?>
																		<div class="work-slots-container" style="width: 450px;">
																			<div class="input-group input-group-sm mb-1">
																				<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">1st 2 Hrs</span></div>
																				<textarea class="form-control" id="slot1_Lenstax<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot1']); ?></textarea>
																			</div>
																			<div class="input-group input-group-sm mb-1">
																				<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">2nd 2 Hrs</span></div>
																				<textarea class="form-control" id="slot2_Lenstax<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot2']); ?></textarea>
																			</div>
																			<div class="input-group input-group-sm mb-1">
																				<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">3rd 2 Hrs</span></div>
																				<textarea class="form-control" id="slot3_Lenstax<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot3']); ?></textarea>
																			</div>
																			<div class="input-group input-group-sm mb-1">
																				<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">4th 2 Hrs</span></div>
																				<textarea class="form-control" id="slot4_Lenstax<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot4']); ?></textarea>
																			</div>
																			<div class="input-group input-group-sm mb-1">
																				<div class="input-group-prepend"><span class="input-group-text bg-dark text-white" style="width: 110px;">Summary</span></div>
																				<textarea class="form-control" id="slot5_Lenstax<?php echo $assignWorkCounter; ?>_Tmrw" rows="2" oninput="compileWorkDetails('Lenstax', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot5']); ?></textarea>
																			</div>
																			<textarea style="display:none;" id="workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>_Tmrw" name="workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForLenstax['tomorrow_schedule']); ?></textarea>
																			<button type="button" class="btn btn-sm btn-primary btn-block mt-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenstax','workDetailsByEmployeeLenstax<?php echo $assignWorkCounter; ?>_Tmrw')">
																				<i class="feather icon-save"></i> Submit Plan</button>
																		</div>
																		<?php } else { ?>
																			<span class="badge badge-light-secondary">No record for today</span>
																		<?php } ?>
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
																		<?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?>
																	</td>
																	<td><?php echo $rowYestLenspedia['tomorrow_schedule'] ?? 'N/A'; ?></td>
																	<td style="width: 250px !important;">
																		<?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?>
																	</td>
																	<td>
																		<?php
																		if ($rowWorkAssignForLenspedia['work_status_approval'] == 0) {
																			$parsed = parseWorkSlots($rowWorkAssignForLenspedia);
																			?>
																			<div class="work-slots-container" style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 1st 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot1_Lenspedia<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL1; ?>><?php echo htmlspecialchars($parsed['slot1']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 2nd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot2_Lenspedia<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL2; ?>><?php echo htmlspecialchars($parsed['slot2']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 3rd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot3_Lenspedia<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL3; ?>><?php echo htmlspecialchars($parsed['slot3']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 4th 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot4_Lenspedia<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL4; ?>><?php echo htmlspecialchars($parsed['slot4']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-dark text-white" style="width: 110px;"><i class="feather icon-file-text mr-1"></i> Summary</span>
																					</div>
																			<textarea class="form-control" id="slot5_Lenspedia<?php echo $assignWorkCounter; ?>" rows="2" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL5; ?>><?php echo htmlspecialchars($parsed['slot5']); ?></textarea>
																				</div>
																				<textarea style="display:none;" id="workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>" name="workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_details_by_employee']); ?></textarea>
																			</div>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspedia','workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>')">
																				<i class="feather icon-check"></i></button>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspedia','workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>')"><i
																					class="feather icon-x"></i></button>
																			<?php
																		} else {
																			echo $rowWorkAssignForLenspedia['work_details_by_employee'];
																			echo nl2br(htmlspecialchars($rowWorkAssignForLenspedia['work_details_by_employee']));
																		}
																		?>
															</td>
															<td>
																<?php if($rowWorkAssignForLenspedia) { 
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForLenspedia, 'tomorrow_schedule');
																?>
																<div class="work-slots-container" style="width: 450px;">
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">1st 2 Hrs</span></div>
																		<textarea class="form-control" id="slot1_Lenspedia<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot1']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">2nd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot2_Lenspedia<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot2']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">3rd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot3_Lenspedia<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot3']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">4th 2 Hrs</span></div>
																		<textarea class="form-control" id="slot4_Lenspedia<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot4']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-dark text-white" style="width: 110px;">Summary</span></div>
																		<textarea class="form-control" id="slot5_Lenspedia<?php echo $assignWorkCounter; ?>_Tmrw" rows="2" oninput="compileWorkDetails('Lenspedia', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot5']); ?></textarea>
																	</div>
																	<textarea style="display:none;" id="workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>_Tmrw" name="workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForLenspedia['tomorrow_schedule']); ?></textarea>
																	<button type="button" class="btn btn-sm btn-primary btn-block mt-1 waves-effect waves-light"
																		onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspedia','workDetailsByEmployeeLenspedia<?php echo $assignWorkCounter; ?>_Tmrw')">
																		<i class="feather icon-save"></i> Submit Plan</button>
																</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
																		<?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?>
																	</td>
																	<td><?php echo $rowYestLenspediaMemes['tomorrow_schedule'] ?? 'N/A'; ?></td>
																	<td style="width: 250px !important;">
																		<?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?>
																	</td>
																	<td>
																		<?php
																		if ($rowWorkAssignForLenspediamemes['work_status_approval'] == 0) {
																			$parsed = parseWorkSlots($rowWorkAssignForLenspediamemes);
																			?>
																			<div class="work-slots-container" style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 1st 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot1_Lenspediamemes<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL1; ?>><?php echo htmlspecialchars($parsed['slot1']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 2nd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot2_Lenspediamemes<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL2; ?>><?php echo htmlspecialchars($parsed['slot2']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 3rd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot3_Lenspediamemes<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL3; ?>><?php echo htmlspecialchars($parsed['slot3']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 4th 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot4_Lenspediamemes<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL4; ?>><?php echo htmlspecialchars($parsed['slot4']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-dark text-white" style="width: 110px;"><i class="feather icon-file-text mr-1"></i> Summary</span>
																					</div>
																			<textarea class="form-control" id="slot5_Lenspediamemes<?php echo $assignWorkCounter; ?>" rows="2" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL5; ?>><?php echo htmlspecialchars($parsed['slot5']); ?></textarea>
																				</div>
																				<textarea style="display:none;" id="workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>" name="workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_details_by_employee']); ?></textarea>
																			</div>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspediamemes','workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>')">
																				<i class="feather icon-check"></i></button>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspediamemes','workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>')"><i
																					class="feather icon-x"></i></button>
																			<?php
																		} else {
																			echo $rowWorkAssignForLenspediamemes['work_details_by_employee'];
																			echo nl2br(htmlspecialchars($rowWorkAssignForLenspediamemes['work_details_by_employee']));
																		}
																		?>
															</td>
															<td>
																<?php if($rowWorkAssignForLenspediamemes) { 
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForLenspediamemes, 'tomorrow_schedule');
																?>
																<div class="work-slots-container" style="width: 450px;">
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">1st 2 Hrs</span></div>
																		<textarea class="form-control" id="slot1_Lenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot1']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">2nd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot2_Lenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot2']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">3rd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot3_Lenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot3']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">4th 2 Hrs</span></div>
																		<textarea class="form-control" id="slot4_Lenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot4']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-dark text-white" style="width: 110px;">Summary</span></div>
																		<textarea class="form-control" id="slot5_Lenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw" rows="2" oninput="compileWorkDetails('Lenspediamemes', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot5']); ?></textarea>
																	</div>
																	<textarea style="display:none;" id="workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw" name="workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['tomorrow_schedule']); ?></textarea>
																	<button type="button" class="btn btn-sm btn-primary btn-block mt-1 waves-effect waves-light"
																		onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Lenspediamemes','workDetailsByEmployeeLenspediamemes<?php echo $assignWorkCounter; ?>_Tmrw')">
																		<i class="feather icon-save"></i> Submit Plan</button>
																</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
																		<?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?>
																	</td>
																	<td><?php echo $rowYestPurifyLooks['tomorrow_schedule'] ?? 'N/A'; ?></td>
																	<td style="width: 250px !important;">
																		<?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?>
																	</td>
																	<td>
																		<?php
																		if ($rowWorkAssignForPurifylooks['work_status_approval'] == 0) {
																			$parsed = parseWorkSlots($rowWorkAssignForPurifylooks);
																			?>
																			<div class="work-slots-container" style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 1st 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot1_PurifyLooks<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('PurifyLooks', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL1; ?>><?php echo htmlspecialchars($parsed['slot1']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 2nd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot2_PurifyLooks<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('PurifyLooks', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL2; ?>><?php echo htmlspecialchars($parsed['slot2']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 3rd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot3_PurifyLooks<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('PurifyLooks', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL3; ?>><?php echo htmlspecialchars($parsed['slot3']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 4th 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot4_PurifyLooks<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('PurifyLooks', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL4; ?>><?php echo htmlspecialchars($parsed['slot4']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-dark text-white" style="width: 110px;"><i class="feather icon-file-text mr-1"></i> Summary</span>
																					</div>
																			<textarea class="form-control" id="slot5_PurifyLooks<?php echo $assignWorkCounter; ?>" rows="2" oninput="compileWorkDetails('PurifyLooks', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL5; ?>><?php echo htmlspecialchars($parsed['slot5']); ?></textarea>
																				</div>
																				<textarea style="display:none;" id="workDetailsByEmployeePurifyLooks<?php echo $assignWorkCounter; ?>" name="workDetailsByEmployeePurifyLooks<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_details_by_employee']); ?></textarea>
																			</div>

																			<button type="button"
																				class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','PurifyLooks','workDetailsByEmployeePurifyLooks<?php echo $assignWorkCounter; ?>')">
																				<i class="feather icon-check"></i></button>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','PurifyLooks','workDetailsByEmployeePurifyLooks<?php echo $assignWorkCounter; ?>')"><i
																					class="feather icon-x"></i></button>
																			<?php
																		} else {
																			echo $rowWorkAssignForPurifylooks['work_details_by_employee'];
																			echo nl2br(htmlspecialchars($rowWorkAssignForPurifylooks['work_details_by_employee']));
																		}
																		?>
															</td>
															<td>
																<?php if($rowWorkAssignForPurifylooks) { 
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForPurifylooks, 'tomorrow_schedule');
																?>
																<div class="work-slots-container" style="width: 450px;">
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">1st 2 Hrs</span></div>
																		<textarea class="form-control" id="slot1_Purifylooks<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Purifylooks', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot1']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">2nd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot2_Purifylooks<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Purifylooks', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot2']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">3rd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot3_Purifylooks<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Purifylooks', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot3']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">4th 2 Hrs</span></div>
																		<textarea class="form-control" id="slot4_Purifylooks<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Purifylooks', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot4']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-dark text-white" style="width: 110px;">Summary</span></div>
																		<textarea class="form-control" id="slot5_Purifylooks<?php echo $assignWorkCounter; ?>_Tmrw" rows="2" oninput="compileWorkDetails('Purifylooks', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot5']); ?></textarea>
																	</div>
																	<textarea style="display:none;" id="workDetailsByEmployeePurifylooks<?php echo $assignWorkCounter; ?>_Tmrw" name="workDetailsByEmployeePurifylooks<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForPurifylooks['tomorrow_schedule']); ?></textarea>
																	<button type="button" class="btn btn-sm btn-primary btn-block mt-1 waves-effect waves-light"
																		onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Purifylooks','workDetailsByEmployeePurifylooks<?php echo $assignWorkCounter; ?>_Tmrw')">
																		<i class="feather icon-save"></i> Submit Plan</button>
																</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
																		<?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?>
																	</td>
																	<td><?php echo $rowYestTicto['tomorrow_schedule'] ?? 'N/A'; ?></td>
																	<td style="width: 250px !important;">
																		<?php echo $rowWorkAssignForTicto['work_details_by_api']; ?>
																	</td>
																	<td>
																		<?php
																		if ($rowWorkAssignForTicto['work_status_approval'] == 0) {
																			$parsed = parseWorkSlots($rowWorkAssignForTicto);
																			?>
																			<div class="work-slots-container" style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 1st 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot1_Ticto<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL1; ?>><?php echo htmlspecialchars($parsed['slot1']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 2nd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot2_Ticto<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL2; ?>><?php echo htmlspecialchars($parsed['slot2']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 3rd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot3_Ticto<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL3; ?>><?php echo htmlspecialchars($parsed['slot3']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 4th 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot4_Ticto<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL4; ?>><?php echo htmlspecialchars($parsed['slot4']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-dark text-white" style="width: 110px;"><i class="feather icon-file-text mr-1"></i> Summary</span>
																					</div>
																			<textarea class="form-control" id="slot5_Ticto<?php echo $assignWorkCounter; ?>" rows="2" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL5; ?>><?php echo htmlspecialchars($parsed['slot5']); ?></textarea>
																				</div>
																				<textarea style="display:none;" id="workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>" name="workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForTicto['work_details_by_employee']); ?></textarea>
																			</div>

																			<button type="button"
																				class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Ticto','workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>')">
																				<i class="feather icon-check"></i></button>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Ticto','workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>')"><i
																					class="feather icon-x"></i></button>
																			<?php
																		} else {
																			echo $rowWorkAssignForTicto['work_details_by_employee'];
																			echo nl2br(htmlspecialchars($rowWorkAssignForTicto['work_details_by_employee']));
																		}
																		?>
															</td>
															<td>
																<?php if($rowWorkAssignForTicto) { 
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForTicto, 'tomorrow_schedule');
																?>
																<div class="work-slots-container" style="width: 450px;">
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">1st 2 Hrs</span></div>
																		<textarea class="form-control" id="slot1_Ticto<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot1']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">2nd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot2_Ticto<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot2']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">3rd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot3_Ticto<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot3']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">4th 2 Hrs</span></div>
																		<textarea class="form-control" id="slot4_Ticto<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot4']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-dark text-white" style="width: 110px;">Summary</span></div>
																		<textarea class="form-control" id="slot5_Ticto<?php echo $assignWorkCounter; ?>_Tmrw" rows="2" oninput="compileWorkDetails('Ticto', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot5']); ?></textarea>
																	</div>
																	<textarea style="display:none;" id="workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>_Tmrw" name="workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForTicto['tomorrow_schedule']); ?></textarea>
																	<button type="button" class="btn btn-sm btn-primary btn-block mt-1 waves-effect waves-light"
																		onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Ticto','workDetailsByEmployeeTicto<?php echo $assignWorkCounter; ?>_Tmrw')">
																		<i class="feather icon-save"></i> Submit Plan</button>
																</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
																		<?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?>
																	</td>
																	<td><?php echo $rowYestGaaoo['tomorrow_schedule'] ?? 'N/A'; ?></td>
																	<td style="width: 250px !important;">
																		<?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?>
																	</td>
																	<td>
																		<?php
																		if ($rowWorkAssignForGaaoo['work_status_approval'] == 0) {
																			$parsed = parseWorkSlots($rowWorkAssignForGaaoo);
																			?>
																			<div class="work-slots-container" style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 1st 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot1_Gaaoo<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL1; ?>><?php echo htmlspecialchars($parsed['slot1']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 2nd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot2_Gaaoo<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL2; ?>><?php echo htmlspecialchars($parsed['slot2']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 3rd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot3_Gaaoo<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL3; ?>><?php echo htmlspecialchars($parsed['slot3']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 4th 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot4_Gaaoo<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL4; ?>><?php echo htmlspecialchars($parsed['slot4']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-dark text-white" style="width: 110px;"><i class="feather icon-file-text mr-1"></i> Summary</span>
																					</div>
																			<textarea class="form-control" id="slot5_Gaaoo<?php echo $assignWorkCounter; ?>" rows="2" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL5; ?>><?php echo htmlspecialchars($parsed['slot5']); ?></textarea>
																				</div>
																				<textarea style="display:none;" id="workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>" name="workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_details_by_employee']); ?></textarea>
																			</div>

																			<button type="button"
																				class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Gaaoo','workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>')">
																				<i class="feather icon-check"></i></button>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Gaaoo','workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>')"><i
																					class="feather icon-x"></i></button>
																			<?php
																		} else {
																			echo $rowWorkAssignForGaaoo['work_details_by_employee'];
																			echo nl2br(htmlspecialchars($rowWorkAssignForGaaoo['work_details_by_employee']));
																		}
																		?>
															</td>
															<td>
																<?php if($rowWorkAssignForGaaoo) { 
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForGaaoo, 'tomorrow_schedule');
																?>
																<div class="work-slots-container" style="width: 450px;">
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">1st 2 Hrs</span></div>
																		<textarea class="form-control" id="slot1_Gaaoo<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot1']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">2nd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot2_Gaaoo<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot2']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">3rd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot3_Gaaoo<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot3']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">4th 2 Hrs</span></div>
																		<textarea class="form-control" id="slot4_Gaaoo<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot4']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-dark text-white" style="width: 110px;">Summary</span></div>
																		<textarea class="form-control" id="slot5_Gaaoo<?php echo $assignWorkCounter; ?>_Tmrw" rows="2" oninput="compileWorkDetails('Gaaoo', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot5']); ?></textarea>
																	</div>
																	<textarea style="display:none;" id="workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>_Tmrw" name="workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForGaaoo['tomorrow_schedule']); ?></textarea>
																	<button type="button" class="btn btn-sm btn-primary btn-block mt-1 waves-effect waves-light"
																		onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Gaaoo','workDetailsByEmployeeGaaoo<?php echo $assignWorkCounter; ?>_Tmrw')">
																		<i class="feather icon-save"></i> Submit Plan</button>
																</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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
																		<?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?>
																	</td>
																	<td><?php echo $rowYestEveningdesk['tomorrow_schedule'] ?? 'N/A'; ?></td>
																	<td style="width: 250px !important;">
																		<?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?>
																	</td>
																	<td>
																		<?php
																		if ($rowWorkAssignForEveningdesk['work_status_approval'] == 0) {
																			$parsed = parseWorkSlots($rowWorkAssignForEveningdesk);
																			?>
																			<div class="work-slots-container" style="width: 450px; text-align: left; background: rgba(0,0,0,0.02); padding: 10px; border-radius: 8px;">
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 1st 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot1_Eveningdesk<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL1; ?>><?php echo htmlspecialchars($parsed['slot1']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 2nd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot2_Eveningdesk<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL2; ?>><?php echo htmlspecialchars($parsed['slot2']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 3rd 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot3_Eveningdesk<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL3; ?>><?php echo htmlspecialchars($parsed['slot3']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-primary text-white" style="width: 110px;"><i class="feather icon-clock mr-1"></i> 4th 2 Hrs</span>
																					</div>
																			<textarea class="form-control" id="slot4_Eveningdesk<?php echo $assignWorkCounter; ?>" rows="1" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL4; ?>><?php echo htmlspecialchars($parsed['slot4']); ?></textarea>
																				</div>
																				<div class="input-group input-group-sm mb-1 shadow-sm">
																					<div class="input-group-prepend">
																						<span class="input-group-text bg-dark text-white" style="width: 110px;"><i class="feather icon-file-text mr-1"></i> Summary</span>
																					</div>
																			<textarea class="form-control" id="slot5_Eveningdesk<?php echo $assignWorkCounter; ?>" rows="2" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>')" <?php echo $isL5; ?>><?php echo htmlspecialchars($parsed['slot5']); ?></textarea>
																				</div>
																				<textarea style="display:none;" id="workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>" name="workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>"><?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_details_by_employee']); ?></textarea>
																			</div>

																			<button type="button"
																				class="btn btn-icon rounded-circle btn-success mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','completeWork','<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Eveningdesk','workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>')">
																				<i class="feather icon-check"></i></button>
																			<button type="button"
																				class="btn btn-icon rounded-circle btn-danger mr-1 mb-1 waves-effect waves-light"
																				onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>','notCompleteWork','<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Eveningdesk','workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>')"><i
																					class="feather icon-x"></i></button>
																			<?php
																		} else {
																			echo $rowWorkAssignForEveningdesk['work_details_by_employee'];
																			echo nl2br(htmlspecialchars($rowWorkAssignForEveningdesk['work_details_by_employee']));
																		}
																		?>
															</td>
															<td>
																<?php if($rowWorkAssignForEveningdesk) { 
																	$parsedTmrw = parseWorkSlots($rowWorkAssignForEveningdesk, 'tomorrow_schedule');
																?>
																<div class="work-slots-container" style="width: 450px;">
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">1st 2 Hrs</span></div>
																		<textarea class="form-control" id="slot1_Eveningdesk<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot1']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">2nd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot2_Eveningdesk<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot2']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">3rd 2 Hrs</span></div>
																		<textarea class="form-control" id="slot3_Eveningdesk<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot3']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-info text-white" style="width: 110px;">4th 2 Hrs</span></div>
																		<textarea class="form-control" id="slot4_Eveningdesk<?php echo $assignWorkCounter; ?>_Tmrw" rows="1" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot4']); ?></textarea>
																	</div>
																	<div class="input-group input-group-sm mb-1">
																		<div class="input-group-prepend"><span class="input-group-text bg-dark text-white" style="width: 110px;">Summary</span></div>
																		<textarea class="form-control" id="slot5_Eveningdesk<?php echo $assignWorkCounter; ?>_Tmrw" rows="2" oninput="compileWorkDetails('Eveningdesk', '<?php echo $assignWorkCounter; ?>_Tmrw')"><?php echo htmlspecialchars($parsedTmrw['slot5']); ?></textarea>
																	</div>
																	<textarea style="display:none;" id="workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>_Tmrw" name="workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>_Tmrw"><?php echo htmlspecialchars($rowWorkAssignForEveningdesk['tomorrow_schedule']); ?></textarea>
																	<button type="button" class="btn btn-sm btn-primary btn-block mt-1 waves-effect waves-light"
																		onclick="updateWorkStatus('<?php echo $assignWorkCounter; ?>_Tmrw','submitTomorrowPlan','<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>','<?php echo $function->dataEncryption($userId); ?>','Eveningdesk','workDetailsByEmployeeEveningdesk<?php echo $assignWorkCounter; ?>_Tmrw')">
																		<i class="feather icon-save"></i> Submit Plan</button>
																</div>
																<?php } else { ?>
																	<span class="badge badge-light-secondary">No record for today</span>
																<?php } ?>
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

															<?php
															$assignWorkCounter++;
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
			function compileWorkDetails(platform, counter) {
				let slot1 = document.getElementById('slot1_' + platform + counter).value.trim();
				let slot2 = document.getElementById('slot2_' + platform + counter).value.trim();
				let slot3 = document.getElementById('slot3_' + platform + counter).value.trim();
				let slot4 = document.getElementById('slot4_' + platform + counter).value.trim();
				let slot5 = document.getElementById('slot5_' + platform + counter).value.trim();
				
				let parts = [];
				if(slot1) parts.push("1st 2 Hours: " + slot1);
				if(slot2) parts.push("2nd 2 Hours: " + slot2);
				if(slot3) parts.push("3rd 2 Hours: " + slot3);
				if(slot4) parts.push("4th 2 Hours: " + slot4);
				if(slot5) parts.push("Final Summary: " + slot5);
				
				document.getElementById('workDetailsByEmployee' + platform + counter).value = parts.join(' / ');
			}

			function updateWorkStatus(counter, statusRole, valueId, userId, platformName, workDetailsId) {
				let workDetails = document.getElementById(workDetailsId).value;
				let s1 = document.getElementById('slot1_' + platformName + counter).value;
				let s2 = document.getElementById('slot2_' + platformName + counter).value;
				let s3 = document.getElementById('slot3_' + platformName + counter).value;
				let s4 = document.getElementById('slot4_' + platformName + counter).value;
				let s5 = document.getElementById('slot5_' + platformName + counter).value;

				let datastring = "statusRole=" + statusRole + "&valueId=" + valueId + "&userId=" + userId + "&platformName=" + platformName + "&workDetails=" + encodeURIComponent(workDetails) + "&work_slot_1=" + encodeURIComponent(s1) + "&work_slot_2=" + encodeURIComponent(s2) + "&work_slot_3=" + encodeURIComponent(s3) + "&work_slot_4=" + encodeURIComponent(s4) + "&work_slot_5=" + encodeURIComponent(s5);

				$.ajax({
					url: "backendFilesFolders/assignWorkBackend",
					type: "post",
					data: datastring,
					success: function(result) {
						alert(result);
						location.reload();
					}
				});
			}

			function submitTomorrowSchedule(userId) {
				const form = document.getElementById('tmrwForm_' + userId);
				const formData = new FormData(form);
				formData.append('userId', userId);
				formData.append('role', 'submitTomorrowSchedule');

				$.ajax({
					url: "backendFilesFolders/workStatusBackend",
					type: "POST",
					data: Object.fromEntries(formData),
					success: function(result) {
						if(result.trim() == "1") {
							alert("Schedule submitted successfully for tomorrow!");
							location.reload();
						} else {
							alert("Error: " + result);
						}
					}
				});
			}

			function approveOrganization(x)
			{
				if(confirm("Are You Sure You Want To Approve?"))
				{
					valueId = document.getElementById("valueId"+x).value;
					var datastring="statusRole=approveOrganizationbyAdmin&valueId="+valueId;  
					$.ajax({
						url: "backendFilesFolders/updateStatusOrganization",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
				}
			}
			function declineOrganization(x)
			{
				if(confirm("Are You Sure You Want To Approve?"))
				{
					valueId = document.getElementById("valueId"+x).value;
					var datastring="statusRole=declineOrganizationbyAdmin&valueId="+valueId;
					$.ajax({
						url: "backendFilesFolders/updateStatusOrganization",
						type:"post",
						catch:false,
						data:datastring,
						success: function(result)
						{
							alert(result); 
							location.reload();
						}
					});
				}
			}
			function updateManager(x)
			{
				var managerId = $('#selectManager'+x).val(); 
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateDedicatedManager",
					data:'managerId='+managerId+'&org_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						location.reload();
					}
				});
			}
			function updateRelationshipManager(x)
			{
				var managerId = $('#selectRelationshipManager'+x).val(); 
				$.ajax({
					type: "POST",
					url: "backendFilesFolders/updateRelationshipManager",
					data:'managerId='+managerId+'&org_id='+x,
					success: function(data)
					{
						alert("Updated Successfully...");
						location.reload();
					}
				});
			}
		</script>
	</body>
</html> 
<?php
	}
?> 