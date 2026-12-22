<?php
session_start();
include 'base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo '<p class="text-danger">Unauthorized access.</p>';
    exit;
}
?>
<section id="dashboard-ecommerce">
    <div class="row">
        <div class="col-12">
            <div class="card p-0">
                <div class="card-content">
                    <div class="table-responsive mt-1">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr
                                    style="background-color: #343a40; color: white; text-transform: uppercase; letter-spacing: 1px;">
                                    <th>Employee Name</th>
                                    <th>Leave Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // --- MONTHLY LEAVE CALCULATION (TILL DATE) ---
                                $today = new DateTime();
                                $startOfMonthDate = (clone $today)->modify('first day of this month');
                                $endOfPeriodDate = $today; // Till date
                                $startOfPeriodYmd = $startOfMonthDate->format('Y-m-d');
                                $endOfPeriodYmd = $endOfPeriodDate->format('Y-m-d');

                                $prevMonthDate = (clone $today)->modify('first day of last month');
                                $prevMonthNum = $prevMonthDate->format('m');
                                $prevYear = $prevMonthDate->format('Y');

                                $holidayQuery = mysqli_query($conn, "SELECT DISTINCT DATE(holiday_date) AS h_date FROM master_holiday_list WHERE DATE(holiday_date) BETWEEN '" . $startOfPeriodYmd . "' AND '" . $endOfPeriodYmd . "'");
                                $holidays = [];
                                while ($h_row = mysqli_fetch_assoc($holidayQuery)) {
                                    $holidays[] = $h_row['h_date'];
                                }

                                $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' and user_id not in ('1000001','1000029')");

                                $userList = [];
                                $userIds = [];
                                while ($rowUser = mysqli_fetch_array($selectUser)) {
                                    $userList[] = $rowUser;
                                    $userIds[] = $rowUser['user_id'];
                                }
                                $userIdsStr = count($userIds) > 0 ? "'" . implode("','", $userIds) . "'" : "''";

                                $periodPunches = [];
                                $periodNotCompleted = [];
                                $periodLeaves = [];

                                if (count($userIds) > 0) {
                                    $qPunches = mysqli_query($conn, "SELECT employee_id, COUNT(*) as cnt FROM master_attendance_punch_details WHERE employee_id IN ($userIdsStr) AND STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN '" . $startOfPeriodYmd . "' AND '" . $endOfPeriodYmd . "' AND ((TIME(in_time) < '11:00:00' AND TIME(work_time) >= '08:00:00') OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) <= '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00')) GROUP BY employee_id");
                                    while ($r = mysqli_fetch_assoc($qPunches))
                                        $periodPunches[$r['employee_id']] = $r['cnt'];

                                    $qNotComplete = mysqli_query($conn, "SELECT ap.employee_id, COUNT(DISTINCT wd.target_date) AS days_notcompleted_work FROM (SELECT target_date, assign_to FROM lenspediamemes_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM lenspedia_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM purifylooks_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM lenstax_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM ticto_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM gaaoo_work_details_table WHERE work_status_approval != '1') AS wd JOIN master_attendance_punch_details ap ON wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') AND wd.assign_to = ap.employee_id WHERE ap.employee_id IN ($userIdsStr) AND ap.out_time IS NOT NULL AND wd.target_date BETWEEN '" . $startOfPeriodYmd . "' AND '" . $endOfPeriodYmd . "' GROUP BY ap.employee_id");
                                    while ($r = mysqli_fetch_assoc($qNotComplete))
                                        $periodNotCompleted[$r['employee_id']] = $r['days_notcompleted_work'];

                                    $qLeaves = mysqli_query($conn, "SELECT user_id, present_leave_count FROM user_attendance_count_details WHERE user_id IN ($userIdsStr) AND month='" . $prevMonthNum . "' AND year='" . $prevYear . "'");
                                    while ($r = mysqli_fetch_assoc($qLeaves))
                                        $periodLeaves[$r['user_id']] = $r['present_leave_count'];
                                }

                                foreach ($userList as $rowUser) {
                                    $userId = $rowUser['user_id'];
                                    $userName = $rowUser['first_name'] . " " . $rowUser['last_name'];
                                    // --- Calculate Working Days in the Current Period (1st to Today) ---
                                    $totalWorkingDays_period = 0;

                                    $period = new DatePeriod($startOfMonthDate, new DateInterval('P1D'), (clone $endOfPeriodDate)->modify('+1 day'));
                                    foreach ($period as $date) {
                                        if ((int) $date->format('w') === 0)
                                            continue; // Skip Sundays
                                        if (in_array($date->format('Y-m-d'), $holidays))
                                            continue; // Skip holidays
                                        $totalWorkingDays_period++;
                                    }

                                    $totalPresentDays_period = $periodPunches[$userId] ?? 0;
                                    $totalNotWorkCompletedDays_period = $periodNotCompleted[$userId] ?? 0;
                                    $previousMonthLeaveCount = $periodLeaves[$userId] ?? 0;

                                    $effectivePresentDays_period = $totalPresentDays_period - $totalNotWorkCompletedDays_period;
                                    $leavesTakenThisPeriod = $effectivePresentDays_period - $totalWorkingDays_period;
                                    $currentPeriodLeaveCount = $previousMonthLeaveCount + $leavesTakenThisPeriod;

                                    $rowClass = '';
                                    if ($currentPeriodLeaveCount > 0) {
                                        $rowClass = 'style="color: #000; font-weight: bold; background-image: linear-gradient(30deg, #9ed545ff, rgba(89, 255, 0, 0.8));"';
                                    } else if ($currentPeriodLeaveCount < 0) {
                                        $rowClass = 'style="color: #fff; font-weight: bold; background-image: linear-gradient(30deg, #d5456bff, rgba(255, 0, 0, 0.8));"';
                                    } else {
                                        $rowClass = 'style="color: #000; font-weight: bold; background-image: linear-gradient(30deg, #c9d545ff, rgba(234, 255, 0, 0.8));"';
                                    }
                                    ?>
                                    <tr <?php echo $rowClass; ?>>
                                        <td><?php echo htmlspecialchars($userName); ?></td>
                                        <td><?php echo $currentPeriodLeaveCount; ?></td>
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
</section>