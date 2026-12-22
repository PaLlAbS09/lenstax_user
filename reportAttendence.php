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
										<h4 class="card-title">Attendance Report</h4>
									</div> 
									<div class="card-content">
										<div class="card-body">
											<form class="form form-horizontal" id="formId" action="reportAttendence" method="POST" enctype="multipart/form-data">
												<?php
													// Minimum allowed period: October 2025
													$minYear  = 2025;
													$minMonth = 10;
													$endYear  = date('Y') + 10;

													// Read posted values; keep null if not posted so placeholders show
													$selectedYear  = isset($_POST['selectYear'])  && $_POST['selectYear']  !== '' ? (int)$_POST['selectYear']  : null;
													$selectedMonth = isset($_POST['selectMonth']) && $_POST['selectMonth'] !== '' ? (int)$_POST['selectMonth'] : null;

													// Enforce minimum only after form submission
													if ($_SERVER['REQUEST_METHOD'] === 'POST') {
														if ($selectedYear !== null && $selectedYear < $minYear) {
															$selectedYear  = $minYear;
															// If month was chosen and is before Oct, bump it to Oct
															if ($selectedMonth !== null) {
																$selectedMonth = max($selectedMonth, $minMonth);
															}
														} elseif ($selectedYear !== null && $selectedYear == $minYear && $selectedMonth !== null && $selectedMonth < $minMonth) {
															$selectedMonth = $minMonth;
														}
													}
												?>
												<div class="form-body">
													<div class="row">
														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Month</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectMonth" name="selectMonth" class="select2 form-control">
																			<option value="" <?php echo ($selectedMonth === null ? 'selected' : ''); ?>>
																				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Month
																			</option>
																			<?php
																				for ($m = 1; $m <= 12; $m++) 
																				{
																					$value     = str_pad($m, 2, '0', STR_PAD_LEFT);
																					$monthName = date('F', mktime(0, 0, 0, $m, 1));

																					// Disable Jan–Sep only if user has picked 2025
																					$disableForMinYear = ($selectedYear !== null && $selectedYear == $minYear && $m < $minMonth);
																					$disabled  = $disableForMinYear ? 'disabled' : '';

																					$sel = ($selectedMonth !== null && $selectedMonth === $m) ? 'selected' : '';

																					echo "<option value='{$value}' {$sel} {$disabled}>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{$monthName}</option>";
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

														<div class="col-6">
															<div class="form-group row">
																<div class="col-md-4">
																	<span>Select Year</span>
																</div>
																<div class="col-md-8">
																	<div class="position-relative has-icon-left">
																		<select id="selectYear" name="selectYear" class="select2 form-control">
																			<option value="" <?php echo ($selectedYear === null ? 'selected' : ''); ?>>
																				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Year
																			</option>
																			<?php
																				for ($year = $minYear; $year <= $endYear; $year++) {
																					$sel = ($selectedYear !== null && $selectedYear === $year) ? 'selected' : '';
																					echo "<option value='{$year}' {$sel}>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{$year}</option>";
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
												</div>

												<script>
													document.getElementById('selectYear').addEventListener('change', function () {
														const minYear  = 2025;
														const minMonth = 10; // October
														const year     = parseInt(this.value || '0', 10);
														const monthEl  = document.getElementById('selectMonth');

														// Enable all months first
														[...monthEl.options].forEach(opt => opt.disabled = false);

														// If min year selected, disable Jan–Sep
														if (year === minYear) {
															[...monthEl.options].forEach(opt => {
																const v = parseInt(opt.value || '0', 10);
																if (v && v < minMonth) opt.disabled = true;
															});
															// If selected month is now disabled, set to October
															if (monthEl.selectedOptions[0]?.disabled) {
																monthEl.value = String(minMonth).padStart(2, '0');
															}
														}
													});
												</script>

												<div class="divider">
													<div class="divider-text">OR</div>
												</div>
												<div class="row">
													<div class="col-6">
														<div class="form-group row">
															<div class="col-md-4">
																<span>Select Employee</span> 
															</div>
															<div class="col-md-8">
																<div class="position-relative has-icon-left">																	
																	<select id="selectEmployee" name="selectEmployee" class="select2 form-control">
																		<option value="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Employee</option>
																		<?php
																			if($_SESSION['userDataLenstaxCrm']['user_role']=='1' || $_SESSION['userDataLenstaxCrm']['user_role']=='7')  
																			{
																				$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029','1000063') and user_roll not in ('17','18','15') order by first_name asc");
																			}
																			else
																			{
																				$userDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and user_roll not in ('17','18','15')");
																			}
																			while($rowUserDetails = mysqli_fetch_array($userDetails))
																			{
																		?>
																		<option value="<?php echo $rowUserDetails['user_id']?>" <?php if($_POST['selectEmployee'] == $rowUserDetails['user_id'] || $_SESSION['userDataLenstaxCrm']['user_id'] == $rowUserDetails['user_id']){echo "Selected";}?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $rowUserDetails['first_name']." ".$rowUserDetails['middle_name']." ".$rowUserDetails['last_name']?></option>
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
												<div class="row">
													<div class="col-md-8 offset-md-4">
														<button type="submit" class="btn btn-primary mr-1 mb-1">Submit</button>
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
                        if(isset($_POST['selectYear']) && $_POST['selectYear']!="" && isset($_POST['selectMonth']) && $_POST['selectMonth']!="" && isset($_POST['selectEmployee']) && $_POST['selectEmployee']!="")    
                        {
                    ?>
                    <section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<?php
											$userId = $_POST['selectEmployee'];
											$employeeDetails = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$userId."'");
											$rowEmployeeDetails = mysqli_fetch_array($employeeDetails);
											$employeeName = $rowEmployeeDetails['first_name']." ".$rowEmployeeDetails['middle_name']." ".$rowEmployeeDetails['last_name'];

											$currentMonth = $_POST['selectMonth']; // example: October
                                            $currentYear = $_POST['selectYear']; // example: 2025

                                            // Create a date for the 1st day of the current month
                                            $dt = DateTime::createFromFormat('Y-m-d', "$currentYear-$currentMonth-01"); // e.g., 2025-10-01

                                            $month_name_heading = $dt->format('F'); // "September"
                                            $year_heading = $dt->format('Y'); // "2025"

                                            // If you want the combined heading:
                                            $heading = $dt->format('F, Y');  
										?>
										<h4 class="card-title">Attendance Report of <b class="text-info"><?php echo $employeeName; ?></b> for <b class="text-info"><?php echo $heading; ?></b></h4> 	
										<div>									
											<button id="btnPdf" class="btn btn-danger">
												<i class="fa fa-file-pdf-o"></i> Convert to PDF
											</button>
											<button id="btnCsv" class="btn btn-success">
												<i class="fa fa-file-excel-o"></i> Download CSV
											</button>
										</div>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table id="attendanceReportTable" class="table table-striped zero-configuration dataTable">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Branch Name</th>
															<th>Employee Name</th>
															<th>Total Working Days</th>
															<th>Total Present Days</th>
															<th>Total Over Time of this month</th>
															<th>Taken Over Time of this month</th>
															<th>Rest Over Time for This Month</th>
															<th>Total Rest Over Time for all previous month</th>
															<th>Extra/s</th>
															<th>Overtime Extra/s</th>
															<th>Previous Leave Count</th>
															<th>Total Leave Count</th>
														</tr>
													</thead>
													<tbody>
													<?php
                                                        $currentMonth = (int)($_POST['selectMonth'] ?? date('m'));
                                                        $currentYear  = (int)($_POST['selectYear']  ?? date('Y'));

                                                        // Build a date for the 1st of the SELECTED month
                                                        $dtSelected = DateTime::createFromFormat('Y-m-d', sprintf('%04d-%02d-01', $currentYear, $currentMonth));

                                                        /* ---------- Selected month first/last ---------- */
                                                        $selectedFirstYmd = $dtSelected->format('Y-m-01'); // e.g. 2025-10-01
                                                        $selectedLastYmd  = $dtSelected->format('Y-m-t');  // e.g. 2025-10-31

														$selectedFirstYmdHisStart = $dtSelected->format('Y-m-01 00:00:00'); // e.g. 2025-10-01 00:00:00
														$selectedFirstYmdHisEnd = $dtSelected->format('Y-m-01 23:59:59'); // e.g. 2025-10-01 23:59:59
                                                        $selectedLastYmdHis  = $dtSelected->format('Y-m-t 23:59:59');  // e.g. 2025-10-31 23:59:59

                                                        // Move to the PREVIOUS month
                                                        $dtPrev = (clone $dtSelected)->modify('-1 month');

                                                        // First/last day of the previous month (ISO)
                                                        $prevFirstYmd = $dtPrev->format('Y-m-01');   // e.g. "2025-09-01"
                                                        $prevLastYmd  = $dtPrev->format('Y-m-t');    // e.g. "2025-09-30"

                                                        // Your required display format (dd/mm/YYYY)
                                                        $fetchedFirstDate = date('Y-m-d', strtotime($selectedFirstYmd)); // "01/09/2025"
                                                        $fetchedLastDate  = date('Y-m-d', strtotime($selectedLastYmd));  // 

                                                        // Total days in selected month
                                                        $totalDays = (int)$dt->format('t');

                                                        // Previous month info (handles Jan → Dec of previous year)
                                                        $cur  = clone $dt;
                                                        $prev = (clone $cur)->modify('-1 month');

                                                        $prevMonthNumZero = $prev->format('m');           // "09"
                                                        $prevMonthNum     = (int)$prev->format('n');      // 9
                                                        $prevYear         = (int)$prev->format('Y');      // 2025
                                                        $prevFirst        = $prev->format('Y-m-01');      // "2025-09-01"
                                                        $prevLast         = $prev->format('Y-m-t');       // "2025-09-30"
                                                        $prevDays         = (int)$prev->format('t');

                                                        // ----- Count Sundays in the selected month -----
                                                        $totalSundays = 0;
                                                        for ($i = 1; $i <= $totalDays; $i++) 
                                                        {
                                                            $dateStr = sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $i);
                                                            if ((int)date('w', strtotime($dateStr)) === 0) 
                                                            { // 0 = Sunday
                                                                $totalSundays++;
                                                            }
                                                        }

                                                        $selectUser = mysqli_query($conn, "select * from user_table where user_id='".$_POST['selectEmployee']."'");														
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
                                                            $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$selectBranch = mysqli_query($conn,"select * from branch_details where branch_id='".$rowUser['branch_id']."'");
															$rowBranch = mysqli_fetch_array($selectBranch);
															$branchName = $rowBranch['branch_name'];

                                                            $selectHolidayCount = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) AS cnt FROM master_holiday_list WHERE DATE(holiday_date) >= '".$selectedFirstYmd."' AND DATE(holiday_date) <= '".$selectedLastYmd."' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
                                                            $rowHolidayCount = mysqli_fetch_assoc($selectHolidayCount);
                                                            $holidayCountWeekdays = (int)$rowHolidayCount['cnt'];

                                                            // Then:
                                                            $totalWorkingDays = $totalDays - $totalSundays - $holidayCountWeekdays;

                                                            // Step 1: Get the present days for the given date range
															$selectPunchDetails = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND (STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN STR_TO_DATE('".$selectedFirstYmd."', '%Y-%m-%d') AND STR_TO_DATE('".$selectedLastYmd."', '%Y-%m-%d') OR STR_TO_DATE(fetched_date, '%Y-%m-%d') BETWEEN STR_TO_DATE('".$selectedFirstYmd."', '%Y-%m-%d') AND STR_TO_DATE('".$selectedLastYmd."', '%Y-%m-%d')) AND ((TIME(in_time) < '11:00:00' AND TIME(work_time) >= '08:00:00') OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00'))");
															$totalPresentDays = mysqli_num_rows($selectPunchDetails);

															// Get the count of all unique days with incomplete work for the entire month
															// Only count incomplete work on days the user was actually present.
															$selectWorkNotCompleteDetails = mysqli_query($conn, "
																SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work
																FROM (
																	SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM lenstax_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM ticto_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM eveningdesk_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM revobin_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM solardharti_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM floorsathi_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM chakraplus_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM wheelslap_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1'
																) AS wd
																JOIN master_attendance_punch_details ap ON (wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') OR wd.target_date = STR_TO_DATE(ap.fetched_date, '%Y-%m-%d'))
																WHERE ap.employee_id = '".$userId."' AND ((TIME(ap.in_time) < '11:00:00' AND TIME(ap.work_time) >= '08:00:00') OR (TIME(ap.in_time) >= '11:00:00' AND TIME(ap.in_time) < '12:00:00' AND TIME(ap.work_time) >= '09:00:00') OR (TIME(ap.in_time) >= '13:30:00' AND TIME(ap.in_time) <= '15:00:00' AND TIME(ap.work_time) >= '08:00:00'))
																AND wd.target_date BETWEEN '".$selectedFirstYmd."' AND '".$selectedLastYmd."'
															");

															$rowWorkNotCompleteDetails = mysqli_fetch_array($selectWorkNotCompleteDetails);
															$totalNotWorkCompletedDays = $rowWorkNotCompleteDetails ? (int)$rowWorkNotCompleteDetails['days_notcompleted_work'] : 0;
														

															$totalOverTimeSeconds = 0;
                                                            $totalTakenOverTimeSeconds = 0;
                                                            $totalRestOverTimeSeconds = 0;

															while ($rowPunchDetails = mysqli_fetch_array($selectPunchDetails)) 
															{
																//over time
																$overTime = $rowPunchDetails['over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($overTime && $overTime !== '00:00' && $overTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $overTime));
																	// normalize to [h, m, s]
																	$overTimeHour = $parts[0] ?? 0;
																	$overTimeMinutes = $parts[1] ?? 0;
																	$overTimeSecond = $parts[2] ?? 0;
																	$totalOverTimeSeconds += $overTimeHour*3600 + $overTimeMinutes*60 + $overTimeSecond;
																}

																//taken over time
																$takenOverTime = $rowPunchDetails['taken_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($takenOverTime && $takenOverTime !== '00:00' && $takenOverTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $takenOverTime));
																	// normalize to [h, m, s]
																	$takenOverTimHour = $parts[0] ?? 0;
																	$takenOverTimMinutes = $parts[1] ?? 0;
																	$takenOverTimSecond = $parts[2] ?? 0;
																	$totalTakenOverTimeSeconds += $takenOverTimHour*3600 + $takenOverTimMinutes*60 + $takenOverTimSecond;
																}

																//rest over time
																$restOverTime = $rowPunchDetails['rest_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($restOverTime && $restOverTime !== '00:00' && $restOverTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $restOverTime));
																	// normalize to [h, m, s]
																	$restOverTimeHour = $parts[0] ?? 0;
																	$restOverTimeMinutes = $parts[1] ?? 0;
																	$restOverTimeSecond = $parts[2] ?? 0;
																	$totalRestOverTimeSeconds += $restOverTimeHour*3600 + $restOverTimeMinutes*60 + $restOverTimeSecond;
																}
															}
															// Final Calculation
															$totalPresentDaysAfterCalculateWorkCompletion = $totalPresentDays - $totalNotWorkCompletedDays;
															
															// Previous All Month rest Time		
															$selectpreviousMonthPunchDetails = mysqli_query($conn,"SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') < STR_TO_DATE('".$selectedFirstYmd."', '%Y-%m-%d') AND ((TIME(in_time) <  '11:00:00' AND TIME(work_time) >= '08:00:00')OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '13:00:00' AND TIME(work_time) >= '09:00:00')OR (TIME(in_time) >= '13:00:00' AND TIME(in_time) < '15:00:00' AND TIME(work_time) >= '08:00:00'))");
															
                                                            
															$totalPreviousMonthRestOverTimeSeconds = 0;
															while ($rowPreviousMonthPunchDetails = mysqli_fetch_assoc($selectpreviousMonthPunchDetails)) 
															{
																//rest over time
																$previousMonthRestOverTime = $rowPreviousMonthPunchDetails['rest_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($previousMonthRestOverTime && $previousMonthRestOverTime !== '00:00' && $previousMonthRestOverTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $previousMonthRestOverTime));
																	// normalize to [h, m, s]
																	$previousMOnthRestOverTimeHour = $parts[0] ?? 0;
																	$previousMOnthRestOverTimeMinutes = $parts[1] ?? 0;
																	$previousMOnthRestOverTimeSecond = $parts[2] ?? 0;
																	$totalPreviousMonthRestOverTimeSeconds += $previousMOnthRestOverTimeHour*3600 + $previousMOnthRestOverTimeMinutes*60 + $previousMOnthRestOverTimeSecond;
																}
															}

															// Over Time
															$overTimeHours   = floor($totalOverTimeSeconds / 3600);
															$overTimeMinutes = floor(($totalOverTimeSeconds % 3600) / 60);
															$overTimeSeconds = $totalOverTimeSeconds % 60;

															$totalOverTime = sprintf('%02d:%02d:%02d', $overTimeHours, $overTimeMinutes, $overTimeSeconds);
															list($overTimeHours, $overTimeMinutes, $overTimeSeconds) = explode(':', $totalOverTime);

															// Taken Over Time
															$takenOverTimeHours   = floor($totalTakenOverTimeSeconds / 3600);
															$takenOverTimeMinutes = floor(($totalTakenOverTimeSeconds % 3600) / 60);
															$takenOverTimeSeconds = $totalTakenOverTimeSeconds % 60;

															// --- Convert Taken OT into Day Credits (1 day per 10 hours) ---
															$overTimeDayThresholdSeconds = 10 * 3600; // 10 hours

															// Full overtime days earned from taken OT
															// $overtimeExtraDays = intdiv($todaysOvertimeLockedSeconds, $overTimeDayThresholdSeconds);

															$totalTakenOverTime = sprintf('%02d:%02d:%02d', $takenOverTimeHours, $takenOverTimeMinutes, $takenOverTimeSeconds);
															list($takenOverTimeHours, $takenOverTimeMinutes, $takenOverTimeSeconds) = explode(':', $totalTakenOverTime);

															// Rest Over Time
															$restOverTimeHours   = floor($totalRestOverTimeSeconds / 3600);
															$restOverTimeMinutes = floor(($totalRestOverTimeSeconds % 3600) / 60);
															$restOverTimeSeconds = $totalRestOverTimeSeconds % 60;

															$totalRestOverTime = sprintf('%02d:%02d:%02d', $restOverTimeHours, $restOverTimeMinutes, $restOverTimeSeconds);
															list($restOverTimeHours, $restOverTimeMinutes, $restOverTimeSeconds) = explode(':', $totalRestOverTime);

															// Previous Month Rest Over Time
															$previousMonthRestOverTimeHours   = floor($totalPreviousMonthRestOverTimeSeconds / 3600);
															$previousMonthRestOverTimeMinutes = floor(($totalPreviousMonthRestOverTimeSeconds % 3600) / 60);
															$previousMonthRestOverTimeSeconds = $totalPreviousMonthRestOverTimeSeconds % 60;

															$totalPreviousMonthRestOverTime = sprintf('%02d:%02d:%02d', $previousMonthRestOverTimeHours, $previousMonthRestOverTimeMinutes, $previousMonthRestOverTimeSeconds);
															list($previousMonthRestOverTimeHours, $previousMonthRestOverTimeMinutes, $previousMonthRestOverTimeSeconds) = explode(':', $totalPreviousMonthRestOverTime);


                                                            $selectAttendanceCount = mysqli_query($conn,"select * from user_attendance_count_details where user_id='".$userId."' and month='".$prevMonthNum."' and year='".$prevYear."'");
                                                            $rowAttendenceCount = mysqli_fetch_array($selectAttendanceCount);

															$selectMonthAttendanceCount = mysqli_query($conn,"select * from user_attendance_count_details where user_id='".$userId."' and month='".$currentMonth."' and year='".$currentYear."'");
															$rowMonthAttendenceCount = mysqli_fetch_array($selectMonthAttendanceCount);
															if(empty($rowMonthAttendenceCount['overtime_extras']))
															{
																$overtimeExtraDays = '0';
															}
															else
															{
																$overtimeExtraDays = $rowMonthAttendenceCount['overtime_extras'];
															} // Overtime extra days of selected month
                                                            
                                                            $previousMonthLeaveCount = $rowAttendenceCount['present_leave_count']; // Leave of previous month of selected month
                                                            $presentMonthLeaveCount = $previousMonthLeaveCount + ($totalPresentDaysAfterCalculateWorkCompletion - $totalWorkingDays) + $overtimeExtraDays;
                                                            $extras = $totalPresentDaysAfterCalculateWorkCompletion - $totalWorkingDays;

															if($extras < 0)
															{
																$class = "text-danger";
															}
															else if($extras > 0)
															{
																$class = "text-success";
															}																												

															if($overtimeExtraDays < 0)
															{
																$overTimeClass = "text-danger";
															}
															else if($overtimeExtraDays > 0)
															{
																$overTimeClass = "text-success";
															}

															if($previousMonthLeaveCount < 0)
                                                            {
                                                                $leaveClass = "text-danger";
                                                            }
                                                            else if($previousMonthLeaveCount > 0)
                                                            {
                                                                $leaveClass = "text-success";
                                                            }

															if($presentMonthLeaveCount < 0)
                                                            {
                                                                $CurrentLeaveClass = "text-danger";
                                                            }
                                                            else if($presentMonthLeaveCount > 0)
                                                            {
                                                                $CurrentLeaveClass = "text-success";
                                                            }
													?>
														    <tr onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($_POST['selectMonth'])?>&year=<?php echo $function->dataEncryption($_POST['selectYear'])?>&userid=<?php echo $function->dataEncryption($userId)?>', '_blank');" style="cursor:pointer;">
														        <td><?php echo $userId; ?></td>
														        <td><?php echo $branchName; ?></td>
														        <td><?php echo ucwords(strtolower($userFullName)); ?></td>
														        <td><?php echo $totalWorkingDays; ?></td>
														        <td><?php echo $totalPresentDaysAfterCalculateWorkCompletion; ?></td>																
														        <td><?php echo $overTimeHours . " hr " . $overTimeMinutes . " min"; ?></td>
														        <td><?php echo $takenOverTimeHours . " hr " . $takenOverTimeMinutes . " min"; ?></td>
														        <td><?php echo $restOverTimeHours . " hr " . $restOverTimeMinutes . " min"; ?></td>
														        <td><?php echo $previousMonthRestOverTimeHours . " hr " . $previousMonthRestOverTimeMinutes . " min"; ?></td>
														        <td><b class="<?php echo $class;?>"><?php echo $extras; ?></b></td>
														        <td><b class="<?php echo $overTimeClass;?>"><?php echo $overtimeExtraDays; ?></b></td>
														        <td><b class="<?php echo $leaveClass;?>"><?php echo $previousMonthLeaveCount; ?></b></td>
														        <td><b class="<?php echo $CurrentLeaveClass;?>"><?php echo $presentMonthLeaveCount; ?></b></td>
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
                    <?php
                        }
                        else if(isset($_POST['selectYear']) && $_POST['selectYear']!="" && isset($_POST['selectMonth']) && $_POST['selectMonth']!="")    
                        {
                    ?>
                    <section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<?php
											$currentMonth = $_POST['selectMonth']; // example: October
                                            $currentYear = $_POST['selectYear']; // example: 2025

                                            // Create a date for the 1st day of the current month
                                            $dt = DateTime::createFromFormat('Y-m-d', "$currentYear-$currentMonth-01"); // e.g., 2025-10-01

                                            $month_name_heading = $dt->format('F'); // "September"
                                            $year_heading = $dt->format('Y'); // "2025"

                                            // If you want the combined heading:
                                            $heading = $dt->format('F, Y');  
										?>
										<h4 class="card-title">Attendance Report for <b class="text-info"><?php echo $heading; ?></b></h4> 	
										<div>									
											<button id="btnPdf" class="btn btn-danger">
												<i class="fa fa-file-pdf-o"></i> Convert to PDF
											</button>
											<button id="btnCsv" class="btn btn-success">
												<i class="fa fa-file-excel-o"></i> Download CSV
											</button>
										</div>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table id="attendanceReportTable" class="table table-striped zero-configuration dataTable">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Branch Name</th>
															<th>Employee Name</th>
															<th>Total Working Days</th>
															<th>Total Present Days</th>
															<th>Total Over Time of this month</th>
															<th>Taken Over Time of this month</th>
															<th>Rest Over Time for This Month</th>
															<th>Total Rest Over Time for all previous month</th>
															<th>Extra/s</th>
															<th>Overtime Extra/s</th>
															<th>Previous Leave Count</th>
															<th>Total Leave Count</th>
														</tr>
													</thead>
													<tbody>
													<?php
                                                        $currentMonth = (int)($_POST['selectMonth'] ?? date('m'));
                                                        $currentYear  = (int)($_POST['selectYear']  ?? date('Y'));

                                                        // Build a date for the 1st of the SELECTED month
                                                        $dtSelected = DateTime::createFromFormat('Y-m-d', sprintf('%04d-%02d-01', $currentYear, $currentMonth));

                                                        /* ---------- Selected month first/last ---------- */
                                                        $selectedFirstYmd = $dtSelected->format('Y-m-01'); // e.g. 2025-10-01
                                                        $selectedLastYmd  = $dtSelected->format('Y-m-t');  // e.g. 2025-10-31

														$selectedFirstYmdHisStart = $dtSelected->format('Y-m-01 00:00:00'); // e.g. 2025-10-01 00:00:00
														$selectedFirstYmdHisEnd = $dtSelected->format('Y-m-01 23:59:59'); // e.g. 2025-10-01 23:59:59
                                                        $selectedLastYmdHis  = $dtSelected->format('Y-m-t 23:59:59');  // e.g. 2025-10-31 23:59:59

                                                        // Move to the PREVIOUS month
                                                        $dtPrev = (clone $dtSelected)->modify('-1 month');

                                                        // First/last day of the previous month (ISO)
                                                        $prevFirstYmd = $dtPrev->format('Y-m-01');   // e.g. "2025-09-01"
                                                        $prevLastYmd  = $dtPrev->format('Y-m-t');    // e.g. "2025-09-30"

                                                        // Your required display format (dd/mm/YYYY)
                                                        $fetchedFirstDate = date('Y-m-d', strtotime($selectedFirstYmd)); // "01/09/2025"
                                                        $fetchedLastDate  = date('Y-m-d', strtotime($selectedLastYmd));  // 

                                                        // Total days in selected month
                                                        $totalDays = (int)$dt->format('t');

                                                        // Previous month info (handles Jan → Dec of previous year)
                                                        $cur  = clone $dt;
                                                        $prev = (clone $cur)->modify('-1 month');

                                                        $prevMonthNumZero = $prev->format('m');           // "09"
                                                        $prevMonthNum     = (int)$prev->format('n');      // 9
                                                        $prevYear         = (int)$prev->format('Y');      // 2025
                                                        $prevFirst        = $prev->format('Y-m-01');      // "2025-09-01"
                                                        $prevLast         = $prev->format('Y-m-t');       // "2025-09-30"
                                                        $prevDays         = (int)$prev->format('t');

                                                        // ----- Count Sundays in the selected month -----
                                                        $totalSundays = 0;
                                                        for ($i = 1; $i <= $totalDays; $i++) 
                                                        {
                                                            $dateStr = sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $i);
                                                            if ((int)date('w', strtotime($dateStr)) === 0) 
                                                            { // 0 = Sunday
                                                                $totalSundays++;
                                                            }
                                                        }

                                                        if(($_SESSION['userDataLenstaxCrm']['user_role'] == '1') )
                                                        {
                                                            $selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' AND user_id NOT IN ('1000001','1000029') AND user_roll!='15' order by branch_id asc");
                                                        }
                                                        else
                                                        {
                                                            $selectUser = mysqli_query($conn, "select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                                                        }
														
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
                                                            $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"]." ".$rowUser["middle_name"]." ".$rowUser["last_name"];

															$selectBranch = mysqli_query($conn,"select * from branch_details where branch_id='".$rowUser['branch_id']."'");
															$rowBranch = mysqli_fetch_array($selectBranch);
															$branchName = $rowBranch['branch_name'];

                                                            $selectHolidayCount = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) AS cnt FROM master_holiday_list WHERE DATE(holiday_date) >= '".$selectedFirstYmd."' AND DATE(holiday_date) <= '".$selectedLastYmd."' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
                                                            $rowHolidayCount = mysqli_fetch_assoc($selectHolidayCount);
                                                            $holidayCountWeekdays = (int)$rowHolidayCount['cnt'];

                                                            // Then:
                                                            $totalWorkingDays = $totalDays - $totalSundays - $holidayCountWeekdays;

                                                            // Step 1: Get the present days for the given date range
															$selectPunchDetails = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND (STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN STR_TO_DATE('".$selectedFirstYmd."', '%Y-%m-%d') AND STR_TO_DATE('".$selectedLastYmd."', '%Y-%m-%d') OR STR_TO_DATE(fetched_date, '%Y-%m-%d') BETWEEN STR_TO_DATE('".$selectedFirstYmd."', '%Y-%m-%d') AND STR_TO_DATE('".$selectedLastYmd."', '%Y-%m-%d')) AND ((TIME(in_time) < '11:00:00' AND TIME(work_time) >= '08:00:00') OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00'))");
															$totalPresentDays = mysqli_num_rows($selectPunchDetails);

															// Get the count of all unique days with incomplete work for the entire month
															// Only count incomplete work on days the user was actually present.
															$selectWorkNotCompleteDetails = mysqli_query($conn, "
																SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work
																FROM (
																	SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM lenstax_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM ticto_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM eveningdesk_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM revobin_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM solardharti_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM floorsathi_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM chakraplus_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION
																	SELECT target_date FROM wheelslap_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1'
																) AS wd
																JOIN master_attendance_punch_details ap ON (wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') OR wd.target_date = STR_TO_DATE(ap.fetched_date, '%Y-%m-%d'))
																WHERE ap.employee_id = '".$userId."' AND ((TIME(ap.in_time) < '11:00:00' AND TIME(ap.work_time) >= '08:00:00') OR (TIME(ap.in_time) >= '11:00:00' AND TIME(ap.in_time) < '12:00:00' AND TIME(ap.work_time) >= '09:00:00') OR (TIME(ap.in_time) >= '13:30:00' AND TIME(ap.in_time) <= '15:00:00' AND TIME(ap.work_time) >= '08:00:00'))
																AND wd.target_date BETWEEN '".$selectedFirstYmd."' AND '".$selectedLastYmd."'
															");
															$rowWorkNotCompleteDetails = mysqli_fetch_array($selectWorkNotCompleteDetails);
															$totalNotWorkCompletedDays = $rowWorkNotCompleteDetails ? (int)$rowWorkNotCompleteDetails['days_notcompleted_work'] : 0;
														

															$totalOverTimeSeconds = 0;
                                                            $totalTakenOverTimeSeconds = 0;
                                                            $totalRestOverTimeSeconds = 0;

															while ($rowPunchDetails = mysqli_fetch_array($selectPunchDetails)) 
															{
																//over time
																$overTime = $rowPunchDetails['over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($overTime && $overTime !== '00:00' && $overTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $overTime));
																	// normalize to [h, m, s]
																	$overTimeHour = $parts[0] ?? 0;
																	$overTimeMinutes = $parts[1] ?? 0;
																	$overTimeSecond = $parts[2] ?? 0;
																	$totalOverTimeSeconds += $overTimeHour*3600 + $overTimeMinutes*60 + $overTimeSecond;
																}

																//taken over time
																$takenOverTime = $rowPunchDetails['taken_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($takenOverTime && $takenOverTime !== '00:00' && $takenOverTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $takenOverTime));
																	// normalize to [h, m, s]
																	$takenOverTimHour = $parts[0] ?? 0;
																	$takenOverTimMinutes = $parts[1] ?? 0;
																	$takenOverTimSecond = $parts[2] ?? 0;
																	$totalTakenOverTimeSeconds += $takenOverTimHour*3600 + $takenOverTimMinutes*60 + $takenOverTimSecond;
																}

																//rest over time
																$restOverTime = $rowPunchDetails['rest_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($restOverTime && $restOverTime !== '00:00' && $restOverTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $restOverTime));
																	// normalize to [h, m, s]
																	$restOverTimeHour = $parts[0] ?? 0;
																	$restOverTimeMinutes = $parts[1] ?? 0;
																	$restOverTimeSecond = $parts[2] ?? 0;
																	$totalRestOverTimeSeconds += $restOverTimeHour*3600 + $restOverTimeMinutes*60 + $restOverTimeSecond;
																}
															}
															// Final Calculation
															$totalPresentDaysAfterCalculateWorkCompletion = $totalPresentDays - $totalNotWorkCompletedDays;

															// Previous All Month rest Time		
															$selectpreviousMonthPunchDetails = mysqli_query($conn,"SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') < STR_TO_DATE('".$selectedFirstYmd."', '%Y-%m-%d') AND ((TIME(in_time) <  '11:00:00' AND TIME(work_time) >= '08:00:00')OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '13:00:00' AND TIME(work_time) >= '09:00:00')OR (TIME(in_time) >= '13:00:00' AND TIME(in_time) < '15:00:00' AND TIME(work_time) >= '08:00:00'))");
															
                                                            
															$totalPreviousMonthRestOverTimeSeconds = 0;
															while ($rowPreviousMonthPunchDetails = mysqli_fetch_assoc($selectpreviousMonthPunchDetails)) 
															{
																//rest over time
																$previousMonthRestOverTime = $rowPreviousMonthPunchDetails['rest_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($previousMonthRestOverTime && $previousMonthRestOverTime !== '00:00' && $previousMonthRestOverTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $previousMonthRestOverTime));
																	// normalize to [h, m, s]
																	$previousMOnthRestOverTimeHour = $parts[0] ?? 0;
																	$previousMOnthRestOverTimeMinutes = $parts[1] ?? 0;
																	$previousMOnthRestOverTimeSecond = $parts[2] ?? 0;
																	$totalPreviousMonthRestOverTimeSeconds += $previousMOnthRestOverTimeHour*3600 + $previousMOnthRestOverTimeMinutes*60 + $previousMOnthRestOverTimeSecond;
																}
															}

															// Over Time
															$overTimeHours   = floor($totalOverTimeSeconds / 3600);
															$overTimeMinutes = floor(($totalOverTimeSeconds % 3600) / 60);
															$overTimeSeconds = $totalOverTimeSeconds % 60;

															$totalOverTime = sprintf('%02d:%02d:%02d', $overTimeHours, $overTimeMinutes, $overTimeSeconds);
															list($overTimeHours, $overTimeMinutes, $overTimeSeconds) = explode(':', $totalOverTime);

															// Taken Over Time
															$takenOverTimeHours   = floor($totalTakenOverTimeSeconds / 3600);
															$takenOverTimeMinutes = floor(($totalTakenOverTimeSeconds % 3600) / 60);
															$takenOverTimeSeconds = $totalTakenOverTimeSeconds % 60;

															// --- Convert Taken OT into Day Credits (1 day per 10 hours) ---
															$overTimeDayThresholdSeconds = 10 * 3600; // 10 hours

															// Full overtime days earned from taken OT
															// $overtimeExtraDays = intdiv($todaysOvertimeLockedSeconds, $overTimeDayThresholdSeconds);

															$totalTakenOverTime = sprintf('%02d:%02d:%02d', $takenOverTimeHours, $takenOverTimeMinutes, $takenOverTimeSeconds);
															list($takenOverTimeHours, $takenOverTimeMinutes, $takenOverTimeSeconds) = explode(':', $totalTakenOverTime);

															// Rest Over Time
															$restOverTimeHours   = floor($totalRestOverTimeSeconds / 3600);
															$restOverTimeMinutes = floor(($totalRestOverTimeSeconds % 3600) / 60);
															$restOverTimeSeconds = $totalRestOverTimeSeconds % 60;

															$totalRestOverTime = sprintf('%02d:%02d:%02d', $restOverTimeHours, $restOverTimeMinutes, $restOverTimeSeconds);
															list($restOverTimeHours, $restOverTimeMinutes, $restOverTimeSeconds) = explode(':', $totalRestOverTime);

															// Previous Month Rest Over Time
															$previousMonthRestOverTimeHours   = floor($totalPreviousMonthRestOverTimeSeconds / 3600);
															$previousMonthRestOverTimeMinutes = floor(($totalPreviousMonthRestOverTimeSeconds % 3600) / 60);
															$previousMonthRestOverTimeSeconds = $totalPreviousMonthRestOverTimeSeconds % 60;

															$totalPreviousMonthRestOverTime = sprintf('%02d:%02d:%02d', $previousMonthRestOverTimeHours, $previousMonthRestOverTimeMinutes, $previousMonthRestOverTimeSeconds);
															list($previousMonthRestOverTimeHours, $previousMonthRestOverTimeMinutes, $previousMonthRestOverTimeSeconds) = explode(':', $totalPreviousMonthRestOverTime);


                                                            $selectAttendanceCount = mysqli_query($conn,"select * from user_attendance_count_details where user_id='".$userId."' and month='".$prevMonthNum."' and year='".$prevYear."'");
                                                            $rowAttendenceCount = mysqli_fetch_array($selectAttendanceCount);

															$selectMonthAttendanceCount = mysqli_query($conn,"select * from user_attendance_count_details where user_id='".$userId."' and month='".$currentMonth."' and year='".$currentYear."'");
															$rowMonthAttendenceCount = mysqli_fetch_array($selectMonthAttendanceCount);
															if(empty($rowMonthAttendenceCount['overtime_extras']))
															{
																$overtimeExtraDays = '0';
															}
															else
															{
																$overtimeExtraDays = $rowMonthAttendenceCount['overtime_extras'];
															} // Overtime extra days of selected month
                                                            
                                                            $previousMonthLeaveCount = $rowAttendenceCount['present_leave_count']; // Leave of previous month of selected month
                                                            $presentMonthLeaveCount = $previousMonthLeaveCount + ($totalPresentDaysAfterCalculateWorkCompletion - $totalWorkingDays) + $overtimeExtraDays;
                                                            $extras = $totalPresentDaysAfterCalculateWorkCompletion - $totalWorkingDays;

															if($extras < 0)
															{
																$class = "text-danger";
															}
															else if($extras > 0)
															{
																$class = "text-success";
															}																												

															if($overtimeExtraDays < 0)
															{
																$overTimeClass = "text-danger";
															}
															else if($overtimeExtraDays > 0)
															{
																$overTimeClass = "text-success";
															}

															if($previousMonthLeaveCount < 0)
                                                            {
                                                                $leaveClass = "text-danger";
                                                            }
                                                            else if($previousMonthLeaveCount > 0)
                                                            {
                                                                $leaveClass = "text-success";
                                                            }

															if($presentMonthLeaveCount < 0)
                                                            {
                                                                $CurrentLeaveClass = "text-danger";
                                                            }
                                                            else if($presentMonthLeaveCount > 0)
                                                            {
                                                                $CurrentLeaveClass = "text-success";
                                                            }
													?>
														    <tr onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($_POST['selectMonth'])?>&year=<?php echo $function->dataEncryption($_POST['selectYear'])?>&userid=<?php echo $function->dataEncryption($userId)?>', '_blank');" style="cursor:pointer;">
														        <td><?php echo $userId; ?></td>
														        <td><?php echo $branchName; ?></td>
														        <td><?php echo ucwords(strtolower($userFullName)); ?></td>
														        <td><?php echo $totalWorkingDays; ?></td>
														        <td><?php echo $totalPresentDaysAfterCalculateWorkCompletion; ?></td>
														        <td><?php echo $overTimeHours . " hr " . $overTimeMinutes . " min"; ?></td>
														        <td><?php echo $takenOverTimeHours . " hr " . $takenOverTimeMinutes . " min"; ?></td>
														        <td><?php echo $restOverTimeHours . " hr " . $restOverTimeMinutes . " min"; ?></td>
																<td><?php echo $previousMonthRestOverTimeHours . " hr " . $previousMonthRestOverTimeMinutes . " min"; ?></td>
														        <td><b class="<?php echo $class;?>"><?php echo $extras; ?></b></td>
														        <td><b class="<?php echo $overTimeClass;?>"><?php echo $overtimeExtraDays; ?></b></td>
														        <td><b class="<?php echo $leaveClass;?>"><?php echo $previousMonthLeaveCount; ?></b></td>
														        <td><b class="<?php echo $CurrentLeaveClass;?>"><?php echo $presentMonthLeaveCount; ?></b></td>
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
                    <?php
                        }
                        else
                        {
                    ?>
					<section id="basic-datatable">
						<div class="row">
							<div class="col-12"> 
								<div class="card">
									<div class="card-header">
										<?php
											$dt = new DateTime('first day of this month'); // e.g., 2025-10-01
                                            $dt->modify('-1 month');                      // → 2025-09-01

                                            $month_name_heading = $dt->format('F');       // "September"
                                            $year_heading       = $dt->format('Y');       // "2025"

                                            // If you want the combined heading:
                                            $heading = $dt->format('F, Y');  
										?>
										<h4 class="card-title">Attendance Report of <b class="text-info"><?php echo $heading; ?></b></h4> 	
										<div>									
											<button id="btnPdf" class="btn btn-danger">
												<i class="fa fa-file-pdf-o"></i> Convert to PDF
											</button>
											<button id="btnCsv" class="btn btn-success">
												<i class="fa fa-file-excel-o"></i> Download CSV
											</button>
										</div>
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive">
												<table id="attendanceReportTable" class="table table-striped zero-configuration dataTable">
													<thead>
														<tr>
															<th>Employee ID</th>
															<th>Branch Name</th>
															<th>Employee Name</th>
															<th>Total Working Days</th>
															<th>Total Present Days</th>
															<th>Total Over Time of this month</th>
															<th>Taken Over Time of this month</th>
															<th>Total Rest Over Time for all previous month</th>
															<th>Total Extra/s</th>
															<th>Previous Leave Count</th>
															<th>Total Leave Count</th>
														</tr>
													</thead>
													<tbody>
													<?php
														if ($_SESSION['userDataLenstaxCrm']['user_role'] == '1') 
														{
														    $selectUser = mysqli_query($conn, "select * from user_table where status='ACTIVE' AND user_id NOT IN ('1000001','1000029') and user_roll not in ('17','18','15') order by branch_id asc");
														} 
														else 
														{
														    $selectUser = mysqli_query($conn, "select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' and user_roll not in ('17','18','15')");
														}
														while ($rowUser = mysqli_fetch_array($selectUser)) 
														{
                                                            $userId = $rowUser['user_id'];
														    $userFullName = $rowUser["first_name"] . " " . $rowUser["middle_name"] . " " . $rowUser["last_name"];

															$selectBranch = mysqli_query($conn,"select * from branch_details where branch_id='".$rowUser['branch_id']."'");
															$rowBranch = mysqli_fetch_array($selectBranch);
															$branchName = $rowBranch['branch_name'];

                                                            // Get current date
                                                            $dt = new DateTime('first day of this month');

                                                            // Move back one month
                                                            $dt->modify('-1 month');

                                                            // Extract month and year
                                                            $prevMonth = $dt->format('m'); // e.g. "09"
                                                            $prevYear  = $dt->format('Y'); // e.g. "2025"

															 // Build a date for the 1st of the SELECTED month
															$dtSelected = DateTime::createFromFormat('Y-m-d', sprintf('%04d-%02d-01', $prevYear, $prevMonth));

															// First/last day of the previous month (ISO)
															$prevFirstYmd = $dtSelected->format('Y-m-01');   // e.g. "2025-09-01"
															$prevLastYmd  = $dtSelected->format('Y-m-t');    // e.g. "2025-09-30"

															// Your required display format (dd/mm/YYYY)
															$fetchedFirstDate = date('Y-m-d', strtotime($prevFirstYmd)); // "01/09/2025"
															$fetchedLastDate  = date('Y-m-d', strtotime($prevLastYmd));  // 

                                                            // Calculate Working Days for the previous month
                                                            $totalDays = (int)$dtSelected->format('t');
                                                            $totalSundays = 0;
                                                            for ($i = 1; $i <= $totalDays; $i++) {
                                                                $dateStr = sprintf('%04d-%02d-%02d', $prevYear, $prevMonth, $i);
                                                                if ((int)date('w', strtotime($dateStr)) === 0) {
                                                                    $totalSundays++;
                                                                }
                                                            }
                                                            $selectHolidayCount = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) AS cnt FROM master_holiday_list WHERE DATE(holiday_date) >= '".$prevFirstYmd."' AND DATE(holiday_date) <= '".$prevLastYmd."' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
                                                            $rowHolidayCount = mysqli_fetch_assoc($selectHolidayCount);
                                                            $holidayCountWeekdays = (int)$rowHolidayCount['cnt'];
                                                            $totalWorkingDays = $totalDays - $totalSundays - $holidayCountWeekdays;

															$selectPunchDetails = mysqli_query($conn,"SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND (STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN STR_TO_DATE('".$fetchedFirstDate."', '%Y-%m-%d') AND STR_TO_DATE('".$fetchedLastDate."', '%Y-%m-%d') OR STR_TO_DATE(fetched_date, '%Y-%m-%d') BETWEEN STR_TO_DATE('".$fetchedFirstDate."', '%Y-%m-%d') AND STR_TO_DATE('".$fetchedLastDate."', '%Y-%m-%d')) AND ((TIME(in_time) <  '11:00:00' AND TIME(work_time) >= '08:00:00')OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '12:00:00' AND TIME(work_time) >= '09:00:00')OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00'))");
                                                            $totalPresentDays = mysqli_num_rows($selectPunchDetails);
                                                            
															$totalOverTimeSeconds = 0;
                                                            $totalTakenOverTimeSeconds = 0;
                                                            $totalRestOverTimeSeconds = 0;
															while ($rowPunchDetails = mysqli_fetch_assoc($selectPunchDetails)) 
															{
																//over time
																$overTime = $rowPunchDetails['over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($overTime && $overTime !== '00:00' && $overTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $overTime));
																	// normalize to [h, m, s]
																	$overTimeHour = $parts[0] ?? 0;
																	$overTimeMinutes = $parts[1] ?? 0;
																	$overTimeSecond = $parts[2] ?? 0;
																	$totalOverTimeSeconds += $overTimeHour*3600 + $overTimeMinutes*60 + $overTimeSecond;
																}

																//taken over time
																$takenOverTime = $rowPunchDetails['taken_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($takenOverTime && $takenOverTime !== '00:00' && $takenOverTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $takenOverTime));
																	// normalize to [h, m, s]
																	$takenOverTimHour = $parts[0] ?? 0;
																	$takenOverTimMinutes = $parts[1] ?? 0;
																	$takenOverTimSecond = $parts[2] ?? 0;
																	$totalTakenOverTimeSeconds += $takenOverTimHour*3600 + $takenOverTimMinutes*60 + $takenOverTimSecond;
																}

																//rest over time
																$restOverTime = $rowPunchDetails['rest_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($restOverTime && $restOverTime !== '00:00' && $restOverTime !== '00:00:00') {
																	$parts = array_map('intval', explode(':', $restOverTime));
																	// normalize to [h, m, s]
																	$restOverTimeHour = $parts[0] ?? 0;
																	$restOverTimeMinutes = $parts[1] ?? 0;
																	$restOverTimeSecond = $parts[2] ?? 0;
																	$totalRestOverTimeSeconds += $restOverTimeHour*3600 + $restOverTimeMinutes*60 + $restOverTimeSecond;
																}
															}
															

															// Over Time
															$overTimeHours   = floor($totalOverTimeSeconds / 3600);
															$overTimeMinutes = floor(($totalOverTimeSeconds % 3600) / 60);
															$overTimeSeconds = $totalOverTimeSeconds % 60;

															$totalOverTime = sprintf('%02d:%02d:%02d', $overTimeHours, $overTimeMinutes, $overTimeSeconds);
															list($overTimeHours, $overTimeMinutes, $overTimeSeconds) = explode(':', $totalOverTime);

															// Taken Over Time
															$takenOverTimeHours   = floor($totalTakenOverTimeSeconds / 3600);
															$takenOverTimeMinutes = floor(($totalTakenOverTimeSeconds % 3600) / 60);
															$takenOverTimeSeconds = $totalTakenOverTimeSeconds % 60;

															$totalTakenOverTime = sprintf('%02d:%02d:%02d', $takenOverTimeHours, $takenOverTimeMinutes, $takenOverTimeSeconds);
															list($takenOverTimeHours, $takenOverTimeMinutes, $takenOverTimeSeconds) = explode(':', $totalTakenOverTime);

															// Rest Over Time
															$restOverTimeHours   = floor($totalRestOverTimeSeconds / 3600);
															$restOverTimeMinutes = floor(($totalRestOverTimeSeconds % 3600) / 60);
															$restOverTimeSeconds = $totalRestOverTimeSeconds % 60;

															$totalRestOverTime = sprintf('%02d:%02d:%02d', $restOverTimeHours, $restOverTimeMinutes, $restOverTimeSeconds);
															list($restOverTimeHours, $restOverTimeMinutes, $restOverTimeSeconds) = explode(':', $totalRestOverTime);

															// Previous All Month rest Time		
															$selectpreviousMonthPunchDetails = mysqli_query($conn,"SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') <= STR_TO_DATE('".$prevLastYmd."', '%Y-%m-%d') AND ((TIME(in_time) <  '11:00:00' AND TIME(work_time) >= '08:00:00')OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '13:00:00' AND TIME(work_time) >= '09:00:00')OR (TIME(in_time) >= '13:00:00' AND TIME(in_time) < '15:00:00' AND TIME(work_time) >= '08:00:00'))");
															
                                                            
															$totalPreviousMonthRestOverTimeSeconds = 0;
															while ($rowPreviousMonthPunchDetails = mysqli_fetch_assoc($selectpreviousMonthPunchDetails)) 
															{
																//rest over time
																$previousMonthRestOverTime = $rowPreviousMonthPunchDetails['rest_over_time'];                   // "HH:MM" or "HH:MM:SS"
																if ($previousMonthRestOverTime && $previousMonthRestOverTime !== '00:00' && $previousMonthRestOverTime !== '00:00:00') {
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

                                                            $selectAttendanceCount = mysqli_query($conn,"select * from user_attendance_count_details where user_id='".$userId."' and month='".$prevMonth."' and year='".$prevYear."'");
                                                            $previousMonthLeaveCount = 0;
                                                            $presentMonthLeaveCount = 0;

                                                            if(mysqli_num_rows($selectAttendanceCount) > 0)
                                                            {
                                                                $rowAttendenceCount = mysqli_fetch_array($selectAttendanceCount);
                                                                // Use summary data if available
                                                                $totalWorkingDays = $rowAttendenceCount['total_working_days'];
                                                                $totalPresentDays = $rowAttendenceCount['total_present_days'];
                                                                $previousMonthLeaveCount = $rowAttendenceCount['previous_leave_count'];
                                                                $presentMonthLeaveCount = $rowAttendenceCount['present_leave_count'];
                                                            }
                                                            else
                                                            {
                                                                // Fallback to calculated values
                                                                $presentMonthLeaveCount = ($totalPresentDays - $totalWorkingDays);
                                                            }

                                                            $extras = $totalPresentDays - $totalWorkingDays;

                                                            if($extras < 0) { $extraClass = "text-danger"; } else { $extraClass = "text-success"; }
                                                            if($previousMonthLeaveCount < 0) { $leaveClass = "text-danger"; } else if($previousMonthLeaveCount > 0) { $leaveClass = "text-success"; } else { $leaveClass = ""; }
                                                            if($presentMonthLeaveCount < 0) { $CurrentLeaveClass = "text-danger"; } else if($presentMonthLeaveCount > 0) { $CurrentLeaveClass = "text-success"; } else { $CurrentLeaveClass = ""; }
                                                    ?>
                                                            <tr onclick="window.open('reportAttendenceMonthWise?month=<?php echo $function->dataEncryption($prevMonth)?>&year=<?php echo $function->dataEncryption($prevYear)?>&userid=<?php echo $function->dataEncryption($userId)?>', '_blank');" style="cursor:pointer;">
                                                                <td><?php echo $userId; ?></td>
                                                                <td><?php echo $branchName; ?></td>
                                                                <td><?php echo ucwords(strtolower($userFullName)); ?></td>
                                                                <td><?php echo $totalWorkingDays; ?></td>
                                                                <td><?php echo $totalPresentDays; ?></td>
                                                                <td><?php echo $overTimeHours . " hr " . $overTimeMinutes . " min"; ?></td>
                                                                <td><?php echo $takenOverTimeHours . " hr " . $takenOverTimeMinutes . " min"; ?></td>
                                                                <td><?php echo $previousMonthRestOverTimeHours . " hr " . $previousMonthRestOverTimeMinutes . " min"; ?></td>
                                                                <!-- <td><?php echo $totalOverTime; ?></td> -->
                                                                <td><b class="<?php echo $extraClass;?>"><?php echo $extras; ?></b></td>
                                                                <td><b class="<?php echo $leaveClass;?>"><?php echo $previousMonthLeaveCount; ?></b></td>
                                                                <td><b class="<?php echo $CurrentLeaveClass;?>"><?php echo $presentMonthLeaveCount; ?></b></td>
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
		<!-- CSV -->
		<script>
			document.getElementById('btnCsv').addEventListener('click', function () {
			const tableEl = document.getElementById('attendanceReportTable');
			if (!tableEl) return;

			// ===== Grab the title core (without the bold month-year) =====
			const headingEl = document.querySelector('.card-header .card-title');
			let titleCore = 'Attendance Report';
			if (headingEl) 
			{
				const firstTextNode = Array.from(headingEl.childNodes)
				.find(n => n.nodeType === Node.TEXT_NODE && n.textContent.trim().length);
				titleCore = (firstTextNode ? firstTextNode.textContent : headingEl.textContent).trim();
			}

			// ===== Extract Month, Year (mirror the PDF logic) =====
			let monthYear = '';
			// 1) Inside the title (b/strong/span.text-info)
			const myInTitle = headingEl && headingEl.querySelector('b, strong, .text-info, span.text-info');
			if (myInTitle) monthYear = myInTitle.textContent.trim();

			// 2) Else any obvious month-year badge in header
			if (!monthYear) 
			{
				const elsewhere = document.querySelector('.card-header .text-info, .month-year, .report-month-year');
				if (elsewhere) monthYear = elsewhere.textContent.trim();
			}

			// 3) Else data-* attributes on the table
			if (!monthYear) 
			{
				const m = tableEl.getAttribute('data-month');  // "09" or "9"
				const y = tableEl.getAttribute('data-year');   // "2025"
				if (m && y) 
				{
					const monthNames = [,'January','February','March','April','May','June','July','August','September','October','November','December'];
					const mm = parseInt(m, 10);
					if (monthNames[mm]) monthYear = `${monthNames[mm]}, ${y}`;
				}
			}

			// 4) Else hidden inputs/selects on page
			if (!monthYear) 
			{
				const mEl = document.querySelector('#selectMonth, [name="selectMonth"]');
				const yEl = document.querySelector('#selectYear, [name="selectYear"]');
				const mv = mEl && (mEl.value || mEl.textContent);
				const yv = yEl && (yEl.value || yEl.textContent);
				if (mv && yv) 
				{
					const monthNames = [,'January','February','March','April','May','June','July','August','September','October','November','December'];
					const mm = parseInt(mv, 10);
					if (!isNaN(mm) && monthNames[mm]) monthYear = `${monthNames[mm]}, ${yv}`;
				}
			}

			// 5) Final fallback: current month-year
			if (!monthYear) 
			{
				const d = new Date();
				monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); // e.g., "October, 2025"
			}

			// ===== Build SAFE filename: "Attendance Report - September, 2025.csv" =====
			let fileName = `${titleCore}${monthYear ? ' - ' + monthYear : ''}`;
			fileName = fileName.replace(/[\\\/:*?"<>|]/g, '').trim() + '.csv';

			// ===== CSV export (unchanged) =====
			const hasDT = window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableEl);
			const textify = el => el.textContent.replace(/\s+/g, ' ').trim();
			const rows = [];

			if (hasDT) 
			{
				const api = jQuery(tableEl).DataTable();

				// Header
				const header = api.columns().header().toArray().map(th => th.textContent.trim());
				rows.push(header);

				// All rows (respect current search/filter)
				api.rows({ search: 'applied' }).every(function () {
					const data = this.data();
					const row = (Array.isArray(data) ? data : Object.values(data)).map(v => 
						String(v).replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim()
					);
					rows.push(row);
				});
			} 
			else 
			{
				// Plain table export
				const trs = tableEl.querySelectorAll('thead tr, tbody tr');
				trs.forEach(tr => rows.push(Array.from(tr.children).map(textify)));
			}

			// to CSV
			const csvLine = arr => arr.map(v => {
				v = String(v ?? '');
				const needsQuote = /[",\n]/.test(v);
				v = v.replace(/"/g, '""');
				return needsQuote ? `"${v}"` : v;
			}).join(',');

			const csv = rows.map(csvLine).join('\r\n');

			// Download (with BOM for Excel)
			const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
			if (navigator.msSaveBlob) 
			{
				navigator.msSaveBlob(blob, fileName);
			} 
			else 
			{
				const url = URL.createObjectURL(blob);
				const a = document.createElement('a');
				a.href = url;
				a.download = fileName;
				document.body.appendChild(a);
				a.click();
				document.body.removeChild(a);
				URL.revokeObjectURL(url);
			}
			});
		</script>
		<!-- PDF -->
		<script>
			document.getElementById('btnPdf').addEventListener('click', function () {
			const { jsPDF } = window.jspdf;

			const tableEl = document.getElementById('attendanceReportTable');
			if (!tableEl) return;

			/* =========================
				TITLE / MONTH-YEAR / FILENAME
				========================= */
			const headingEl = document.querySelector('.card-header .card-title');

			// Title core (text before any <b>/<span> inside the title)
			let titleCore = 'Attendance Report';
			if (headingEl) 
			{
				const firstTextNode = Array.from(headingEl.childNodes)
				.find(n => n.nodeType === Node.TEXT_NODE && n.textContent.trim().length);
				titleCore = (firstTextNode ? firstTextNode.textContent : headingEl.textContent).trim();
			}

			// Month-Year extraction (robust)
			let monthYear = '';
			// 1) Inside title (b/strong/.text-info)
			const myInTitle = headingEl && headingEl.querySelector('b, strong, .text-info, span.text-info');
			if (myInTitle) monthYear = myInTitle.textContent.trim();

			// 2) Else visible month badge elsewhere in header
			if (!monthYear) 
			{
				const elsewhere = document.querySelector('.card-header .text-info, .month-year, .report-month-year');
				if (elsewhere) monthYear = elsewhere.textContent.trim();
			}

			// 3) Else data-* attributes on the table
			if (!monthYear) 
			{
				const m = tableEl.getAttribute('data-month'); // "09" or "9"
				const y = tableEl.getAttribute('data-year');  // "2025"
				if (m && y) 
				{
					const monthNames = [,'January','February','March','April','May','June','July','August','September','October','November','December'];
					const mm = parseInt(m, 10);
					if (monthNames[mm]) monthYear = `${monthNames[mm]}, ${y}`;
				}
			}

			// 4) Else hidden inputs/selects
			if (!monthYear) {
				const mEl = document.querySelector('#selectMonth, [name="selectMonth"]');
				const yEl = document.querySelector('#selectYear, [name="selectYear"]');
				const mv = mEl && (mEl.value || mEl.textContent);
				const yv = yEl && (yEl.value || yEl.textContent);
				if (mv && yv) 
				{
					const monthNames = [,'January','February','March','April','May','June','July','August','September','October','November','December'];
					const mm = parseInt(mv, 10);
					if (!isNaN(mm) && monthNames[mm]) monthYear = `${monthNames[mm]}, ${yv}`;
				}
			}

			// 5) Final fallback: current month-year
			if (!monthYear) 
			{
				const d = new Date();
				monthYear = d.toLocaleString('en-US', { month: 'long', year: 'numeric' }); // e.g., "October, 2025"
			}

			// Build safe filename: "Attendance Report - September, 2025.pdf"
			let fileName = `${titleCore}${monthYear ? ' - ' + monthYear : ''}`;
			fileName = fileName.replace(/[\\\/:*?"<>|]/g, '').trim() + '.pdf';

			/* =========================
				PDF SETUP
				========================= */
			const doc = new jsPDF({ orientation: 'portrait', unit: 'pt', format: 'a4' });
			const pageW = doc.internal.pageSize.getWidth();
			const pageH = doc.internal.pageSize.getHeight();
			const marginX = 30;
			const topGap = 26;

			// Banner
			doc.setFillColor(146, 208, 80);
			doc.rect(marginX, topGap, pageW - marginX * 2, 36, 'F');
			doc.setFont('helvetica', 'bold');
			doc.setFontSize(13);
			doc.setTextColor(0, 0, 0);
			const bannerText = (titleCore || 'Attendance Report').toUpperCase();
			doc.text(bannerText, pageW / 2, topGap + 23, { align: 'center', baseline: 'middle' });

			/* =========================
				TABLE → PDF (ONLY FIRST 3 + LAST COLUMN, ALL DT PAGES)
				========================= */
			const hasDT = window.jQuery && jQuery.fn && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable(tableEl);
			const sanitize = v => String(v ?? '').replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();

			if (hasDT) 
			{
				const api = jQuery(tableEl).DataTable();

				// All headers from DT
				const allHeaders = api.columns().header().toArray().map(th => th.textContent.trim());
				const colCount = allHeaders.length;

				// Subset: first 3 and last (deduped & in-range)
				const subset = [0, 1, 2, colCount - 1].filter((i, idx, arr) =>
				i >= 0 && i < colCount && arr.indexOf(i) === idx
				);

				// Head
				const headers = subset.map(i => allHeaders[i]);
				const head = [headers];

				// Body from ALL filtered rows (ignoring paging)
				const body = [];
				api.rows({ search: 'applied' }).every(function (rowIdx) {
					const data = this.data();
					const row = Array.isArray(data) ? data : Object.values(data);
					const rowArr = subset.map(colIdx => sanitize(row[colIdx]));
					body.push(rowArr);
				});

				// Column alignment (heuristic by header name)
				const upper = headers.map(h => h.toUpperCase());
				const leftNames = new Set(['EMPLOYEE NAME', 'EMPLOYEE ID', 'BRANCH NAME']);
				const colStyles = {};
				for (let i = 0; i < headers.length; i++) {
				colStyles[i] = leftNames.has(upper[i]) ? { halign: 'left' } : { halign: 'right' };
				}

				doc.autoTable({
				head,
				body,
				startY: topGap + 52,
				margin: { left: marginX, right: marginX },
				theme: 'grid',
				styles: { font: 'helvetica', fontSize: 9, cellPadding: 5, lineColor: [180,180,180], lineWidth: 0.4 },
				headStyles: { fillColor: [255,230,128], textColor: [0,0,0], fontStyle: 'bold', halign: 'center' },
				columnStyles: colStyles,
				didDrawPage: function () {
					doc.setFontSize(8);
					doc.setTextColor(80);
					doc.text('Page ' + doc.internal.getNumberOfPages(), pageW - marginX, pageH - 12, { align: 'right' });
				}
				});

			} 
			else 
			{
				// Plain HTML table
				const ths = Array.from(tableEl.querySelectorAll('thead th'));
				const colCount = ths.length;

				// Subset: first 3 and last (deduped & in-range)
				const subset = [0, 1, 2, colCount - 1].filter((i, idx, arr) =>
				i >= 0 && i < colCount && arr.indexOf(i) === idx
				);

				// Head
				const headers = subset.map(i => ths[i].textContent.trim());
				const head = [headers];

				// Body
				const trs = Array.from(tableEl.querySelectorAll('tbody tr'));
				const body = trs.map(tr => {
				const tds = Array.from(tr.children);
				return subset.map(i => sanitize(tds[i] ? tds[i].innerHTML : ''));
				});

				// Column alignment (heuristic by header name)
				const upper = headers.map(h => h.toUpperCase());
				const leftNames = new Set(['EMPLOYEE NAME', 'EMPLOYEE ID', 'BRANCH NAME']);
				const colStyles = {};
				for (let i = 0; i < headers.length; i++) {
				colStyles[i] = leftNames.has(upper[i]) ? { halign: 'left' } : { halign: 'right' };
				}

				doc.autoTable({
				head,
				body,
				startY: topGap + 52,
				margin: { left: marginX, right: marginX },
				theme: 'grid',
				styles: { font: 'helvetica', fontSize: 9, cellPadding: 5, lineColor: [180,180,180], lineWidth: 0.4 },
				headStyles: { fillColor: [255,230,128], textColor: [0,0,0], fontStyle: 'bold', halign: 'center' },
				columnStyles: colStyles,
				didDrawPage: function () {
					doc.setFontSize(8);
					doc.setTextColor(80);
					doc.text('Page ' + doc.internal.getNumberOfPages(), pageW - marginX, pageH - 12, { align: 'right' });
				}
				});
			}

			doc.save(fileName);
			});
		</script>
	</body>
</html>
<?php
	}
?>