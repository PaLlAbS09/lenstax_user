<?php
	ob_start();
	session_start(); 
	include '../base/databaseConnection.php';

	// --- Helpers: TIME <-> seconds ---
	function hms_to_seconds($hms) 
	{
		if ($hms === null || $hms === '') return 0;
		$parts = explode(':', $hms);
		$h = isset($parts[0]) ? (int)$parts[0] : 0;
		$m = isset($parts[1]) ? (int)$parts[1] : 0;
		$s = isset($parts[2]) ? (int)$parts[2] : 0;
		return ($h * 3600) + ($m * 60) + $s;
	}
	function seconds_to_hms($secs) 
	{
		$secs = max(0, (int)$secs);
		$h = floor($secs / 3600);
		$m = floor(($secs % 3600) / 60);
		$s = $secs % 60;
		return sprintf('%02d:%02d:%02d', $h, $m, $s);
	}

	if(isset($_POST['status']) && $_POST['status'] == 'lockSalary')
	{
		$userId = $_POST['userId'];
		$lastDateOfPrevMonth = $_POST['lastDate']; // Y-m-d
		$totalPresentDaysAfterCalculateWorkCompletion = $_POST['presentDays'];
		$totalWorkingDays = $_POST['totalWorkingDays'];

		$basicSalary = isset($_POST['basicSalary']) ? $_POST['basicSalary'] : 0;  
		$incentive = isset($_POST['incentive']) ? $_POST['incentive'] : 0;
		$tictoIncentive = isset($_POST['tictoIncentive']) ? $_POST['tictoIncentive'] : 0;
		$eveningdeskIncentive = isset($_POST['eveningdeskIncentive']) ? $_POST['eveningdeskIncentive'] : 0;
		$grossSalary = isset($_POST['grossSalary']) ? $_POST['grossSalary'] : 0; 
		$advanceAmount = isset($_POST['advanceAmount']) ? $_POST['advanceAmount'] : 0; 
		$extraAllowance = isset($_POST['extraAllowance']) ? $_POST['extraAllowance'] : 0; 
		$netSalary = isset($_POST['netSalary']) ? $_POST['netSalary'] : 0; 
		

		$whenadded = date('Y-m-d H:i:s');
		$TEN_HOURS_SECS = 10 * 3600;

		// Date logic to determine Months for attendance_count_details
		$dt = new DateTime($lastDateOfPrevMonth);
		$previousMonth = $dt->format('m');
		$previousYear = $dt->format('Y');
		$dt->modify('-1 month');
		$prevToPrevMonth = $dt->format('m');
		$prevToPrevYear = $dt->format('Y');

		// --- Process Start ---
		$sqlTotalOT = "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(rest_over_time))) AS total_ot FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND over_time_locked='0'";
        
        $resOT = mysqli_query($conn, $sqlTotalOT);
        $rowOT = mysqli_fetch_assoc($resOT);
        $totalOTHms  = ($rowOT && !empty($rowOT['total_ot'])) ? $rowOT['total_ot'] : '00:00:00';
        $totalOTSecs = hms_to_seconds($totalOTHms);

        // Convert every full 10 hours to extra present days
        $extraPresentFromOT = intdiv($totalOTSecs, $TEN_HOURS_SECS);

        // Effective present days after adding OT-based days
        $effectivePresentDays = $totalPresentDaysAfterCalculateWorkCompletion + $extraPresentFromOT;
        $todayDate = date('Y-m-d');
		if($todayDate < $lastDateOfPrevMonth)
		{
			$startDateRest = date('Y-m-d', strtotime('+1 day'));
			$dtStart = new DateTime($startDateRest);
			$dtEnd = new DateTime($lastDateOfPrevMonth);
			$restDays = $dtEnd->diff($dtStart)->format("%a") + 1;

			// Subtract Sundays
			$sundays = 0;
			$period = new DatePeriod($dtStart, new DateInterval('P1D'), $dtEnd->modify('+1 day'));
			foreach($period as $dt) { if($dt->format('N') == 7) $sundays++; }

			// Subtract Holidays
			$holRes = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) as cnt FROM master_holiday_list WHERE DATE(holiday_date) BETWEEN '$startDateRest' AND '$lastDateOfPrevMonth' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
			$holCount = ($holRes) ? mysqli_fetch_assoc($holRes)['cnt'] : 0;

			$effectivePresentDays += ($restDays - $sundays - $holCount);
		}

        // Calculate leave against working days
        $leaveCountOfPreviousMonth = $effectivePresentDays - $totalWorkingDays;

        $selectPrevToPrevMonthLeaveCount = mysqli_query($conn, "select * from user_attendance_count_details where month='".$prevToPrevMonth."' and year='".$prevToPrevYear."' and user_id='".$userId."' limit 1");
        $rowPrevToPrevMonthLeaveCount = mysqli_fetch_array($selectPrevToPrevMonthLeaveCount);
        $previousToPreviousMonthLeaveCount = isset($rowPrevToPrevMonthLeaveCount['present_leave_count']) ? (int)$rowPrevToPrevMonthLeaveCount['present_leave_count'] : 0;

        $finalLeaveCountForPreviousMonth = $previousToPreviousMonthLeaveCount + $leaveCountOfPreviousMonth;
        
        $proceedToLockSalary = false;

        if(mysqli_num_rows(mysqli_query($conn, "select * from user_attendance_count_details where month='".$previousMonth."' and year='".$previousYear."' and user_id='".$userId."' limit 1")) == 0) 
        {
            $insertUserAttendanceCountTable = mysqli_query($conn,"insert into user_attendance_count_details set user_id='".$userId."',month='".$previousMonth."',year='".$previousYear."',total_working_days='".$totalWorkingDays."',present_days='".$totalPresentDaysAfterCalculateWorkCompletion."', overtime_extras='".$extraPresentFromOT."',total_present_days='".$effectivePresentDays."',previous_leave_count='".$previousToPreviousMonthLeaveCount."',present_leave_count='".$finalLeaveCountForPreviousMonth."',created_date_time='".$whenadded."'");
            
            if($insertUserAttendanceCountTable)
            {
                // ============= Allocate taken/rest overtime per day rows =============
                $toTakeSecs = $extraPresentFromOT * $TEN_HOURS_SECS; 

                $rowsRes = mysqli_query($conn,"SELECT id, taken_over_time, rest_over_time FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') <= '".$lastDateOfPrevMonth."' ORDER BY STR_TO_DATE(fetched_date, '%d/%m/%Y') ASC, in_time ASC");
                while ($r = mysqli_fetch_assoc($rowsRes)) 
                {
                    if ($toTakeSecs <= 0) break;
                    $rowId  = (int)$r['id'];

                    $takenSecs = hms_to_seconds($r['taken_over_time'] ?: '00:00:00');
                    $restSecs  = hms_to_seconds($r['rest_over_time']  ?: '00:00:00');

                    if ($restSecs <= 0) continue;

                    $takeNow       = min($restSecs, $toTakeSecs);
                    $newTakenSecs  = $takenSecs + $takeNow;
                    $newRestSecs   = $restSecs  - $takeNow;

                    $takenHms = seconds_to_hms($newTakenSecs);
                    $restHms  = seconds_to_hms($newRestSecs);
                    $overTimeLock = ($restHms == "00:00:00") ? '1' : '0';

                    $updatePunchDetails = mysqli_query($conn,"UPDATE master_attendance_punch_details SET taken_over_time = '".$conn->real_escape_string($takenHms)."', rest_over_time  = '".$conn->real_escape_string($restHms)."', over_time_locked='".$overTimeLock."', overtime_locked_date_time='".date('Y-m-d H:i:s')."' WHERE id = '".$rowId."'");
                    $toTakeSecs -= $takeNow; 
				}
				$proceedToLockSalary = true;
			}
		}
		else
        {
			// Already processed
			$proceedToLockSalary = true;
        }

		if($proceedToLockSalary)
		{
			$presentMonthSalary = date('m', strtotime(date('Y-m-d')."-0 month"));
			$previousYearSalary = date('Y', strtotime(date('Y-m-d')."-0 month"));

			$insertSalary = mysqli_query($conn,"insert into ems_salary_details set user_id='".$userId."',basic_salary='".$basicSalary."',total_incentive='".$incentive."',ticto_incentive='".$tictoIncentive."',eveningdesk_incentive='".$eveningdeskIncentive."',gross_salary='".$grossSalary."',advance_amount='".$advanceAmount."',net_salary='".$netSalary."',salary_month='".$presentMonthSalary."',salary_year='".$previousYearSalary."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date_time='".date('Y-m-d H:i:s')."',status='1'");
			if($advanceAmount!=0.00 && $advanceAmount!="")
			{
				$deductionLeft = $advanceAmount;
				$resAdv = mysqli_query($conn, "SELECT advance_amount, adjusted_amount, created_on FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' ORDER BY created_on ASC");
				if($resAdv) {
					while ($rowAdv = mysqli_fetch_array($resAdv)) {
						if ($deductionLeft <= 0) break;
						
						$currentAdvance = $rowAdv['advance_amount'] ? $rowAdv['advance_amount'] : 0;
						$currentAdjusted = $rowAdv['adjusted_amount'] ? $rowAdv['adjusted_amount'] : 0;
						$remainingOnThis = $currentAdvance - $currentAdjusted;
						
						if ($remainingOnThis > 0) {
							if ($deductionLeft >= $remainingOnThis) {
								$deductNow = $remainingOnThis;
								$newAdjusted = $currentAdjusted + $deductNow;
								$newAdvanceTaken = '1';
							} else {
								$deductNow = $deductionLeft;
								$newAdjusted = $currentAdjusted + $deductNow;
								$newAdvanceTaken = '0';
							}
							
							$updateQuery = "UPDATE user_advance_table SET adjusted_amount='$newAdjusted', advance_taken='$newAdvanceTaken', remarks='Adjusted from Salary WFH'";
							if ($newAdvanceTaken == '1') {
								$updateQuery .= ", advance_taken_date='".date('Y-m-d H:i:s')."'";
							}
							$updateQuery .= " WHERE user_id='$userId' AND advance_amount='{$rowAdv['advance_amount']}' AND created_on='{$rowAdv['created_on']}' AND advance_taken='0' LIMIT 1";
							
							mysqli_query($conn, $updateQuery);
							$deductionLeft -= $deductNow;
						}
					}
				}
			}
			// if($incentive!=0.00)
            // {
			// 	$updateIncentiveStatus = mysqli_query($conn, "update user_incentive_table set incentive_taken='1',incentive_taken_date='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0' and admin_approve='1'"); 
			// }
			// if($tictoIncentive!=0.00)
			// {
			// 	$updateTictoIncentiveStatus = mysqli_query($conn, "update user_ticto_incentive set incentive_taken='1',incentive_lock_date_time='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0'"); 
			// 	if ($updateTictoIncentiveStatus)
			// 	{
			// 		$encryptedId = $function->dataEncryption($userId);
			// 		$_GET['value'] = $encryptedId;

			// 		ob_start();
			// 		include 'tictoIncentiveBackend.php';
			// 		ob_end_clean();
			// 	}
			// }
			// if($eveningdeskIncentive!=0.00)
			// {
			// 	$updateEveningdeskIncentiveStatus = mysqli_query($conn, "update user_eveningdesk_incentive set incentive_taken='1',incentive_lock_date_time='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0'");
			// 	if ($updateEveningdeskIncentiveStatus)
			// 	{
			// 		$_GET["value"] = $userId;
			// 		ob_start();
			// 		include 'eveningdeskIncentiveBackend.php';
			// 		ob_end_clean();
					
			// 	}
            // }

			if($insertSalary)
            {
				echo "1";
            }
			else
			{
				echo "insert into ems_salary_details set user_id='".$userId."',basic_salary='".$basicSalary."',total_incentive='".$incentive."',ticto_incentive='".$tictoIncentive."',eveningdesk_incentive='".$eveningdeskIncentive."',gross_salary='".$grossSalary."',advance_amount='".$advanceAmount."',net_salary='".$netSalary."',salary_month='".$presentMonthSalary."',salary_year='".$previousYearSalary."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date_time='".date('Y-m-d H:i:s')."',status='1'";
			}
        }
    }
    else
    {
        echo "3";
    }
?>