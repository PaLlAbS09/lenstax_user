<?php
session_start();
include 'base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$conn->set_charset('utf8mb4');

$data = [];

// Helper function for fetching single value
function fetchSingleValue($conn, $query, $default = 0) {
    $result = mysqli_query($conn, $query);
    if ($result && $row = mysqli_fetch_array($result)) {
        return $row[0] ?? $default;
    }
    return $default;
}

// Dashboard Overview Cards
$data['orgCount1'] = fetchSingleValue($conn, "SELECT count(*) FROM organization_master WHERE status='1' AND based_on_lead NOT IN ('Upcoming New')");
$data['upcomimgOrgCount1'] = fetchSingleValue($conn, "SELECT count(*) FROM organization_master WHERE status='1' AND based_on_lead IN ('Upcoming New')");
$data['countDistinctOrganizationsOrder'] = fetchSingleValue($conn, "SELECT COUNT(organization_id) FROM organization_master WHERE status='1' AND organization_id NOT IN (SELECT DISTINCT organization_id FROM service_subscribe) AND organization_id IN (SELECT DISTINCT organization_id FROM order_master)");
$data['countOrganizationsNoService'] = fetchSingleValue($conn, "SELECT COUNT(organization_id) FROM organization_master WHERE status='1' AND organization_id NOT IN (SELECT DISTINCT organization_id FROM service_subscribe) AND organization_id NOT IN (SELECT DISTINCT organization_id FROM order_master)");
$data['customerCount1'] = fetchSingleValue($conn, "SELECT count(distinct(customer_id)) FROM organization_master WHERE status='1'");
$data['countTotalGstFile'] = intval(fetchSingleValue($conn, "SELECT COUNT(ss.service_id) FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('1') AND om.organization_gst != '' AND om.organization_gst != 'NA'") / 2);
$data['countTotalGstCompFile'] = fetchSingleValue($conn, "SELECT COUNT(ss.service_id) FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('2')");
$data['countTotalCompanyFile'] = fetchSingleValue($conn, "SELECT COUNT(ss.service_id) FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('6')");
$data['countTotalItFile'] = fetchSingleValue($conn, "SELECT COUNT(ss.service_id) FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('3')");
$data['countTotalOtherFile'] = fetchSingleValue($conn, "SELECT COUNT(ss.service_id) FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('4','5','7','8','9','10','11')");
$data['countTotalAsignedService'] = fetchSingleValue($conn, "SELECT count(*) FROM service_subscribe_log");
$data['countPendingAsignedService'] = fetchSingleValue($conn, "SELECT count(*) FROM service_subscribe_log WHERE status NOT IN ('6')");
$data['countDoneAsignedService'] = fetchSingleValue($conn, "SELECT count(*) FROM service_subscribe_log WHERE status='6'");

// Target By Admin
$selectMonthlyTarget = mysqli_query($conn, "SELECT target_amount_by_admin_org, target_amount_by_admin_upcoming_org, target_amount_by_admin_agent FROM set_monthly_target WHERE target_year='" . date('Y') . "' AND target_month='" . date('m') . "' AND user_id IN (SELECT user_id FROM user_table WHERE status='ACTIVE')");
$totalTargetByAdmin = 0;
while ($rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget)) {
    $totalTargetByAdmin += ($rowMonthlyTarget['target_amount_by_admin_org'] ?? 0) + ($rowMonthlyTarget['target_amount_by_admin_upcoming_org'] ?? 0) + ($rowMonthlyTarget['target_amount_by_admin_agent'] ?? 0);
}
$data['totalTargetByAdmin'] = number_format($totalTargetByAdmin, 0, ".", "");

// Received By Employee
$totalAchivementAmountUser = 0;
$currentMonthPrefix = date("Y-m") . "-%";
$cutoffDateOrg = date("Y-m") . "-06 00:00:00";
$cutoffDateUpcoming = date("Y-m") . "-05 23:59:59";
$totalAchivementAmountUser += fetchSingleValue($conn, "SELECT SUM(ipd.total_professional_fees) FROM invoice_payment_details ipd JOIN organization_master om ON ipd.organization_id = om.organization_id JOIN user_table u ON ipd.received_by = u.user_id WHERE u.status = 'ACTIVE' AND u.user_id != '1000001' AND ipd.payment_date LIKE '$currentMonthPrefix' AND om.create_on < '$cutoffDateOrg'", 0);
$totalAchivementAmountUser += fetchSingleValue($conn, "SELECT SUM(ipd.total_professional_fees) FROM invoice_payment_details ipd JOIN organization_master om ON ipd.organization_id = om.organization_id JOIN user_table u ON ipd.received_by = u.user_id WHERE u.status = 'ACTIVE' AND u.user_id != '1000001' AND ipd.payment_date LIKE '$currentMonthPrefix' AND om.create_on > '$cutoffDateUpcoming'", 0);
$totalAchivementAmountUser += fetchSingleValue($conn, "SELECT SUM(adt.income_amount) FROM agent_data_table adt JOIN user_table u ON adt.user_id = u.user_id WHERE u.status = 'ACTIVE' AND u.user_id != '1000001' AND adt.invoice_date LIKE '$currentMonthPrefix'", 0);
$data['totalAchivementAmountUser'] = number_format($totalAchivementAmountUser, 0, ".", "");

// Total Dues
$data['dueCount'] = fetchSingleValue($conn, "SELECT COUNT(*) FROM (SELECT om.organization_id, (IFNULL(om.opening_balance, 0) + IFNULL(ols.total_debit, 0) - IFNULL(ols.total_credit, 0)) as total_due FROM organization_master om LEFT JOIN (SELECT organization_id, SUM(debit_amount) as total_debit, SUM(credit_amount) as total_credit FROM organization_ledger_statement GROUP BY organization_id) ols ON om.organization_id = ols.organization_id WHERE om.status = '1') as due_table WHERE total_due > 0");

// Active Today Count
$todayDateAttForCard = date("d/m/Y");
$data['activeTodayCountNum'] = fetchSingleValue($conn, "SELECT COUNT(*) FROM master_attendance_punch_details a JOIN user_table u ON a.employee_id = u.user_id WHERE a.fetched_date = '$todayDateAttForCard' AND a.in_time IS NOT NULL AND a.in_time != '' AND (a.out_time IS NULL OR a.out_time = '') AND (a.inactive_start_time IS NULL OR a.inactive_start_time = '' OR (a.inactive_end_time IS NOT NULL AND a.inactive_end_time != '')) AND u.status = 'ACTIVE'");

// Employee Salary Calculation
$allEmployeesQuery = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name, basic_amount, user_roll, image_file FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029') ORDER BY first_name ASC");
$allEmployees = [];
while ($emp = mysqli_fetch_assoc($allEmployeesQuery)) {
    $emp['encrypted_user_id'] = $function->dataEncryption($emp['user_id']);
    $allEmployees[] = $emp;
}

$presentMonth = date('m');
$previousYear = date('Y');
$currentMonthStartDate = date('Y-m-01 00:00:00');
$currentMonthEndDate = date('Y-m-t 23:59:59');

$presentMonthLastDate = date('t', strtotime(date('Y-m-d')."-0 month"));
$firstDateSalary = $previousYear."-".$presentMonth."-01 00:00:00";
$lastDateSalary = $previousYear."-".$presentMonth."-".$presentMonthLastDate." 23:59:59";

$dt = DateTime::createFromFormat('Y-m-d', "$previousYear-$presentMonth-01");
$selectedFirstYmd = $dt->format('Y-m-01');
$selectedLastYmd  = $dt->format('Y-m-t');
$totalDays = (int)$dt->format('t');

$totalSundays = 0;
for ($i = 1; $i <= $totalDays; $i++) {
    $dateStr = sprintf('%04d-%02d-%02d', $previousYear, $presentMonth, $i);
    if ((int)date('w', strtotime($dateStr)) === 0) { $totalSundays++; }
}

$holidayCountWeekdays = fetchSingleValue($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) FROM master_holiday_list WHERE DATE(holiday_date) >= '".$selectedFirstYmd."' AND DATE(holiday_date) <= '".$selectedLastYmd."' AND DAYOFWEEK(DATE(holiday_date)) <> 1", 0);
$totalWorkingDays = $totalDays - $totalSundays - $holidayCountWeekdays;

$restDaysGlobal = 0;
$curDateCalc = date('Y-m-d');
$monthEndDateCalc = date('Y-m-d', strtotime($lastDateSalary));

if($curDateCalc < $monthEndDateCalc) {
    $restStartDate = date('Y-m-d', strtotime('+1 day'));
    $dtRestStart = new DateTime($restStartDate);
    $dtRestEnd = new DateTime($monthEndDateCalc);
    $restTotal = $dtRestEnd->diff($dtRestStart)->format("%a") + 1;
    $restSundays = 0;
    $restPeriod = new DatePeriod($dtRestStart, new DateInterval('P1D'), $dtRestEnd->modify('+1 day'));
    foreach($restPeriod as $rp) { if($rp->format('N') == 7) $restSundays++; }
    $restHol = fetchSingleValue($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) FROM master_holiday_list WHERE DATE(holiday_date) BETWEEN '$restStartDate' AND '$monthEndDateCalc' AND DAYOFWEEK(DATE(holiday_date)) <> 1", 0);
    $restDaysGlobal = max(0, $restTotal - $restSundays - $restHol);
}

$salaryMonthStartDate = date('Y-m-d', strtotime($firstDateSalary));
$salaryMonthEndDate = date('Y-m-d', strtotime($lastDateSalary));

$punchDetailsMap = [];
$qPunch = mysqli_query($conn, "SELECT employee_id, COUNT(*) as cnt FROM master_attendance_punch_details WHERE (STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."' OR STR_TO_DATE(fetched_date, '%Y-%m-%d') BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."') AND ((TIME(in_time) < '11:00:00' AND TIME(work_time) >= '08:00:00') OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00')) GROUP BY employee_id");
if ($qPunch) { while($r = mysqli_fetch_assoc($qPunch)) { $punchDetailsMap[$r['employee_id']] = $r['cnt']; } }

$workNotCompMap = [];
$qWorkNotComp = mysqli_query($conn, "
    SELECT ap.employee_id, COUNT(DISTINCT wd.target_date) AS days_notcompleted_work
    FROM ( SELECT target_date, assign_to FROM lenspediamemes_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM lenspedia_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM purifylooks_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM lenstax_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM ticto_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM gaaoo_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM eveningdesk_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM revobin_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM floorsathi_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM chakraplus_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM solardharti_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM wheelslap_work_details_table WHERE work_status_approval != '1') AS wd
    JOIN master_attendance_punch_details ap ON (wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') OR wd.target_date = STR_TO_DATE(ap.fetched_date, '%Y-%m-%d')) AND ap.employee_id = wd.assign_to
    WHERE ((TIME(ap.in_time) < '11:00:00' AND TIME(ap.work_time) >= '08:00:00') OR (TIME(ap.in_time) >= '11:00:00' AND TIME(ap.in_time) < '12:00:00' AND TIME(ap.work_time) >= '09:00:00') OR (TIME(ap.in_time) >= '13:30:00' AND TIME(ap.in_time) <= '15:00:00' AND TIME(ap.work_time) >= '08:00:00'))
    AND wd.target_date BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."' GROUP BY ap.employee_id
");
if ($qWorkNotComp) { while($r = mysqli_fetch_assoc($qWorkNotComp)) { $workNotCompMap[$r['employee_id']] = $r['days_notcompleted_work']; } }

$otMap = [];
$qOT = mysqli_query($conn, "SELECT employee_id, SUM(TIME_TO_SEC(rest_over_time)) as seconds FROM master_attendance_punch_details WHERE over_time_locked='0' GROUP BY employee_id");
if ($qOT) { while($r = mysqli_fetch_assoc($qOT)) { $otMap[$r['employee_id']] = $r['seconds']; } }

$tictoPaidIncMap = []; $qTictoPd = mysqli_query($conn,"SELECT user_id, SUM(incentive_amount) AS tictoIncentive FROM user_ticto_incentive WHERE incentive_taken='1' AND incentive_lock_date_time >= '$currentMonthStartDate' AND incentive_lock_date_time <= '$currentMonthEndDate' GROUP BY user_id"); if($qTictoPd){ while($r = mysqli_fetch_assoc($qTictoPd)){ $tictoPaidIncMap[$r['user_id']] = $r['tictoIncentive']; } }
$eveningPaidIncMap = []; $qEveningPd = mysqli_query($conn,"SELECT user_id, SUM(incentive_amount) AS eveningdeskIncentive FROM user_eveningdesk_incentive WHERE incentive_taken='1' AND incentive_lock_date_time >= '$currentMonthStartDate' AND incentive_lock_date_time <= '$currentMonthEndDate' GROUP BY user_id"); if($qEveningPd){ while($r = mysqli_fetch_assoc($qEveningPd)){ $eveningPaidIncMap[$r['user_id']] = $r['eveningdeskIncentive']; } }
$lenstaxPaidIncMap = []; $qLenstaxPd = mysqli_query($conn,"SELECT user_id, SUM(incentive_amount) AS paidIncentive FROM user_incentive_table WHERE incentive_taken='1' AND admin_approve='1' AND incentive_taken_date >= '$currentMonthStartDate' AND incentive_taken_date <= '$currentMonthEndDate' GROUP BY user_id"); if($qLenstaxPd){ while($r = mysqli_fetch_assoc($qLenstaxPd)){ $lenstaxPaidIncMap[$r['user_id']] = $r['paidIncentive']; } }
$totalAdvForSalaryMap = []; $qAdvSal = mysqli_query($conn,"SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE advance_taken='0' AND advance_amount>0 GROUP BY user_id"); if($qAdvSal){ while($r = mysqli_fetch_assoc($qAdvSal)){ $totalAdvForSalaryMap[$r['user_id']] = $r['advance']; } }
$standaloneLenstaxIncMap = []; $qIncLenstax = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_incentive_table WHERE admin_approve = '1' AND incentive_taken = '0' GROUP BY user_id"); if($qIncLenstax){ while($r = mysqli_fetch_assoc($qIncLenstax)){ $standaloneLenstaxIncMap[$r['user_id']] = $r['amt']; } }
$standaloneTictoIncMap = []; $qIncTicto = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_ticto_incentive WHERE incentive_taken = '0' GROUP BY user_id"); if($qIncTicto){ while($r = mysqli_fetch_assoc($qIncTicto)){ $standaloneTictoIncMap[$r['user_id']] = $r['amt']; } }
$standaloneEveningIncMap = []; $qIncEvening = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_eveningdesk_incentive WHERE incentive_taken = '0' GROUP BY user_id"); if($qIncEvening){ while($r = mysqli_fetch_assoc($qIncEvening)){ $standaloneEveningIncMap[$r['user_id']] = $r['amt']; } }
$salaryDetailsMap = []; $qSalaryDetails = mysqli_query($conn, "SELECT user_id, basic_salary, total_incentive, ticto_incentive, eveningdesk_incentive, net_salary, advance_amount, gross_salary FROM ems_salary_details WHERE salary_month='$presentMonth' AND salary_year='$previousYear'"); if($qSalaryDetails){ while($r = mysqli_fetch_assoc($qSalaryDetails)){ $salaryDetailsMap[$r['user_id']] = $r; } }

$targetDateStr = "$previousYear-$presentMonth-01";
$prevMonthObj = new DateTime($targetDateStr); $prevMonthObj->modify('-1 month');
$lastMonthRemark = 'Carried forward due from salary generation of ' . $prevMonthObj->format('M Y');
$carriedForwardMap = []; $qCF = mysqli_query($conn, "SELECT user_id, SUM(ABS(advance_amount)) AS amt FROM user_advance_table WHERE advance_remarks='$lastMonthRemark' AND advance_amount<0 GROUP BY user_id"); if ($qCF) while ($r = mysqli_fetch_assoc($qCF)) $carriedForwardMap[$r['user_id']] = (float)$r['amt'];

$dtCfFilter = DateTime::createFromFormat('m-Y', "$presentMonth-$previousYear");
$currentMonthCfRemark = "Carried forward due from salary generation of " . $dtCfFilter->format('M Y');
$advNegMap = []; $qAdvNeg = mysqli_query($conn, "SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE user_id IN (" . (count($allEmployees) ? implode(',', array_map(fn($e) => "'" . $e['user_id'] . "'", $allEmployees)) : "'0'") . ") AND advance_taken='0' AND advance_amount<0 AND (advance_remarks IS NULL OR advance_remarks != '$currentMonthCfRemark') GROUP BY user_id"); if ($qAdvNeg) while ($r = mysqli_fetch_assoc($qAdvNeg)) $advNegMap[$r['user_id']] = abs((float)$r['advance']);

$employeeNeedToPayData = [];
$totalOverallNeedToPay = 0;

foreach ($allEmployees as $emp) {
    $uId = $emp['user_id'];
    $basicSalary = $emp['basic_amount'] ?? 0;
    $userRoll = $emp['user_roll'] ?? '';
    $carriedForwardFromLastMonth = $carriedForwardMap[$uId] ?? 0;

    if ($userRoll == '15') {
        $perDaySalary = ($totalWorkingDays > 0) ? ($basicSalary / $totalWorkingDays) : 0;
        $totalPresentDaysTillDate = $punchDetailsMap[$uId] ?? 0;
        $totalNotWorkCompletedDaysTillDate = $workNotCompMap[$uId] ?? 0;
        $finalTotalPresentDaysTillDate = $totalPresentDaysTillDate - $totalNotWorkCompletedDaysTillDate;
        $totalOTSecs = $otMap[$uId] ?? 0;
        $overtimeDaysCalc = floor($totalOTSecs / 36000); 
        $defaultTotalPresentDays = $finalTotalPresentDaysTillDate + $restDaysGlobal + $overtimeDaysCalc;
        $basicSalary = ($defaultTotalPresentDays * $perDaySalary);
    }

    $totalPaidInc = ($tictoPaidIncMap[$uId] ?? 0) + ($eveningPaidIncMap[$uId] ?? 0) + ($lenstaxPaidIncMap[$uId] ?? 0);
    $totalAdv = $totalAdvForSalaryMap[$uId] ?? 0;
    $totalInc = round(($standaloneLenstaxIncMap[$uId] ?? 0) + ($standaloneTictoIncMap[$uId] ?? 0) + ($standaloneEveningIncMap[$uId] ?? 0));
    
    $grossSal = $basicSalary + $totalPaidInc;
    $needToPay = round($grossSal + $totalInc + $carriedForwardFromLastMonth - $totalAdv);

    $isGen = isset($salaryDetailsMap[$uId]);
    $ntpLabel = 'Need to Pay';
    $ntpDisplay = '';
    $isCarryForward = false;

    if ($isGen) {
        $salNet = $salaryDetailsMap[$uId]['net_salary'] ?? 0;
        $advDeduct = $salaryDetailsMap[$uId]['advance_amount'] ?? 0;

        $dtFilter = DateTime::createFromFormat('m-Y', "$presentMonth-$previousYear");
        $cfRemarkFilter = "Carried forward due from salary generation of " . $dtFilter->format('M Y');
        $hasCfThisMonth = fetchSingleValue($conn, "SELECT COUNT(id) FROM user_advance_table WHERE user_id='$uId' AND advance_remarks='$cfRemarkFilter' LIMIT 1") > 0;

        $totalAdvNeg = $advNegMap[$uId] ?? 0;
        $calcNeedToPay = round($salNet - ($totalAdv - $totalAdvNeg));

        if ($advDeduct == 0 && $salNet == 0 && $calcNeedToPay == 0) {
            $needToPay = 0;
            $ntpLabel   = 'Fully Settled';
            $ntpDisplay = '—';
        } elseif ($salNet > 0 && !$hasCfThisMonth) {
            $needToPay = 0;
            $ntpLabel   = 'Amount Settled';
            $ntpDisplay = '—';
        } else {
            $needToPay = $calcNeedToPay;
            $isCarryForward = true;
        }
    }

    if ($ntpDisplay !== '—') {
        if ($needToPay > 0) {
            $ntpLabel   = $isGen ? 'Carried Forward' : 'Need to Pay';
            $ntpDisplay = '₹' . number_format($needToPay, 2);
        } elseif ($needToPay == 0) {
            $ntpLabel   = 'Balanced';
            $ntpDisplay = '₹0.00';
        } else {
            $ntpLabel   = 'Excess Advance';
            $ntpDisplay = '−₹' . number_format(abs($needToPay), 2);
        }
    }

    $employeeNeedToPayData[$uId] = [
        'needToPay'      => $needToPay,
        'display'        => $ntpDisplay,
        'label'          => $ntpLabel,
        'isCarryForward' => $isCarryForward
    ];
}

$totalOverallNeedToPay = 0;
foreach ($employeeNeedToPayData as $empData) {
    if (!$empData['isCarryForward']) {
        $totalOverallNeedToPay += $empData['needToPay'];
    }
}
$data['totalOverallNeedToPay'] = '₹' . number_format(max(0, $totalOverallNeedToPay), 2);

$data['allEmployees'] = $allEmployees;
$data['employeeNeedToPayData'] = $employeeNeedToPayData;

header('Content-Type: application/json');
echo json_encode($data);
?>