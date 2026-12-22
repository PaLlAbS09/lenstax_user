<?php
    include 'base/databaseConnection.php';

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

    // --- Dates & labels ---
    // --- Date anchors (safe across year boundary) ---
    $pAnchor  = strtotime('first day of -1 month');
    $ppAnchor = strtotime('first day of -2 month');
    $tAnchor  = strtotime('first day of this month');

    $previousMonthLastDate = date('t', $pAnchor);
    $previousMonth         = date('m', $pAnchor);
    $previousMonthLetter   = date('F', $pAnchor);
    $previousYear          = date('Y', $pAnchor);

    $firstDateWithoutTime = date('Y-m-01', $pAnchor);
    $lastDateWithoutTime  = date('Y-m-t',  $pAnchor);
    $firstDate  = $firstDateWithoutTime . " 00:00:00";
    $lastDate   = $lastDateWithoutTime  . " 23:59:59";

    $previoustoPreviousMonthLastDate = date('t', strtotime(date('Y-m-d')." -2 month"));
    $previoustoPreviousMonth        = date('m', strtotime(date('Y-m-d')." -2 month"));
    $previoustoPreviousMonthLetter  = date('F', strtotime(date('Y-m-d')." -2 month"));

    $presentMonthLastDate = date('t', strtotime(date('Y-m-d')));
    $presentMonth         = date('m', strtotime(date('Y-m-d')));
    $presentMonthLetter   = date('F', strtotime(date('Y-m-d')));

    // (You had these two equal to presentMonth before—keeping correct meaning for "previous month")
    $firstDatePreviousMonthWithoutTime = $firstDateWithoutTime;
    $lastDatePreviousMonthWithoutTime  = $lastDateWithoutTime;

    // --- Total Sundays in the PREVIOUS month ---
    $totalDays = $previousMonthLastDate;
    $totalSundays = 0; // FIX: initialize and use the right month
    for ($i = 1; $i <= (int)$previousMonthLastDate; $i++) 
    {
        $date = sprintf('%04d-%02d-%02d', (int)$previousYear, (int)$previousMonth, $i);
        if ((int)date('w', strtotime($date)) === 0) { // 0 = Sunday
            $totalSundays++;
        }
    }

    // --- Holidays in the previous month excluding Sundays ---
    $selectHolidayCount = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) AS cnt FROM master_holiday_list WHERE DATE(holiday_date) >= '".$firstDatePreviousMonthWithoutTime."' AND DATE(holiday_date) <= '".$lastDatePreviousMonthWithoutTime."' AND DAYOFWEEK(DATE(holiday_date)) <> 1");

    $rowHolidayCount = mysqli_fetch_assoc($selectHolidayCount);
    $holidayCountWeekdays = (int)$rowHolidayCount['cnt'];

    // --- Working days ---
    $totalWorkingDays = $totalDays - $totalSundays - $holidayCountWeekdays;

    // --- Constants for OT conversion ---
    $TEN_HOURS_SECS = 10 * 3600;

    // --- Employees ---
    $selectEmployee = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id not in ('1000001','1000029') order by first_name asc"); 
    while ($rowEmployee = mysqli_fetch_array($selectEmployee))
    {
        $userId = $rowEmployee['user_id'];

        // Step 1: Get the present days for the given date range
        $selectPunchDetails = mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='".$rowEmployee['user_id']."' and in_time is not null and out_time is not null and fetched_date between '".date("d/m/Y", strtotime($firstDatePreviousMonthWithoutTime))."' and '".date("d/m/Y", strtotime($lastDatePreviousMonthWithoutTime))."' AND ((TIME(in_time) <  '11:00:00' AND TIME(work_time) >= '08:00:00')OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '13:00:00' AND TIME(work_time) >= '09:00:00')OR (TIME(in_time) >= '13:00:00' AND TIME(in_time) < '15:00:00' AND TIME(work_time) >= '08:00:00'))");
        $countAttendence = mysqli_num_rows($selectPunchDetails);

        // Step 2: For each day the employee is present, run the second query to check incomplete work
        $totalNotWorkCompletedDays = 0;

        while ($rowPunchDetails = mysqli_fetch_array($selectPunchDetails)) 
        {
            $currentDate = DateTime::createFromFormat('d/m/Y', $rowPunchDetails['fetched_date'])->format('Y-m-d');

            // Step 3: Check if work is not completed for this date
            $selectWorkNotCompleteDetails = mysqli_query($conn, "SELECT COUNT(*) AS days_notcompleted_work FROM (SELECT DISTINCT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM lenstax_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM ticto_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT DISTINCT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1') AS notcompleted_days WHERE target_date between '".$firstDatePreviousMonthWithoutTime."' and '".$lastDatePreviousMonthWithoutTime."'");
            $rowWorkNotCompleteDetails = mysqli_fetch_array($selectWorkNotCompleteDetails);

            // If work is not completed on this date, increment the totalNotWorkCompletedDays
            if ($rowWorkNotCompleteDetails['days_notcompleted_work'] > 0) 
            {
                $totalNotWorkCompletedDays++;
            }
        }
        // Final Calculation
        $totalPresentDaysAfterCalculateWorkCompletion = $countAttendence - $totalNotWorkCompletedDays;

        // Base attendance count by your business rules
        $countAttendence = mysqli_num_rows(mysqli_query($conn, "select * from master_attendance_punch_details where employee_id='".$rowEmployee['user_id']."' and in_time is not null and out_time is not null and fetched_date between '".date("d/m/Y", strtotime($firstDatePreviousMonthWithoutTime))."' and '".date("d/m/Y", strtotime($lastDatePreviousMonthWithoutTime))."' AND ((TIME(in_time) <  '11:00:00' AND TIME(work_time) >= '08:00:00')OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '13:00:00' AND TIME(work_time) >= '09:00:00')OR (TIME(in_time) >= '13:00:00' AND TIME(in_time) < '15:00:00' AND TIME(work_time) >= '08:00:00'))"));
        
        // Sum total overtime within previous month
        $sqlTotalOT = "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(rest_over_time))) AS total_ot FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') <= '".$lastDatePreviousMonthWithoutTime."'";
        $resOT = mysqli_query($conn, $sqlTotalOT);
        $rowOT = mysqli_fetch_assoc($resOT);
        $totalOTHms  = ($rowOT && !empty($rowOT['total_ot'])) ? $rowOT['total_ot'] : '00:00:00';
        $totalOTSecs = hms_to_seconds($totalOTHms);

        // Convert every full 10 hours to extra present days
        $extraPresentFromOT = intdiv($totalOTSecs, $TEN_HOURS_SECS);
        $restOTSecs = $totalOTSecs % $TEN_HOURS_SECS;
        $restOTHms = seconds_to_hms($restOTSecs); // e.g., 01:25:00

        // Effective present days after adding OT-based days
        $effectivePresentDays = $totalPresentDaysAfterCalculateWorkCompletion + $extraPresentFromOT;

        // Calculate leave against working days
        $leaveCountOfPreviousMonth = $effectivePresentDays - $totalWorkingDays;

        // Fetch previous-to-previous month leave (FIX: variable name)
        $selectPreviousToPreviousMonthLeaveCount = mysqli_query($conn, "select * from user_attendance_count_details where month='".$previoustoPreviousMonth."' and year='".$previousYear."' and user_id='".$rowEmployee['user_id']."' limit 1");
        $rowPrevioustoPreviousMonthLeaveCount = mysqli_fetch_array($selectPreviousToPreviousMonthLeaveCount);
        $previousToPreviousmonthLeaveCount = isset($rowPrevioustoPreviousMonthLeaveCount['present_leave_count'])
            ? (int)$rowPrevioustoPreviousMonthLeaveCount['present_leave_count']
            : 0;

        $previousMonthLeaveCount = $previousToPreviousmonthLeaveCount + $leaveCountOfPreviousMonth;
        if(mysqli_num_rows(mysqli_query($conn, "select * from user_attendance_count_details where month='".$previousMonth."' and year='".$previousYear."' and user_id='".$rowEmployee['user_id']."' limit 1") == 0)) 
        {
            $insertUserAttendanceCountTable = mysqli_query($conn,"insert into user_attendance_count_details set user_id='".$rowEmployee['user_id']."',month='".$previousMonth."',year='".$previousYear."',total_working_days='".$totalWorkingDays."',total_present_days='".$effectivePresentDays."',previous_leave_count='".$previousToPreviousmonthLeaveCount."',present_leave_count='".$previousMonthLeaveCount."',created_date_time='".$whenadded."'");
            echo "insert into user_attendance_count_details set user_id='".$rowEmployee['user_id']."',month='".$previousMonth."',year='".$previousYear."',total_working_days='".$totalWorkingDays."',total_present_days='".$effectivePresentDays."',previous_leave_count='".$previousToPreviousmonthLeaveCount."',present_leave_count='".$previousMonthLeaveCount."',created_date_time='".$whenadded."'";
            if($insertUserAttendanceCountTable) continue;
            // ============= NEW: Allocate taken/rest overtime per day rows =============
            // Amount to TAKE from rows (in seconds) = blocks used for present days
            $toTakeSecs = $extraPresentFromOT * $TEN_HOURS_SECS; // could be 0

            // Fetch rows for the month in chronological order
            $rowsRes = mysqli_query($conn,"SELECT id, taken_over_time, rest_over_time, fetched_date, in_time FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND STR_TO_DATE(fetched_date, '%d/%m/%Y') <= '".$lastDatePreviousMonthWithoutTime."' ORDER BY STR_TO_DATE(fetched_date, '%d/%m/%Y') ASC, in_time ASC");
            while ($r = mysqli_fetch_assoc($rowsRes)) 
            {
                if ($toTakeSecs <= 0) break;
                $rowId  = (int)$r['id'];

                $takenSecs = hms_to_seconds($r['taken_over_time'] ?: '00:00:00');
                $restSecs  = hms_to_seconds($r['rest_over_time']  ?: '00:00:00');

                if ($restSecs <= 0) continue;

                $takeNow       = min($restSecs, $toTakeSecs);
                $newTakenSecs  = $takenSecs + $takeNow;   // accumulate
                $newRestSecs   = $restSecs  - $takeNow;   // consume

                $takenHms = seconds_to_hms($newTakenSecs);
                $restHms  = seconds_to_hms($newRestSecs);

                if($restHms=="00:00:00")
                {
                    $overTimeLock = '1';
                }
                else
                {
                    $overTimeLock = '0';
                }

                $updatePunchDetails = mysqli_query($conn, "
    UPDATE master_attendance_punch_details 
    SET 
        taken_over_time = '".$conn->real_escape_string($takenHms)."', 
        rest_over_time  = '".$conn->real_escape_string($restHms)."', 
        over_time_locked = '".$conn->real_escape_string($overTimeLock)."', 
        overtime_locked_date_time = '".date('Y-m-d H:i:s')."'
    WHERE id = '".$conn->real_escape_string($rowId)."'
");
                $toTakeSecs -= $takeNow;
            }
        }
    }
?>