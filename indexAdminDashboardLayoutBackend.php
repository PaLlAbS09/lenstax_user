<?php
session_start();
include 'base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access.']);
    exit;
}

$response = [];
$targetDate = date('Y-m-d');

// --- Top Cards ---
$countTotalEmployee = mysqli_num_rows(mysqli_query($conn, "select user_id from user_table "));
$countActiveEmployee = mysqli_num_rows(mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029','1000123') AND user_roll NOT IN ('17','18')"));

$taskAssignQuery = "SELECT COUNT(*) AS total_count FROM (SELECT target_date FROM eveningdesk_work_details_table WHERE target_date = '$targetDate' UNION ALL SELECT target_date FROM gaaoo_work_details_table WHERE target_date = '$targetDate' UNION ALL SELECT target_date FROM lenspediamemes_work_details_table WHERE target_date = '$targetDate' UNION ALL SELECT target_date FROM lenspedia_work_details_table WHERE target_date = '$targetDate' UNION ALL SELECT target_date FROM lenstax_work_details_table WHERE target_date = '$targetDate' UNION ALL SELECT target_date FROM purifylooks_work_details_table WHERE target_date = '$targetDate' UNION ALL SELECT target_date FROM ticto_work_details_table WHERE target_date = '$targetDate') AS combined_tables";
$taskAssignResult = mysqli_query($conn, $taskAssignQuery);
$taskAssignCount = $taskAssignResult ? mysqli_fetch_assoc($taskAssignResult)['total_count'] : 0;

$taskCompletedQuery = "SELECT COUNT(*) AS total_count FROM (SELECT target_date FROM eveningdesk_work_details_table WHERE target_date = '$targetDate' AND work_status = '1' UNION ALL SELECT target_date FROM gaaoo_work_details_table WHERE target_date = '$targetDate' AND work_status = '1' UNION ALL SELECT target_date FROM lenspediamemes_work_details_table WHERE target_date = '$targetDate' AND work_status = '1' UNION ALL SELECT target_date FROM lenspedia_work_details_table WHERE target_date = '$targetDate' AND work_status = '1' UNION ALL SELECT target_date FROM lenstax_work_details_table WHERE target_date = '$targetDate' AND work_status = '1' UNION ALL SELECT target_date FROM purifylooks_work_details_table WHERE target_date = '$targetDate' AND work_status = '1' UNION ALL SELECT target_date FROM ticto_work_details_table WHERE target_date = '$targetDate' AND work_status = '1') AS combined_tables";
$taskCompletedResult = mysqli_query($conn, $taskCompletedQuery);
$taskCompletedCount = $taskCompletedResult ? mysqli_fetch_assoc($taskCompletedResult)['total_count'] : 0;

$taskPendingCount = $taskAssignCount - $taskCompletedCount;

$dashboardPurposeQuery = mysqli_query($conn, "SELECT * FROM admin_dashboard_purpose WHERE id = 1");
$dashboardPurposeData = mysqli_fetch_assoc($dashboardPurposeQuery);
$totalRevenue = $dashboardPurposeData['lenstax_revenew'] ?? 0;

$response['top_cards'] = [
    'total_employees' => $countTotalEmployee,
    'active_now' => $countActiveEmployee,
    'tasks_in_assign' => $taskAssignCount,
    'completed_today' => $taskCompletedCount,
    'pending_tasks' => $taskPendingCount,
    'revenue' => $totalRevenue
];

// --- Business Sectors Overview ---
$purifylooksAmount = $dashboardPurposeData['purifylooks_revenew'] ?? 0;
$purifylooksEmployeeCount = $dashboardPurposeData['purifylooks_employee'] ?? 0;
$eveningdeskAmount = $dashboardPurposeData['eveningdesk_amount'] ?? 0;

$lenstaxTaskCount = mysqli_num_rows(mysqli_query($conn, "select target_date FROM lenstax_work_details_table WHERE target_date = '$targetDate'"));
$lenstaxCompletedTaskCount = mysqli_num_rows(mysqli_query($conn, "select target_date FROM lenstax_work_details_table WHERE target_date = '$targetDate' AND work_status = '1'"));
$purifylooksTaskCount = mysqli_num_rows(mysqli_query($conn, "select target_date FROM purifylooks_work_details_table WHERE target_date = '$targetDate'"));
$purifylooksCompletedTaskCount = mysqli_num_rows(mysqli_query($conn, "select target_date from purifylooks_work_details_table where target_date = '$targetDate' AND work_status = '1'"));
$countEmployeeLE = mysqli_num_rows(mysqli_query($conn, "select user_id FROM user_table WHERE user_roll='15' and status='ACTIVE'"));
$lenspediaTaskCount = mysqli_num_rows(mysqli_query($conn, "select target_date FROM lenspedia_work_details_table WHERE target_date = '$targetDate'"));
$lenspediaCompleteTaskCount = mysqli_num_rows(mysqli_query($conn, "select target_date FROM lenspedia_work_details_table WHERE target_date = '$targetDate' AND work_status = '1'"));
$eveningdeskTaskCount = mysqli_num_rows(mysqli_query($conn, "select target_date FROM eveningdesk_work_details_table WHERE target_date = '$targetDate'"));
$eveningdeskCompleteTaskCount = mysqli_num_rows(mysqli_query($conn, "select target_date FROM eveningdesk_work_details_table WHERE target_date = '$targetDate' and work_status = '1'"));

$response['sectors'] = [
    'lenstax' => [
        'employees' => $countActiveEmployee,
        'tasks' => $lenstaxTaskCount,
        'completed' => $lenstaxCompletedTaskCount,
        'pending' => $lenstaxTaskCount - $lenstaxCompletedTaskCount,
        'performance' => ($lenstaxTaskCount > 0) ? round(($lenstaxCompletedTaskCount / $lenstaxTaskCount) * 100) : 0,
        'revenue' => $totalRevenue
    ],
    'purifylooks' => [
        'employees' => $purifylooksEmployeeCount,
        'tasks' => $purifylooksTaskCount,
        'completed' => $purifylooksCompletedTaskCount,
        'pending' => $purifylooksTaskCount - $purifylooksCompletedTaskCount,
        'performance' => ($purifylooksTaskCount > 0) ? round(($purifylooksCompletedTaskCount / $purifylooksTaskCount) * 100) : 0,
        'revenue' => $purifylooksAmount
    ],
    'lenspedia' => [
        'employees' => $countEmployeeLE,
        'tasks' => $lenspediaTaskCount,
        'completed' => $lenspediaCompleteTaskCount,
        'pending' => $lenspediaTaskCount - $lenspediaCompleteTaskCount,
        'performance' => ($lenspediaTaskCount > 0) ? round(($lenspediaCompleteTaskCount / $lenspediaTaskCount) * 100) : 0,
        'revenue' => 0
    ],
    'eveningdesk' => [
        'employees' => $countEmployeeLE,
        'tasks' => $eveningdeskTaskCount,
        'completed' => $eveningdeskCompleteTaskCount,
        'pending' => $eveningdeskTaskCount - $eveningdeskCompleteTaskCount,
        'performance' => ($eveningdeskTaskCount > 0) ? round(($eveningdeskCompleteTaskCount / $eveningdeskTaskCount) * 100) : 0,
        'revenue' => $eveningdeskAmount
    ]
];

// --- Overall Task Status ---
$response['overall_status'] = [
    'completed_percent' => ($taskAssignCount > 0) ? round(($taskCompletedCount / $taskAssignCount) * 100) : 0,
    'pending_percent' => ($taskAssignCount > 0) ? 100 - round(($taskCompletedCount / $taskAssignCount) * 100) : 0,
    'assigned_count' => $taskAssignCount
];

// --- Tasks Trend Last 7 Days ---
$chartDays = []; $assignedData = []; $completedData = []; $pendingData = [];
$startDateTrend = date('Y-m-d', strtotime("-6 days"));
$endDateTrend = date('Y-m-d');
$trendQuery = "SELECT target_date, COUNT(*) as assigned, SUM(CASE WHEN work_status = '1' THEN 1 ELSE 0 END) as completed FROM ( SELECT target_date, work_status FROM eveningdesk_work_details_table WHERE target_date BETWEEN '$startDateTrend' AND '$endDateTrend' UNION ALL SELECT target_date, work_status FROM gaaoo_work_details_table WHERE target_date BETWEEN '$startDateTrend' AND '$endDateTrend' UNION ALL SELECT target_date, work_status FROM lenspediamemes_work_details_table WHERE target_date BETWEEN '$startDateTrend' AND '$endDateTrend' UNION ALL SELECT target_date, work_status FROM lenspedia_work_details_table WHERE target_date BETWEEN '$startDateTrend' AND '$endDateTrend' UNION ALL SELECT target_date, work_status FROM lenstax_work_details_table WHERE target_date BETWEEN '$startDateTrend' AND '$endDateTrend' UNION ALL SELECT target_date, work_status FROM purifylooks_work_details_table WHERE target_date BETWEEN '$startDateTrend' AND '$endDateTrend' UNION ALL SELECT target_date, work_status FROM ticto_work_details_table WHERE target_date BETWEEN '$startDateTrend' AND '$endDateTrend' ) as combined GROUP BY target_date";
$trendRes = mysqli_query($conn, $trendQuery);
$trendMap = [];
if($trendRes){ while($tr = mysqli_fetch_assoc($trendRes)){ $trendMap[$tr['target_date']] = $tr; } }
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $chartDays[] = date('d M', strtotime($d));
    $assignedData[] = isset($trendMap[$d]) ? (int)$trendMap[$d]['assigned'] : 0;
    $completedData[] = isset($trendMap[$d]) ? (int)$trendMap[$d]['completed'] : 0;
    $pendingData[] = (isset($trendMap[$d]) ? (int)$trendMap[$d]['assigned'] : 0) - (isset($trendMap[$d]) ? (int)$trendMap[$d]['completed'] : 0);
}
$response['task_trend'] = ['days' => $chartDays, 'assigned' => $assignedData, 'completed' => $completedData, 'pending' => $pendingData];

// --- Tasks Priority ---
$sectorQuery = " SELECT 'Evening Desk' as sector, COUNT(*) as count FROM eveningdesk_work_details_table WHERE target_date = CURDATE() UNION ALL SELECT 'Gaaoo' as sector, COUNT(*) as count FROM gaaoo_work_details_table WHERE target_date = CURDATE() UNION ALL SELECT 'Lenspedia Memes' as sector, COUNT(*) as count FROM lenspediamemes_work_details_table WHERE target_date = CURDATE() UNION ALL SELECT 'LensPedia' as sector, COUNT(*) as count FROM lenspedia_work_details_table WHERE target_date = CURDATE() UNION ALL SELECT 'Lenstax' as sector, COUNT(*) as count FROM lenstax_work_details_table WHERE target_date = CURDATE() UNION ALL SELECT 'Purify Looks' as sector, COUNT(*) as count FROM purifylooks_work_details_table WHERE target_date = CURDATE() UNION ALL SELECT 'Ticto' as sector, COUNT(*) as count FROM ticto_work_details_table WHERE target_date = CURDATE()";
$sectorResult = mysqli_query($conn, $sectorQuery);
$task_priority = [];
if ($sectorResult) { while ($row = mysqli_fetch_assoc($sectorResult)) { $task_priority[$row['sector']] = (int)$row['count']; } }
$response['task_priority'] = $task_priority;

// --- Top Performing Employees ---
$topEmployeesQuery = "SELECT u.first_name, u.last_name, t.sector, t.task_count FROM ( (SELECT e.assign_to, 'Evening Desk' as sector, COUNT(*) as task_count FROM eveningdesk_work_details_table e JOIN user_table u ON e.assign_to = u.user_id WHERE e.work_status_approval='1' AND e.target_date BETWEEN DATE_FORMAT(CURDATE(), '%Y-%m-01') AND CURDATE() AND u.status = 'ACTIVE' GROUP BY e.assign_to ORDER BY task_count DESC LIMIT 1) UNION ALL (SELECT l.assign_to, 'LensPedia' as sector, COUNT(*) as task_count FROM lenspedia_work_details_table l JOIN user_table u ON l.assign_to = u.user_id WHERE l.work_status_approval='1' AND l.target_date BETWEEN DATE_FORMAT(CURDATE(), '%Y-%m-01') AND CURDATE() AND u.status = 'ACTIVE' GROUP BY l.assign_to ORDER BY task_count DESC LIMIT 1) UNION ALL (SELECT lx.assign_to, 'Lenstax' as sector, COUNT(*) as task_count FROM lenstax_work_details_table lx JOIN user_table u ON lx.assign_to = u.user_id WHERE lx.work_status_approval='1' AND lx.target_date BETWEEN DATE_FORMAT(CURDATE(), '%Y-%m-01') AND CURDATE() AND u.status = 'ACTIVE' GROUP BY lx.assign_to ORDER BY task_count DESC LIMIT 1) UNION ALL (SELECT tc.assign_to, 'Ticto' as sector, COUNT(*) as task_count FROM ticto_work_details_table tc JOIN user_table u ON tc.assign_to = u.user_id WHERE tc.work_status_approval='1' AND tc.target_date BETWEEN DATE_FORMAT(CURDATE(), '%Y-%m-01') AND CURDATE() AND u.status = 'ACTIVE' GROUP BY tc.assign_to ORDER BY task_count DESC LIMIT 1) UNION ALL (SELECT pl.assign_to, 'Purify Looks' as sector, COUNT(*) as task_count FROM purifylooks_work_details_table pl JOIN user_table u ON pl.assign_to = u.user_id WHERE pl.work_status_approval='1' AND pl.target_date BETWEEN DATE_FORMAT(CURDATE(), '%Y-%m-01') AND CURDATE() AND u.status = 'ACTIVE' GROUP BY pl.assign_to ORDER BY task_count DESC LIMIT 1) ) t JOIN user_table u ON t.assign_to = u.user_id ORDER BY t.task_count DESC LIMIT 5";
$topEmployeesResult = mysqli_query($conn, $topEmployeesQuery);
$top_employees = [];
if ($topEmployeesResult) { while ($row = mysqli_fetch_assoc($topEmployeesResult)) { $top_employees[] = $row; } }
$response['top_employees'] = $top_employees;

// --- Attendance Gauges ---
$todayDateAtt = date("d/m/Y");
$purifylooksAttCount = $dashboardPurposeData['purifylooks_attendance_count'] ?? 0;

$activeEmpQ = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029','1000123') AND user_roll NOT IN ('17','18')");
$totalEmpLive = mysqli_num_rows($activeEmpQ);
$empIdsLive = [];
while ($r = mysqli_fetch_assoc($activeEmpQ)) { $empIdsLive[] = $r['user_id']; }
$presentEmpLive = 0;
if ($totalEmpLive > 0) {
    $empIdsStrLive = "'" . implode("','", $empIdsLive) . "'";
    $attQLive = mysqli_query($conn, "SELECT COUNT(DISTINCT employee_id) as present_count FROM master_attendance_punch_details WHERE fetched_date='$todayDateAtt' AND employee_id IN ($empIdsStrLive)");
    if ($r = mysqli_fetch_assoc($attQLive)) { $presentEmpLive = $r['present_count']; }
}

$lenspediaEmpQ = mysqli_query($conn, "SELECT user_id FROM user_table WHERE user_roll='15' AND status='ACTIVE'");
$totalLenspediaEmp = mysqli_num_rows($lenspediaEmpQ);
$lenspediaEmpIds = [];
while ($r = mysqli_fetch_assoc($lenspediaEmpQ)) { $lenspediaEmpIds[] = $r['user_id']; }
$lenspediaPresentEmp = 0;
if ($totalLenspediaEmp > 0) {
    $lenspediaEmpIdsStr = "'" . implode("','", $lenspediaEmpIds) . "'";
    $lenspediaAttQ = mysqli_query($conn, "SELECT COUNT(DISTINCT employee_id) as present_count FROM master_attendance_punch_details WHERE fetched_date='$todayDateAtt' AND employee_id IN ($lenspediaEmpIdsStr)");
    if ($r = mysqli_fetch_assoc($lenspediaAttQ)) { $lenspediaPresentEmp = $r['present_count']; }
}

$response['attendance'] = [
    'lenstax' => [
        'total' => $totalEmpLive,
        'present' => $presentEmpLive,
        'absent' => $totalEmpLive - $presentEmpLive
    ],
    'purifylooks' => [
        'total' => $purifylooksEmployeeCount,
        'present' => $purifylooksAttCount,
        'absent' => max(0, $purifylooksEmployeeCount - $purifylooksAttCount)
    ],
    'lenspedia' => [
        'total' => $totalLenspediaEmp,
        'present' => $lenspediaPresentEmp,
        'absent' => max(0, $totalLenspediaEmp - $lenspediaPresentEmp)
    ]
];

header('Content-Type: application/json');
echo json_encode($response);
?>

