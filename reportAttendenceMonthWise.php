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
        $mainPageName = "Report Boat";
		$subPageName = "Attendance Report";

        $month = $function->dataDecryption($_GET["month"]);
        $year = $function->dataDecryption($_GET["year"]);
        $userid = $function->dataDecryption($_GET["userid"]);
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="Lenstax">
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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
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
					<section class="basic-select2">
						<div class="row match-height">
							<div class="col-md-12 col-12">
								<div class="card">
									<div class="card-header">
										<?php
											$selectUser = mysqli_query($conn, "select * from user_table where user_id='".$userid."'");
											$rowUser = mysqli_fetch_array($selectUser);

											$userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

											$monthName = date("F", mktime(0, 0, 0, $month, 1));
										?>
										<h4 class="card-title">Attendance Report of <b class="text-info"><?php echo ucwords(strtolower($userFullName)); ?></b> for <b class="text-info"><?php echo $monthName.", ".$year?></b></h4>
									</div> 
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table class="table table-striped dataex-html5-selectors">
													<thead>
														<tr>															
															<th>Date</th>
															<th>Employee ID</th>
															<th>Branch Name</th>
															<th>Employee Name</th>
															<th>Intime</th>
															<th>Break Start Time</th>
															<th>Break End Time</th>
															<th>Break Duration</th>
															<th>Out Time</th>
															<th>Work Hour</th>
															<th>Over Time</th>
														</tr>
													</thead>
													<tbody>
													<?php
                                                        $selectBranch = mysqli_query($conn,"select * from branch_details where branch_id='".$rowUser['branch_id']."'");
                                                        $rowBranch = mysqli_fetch_array($selectBranch);
                                                        $branchName = $rowBranch['branch_name'];

                                                        $currentMonth = (int)($month ?? date('m'));
                                                        $currentYear  = (int)($year  ?? date('Y'));
                                                        

                                                        // Build a date for the 1st of the SELECTED month
                                                        $dtSelected = DateTime::createFromFormat('Y-m-d', sprintf('%04d-%02d-01', $currentYear, $currentMonth));

                                                        /* ---------- Selected month first/last ---------- */
                                                        $selectedFirstYmd = $dtSelected->format('Y-m-01'); // e.g. 2025-10-01
                                                        $selectedLastYmd  = $dtSelected->format('Y-m-t');  // e.g. 2025-10-31

                                                        $fetchedFirstDate = date('Y-m-d', strtotime($selectedFirstYmd)); // "01/10/2025"
                                                        $fetchedLastDate  = date('Y-m-d', strtotime($selectedLastYmd));  // "31/10/2025"

														 // Move to the PREVIOUS month
                                                        $dtPrev = (clone $dtSelected)->modify('-1 month');

                                                        // First/last day of the previous month (ISO)
                                                        $prevFirstYmd = $dtPrev->format('Y-m-01');   // e.g. "2025-09-01"
                                                        $prevLastYmd  = $dtPrev->format('Y-m-t');    // e.g. "2025-09-30"

														// Previous Month rest Time		
														$selectpreviousMonthPunchDetails = mysqli_query($conn,"SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userid."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') <= STR_TO_DATE('".$prevLastYmd."', '%Y-%m-%d') AND ((TIME(in_time) <  '11:00:00' AND TIME(work_time) >= '08:00:00')OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) <= '12:00:00' AND TIME(work_time) >= '09:00:00')OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00'))");
														
														$totalPreviousMonthRestOverTimeSeconds = 0;
														while ($rowPreviousMonthPunchDetails = mysqli_fetch_assoc($selectpreviousMonthPunchDetails)) 
														{
															//rest over time
															$previousMonthRestOverTime = $rowPreviousMonthPunchDetails['rest_over_time'];                   // "HH:MM" or "HH:MM:SS"
															if ($previousMonthRestOverTime && $previousMonthRestOverTime !== '00:00' && $previousMonthRestOverTime !== '00:00:00') 
															{
																$parts = array_map('intval', explode(':', $previousMonthRestOverTime));
																// normalize to [h, m, s]
																$previousMOnthRestOverTimeHour = $parts[0] ?? 0;
																$previousMOnthRestOverTimeMinutes = $parts[1] ?? 0;
																$previousMOnthRestOverTimeSecond = $parts[2] ?? 0;
																$totalPreviousMonthRestOverTimeSeconds += $previousMOnthRestOverTimeHour*3600 + $previousMOnthRestOverTimeMinutes*60 + $previousMOnthRestOverTimeSecond;
															}
														}
														// Previous Month Rest Over Time
														$previousMonthRestOverTimeHours   = floor($totalPreviousMonthRestOverTimeSeconds / 3600);
														$previousMonthRestOverTimeMinutes = floor(($totalPreviousMonthRestOverTimeSeconds % 3600) / 60);
														$previousMonthRestOverTimeSeconds = $totalPreviousMonthRestOverTimeSeconds % 60;

														$totalPreviousMonthRestOverTime = sprintf('%02d:%02d:%02d', $previousMonthRestOverTimeHours, $previousMonthRestOverTimeMinutes, $previousMonthRestOverTimeSeconds);
														list($previousMonthRestOverTimeHours, $previousMonthRestOverTimeMinutes, $previousMonthRestOverTimeSeconds) = explode(':', $totalPreviousMonthRestOverTime);
														
														// Present Month rest Time		
														$selectPresentMonthPunchDetails = mysqli_query($conn,"SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userid."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN STR_TO_DATE('".$fetchedFirstDate."', '%Y-%m-%d') AND STR_TO_DATE('".$fetchedLastDate."', '%Y-%m-%d') AND ((TIME(in_time) <  '11:00:00' AND TIME(work_time) >= '08:00:00')OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '13:00:00' AND TIME(work_time) >= '09:00:00')OR (TIME(in_time) >= '13:00:00' AND TIME(in_time) < '15:00:00' AND TIME(work_time) >= '08:00:00'))");
														
														$totalPresentMonthRestOverTimeSeconds = 0;
														while ($rowPresentMonthPunchDetails = mysqli_fetch_assoc($selectPresentMonthPunchDetails)) 
														{
															//rest over time
															$presentMonthRestOverTime = $rowPresentMonthPunchDetails['rest_over_time'];                   // "HH:MM" or "HH:MM:SS"
															if ($presentMonthRestOverTime && $presentMonthRestOverTime !== '00:00' && $presentMonthRestOverTime !== '00:00:00') 
															{
																$parts = array_map('intval', explode(':', $presentMonthRestOverTime));
																// normalize to [h, m, s]
																$presentMOnthRestOverTimeHour = $parts[0] ?? 0;
																$presentMOnthRestOverTimeMinutes = $parts[1] ?? 0;
																$presentMOnthRestOverTimeSecond = $parts[2] ?? 0;
																$totalPresentMonthRestOverTimeSeconds += $presentMOnthRestOverTimeHour*3600 + $presentMOnthRestOverTimeMinutes*60 + $presentMOnthRestOverTimeSecond;
															}
														}
														// Present Month Rest Over Time
														$presentMonthRestOverTimeHours   = floor($totalPresentMonthRestOverTimeSeconds / 3600);
														$presentMonthRestOverTimeMinutes = floor(($totalPresentMonthRestOverTimeSeconds % 3600) / 60);
														$presentMonthRestOverTimeSeconds = $totalPresentMonthRestOverTimeSeconds % 60;

														$totalPresentMonthRestOverTime = sprintf('%02d:%02d:%02d', $presentMonthRestOverTimeHours, $presentMonthRestOverTimeMinutes, $presentMonthRestOverTimeSeconds);
														list($presentMonthRestOverTimeHours, $presentMonthRestOverTimeMinutes, $presentMonthRestOverTimeSeconds) = explode(':', $totalPresentMonthRestOverTime);
																												
														$notCompletedDates = [];
														$selectWorkNotCompleteDetails = mysqli_query($conn,"SELECT target_date AS date_notcompleted_work FROM (SELECT DISTINCT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenstax_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM ticto_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM eveningdesk_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM revobin_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM solardharti_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM floorsathi_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM chakraplus_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM wheelslap_work_details_table WHERE assign_to = '".$userid."' AND work_status_approval != '1') AS notcompleted_days WHERE target_date BETWEEN '".$selectedFirstYmd."' AND '".$selectedLastYmd."'");
														while($rowWorkNotCompleteDetails = mysqli_fetch_array($selectWorkNotCompleteDetails))
														{
															$notCompletedDates[] = date('Y-m-d', strtotime($rowWorkNotCompleteDetails['date_notcompleted_work']));
														}

														$pendingDates = [];
														$selectWorkPendingDetails = mysqli_query($conn,"SELECT target_date AS date_pending_work FROM (SELECT DISTINCT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM lenstax_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM ticto_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM eveningdesk_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM revobin_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM solardharti_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM floorsathi_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM chakraplus_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0' UNION SELECT DISTINCT target_date FROM wheelslap_work_details_table WHERE assign_to = '".$userid."' AND work_status = '1' AND work_status_approval = '0') AS pending_days WHERE target_date BETWEEN '".$selectedFirstYmd."' AND '".$selectedLastYmd."'");
														while($rowWorkPendingDetails = mysqli_fetch_array($selectWorkPendingDetails))
														{
															$pendingDates[] = date('Y-m-d', strtotime($rowWorkPendingDetails['date_pending_work']));
														}
														$selectPunchDetails = mysqli_query($conn,"select * from master_attendance_punch_details where employee_id='".$userid."' and STR_TO_DATE(fetched_date, '%d/%m/%Y') >= '".$fetchedFirstDate."' and STR_TO_DATE(fetched_date, '%d/%m/%Y') <= '".$fetchedLastDate."' order by fetched_date asc");
														$totalPresentDays = mysqli_num_rows($selectPunchDetails);
                                                        if($totalPresentDays > 0)
                                                        {
															$totalSeconds = 0;
                                                            while($rowPunchDetails = mysqli_fetch_array($selectPunchDetails))
                                                            {
																$val = $rowPunchDetails['rest_over_time'];  // e.g. "02:30" or "02:30:00" or maybe "2.5"

																if (strpos($val, ':') !== false) 
																{
																	// Handle "HH:MM" or "HH:MM:SS"
																	$parts = explode(':', $val);
																	$h = (int)($parts[0] ?? 0);
																	$m = (int)($parts[1] ?? 0);
																	$s = (int)($parts[2] ?? 0);
																	$totalSeconds += $h * 3600 + $m * 60 + $s;
																} 
																else 
																{
																	// Handle decimal hours like "2.5"
																	$totalSeconds += (float)$val * 3600;
																}

																$hours   = floor($totalSeconds / 3600);
																$minutes = floor(($totalSeconds % 3600) / 60);


                                                                $time = $rowPunchDetails['work_time']; // e.g. "08:06"
                                                                list($hour, $minute) = explode(':', $time);

                                                                // ---- Parse IN time robustly (supports "H:i" and "h:i A"/"g:i A") ----
                                                                $inRaw = trim($rowPunchDetails['in_time']);
                                                                $inDt  = DateTime::createFromFormat('H:i', $inRaw)
                                                                    ?: DateTime::createFromFormat('h:i A', $inRaw)
                                                                    ?: DateTime::createFromFormat('g:i A', $inRaw);

                                                                $expectedHours = 8; // baseline
                                                                $inTimeRedZone = false;
                                                                if ($inDt) 
																{
                                                                    $inHour   = (int)$inDt->format('G'); // 0-23
                                                                    $inMinute = (int)$inDt->format('i');
                                                                    $inTotal  = $inHour * 60 + $inMinute;

                                                                    // Check 12:00 PM to 01:30 PM
                                                                    if ($inTotal >= 720 && $inTotal < 810) {
                                                                        $inTimeRedZone = true;
                                                                    }

                                                                    // < 11:00  => 8h
                                                                    if ($inTotal < 11 * 60) 
																	{
                                                                        $expectedHours = 8;
                                                                    }
                                                                    // 11:00–12:59 => 9h  (interpreting your "11am to 12 am" as noon)
                                                                    elseif ($inTotal >= 11 * 60 && $inTotal < 12 * 60) 
																	{
                                                                        $expectedHours = 9;
                                                                    }
                                                                    // 14:00–14:59 => 8h
                                                                    elseif ($inTotal >= (13 * 60 + 30) && $inTotal < 15 * 60) 
																	{
                                                                        $expectedHours = 8;
                                                                    }
                                                                    // else keep baseline 8h
                                                                }

                                                                // ---- Compare actual work time with expected ----
                                                                $workMinutes   = ((int)$hour) * 60 + ((int)$minute);
                                                                $meetsExpected = ($workMinutes >= $expectedHours * 60);
																$fetchedDate = $rowPunchDetails['fetched_date']; 
																$formattedFetchedDate = DateTime::createFromFormat('d/m/Y', $fetchedDate)->format('Y-m-d');
                                                                
																if (in_array($formattedFetchedDate, $pendingDates)) 
																{
																	$color = '#f8eea6ff'; // A light yellow for warning
																} 
																else if (in_array($formattedFetchedDate, $notCompletedDates)) 
																{
																	$color = '#ffbbbbff'; // Red for not completed
																} 
																else if ($inTimeRedZone)
																{
																	$color = '#ffbbbbff'; // Red for 12:00 PM - 01:30 PM
																}
																else 
																{
																	$color = $meetsExpected ? '#c8fbc5ff' : '#ffbbbbff'; // Green for met expectation, red otherwise
																}
                                                                $workLabel     = intval($hour) . " hour " . intval($minute) . " minute";

																$inactiveStartTime = isset($rowPunchDetails['inactive_start_time']) ? $rowPunchDetails['inactive_start_time'] : '';
																$inactiveEndTime = isset($rowPunchDetails['inactive_end_time']) ? $rowPunchDetails['inactive_end_time'] : '';
																$breakDuration = '';
																if (!empty($inactiveStartTime) && !empty($inactiveEndTime)) {
																	$start_time = strtotime($inactiveStartTime);
																	$end_time = strtotime($inactiveEndTime);
																	if ($start_time && $end_time && $end_time >= $start_time) {
																		$diff_seconds = $end_time - $start_time;
																		$b_hours = floor($diff_seconds / 3600);
																		$b_minutes = floor(($diff_seconds % 3600) / 60);
																		$breakDuration = $b_hours . " hr " . $b_minutes . " min";
																	}
																}
													?>
														    <tr style="background-color: <?php echo $color; ?>; color: #000 !important;">
														        <td><?php echo $rowPunchDetails['fetched_date']; ?></td>
														        <td><?php echo $userid; ?></td>
														        <td><?php echo $branchName; ?></td>
														        <td><?php echo ucwords(strtolower($userFullName)); ?></td>
														        <td><?php echo $rowPunchDetails['in_time']; ?></td>
														        <td><?php echo $inactiveStartTime; ?></td>
														        <td><?php echo $inactiveEndTime; ?></td>
														        <td><?php echo $breakDuration; ?></td>
														        <td><?php echo $rowPunchDetails['out_time']; ?></td>
														        <td><?php echo $workLabel; ?></td>
														        <td><?php echo $rowPunchDetails['over_time']; ?></td>
														    </tr>
													<?php                                                                
                                                            }
                                                        }
													?>
													</tbody> 
													<tfoot>
														<tr style="background-color: #eff5a8ff;">
															<th colspan="10" style="text-align: center;"><b>This Month Rest Over Time</b></th>
															<th><b><?php echo $presentMonthRestOverTimeHours . " hr " . $presentMonthRestOverTimeMinutes . " min"; ?></b></th>
														</tr>
														<tr style="background-color: #a8f5ebff;">
															<th colspan="10" style="text-align: center;"><b>Previous All Months Rest Over Time</b></th>
															<th><b><?php echo $previousMonthRestOverTimeHours . " hr " . $previousMonthRestOverTimeMinutes . " min"; ?></b></th>
														</tr>
													</tfoot>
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