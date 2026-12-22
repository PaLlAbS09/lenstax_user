<?php
    // Standalone cron job script to generate payslips
    
    // Ensure this script is only run from CLI (Command Line Interface)
    if (php_sapi_name() !== 'cli') {
        die("This script can only be run from the command line.\n");
    }

    include_once 'base/databaseConnection.php';

    $createdBy = 'CRON';

    if (!function_exists('hms_to_seconds')) {
        function hms_to_seconds($hms) {
            if ($hms === null || $hms === '') return 0;
            $parts = explode(':', $hms);
            $h = isset($parts[0]) ? (int)$parts[0] : 0;
            $m = isset($parts[1]) ? (int)$parts[1] : 0;
            $s = isset($parts[2]) ? (int)$parts[2] : 0;
            return ($h * 3600) + ($m * 60) + $s;
        }
        function seconds_to_hms($secs) {
            $secs = max(0, (int)$secs);
            $h = floor($secs / 3600);
            $m = floor(($secs % 3600) / 60);
            $s = $secs % 60;
            return sprintf('%02d:%02d:%02d', $h, $m, $s);
        }
    }

    $userIds = [];
    $qUsers = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND salary_status='1' AND user_roll NOT IN ('17','18')");
    while($r = mysqli_fetch_assoc($qUsers)) {
        $userIds[] = $r['user_id'];
    }

    $presentMonth = date('m');
    $previousYear = date('Y');

    $generatedCount = 0;
    $skippedCount = 0;

    foreach($userIds as $userId) {
        $checkQ = mysqli_query($conn, "SELECT * FROM ems_salary_details WHERE user_id='$userId' AND salary_month='$presentMonth' AND salary_year='$previousYear'");
        if(mysqli_num_rows($checkQ) > 0) {
            $skippedCount++;
            continue;
        }

        $qRole = mysqli_query($conn, "SELECT user_roll, basic_amount, created_on FROM user_table WHERE user_id='$userId'");
        if($rRole = mysqli_fetch_assoc($qRole)) {
            $userRoll = $rRole['user_roll'];
            $basicAmount = $rRole['basic_amount'] ?: 0;
        } else {
            continue;
        }

        $currentMonthStartDate = date('Y-m-01 00:00:00');
        $currentMonthEndDate = date('Y-m-t 23:59:59');

        $qTictoPd = mysqli_query($conn,"SELECT SUM(incentive_amount) AS tictoIncentive FROM user_ticto_incentive WHERE user_id='$userId' AND incentive_taken='0'");
        $tictoInc = mysqli_fetch_assoc($qTictoPd)['tictoIncentive'] ?? 0;

        $qEveningPd = mysqli_query($conn,"SELECT SUM(incentive_amount) AS eveningdeskIncentive FROM user_eveningdesk_incentive WHERE user_id='$userId' AND incentive_taken='0'");
        $eveningInc = mysqli_fetch_assoc($qEveningPd)['eveningdeskIncentive'] ?? 0;

        $qLenstaxPd = mysqli_query($conn,"SELECT SUM(incentive_amount) AS paidIncentive FROM user_incentive_table WHERE user_id='$userId' AND incentive_taken='0' AND admin_approve='1'");
        $lenstaxInc = mysqli_fetch_assoc($qLenstaxPd)['paidIncentive'] ?? 0;

        $qAdvSal = mysqli_query($conn,"SELECT SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount > 0");
        $totalAdv = mysqli_fetch_assoc($qAdvSal)['advance'] ?? 0;

        $qCarryForward = mysqli_query($conn,"SELECT SUM(advance_amount) AS cf FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount < 0");
        $carriedForwardFromLastMonth = abs(mysqli_fetch_assoc($qCarryForward)['cf'] ?? 0);

        if ($userRoll == '15') {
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
            $holidayCountWeekdays = (int)mysqli_fetch_assoc($selectHolidayCount)['cnt'];
            $totalWorkingDays = $totalDays - $totalSundays - $holidayCountWeekdays;

            $perDaySalary = ($totalWorkingDays > 0) ? ($basicAmount / $totalWorkingDays) : 0;

            $salaryMonthStartDate = date('Y-m-d', strtotime($currentMonthStartDate));
            $salaryMonthEndDate = date('Y-m-d', strtotime($currentMonthEndDate));

            $selectPunchDetailsTillDate = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND (STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."' OR STR_TO_DATE(fetched_date, '%Y-%m-%d') BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."') AND ((TIME(in_time) < '11:00:00' AND TIME(work_time) >= '08:00:00') OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00'))");
            $totalPresentDaysTillDate = mysqli_num_rows($selectPunchDetailsTillDate);

            $selectWorkNotCompleteDetailsTillDate = mysqli_query($conn, "SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work FROM ( SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM lenstax_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM ticto_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM eveningdesk_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' ) AS wd JOIN master_attendance_punch_details ap ON (wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') OR wd.target_date = STR_TO_DATE(ap.fetched_date, '%Y-%m-%d')) WHERE ap.employee_id = '".$userId."' AND ((TIME(ap.in_time) < '11:00:00' AND TIME(ap.work_time) >= '08:00:00') OR (TIME(ap.in_time) >= '11:00:00' AND TIME(ap.in_time) < '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(ap.in_time) >= '13:30:00' AND TIME(ap.in_time) <= '15:00:00' AND TIME(ap.work_time) >= '08:00:00')) AND wd.target_date BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."'");
            $totalNotWorkCompletedDaysTillDate = (int)mysqli_fetch_assoc($selectWorkNotCompleteDetailsTillDate)['days_notcompleted_work'];
            $finalTotalPresentDaysTillDate = $totalPresentDaysTillDate - $totalNotWorkCompletedDaysTillDate;

            $queryTotalOT = mysqli_query($conn, "SELECT SUM(TIME_TO_SEC(rest_over_time)) as seconds FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') <= '".$lastDateOfPrevMonth."'");
            $totalOTSecs = (int)mysqli_fetch_assoc($queryTotalOT)['seconds'];
            $TEN_HOURS_SECS = 10 * 3600;
            $overtimeDaysCalc = floor($totalOTSecs / $TEN_HOURS_SECS);

            $toTakeSecs = $overtimeDaysCalc * $TEN_HOURS_SECS; 
            $rowsRes = mysqli_query($conn,"SELECT id, taken_over_time, rest_over_time FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') <= '".$lastDateOfPrevMonth."' ORDER BY STR_TO_DATE(fetched_date, '%d/%m/%Y') ASC, in_time ASC");
            while ($r = mysqli_fetch_assoc($rowsRes)) {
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
                mysqli_query($conn,"UPDATE master_attendance_punch_details SET taken_over_time = '".$conn->real_escape_string($takenHms)."', rest_over_time  = '".$conn->real_escape_string($restHms)."', over_time_locked='".$overTimeLock."', overtime_locked_date_time='".date('Y-m-d H:i:s')."' WHERE id = '".$rowId."'");
                $toTakeSecs -= $takeNow; 
            }

            $restDaysGlobal = 0;
            $curDateCalc = date('Y-m-d');
            $monthEndDateCalc = date('Y-m-d', strtotime($selectedLastYmd));
            if($curDateCalc < $monthEndDateCalc) {
                $restStartDate = date('Y-m-d', strtotime('+1 day'));
                $dtRestStart = new DateTime($restStartDate);
                $dtRestEnd = new DateTime($monthEndDateCalc);
                $restTotal = $dtRestEnd->diff($dtRestStart)->format("%a") + 1;
                $restSundays = 0;
                $restPeriod = new DatePeriod($dtRestStart, new DateInterval('P1D'), $dtRestEnd->modify('+1 day'));
                foreach($restPeriod as $rp) { if($rp->format('N') == 7) $restSundays++; }
                $restHolQ = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) as cnt FROM master_holiday_list WHERE DATE(holiday_date) BETWEEN '$restStartDate' AND '$monthEndDateCalc' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
                $restHol = (int)mysqli_fetch_assoc($restHolQ)['cnt'];
                $restDaysGlobal = max(0, $restTotal - $restSundays - $restHol);
            }

            $defaultTotalPresentDays = $finalTotalPresentDaysTillDate + $restDaysGlobal + $overtimeDaysCalc;
            $basicAmount = ($defaultTotalPresentDays * $perDaySalary);
        }

        $extraAllowance = $carriedForwardFromLastMonth;
        $grossSalary = $basicAmount + $lenstaxInc + $tictoInc + $eveningInc + $extraAllowance;

        if ($totalAdv > $grossSalary) {
            $deductionLeft = $grossSalary;
            // $netSalary = 0;
        } else {
            $deductionLeft = max(0, $totalAdv);
            // $netSalary = $grossSalary - $totalAdv;
        }
        $netSalary = $grossSalary;

        $advanceAmountToRecord = $deductionLeft;

        $insertSalary = mysqli_query($conn,"INSERT INTO ems_salary_details SET user_id='".$userId."',basic_salary='".round($basicAmount)."',total_incentive='".round($lenstaxInc)."',ticto_incentive='".round($tictoInc)."',eveningdesk_incentive='".round($eveningInc)."',gross_salary='".round($grossSalary)."',advance_amount='".round($advanceAmountToRecord)."',extra_allowance='".round($extraAllowance)."',net_salary='".round($netSalary)."',salary_month='".$presentMonth."',salary_year='".$previousYear."',upload_by='".$createdBy."',upload_date_time='".date('Y-m-d H:i:s')."',status='1'");

        if($insertSalary) {
            $generatedCount++;

            if ($advanceAmountToRecord > 0) {
                $remainingDeduction = $advanceAmountToRecord;
                $qPendingAdv = mysqli_query($conn, "SELECT id, advance_amount, adjusted_amount FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount > 0 ORDER BY created_on ASC, id ASC");
                while ($remainingDeduction > 0 && $rowAdv = mysqli_fetch_assoc($qPendingAdv)) {
                    $advId = $rowAdv['id'];
                    $advAmount = (float)$rowAdv['advance_amount'];
                    $adjAmount = (float)$rowAdv['adjusted_amount'];
                    $outstanding = $advAmount - $adjAmount;
                    
                    if ($outstanding <= 0) {
                        continue;
                    }
                    
                    if ($remainingDeduction >= $outstanding) {
                        $newAdjAmount = $advAmount;
                        $advanceTaken = '1';
                        $remainingDeduction -= $outstanding;
                    } else {
                        $newAdjAmount = $adjAmount + $remainingDeduction;
                        $advanceTaken = '0';
                        $remainingDeduction = 0;
                    }
                    
                    mysqli_query($conn, "UPDATE user_advance_table SET adjusted_amount='$newAdjAmount', advance_taken='$advanceTaken', advance_taken_date='".date('Y-m-d H:i:s')."', remarks='Adjusted in Salary Generation of " . date('M Y') . "', advance_remarks='Adjusted in Salary Generation of " . date('M Y') . "' WHERE id='$advId'");
                }
            }

            if ($extraAllowance > 0) {
                mysqli_query($conn, "UPDATE user_advance_table SET advance_taken='1', advance_taken_date='".date('Y-m-d H:i:s')."', remarks='Merged into Salary Extra Allowance' WHERE user_id='$userId' AND advance_taken='0' AND advance_amount < 0");
            }

            if($lenstaxInc > 0) {
                mysqli_query($conn, "UPDATE user_incentive_table SET incentive_taken='1', incentive_taken_date='".date('Y-m-d H:i:s')."' WHERE user_id='".$userId."' AND incentive_taken='0' AND admin_approve='1'"); 
            }
            if($tictoInc > 0) {
                mysqli_query($conn, "UPDATE user_ticto_incentive SET incentive_taken='1', incentive_lock_date_time='".date('Y-m-d H:i:s')."' WHERE user_id='".$userId."' AND incentive_taken='0'"); 
            }
            if($eveningInc > 0) {
                mysqli_query($conn, "UPDATE user_eveningdesk_incentive SET incentive_taken='1', incentive_lock_date_time='".date('Y-m-d H:i:s')."' WHERE user_id='".$userId."' AND incentive_taken='0'");
            }

            $unpaidEarnings = $grossSalary - $advanceAmountToRecord;
            if ($unpaidEarnings > 0) {
                $negAdvanceAmount = round(-1 * $unpaidEarnings);
                $cfRemarks = "Carried forward due from salary generation of " . date('M Y');
                $cfDate = date('Y-m-d H:i:s');
                mysqli_query($conn, "INSERT INTO user_advance_table SET user_id='$userId', advance_amount='$negAdvanceAmount', advance_taken='0', adjusted_amount='0', created_on='$cfDate', created_by='$createdBy', status='ACTIVE', advance_remarks='$cfRemarks'");
            }
        }
    }
    
    echo "Payslip Generation Cron Job Executed Successfully.\n";
    echo "Total Generated Payslips: $generatedCount\n";
    echo "Skipped (Already Generated): $skippedCount\n";
?>