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

    if (isset($_POST['userId']) && isset($_POST['overtimeDays'])) {
        $userId = mysqli_real_escape_string($conn, $_POST['userId']);
        $overtimeDays = (int)$_POST['overtimeDays'];

        if ($overtimeDays > 0) {
            
            // 1. Update master_attendance_punch_details (deducting taken overtime from rest_over_time)
            $TEN_HOURS_SECS = 10 * 3600;
            $toTakeSecs = $overtimeDays * $TEN_HOURS_SECS; 

            $rowsRes = mysqli_query($conn, "SELECT id, taken_over_time, rest_over_time FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND over_time_locked='0' ORDER BY STR_TO_DATE(fetched_date, '%d/%m/%Y') ASC, in_time ASC");
            
            if ($rowsRes) {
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

                    mysqli_query($conn, "UPDATE master_attendance_punch_details SET taken_over_time = '".$takenHms."', rest_over_time  = '".$restHms."', over_time_locked='".$overTimeLock."', overtime_locked_date_time='".date('Y-m-d H:i:s')."' WHERE id = '".$rowId."'");
                    $toTakeSecs -= $takeNow; 
                }
            }

            // 2. Update user_attendance_count_details
            $attendanceQuery = mysqli_query($conn, "SELECT total_present_days FROM user_attendance_count_details WHERE user_id='$userId' AND month='3' AND year='2026'");
            if ($attendanceQuery && mysqli_num_rows($attendanceQuery) > 0) {
                $attendanceRow = mysqli_fetch_assoc($attendanceQuery);
                $new_total_present_days = (int)$attendanceRow['total_present_days'] + $overtimeDays;
                mysqli_query($conn, "UPDATE user_attendance_count_details SET overtime_extras='$overtimeDays', total_present_days='$new_total_present_days' WHERE user_id='$userId' AND month='3' AND year='2026'");
            }

            // 3. Update ems_salary_details net salary
            $salaryQuery = mysqli_query($conn, "SELECT net_salary FROM ems_salary_details WHERE user_id='$userId' AND salary_month='03' AND salary_year='2026'");
            if ($salaryQuery && mysqli_num_rows($salaryQuery) > 0) {
                $salaryRow = mysqli_fetch_assoc($salaryQuery);
                $a = $overtimeDays * 250;
                $new_net_salary = (float)$salaryRow['net_salary'] + $a;
                mysqli_query($conn, "UPDATE ems_salary_details SET net_salary='$new_net_salary' WHERE user_id='$userId' AND salary_month='03' AND salary_year='2026'");
            }
            echo "Overtime salary generation successfully processed.";
        } else { echo "No overtime days eligible to process."; }
    } else { echo "Invalid request parameters provided."; }
?>