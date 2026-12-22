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
		$mainPageName = "Salary Process WFH";
		$subPageName = "Salary Process";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
		<meta name="author" content="">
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
					<section id="headers">
						<div class="row" id="table-contexual">
							<div class="col-12">
								<div class="card"> 
									<div class="card-header">
										<?php
											$presentMonthLastDate = date('t', strtotime(date('Y-m-d')."-0 month"));
											$presentMonth = date('m', strtotime(date('Y-m-d')."-0 month"));
											$presentMonthLetter = date('F', strtotime(date('Y-m-d')."-0 month"));

											$previousYear = date('Y', strtotime(date('Y-m-d')."-0 month"));

											$firstDate = $previousYear."-".$presentMonth."-01 00:00:00";
											$lastDate = $previousYear."-".$presentMonth."-".$presentMonthLastDate." 23:59:59";

											// --- Calculation for Total Working Days & Per Day Salary ---
											$dt = DateTime::createFromFormat('Y-m-d', "$previousYear-$presentMonth-01");
											$selectedFirstYmd = $dt->format('Y-m-01');
											$selectedLastYmd  = $dt->format('Y-m-t');
											$totalDays = (int)$dt->format('t');

											$totalSundays = 0;
											for ($i = 1; $i <= $totalDays; $i++) {
												$dateStr = sprintf('%04d-%02d-%02d', $previousYear, $presentMonth, $i);
												if ((int)date('w', strtotime($dateStr)) === 0) { $totalSundays++; }
											}

											$selectHolidayCount = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) AS cnt FROM master_holiday_list WHERE DATE(holiday_date) >= '".$selectedFirstYmd."' AND DATE(holiday_date) <= '".$selectedLastYmd."' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
											$rowHolidayCount = mysqli_fetch_assoc($selectHolidayCount);
											$holidayCountWeekdays = (int)$rowHolidayCount['cnt'];
											$totalWorkingDays = $totalDays - $totalSundays - $holidayCountWeekdays;

											

											// --- Rest Days Calculation ---
											$restDaysGlobal = 0;
											$curDateCalc = date('Y-m-d');
											$monthEndDateCalc = date('Y-m-d', strtotime($lastDate));

											if($curDateCalc < $monthEndDateCalc)
											{
												$restStartDate = date('Y-m-d', strtotime('+1 day'));
												$dtRestStart = new DateTime($restStartDate);
												$dtRestEnd = new DateTime($monthEndDateCalc);
												$restTotal = $dtRestEnd->diff($dtRestStart)->format("%a") + 1;
												$restSundays = 0;
												$restPeriod = new DatePeriod($dtRestStart, new DateInterval('P1D'), $dtRestEnd->modify('+1 day'));
												foreach($restPeriod as $rp) { if($rp->format('N') == 7) $restSundays++; }
												$restHolQ = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) as cnt FROM master_holiday_list WHERE DATE(holiday_date) BETWEEN '$restStartDate' AND '$monthEndDateCalc' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
												$restHol = ($restHolQ) ? mysqli_fetch_assoc($restHolQ)['cnt'] : 0;
												$restDaysGlobal = max(0, $restTotal - $restSundays - $restHol);
											}
										?>
										<div class="d-flex justify-content-between w-100">
											<h4 class="card-title">Salary - <?php echo $presentMonthLetter.", ".$previousYear;?></h4>
											<div class="text-right">
												<h5 class="mb-0">Working Days This Month: <span class="text-info"><?php echo $totalWorkingDays; ?></span></h5>
											</div>
										</div>
										<input type="hidden" id="globalTotalWorkingDays" value="<?php echo $totalWorkingDays; ?>">
										<input type="hidden" id="globalSalaryMonthLastDate" value="<?php echo date('Y-m-d', strtotime($lastDate)); ?>">
									</div>
									<div class="card-content">
										<div class="card-body card-dashboard">
											<div class="table-responsive"> 
												<table class="table table-bordered mb-0">  
													<thead>
	                                                    <tr class="table-info">
	                                                        <th>Employee ID</th>
	                                                        <th style="min-width: 150px;">Employee Name</th>
	                                                        <th>Per Day Salary</th>
	                                                        <th>Present Days</th>
	                                                        <th>Lenstax Incentive</th>
	                                                        <th>Ticto Incentive</th>
															<th>EveningDesk Incentive</th>
															<th>Overtime Count All Month</th>
															<th>Rest Days This Month</th>
															<th>Total Working Days This Month</th>
	                                                        <th>Gross Salary</th>
	                                                        <th>Advance Amount</th>
	                                                        <th>Need To Pay</th>
	                                                        <th>Generate Salary</th>
	                                                        <th>Net Salary</th>
	                                                    </tr> 
	                                                </thead>
													<tbody>
													<?php
														$counter = 1;  
														if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001') 
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and salary_status = '1' and user_roll = 15 order by first_name asc"); 
														}
														else
														{
															$selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and salary_status = '1' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'"); 
														}
														while($rowEmployee = mysqli_fetch_array($selectEmployee)) 
														{
															$currentMonthStartDate = date('Y-m-01 00:00:00');
															$currentMonthEndDate = date('Y-m-t 23:59:59');

															$tictoIncentive= mysqli_query($conn,"select sum(incentive_amount) as tictoIncentive from user_ticto_incentive where user_id='".$rowEmployee['user_id']."' and incentive_taken='1' and incentive_lock_date_time >= '$currentMonthStartDate' and incentive_lock_date_time <= '$currentMonthEndDate'");
															$tictoIncentive= mysqli_fetch_array($tictoIncentive);

															$eveningdeskIncentive= mysqli_query($conn,"select sum(incentive_amount) as eveningdeskIncentive from user_eveningdesk_incentive where user_id='".$rowEmployee['user_id']."' and incentive_taken='1' and incentive_lock_date_time >= '$currentMonthStartDate' and incentive_lock_date_time <= '$currentMonthEndDate'");
															$eveningdeskIncentive= mysqli_fetch_array($eveningdeskIncentive);

															$addedDate = $rowEmployee['created_on'];
															$todayDate = date("Y-m-d");
															$previousDate = strtotime("-7 day", strtotime($todayDate)); 
															$toPreviousdate = date("Y-m-d", $previousDate);
														
															$perDaySalary = ($rowEmployee['basic_amount']/ $totalWorkingDays);

															$full_name = $rowEmployee['first_name']." ".$rowEmployee['middle_name']." ".$rowEmployee['last_name'];
															$selectPaidIncentive = mysqli_query($conn,"select sum(incentive_amount) as paidIncentive from user_incentive_table where user_id='".$rowEmployee['user_id']."' and incentive_taken='1' and admin_approve='1' and incentive_taken_date >= '$currentMonthStartDate' and incentive_taken_date <= '$currentMonthEndDate'");
															$rowPaidIncentive = mysqli_fetch_array($selectPaidIncentive);
															
															if($rowPaidIncentive['paidIncentive']=="")
															{
																$total_paid_incentive = "0.00";
															}
															else
															{
																$total_paid_incentive = $rowPaidIncentive['paidIncentive']; 
															}

															if($tictoIncentive['tictoIncentive']=="")
															{
																$total_paid_ticto_incentive = "0.00";
															}
															else
															{
																$total_paid_ticto_incentive = $tictoIncentive['tictoIncentive']; 
															}

															if($eveningdeskIncentive['eveningdeskIncentive']=="")
															{
																$total_paid_eveningdesk_incentive = "0.00";
															}
															else
															{
																$total_paid_eveningdesk_incentive = $eveningdeskIncentive['eveningdeskIncentive']; 
															}

															$selectAdvance = mysqli_query($conn,"select sum(advance_amount) as advance from user_advance_table where user_id='".$rowEmployee['user_id']."' and advance_taken='0'");
															$rowAdvance = mysqli_fetch_array($selectAdvance);
															if($rowAdvance['advance']=="")
															{
																$total_advance = "0.00";
															}
															else
															{
																$total_advance = $rowAdvance['advance'];
															}

															// --- CALCULATION for "Total Present Days Till Date" ---
															$salaryMonthStartDate = date('Y-m-d', strtotime($firstDate));
															$salaryMonthEndDate = date('Y-m-d', strtotime($lastDate));

															$selectPunchDetailsTillDate = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$rowEmployee['user_id']."' AND (STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."' OR STR_TO_DATE(fetched_date, '%Y-%m-%d') BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."') AND ((TIME(in_time) < '11:00:00' AND TIME(work_time) >= '08:00:00') OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00'))");
															$totalPresentDaysTillDate = mysqli_num_rows($selectPunchDetailsTillDate);

															$selectWorkNotCompleteDetailsTillDate = mysqli_query($conn, "
																SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work
																FROM ( SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$rowEmployee['user_id']."' AND work_status_approval != '1' UNION SELECT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$rowEmployee['user_id']."' AND work_status_approval != '1' UNION SELECT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$rowEmployee['user_id']."' AND work_status_approval != '1' UNION SELECT target_date FROM lenstax_work_details_table WHERE assign_to = '".$rowEmployee['user_id']."' AND work_status_approval != '1' UNION SELECT target_date FROM ticto_work_details_table WHERE assign_to = '".$rowEmployee['user_id']."' AND work_status_approval != '1' UNION SELECT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$rowEmployee['user_id']."' AND work_status_approval != '1' UNION SELECT target_date FROM eveningdesk_work_details_table WHERE assign_to = '".$rowEmployee['user_id']."' AND work_status_approval != '1' ) AS wd
																JOIN master_attendance_punch_details ap ON (wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') OR wd.target_date = STR_TO_DATE(ap.fetched_date, '%Y-%m-%d'))
																WHERE ap.employee_id = '".$rowEmployee['user_id']."' AND ((TIME(ap.in_time) < '11:00:00' AND TIME(ap.work_time) >= '08:00:00') OR (TIME(ap.in_time) >= '11:00:00' AND TIME(ap.in_time) < '12:00:00' AND TIME(ap.work_time) >= '09:00:00') OR (TIME(ap.in_time) >= '13:30:00' AND TIME(ap.in_time) <= '15:00:00' AND TIME(ap.work_time) >= '08:00:00'))
																AND wd.target_date BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."'
															");
															$rowWorkNotCompleteDetailsTillDate = mysqli_fetch_array($selectWorkNotCompleteDetailsTillDate);
															$totalNotWorkCompletedDaysTillDate = ($rowWorkNotCompleteDetailsTillDate) ? (int)$rowWorkNotCompleteDetailsTillDate['days_notcompleted_work'] : 0;
															$finalTotalPresentDaysTillDate = $totalPresentDaysTillDate - $totalNotWorkCompletedDaysTillDate;

															// --- Calculation for Overtime (10 hours = 1 day) ---
															$queryTotalOT = mysqli_query($conn, "SELECT SUM(TIME_TO_SEC(rest_over_time)) as seconds FROM master_attendance_punch_details WHERE employee_id = '".$rowEmployee['user_id']."' AND over_time_locked='0'");
															$rowTotalOT = mysqli_fetch_array($queryTotalOT);
															$totalOTSecs = ($rowTotalOT['seconds']) ? $rowTotalOT['seconds'] : 0;
															$overtimeDaysCalc = floor($totalOTSecs / 36000); 

															// Default Total Present Days (without overtime clicked yet)
															$defaultTotalPresentDays = $finalTotalPresentDaysTillDate + $restDaysGlobal+$overtimeDaysCalc;

															// Initial Gross Salary (Based on standard present days)
															$gross_salary = ($defaultTotalPresentDays * $perDaySalary) + $total_paid_incentive + $total_paid_ticto_incentive + $total_paid_eveningdesk_incentive;

															$selectSalaryDetails = mysqli_query($conn, "select * from ems_salary_details where user_id='".$rowEmployee['user_id']."' and salary_month='".$presentMonth."' and salary_year='".$previousYear."'");
															if(mysqli_num_rows($selectSalaryDetails)>0)
															{
																$rowSalaryDetails = mysqli_fetch_array($selectSalaryDetails); 
																$selectCount = mysqli_query($conn, "select * from user_attendance_count_details where user_id='".$rowEmployee['user_id']."' and month='".$presentMonth."' and year='".$previousYear."'");
																$rowCount = mysqli_fetch_array($selectCount);

													?>
														<tr>
															<th>
	                                                        	<?php echo $rowEmployee['user_id'];?> 
	                                                        	<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $rowEmployee['user_id'];?>">  
                                                        	</th>
	                                                        <th><b style="color: #ea5455;"><?php echo $full_name;?></b></th>
	                                                        <th><input type="text" value="<?php echo number_format($perDaySalary, 2);?>" style="width: 60px;" disabled></th>
	                                                        <th><input type="text" id="presentDays<?php echo $counter;?>" value="<?php echo $rowCount['present_days'];?>" style="width: 60px;" disabled></th>
	                                                        <th><input type="number" id="incentive<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['total_incentive'];?>" style="width: 80px;" disabled></th>
	                                                        <th><input type="number" id="tictoIncentive<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['ticto_incentive'];?>" style="width: 80px;" disabled></th>
															<th><input type="number" id="eveningdeskIncentive<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['eveningdesk_incentive'];?>" style="width: 80px;" disabled></th>
															<th><input type="text" value="<?php echo $rowCount['overtime_extras'];?>" style="width: 60px;" disabled></th>
															<th><input type="text" value="0" style="width: 60px;" disabled></th>
															<th><input type="text" value="<?php echo $rowCount['total_present_days'];?>" style="width: 60px;" disabled></th>
	                                                        <th><input type="number" id="grossSalary<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['gross_salary'];?>" style="width: 100px;" disabled></th>
	                                                        <th><input type="number" id="advanceAmount<?php echo $counter;?>" value="<?php echo $rowSalaryDetails['advance_amount'];?>" style="width: 80px;" disabled></th>
	                                                        <th><input type="number" id="needToPay<?php echo $counter;?>" value="<?php echo round($rowSalaryDetails['gross_salary'] - $rowSalaryDetails['advance_amount']);?>" style="width: 100px;" disabled></th>
	                                                        <th id="tdSubmitStatus<?php echo $counter;?>" class="text-center">
	                                                        	<div class="chip chip-success mr-1">
						                                            <div class="chip-body">
						                                                <div class="avatar">
						                                                    <i class="feather icon-slash"></i> 
						                                                </div>
						                                                <span class="chip-text">Locked</span>  
						                                            </div>
						                                        </div>
	                                                        </th>
															<th><input type="number" id="netSalary<?php echo $counter;?>" placeholder="Net Salary" value="<?php echo $rowSalaryDetails['net_salary'];?>" style="width: 100px;" disabled></th>
	                                                    </tr> 
													<?php
															}
															else 
															{
													?>
														<tr>
	                                                        <th>
	                                                        	<?php echo $rowEmployee['user_id'];?>
	                                                        	<input type="hidden" id="valueId<?php echo $counter;?>" value="<?php echo $rowEmployee['user_id'];?>"> 
	                                                        	<input type="hidden" id="basicAmount<?php echo $counter;?>" value="<?php echo $rowEmployee['basic_amount'];?>">
                                                        	</th>
	                                                        <th>
	                                                        	<?php 
		                                                        	if($addedDate>=$toPreviousdate)
		                                                        	{
		                                                        ?>
		                                                        		<b><?php echo $full_name;?></b>
		                                                        <?php
		                                                        	}
		                                                        	else
		                                                        	{
		                                                        		echo $full_name;
		                                                        	}
	                                                        	?>
                                                        	</th>
	                                                        <th><input type="text" id="globalPerDaySalary" value="<?php echo number_format($perDaySalary, 2);?>" style="width: 60px;" disabled></th>
	                                                        <th><input type="text" id="presentDays<?php echo $counter;?>" value="<?php echo $finalTotalPresentDaysTillDate;?>" style="width: 60px;" disabled></th>
	                                                        <th><input type="number" id="incentive<?php echo $counter;?>" value="<?php echo round($total_paid_incentive);?>" style="width: 80px;" disabled></th>
	                                                        <th><input type="number" id="tictoIncentive<?php echo $counter;?>" value="<?php echo ($total_paid_ticto_incentive);?>" style="width: 80px;" disabled></th>
															<th><input type="number" id="eveningdeskIncentive<?php echo $counter;?>" value="<?php echo ($total_paid_eveningdesk_incentive);?>" style="width: 80px;" disabled></th>
	                                                        <th>
																<div class="d-flex">
																	<input type="number" id="calculatedOvertime<?php echo $counter;?>" style="width: 80px;" disabled value="<?php echo $overtimeDaysCalc; ?>">
																	<!-- <input type="text" id="overtimeDays<?php echo $counter;?>" value="0" style="width: 50px; margin-right: 5px;" disabled>
																	<button type="button" id="overtimeBtn<?php echo $counter;?>" class="btn btn-icon btn-outline-primary btn-sm" onclick="countOvertime(<?php echo $counter;?>)"><i class="feather icon-refresh-cw"></i></button> -->
																</div>
	                                                        </th>
															<th><input type="text" id="restDays<?php echo $counter;?>" value="<?php echo $restDaysGlobal;?>" style="width: 60px;" disabled></th>
															<th><input type="text" id="totalPresentDays<?php echo $counter;?>" value="<?php echo (int)$defaultTotalPresentDays;?>" style="width: 60px;" disabled></th>
	                                                        <th><input type="number" id="grossSalary<?php echo $counter;?>" value="<?php echo round(number_format($gross_salary,2,'.','' ));?>" style="width: 100px;" disabled></th>
	                                                        <th>
																<input type="number" id="advanceAmount<?php echo $counter;?>" value="<?php echo round($total_advance);?>" placeholder="0" style="width: 80px;" disabled>
	                                                        </th>
	                                                        <th><input type="number" id="needToPay<?php echo $counter;?>" value="<?php echo round($gross_salary - $total_advance);?>" style="width: 100px;" disabled></th>
	                                                        <th id="tdSubmitStatus<?php echo $counter;?>" class="text-center">
																<?php if($_SESSION['userDataLenstaxCrm']['user_id']=='1000001') { ?>
	                                                        		<button type="button" class="btn btn-outline-info round mr-1 btn-sm" onclick="calculateSalary(<?php echo $counter; ?>);">Generate</button>
																<?php } else { echo "Not Generated"; } ?>
	                                                        </th>
	                                                        <th><input type="number" id="netSalary<?php echo $counter;?>" value="<?php echo round($gross_salary);?>" placeholder="Net Salary" style="width: 100px;" disabled></th>
	                                                    </tr> 
													<?php
															}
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
		<script>

			function updateCalculations(x) {
				var perDaySalary = parseFloat(document.getElementById("globalPerDaySalary").value) || 0;
				var totalPresentDays = parseInt(document.getElementById("totalPresentDays"+x).value) || 0;
				var incentive = parseFloat(document.getElementById("incentive"+x).value) || 0;
				var ticto = parseFloat(document.getElementById("tictoIncentive"+x).value) || 0;
				var evening = parseFloat(document.getElementById("eveningdeskIncentive"+x).value) || 0;
				var advance = parseFloat(document.getElementById("advanceAmount"+x).value) || 0;

				// Gross = (Total Present Days * Per Day) + Incentives
				var gross = (totalPresentDays * perDaySalary) + incentive + ticto + evening;
				document.getElementById("grossSalary" + x).value = Math.round(gross); // Round to nearest integer

				// Need To Pay = Gross - Advance
				var needToPay = gross - advance;
				if (document.getElementById("needToPay" + x)) {
					document.getElementById("needToPay" + x).value = Math.round(needToPay);
				}

				// Net = Gross
				var net = gross;
				document.getElementById("netSalary" + x).value = Math.round(net); // Round to nearest integer
			}

			function calculateSalary(x)
			{
				// Ensure latest calculations
				updateCalculations(x);

				valueId = document.getElementById("valueId"+x).value;
				incentive = document.getElementById("incentive"+x).value;
				tictoIncentive = document.getElementById("tictoIncentive"+x).value;
				eveningdeskIncentive = document.getElementById("eveningdeskIncentive"+x).value;
				grossSalary = document.getElementById("grossSalary"+x).value;
				advanceAmount = document.getElementById("advanceAmount"+x).value;
				netSalary = document.getElementById("netSalary"+x).value;

				var presentDays = document.getElementById("presentDays"+x).value;
				var totalWorkingDays = document.getElementById("globalTotalWorkingDays").value;
				var lastDate = document.getElementById("globalSalaryMonthLastDate").value;
				var basicSalary = document.getElementById("basicAmount"+x).value;
				
				// Sending Gross Salary derived from (Present*PerDay) as the "basic" component if needed, 
				// or we just rely on grossSalary. To keep backend happy if it requires 'basicSalary', we can send a calculated value or 0.
				// Assuming backend sums components or just takes gross. We'll send grossSalary.
				// For backward compatibility with existing backend params:
				extraAllowance = 0; 
				// basicSalary = 0; // The logic has moved to per-day calc included in Gross

				var datastring = "status=lockSalary&userId="+valueId+"&basicSalary="+basicSalary+"&incentive="+incentive+"&tictoIncentive="+tictoIncentive+"&eveningdeskIncentive="+eveningdeskIncentive+"&grossSalary="+grossSalary+"&advanceAmount="+advanceAmount+"&netSalary="+netSalary+"&presentDays="+presentDays+"&totalWorkingDays="+totalWorkingDays+"&lastDate="+lastDate;
				$.ajax({
						type: 'POST',
						url: 'backendFilesFolders/manageSalaryBackendWFH',
						data: datastring,
						success: function (result) 
						{
							console.log(result);
							// alert(result);
							// document.getElementById('test').value=result;
							str1=result;
							str1=str1.trim();
							
							if(!(str1.localeCompare("1")))
							{
								alert("Salary Locked Successfully !!!");
								document.getElementById("tdSubmitStatus"+x).innerHTML = '<div class="chip chip-success mr-1"><div class="chip-body"><div class="avatar"><i class="feather icon-check-circle"></i></div><span class="chip-text">Locked</span></div></div>';
								location.reload();
							}
							else if(!(str1.localeCompare("3")))
							{
								alert("Error in salary status !!!");
								location.reload();
							}
							else
							{
								alert("Database error "+result+" !!!");
								return;
							}
						}
					});
			}
		</script>
		<script type="text/javascript">
		    $(document).ready(function () {
			    $('#myTable').DataTable({
			        paging: false
			    });
			});
		</script>
	</body>
</html> 
<?php
	}
?> 