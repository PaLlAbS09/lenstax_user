<?php
    ob_start();
	session_start(); 
    include 'base/databaseConnection.php';	

    $selectUser = mysqli_query($conn, "select user_id from user_table where user_roll='15'");
    while($rowUser = mysqli_fetch_array($selectUser))
    {
        $updateAttendance = mysqli_query($conn, "update master_attendance_punch_details set rest_over_time=CONCAT(over_time,':00'),taken_over_time='00:00:00', over_time_locked='0', overtime_locked_date_time=NULL where employee_id='".$rowUser['user_id']."'");
        $updateAttendanceCount = mysqli_query($conn, "update user_attendance_count_details set total_present_days=(total_present_days-overtime_extras), overtime_extras='0' where user_id='".$rowUser['user_id']."'");
    }
    if($updateAttendance)
    {
        echo "update Successful";
    }
?>