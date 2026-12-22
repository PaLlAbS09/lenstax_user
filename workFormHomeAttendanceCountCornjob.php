<?php
    include 'base/databaseConnection.php';
    $pAnchor = strtotime('first day of -1 month');

    // Previous Month (the month being processed)
    $previousMonth = date('m', $pAnchor);
    $previousYear  = date('Y', $pAnchor);

    // Update all Work From Home users in a single query for better performance
    $updateQuery = "UPDATE user_attendance_count_details AS uacd
                    INNER JOIN user_table AS ut ON uacd.user_id = ut.user_id
                    SET uacd.present_leave_count = '0', uacd.previous_leave_count = '0'
                    WHERE ut.status = 'ACTIVE' 
                      AND ut.designation = 'Work From Home'
                      AND uacd.month = '$previousMonth' 
                      AND uacd.year = '$previousYear'";

    mysqli_query($conn, $updateQuery);
?>