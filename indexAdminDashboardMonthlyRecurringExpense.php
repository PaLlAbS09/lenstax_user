<?php
session_start();
include 'base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo '<div class="text-center p-5"><p class="text-danger">Unauthorized access.</p></div>';
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM monthly_recurring_expance_item WHERE status = '1' ORDER BY item_name ASC");

$conn->set_charset('utf8mb4');

// --- Helper function for fetching single value ---
function fetchSingleValue($conn, $query, $default = 0) {
    $result = mysqli_query($conn, $query);
    if ($result && $row = mysqli_fetch_array($result)) {
        return $row[0] ?? $default;
    }
    return $default;
}

// --- Calculate Lenstax Employee Salary Total ---
$lenstax_employees_query = mysqli_query($conn, "SELECT user_id, basic_amount, user_roll FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')");
$lenstax_employees = [];
while ($emp = mysqli_fetch_assoc($lenstax_employees_query)) {
    $lenstax_employees[] = $emp;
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
    FROM ( SELECT target_date, assign_to FROM lenspediamemes_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM lenspedia_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM purifylooks_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM lenstax_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM ticto_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM gaaoo_work_details_table WHERE work_status_approval != '1' UNION SELECT target_date, assign_to FROM eveningdesk_work_details_table WHERE work_status_approval != '1' ) AS wd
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
$advNegMap = []; $qAdvNeg = mysqli_query($conn, "SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE user_id IN (" . (count($lenstax_employees) ? implode(',', array_map(fn($e) => "'" . $e['user_id'] . "'", $lenstax_employees)) : "'0'") . ") AND advance_taken='0' AND advance_amount<0 AND (advance_remarks IS NULL OR advance_remarks != '$currentMonthCfRemark') GROUP BY user_id"); if ($qAdvNeg) while ($r = mysqli_fetch_assoc($qAdvNeg)) $advNegMap[$r['user_id']] = abs((float)$r['advance']);

$total_lenstax_need_to_pay = 0;
$employeeNeedToPayData = [];

foreach ($lenstax_employees as $emp) {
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

    $isGenerated = isset($salaryDetailsMap[$uId]);
    $isCarryForward = false;

    if (!$isGenerated) {
        // No change, use the calculated needToPay
    } else {
        $salNet = $salaryDetailsMap[$uId]['net_salary'] ?? 0;
        $advDeduct = $salaryDetailsMap[$uId]['advance_amount'] ?? 0;

        $dtFilter = DateTime::createFromFormat('m-Y', "$presentMonth-$previousYear");
        $cfRemarkFilter = "Carried forward due from salary generation of " . $dtFilter->format('M Y');
        $hasCfThisMonth = fetchSingleValue($conn, "SELECT COUNT(id) FROM user_advance_table WHERE user_id='$uId' AND advance_remarks='$cfRemarkFilter' LIMIT 1") > 0;

        $totalAdvNeg = $advNegMap[$uId] ?? 0;
        $calcNeedToPay = round($salNet - ($totalAdv - $totalAdvNeg));

        if ($advDeduct == 0 && $salNet == 0 && $calcNeedToPay == 0) {
            $needToPay = 0;
        } elseif ($salNet > 0 && !$hasCfThisMonth) {
            $needToPay = 0;
        } else {
            $needToPay = $calcNeedToPay;
            $isCarryForward = true;
        }
    }

    $employeeNeedToPayData[$uId] = [
        'needToPay'      => $needToPay,
        'isCarryForward' => $isCarryForward
    ];
}

// Sum up only the relevant amounts for the total
$total_lenstax_need_to_pay = 0;
foreach ($employeeNeedToPayData as $empData) {
    if (!$empData['isCarryForward']) {
        $total_lenstax_need_to_pay += $empData['needToPay'];
    }
}
$total_lenstax_need_to_pay = max(0, $total_lenstax_need_to_pay);

// --- Calculate Purifylooks Employee Salary Total ---
// This runs inside Lenstax but needs to fetch data from the Purifylooks Database.
$servername_pl = "localhost";
$username_pl = "purifylooksuser_db_user";
$password_pl = "fI1mn8i)Oz7jfvbn@#$%^&#$%^&3456789"; // Your DB password
$dbname_pl = "purifylooksuser_db"; // Change to actual Purifylooks DB name

$purifyConn = mysqli_connect($servername_pl, $username_pl, $password_pl, $dbname_pl);

$total_purifylooks_need_to_pay = 0;

if ($purifyConn) {
    $tables = [];
    $qTables = mysqli_query($purifyConn, "SHOW TABLES");
    if ($qTables) { while ($row = mysqli_fetch_row($qTables)) { $tables[] = $row[0]; } }
    $masterUserDetailsTbl = in_array('master_user_details', $tables) ? 'master_user_details' : 'master_user_table';
    $userIncentiveTblDetails = in_array('user_incentive_details', $tables) ? 'user_incentive_details' : 'user_incentive_table';
    $emsTransactionTblDetails = in_array('ems_transaction_details', $tables) ? 'ems_transaction_details' : 'ems_transaction_table';

    $fromDateFull = date('Y-m-01 00:00:00');
    $toDateFull   = date('Y-m-t 23:59:59');
    $currentMonthYear = date('F Y');
    $nextMonthYear = date('F Y', strtotime('+1 month'));

    $unlockedIncentives = [];
    $qInc = mysqli_query($purifyConn, "SELECT user_id, SUM(inc_amount) AS total_unlocked FROM (SELECT user_id, invoice_id, MAX(incentive_amount) AS inc_amount FROM $userIncentiveTblDetails WHERE transaction_approval = '1' AND incentive_lock = '0' GROUP BY user_id, invoice_id) AS temp GROUP BY user_id");
    if ($qInc) { while ($r = mysqli_fetch_assoc($qInc)) { $unlockedIncentives[$r['user_id']] = $r['total_unlocked']; } }

    $incentivesLockedThisMonth = [];
    $qLocked = mysqli_query($purifyConn, "SELECT user_id, SUM(inc_amount) as total_locked FROM (SELECT DISTINCT user_id, invoice_id, incentive_amount AS inc_amount FROM $userIncentiveTblDetails WHERE user_id IS NOT NULL AND transaction_approval = '1' AND incentive_lock = '1' AND incentive_lock_date_time BETWEEN '$fromDateFull' AND '$toDateFull') as temp GROUP BY user_id");
    if ($qLocked) { while ($r = mysqli_fetch_assoc($qLocked)) { $incentivesLockedThisMonth[$r['user_id']] = (float)$r['total_locked']; } }

    $advances = [];
    $qAdv = mysqli_query($purifyConn, "SELECT user_id, SUM(transaction_amount) as total_advance FROM $emsTransactionTblDetails WHERE transaction_type = 'Advance' AND created_date_time BETWEEN '$fromDateFull' AND '$toDateFull' GROUP BY user_id");
    if ($qAdv) { while ($r = mysqli_fetch_assoc($qAdv)) { $advances[$r['user_id']] = $r['total_advance']; } }

    $arrears = [];
    $qArrear = mysqli_query($purifyConn, "SELECT user_id, SUM(transaction_amount) as total_arrear FROM $emsTransactionTblDetails WHERE transaction_type = 'Carry Forward' AND (target_month = '$currentMonthYear' OR (adjust_with_salary = '0' AND (target_month != '$nextMonthYear' OR target_month IS NULL))) GROUP BY user_id");
    if ($qArrear) { while ($r = mysqli_fetch_assoc($qArrear)) { $arrears[$r['user_id']] = (float)$r['total_arrear']; } }

    $query_pl_emp = "SELECT user_id, basic_amount FROM $masterUserDetailsTbl WHERE status = '1' AND designation_id IN (3, 4, 8, 11, 12) AND user_id not in ('PLU0066')";
    $result_pl_emp = mysqli_query($purifyConn, $query_pl_emp);

    if ($result_pl_emp) {
        while ($row_pl = mysqli_fetch_assoc($result_pl_emp)) {
            $basicSalary = (float)($row_pl['basic_amount'] ?? 0);
            $totalIncentiveUnlocked = (float)($unlockedIncentives[$row_pl['user_id']] ?? 0);
            $totalAdvance = (float)($advances[$row_pl['user_id']] ?? 0);
            $totalIncentiveLocked = (float)($incentivesLockedThisMonth[$row_pl['user_id']] ?? 0);
            $totalArrear = (float)($arrears[$row_pl['user_id']] ?? 0);
            
            $needToPay = round($basicSalary + $totalIncentiveUnlocked + $totalIncentiveLocked + $totalArrear - $totalAdvance); // This is the correct logic from getPurifylooksEmployeeEarningList.php
            $total_purifylooks_need_to_pay += $needToPay;
        }
    }
    mysqli_close($purifyConn);
}

// --- Recurring Expense Items (with carry-over logic) ---
$currentYear = date('Y');
$currentMonth = date('m');

$total_recurring_expense_due = 0;
$items = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $itemId = $row['id'];
        $baseAmount = (float)$row['item_amount'];

        // Check for payment in the current month
        $paymentQuery = "SELECT amount_paid FROM monthly_recurring_expense_payments WHERE item_id = '$itemId' AND payment_year = '$currentYear' AND payment_month = '$currentMonth'";
        $paymentResult = mysqli_query($conn, $paymentQuery);
        $currentMonthPayment = mysqli_fetch_assoc($paymentResult);

        $carriedOverBalance = 0;
        // Calculate carried-over balance from previous months
        $carryOverQuery = "SELECT SUM(amount_due - amount_paid) as balance FROM monthly_recurring_expense_payments WHERE item_id = '$itemId' AND (payment_year < '$currentYear' OR (payment_year = '$currentYear' AND payment_month < '$currentMonth'))";
        $carriedOverBalance = (float)fetchSingleValue($conn, $carryOverQuery, 0);

        $totalDueForItem = $baseAmount + $carriedOverBalance;

        $paidThisMonth = $currentMonthPayment ? (float)$currentMonthPayment['amount_paid'] : 0;
        $row['display_amount'] = $totalDueForItem - $paidThisMonth;
        $items[] = $row;
        $total_recurring_expense_due += $row['display_amount'];
    }
}

$grand_total_payout = $total_lenstax_need_to_pay + $total_purifylooks_need_to_pay + $total_recurring_expense_due;

?>

<div class="card-header d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(0,0,0,0.05); padding-bottom: 15px;">
    <div class="d-flex align-items-center flex-wrap" style="gap:10px;">
        <h4 class="card-title mb-0"><i class="fa-solid fa-rotate text-info mr-1"></i> Monthly Recurring Expenses</h4>
        <a href="monthlyRecurringExpense" target="_blank" class="btn btn-outline-info btn-sm ml-2" style="border-radius: 20px; font-weight: 600; padding: 4px 12px; font-size: 0.8rem; transition: all 0.3s ease;"><i class="fa-solid fa-plus mr-1"></i> Add / Manage Items</a><a href="reportMonthlyRecurringExpence" target="_blank" class="btn btn-outline-secondary btn-sm ml-1" style="border-radius: 20px; font-weight: 600; padding: 4px 12px; font-size: 0.8rem; transition: all 0.3s ease;"><i class="fa-solid fa-file-alt mr-1"></i> View Report</a>
        
    </div>
    <div class="d-flex align-items-center" style="background: rgba(0, 207, 232, 0.15); padding: 8px 15px; border-radius: 8px; border: 1px solid rgba(0, 207, 232, 0.3);">
        <i class="fa-solid fa-wallet text-info mr-1" style="font-size: 1.2rem;"></i>
        <h4 class="card-title mb-0 text-info font-weight-bold" style="letter-spacing: 0.5px;">
            Total Payout: ₹<?php echo number_format($grand_total_payout, 2); ?>
        </h4>
    </div>
</div>
<div class="card-content">
    <div class="card-body">
        <?php if (count($items) > 0): ?>
            <div class="icon-btn-grid" style="grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1.5rem;">
                <button type="button" class="icon-btn btn-grad-common btn-grad-11" style="height: auto; min-height: 110px; padding: 12px 10px; display: flex; flex-direction: column; justify-content: space-between; cursor: default;">
                    <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 8px;">
                        <i class="fa-solid fa-users" style="font-size: 2rem; margin-bottom: 8px;"></i>
                        <span class="btn-text" style="margin-top: 0; font-size: 0.85rem; font-weight: 600;">Lenstax Salary</span>
                    </div>
                    <span class="btn-text w-100" style="background: rgba(0, 0, 0, 0.25); padding: 6px 0; border-radius: 6px; font-size: 0.9rem; font-weight: 700; border: 1px solid rgba(255,255,255,0.15); margin-top: auto; letter-spacing: 0.5px;">
                        ₹<?php echo number_format($total_lenstax_need_to_pay, 2); ?>
                    </span>
                </button>
                <button type="button" class="icon-btn btn-grad-common btn-grad-13" style="height: auto; min-height: 110px; padding: 12px 10px; display: flex; flex-direction: column; justify-content: space-between; cursor: default;">
                    <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 8px;">
                        <i class="fa-solid fa-scissors" style="font-size: 2rem; margin-bottom: 8px;"></i>
                        <span class="btn-text" style="margin-top: 0; font-size: 0.85rem; font-weight: 600;">Purifylooks Salary</span>
                    </div>
                    <span class="btn-text w-100" style="background: rgba(0, 0, 0, 0.25); padding: 6px 0; border-radius: 6px; font-size: 0.9rem; font-weight: 700; border: 1px solid rgba(255,255,255,0.15); margin-top: auto; letter-spacing: 0.5px;">
                        ₹<?php echo number_format($total_purifylooks_need_to_pay, 2); ?>
                    </span>
                </button>
                <?php
                    $colorClasses = ['btn-grad-1', 'btn-grad-2', 'btn-grad-3', 'btn-grad-4', 'btn-grad-5', 'btn-grad-6', 'btn-grad-7', 'btn-grad-8', 'btn-grad-9', 'btn-grad-10', 'btn-grad-11', 'btn-grad-12', 'btn-grad-13'];
                    $colorIndex = 0;
                    foreach ($items as $item):
                        $currentClass = $colorClasses[$colorIndex % count($colorClasses)];
                        $colorIndex++;
                        $displayAmount = $item['display_amount'];
                ?>
                    <button 
                        type="button" 
                        class="icon-btn btn-grad-common <?php echo $currentClass; ?>" 
                        style="height: auto; min-height: 120px; padding: 12px 10px; display: flex; flex-direction: column; justify-content: space-between;" 
                        onclick="openPaymentHistoryAndActionsModal('<?php echo $item['id']; ?>', '<?php echo htmlspecialchars($item['item_name']); ?>', '<?php echo number_format($displayAmount, 2); ?>')">
                        <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 8px;">
                            <i class="fa-solid fa-receipt" style="font-size: 2rem; margin-bottom: 8px;"></i>
                            <span class="btn-text" style="margin-top: 0; font-size: 0.85rem; font-weight: 600;"><?php echo htmlspecialchars($item['item_name']); ?></span>
                        </div>
                        <span class="btn-text w-100" style="background: rgba(0, 0, 0, 0.25); padding: 6px 0; border-radius: 6px; font-size: 0.9rem; font-weight: 700; border: 1px solid rgba(255,255,255,0.15); margin-top: auto; letter-spacing: 0.5px;">
                            ₹<?php echo number_format($displayAmount, 2); ?>
                        </span>
                    </button>
                <?php endforeach; ?>
            </div>
            
        <?php else: ?>
            <div class="text-center p-4">
                <p>No active recurring expense items found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="paymentModalLabel">Make Payment</h5>
        <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="paymentForm" enctype="multipart/form-data">
            <input type="hidden" id="itemId" name="itemId">
            <div class="form-group">
                <label>Item</label>
                <p class="font-weight-bold" style="color: green;" id="itemName"></p>
            </div>
            <div class="form-group">
                <label for="amountToPay">Amount to Pay</label>
                <input type="number" class="form-control" id="amountToPay" name="amountToPay" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="paymentMethod">Payment Method</label>
                <select class="form-control" id="paymentMethod" name="paymentMethod" required>
                    <option value="">Select Method</option>
                    <option value="Cash">Cash</option>
                    <option value="Online">Pay Online</option>
                </select>
            </div>
            <div class="form-group" id="paymentProofContainer" style="display: none;">
                <label for="paymentProof">Upload Payment Proof</label>
                <input type="file" class="form-control-file" id="paymentProof" name="paymentProof" accept="image/*">
            </div>
             <div class="form-group">
                <label for="paymentNotes">Notes (Optional)</label>
                <textarea class="form-control" id="paymentNotes" name="paymentNotes" rows="2"></textarea>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#paymentModal').modal('hide');">Close</button>
        <button type="button" class="btn btn-primary" onclick="submitPayment()">Submit Payment</button>
      </div>
    </div>
  </div>
</div>

<!-- Action Choice Modal -->
<div class="modal fade" id="actionChoiceModal" tabindex="-1" role="dialog" aria-labelledby="actionChoiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="actionChoiceModalLabel">Select Action</h5>
        <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <p style="color:black">For item: <strong id="actionItemName"></strong></p>
        <button type="button" class="btn btn-primary mb-2 w-100" id="actionMakePaymentBtn">Make Payment</button>
        <button type="button" class="btn btn-info w-100" id="actionViewHistoryBtn">Payment History</button>
      </div>
    </div>
  </div>
</div>

<!-- Payment History Modal -->
<div class="modal fade" id="paymentHistoryModal" tabindex="-1" role="dialog" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(45deg, #3a7bd5, #3a6073); color: white;">
        <h5 class="modal-title" id="paymentHistoryModalLabel">Payment History: <span id="historyItemName" class="font-weight-bold" style="color: #e0f7fa;"></span></h5>
        <div>
            <button type="button" class="btn btn-sm btn-light" style="border-radius: 20px; font-weight: 600; padding: 5px 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); color: #3a6073;" id="historyMakePaymentBtn"><i class="fa-solid fa-plus-circle mr-1"></i> Make Payment</button>
            <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="margin-left: 10px; color: white; opacity: 0.9;">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background-color: #e0f2f1;">
                    <tr>
                        <th>Date</th>
                        <th>Amount Paid</th>
                        <th>Remark</th>
                        <th>Proof Image</th>
                    </tr>
                </thead>
                <tbody id="paymentHistoryTableBody">
                    <!-- History rows will be inserted here by JavaScript -->
                </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
let currentActionItem = {};


$('#paymentMethod').on('change', function() {
    if (this.value === 'Online') {
        $('#paymentProofContainer').slideDown();
        $('#paymentProof').prop('required', true);
    } else {
        $('#paymentProofContainer').slideUp();
        $('#paymentProof').prop('required', false);
    }
});

function openPaymentModal(id, name, amount) {
    document.getElementById('paymentForm').reset();
    $('#itemId').val(id);
    $('#itemName').text(name);
    $('#amountToPay').val(parseFloat(amount.replace(/,/g, '')));
    $('#paymentProofContainer').hide();
    $('#paymentModal').modal('show');
}

function openPaymentHistoryAndActionsModal(id, name, amount) {
    currentActionItem = { id, name, amount };
    $('#historyItemName').text(currentActionItem.name);
    $('#paymentHistoryTableBody').html('<tr><td colspan="4" class="text-center">Loading...</td></tr>');
    $('#paymentHistoryModal').modal('show');
    
    $.ajax({
        url: 'backendFilesFolders/recurringExpenseBackend',
        type: 'POST',
        data: {
            action: 'get_payment_history',
            itemId: currentActionItem.id
        },
        success: function(response) {
            let res1 = JSON.parse(response);
            if (res1.status === 'success') {
                let tableBody = $('#paymentHistoryTableBody');
                tableBody.empty(); // Clear loading message
                if (res1.data.length > 0) {
                    res1.data.forEach(function(record) {
                        let imageCell = record.payment_proof_image 
                            ? `<a href="../${record.payment_proof_image}" target="_blank"><img src="../${record.payment_proof_image}" alt="Proof" style="max-width: 100px; max-height: 70px; border-radius: 5px;"></a>`
                            : 'N/A';
                        
                        let row = `<tr>
                            <td>${record.payment_date}</td>
                            <td>₹${parseFloat(record.amount_paid).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                            <td>${record.notes || ''}</td>
                            <td>${imageCell}</td>
                        </tr>`;
                        tableBody.append(row);
                    });
                } else {
                    tableBody.html('<tr><td colspan="4" class="text-center">No payment history found for this item.</td></tr>');
                }
            }
        },
        error: function() { Swal.fire('Error!', 'Could not fetch payment history.', 'error'); }
    });
}

$('#historyMakePaymentBtn').on('click', function() {
    $('#paymentHistoryModal').modal('hide');
    openPaymentModal(currentActionItem.id, currentActionItem.name, currentActionItem.amount);
});


function submitPayment() {
    var form = document.getElementById('paymentForm');
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    var formData = new FormData(form);
    formData.append('action', 'submit_recurring_payment');

    $.ajax({
        url: 'backendFilesFolders/recurringExpenseBackend',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            let res = JSON.parse(response);
            if (res.status === 'success') {
                Swal.fire('Success!', res.message, 'success').then(() => {
                    $('#paymentModal').modal('hide');
                    // Reload the component to show updated values
                    showEmployeeSection('card-monthly-recurring-expense', 'indexAdminDashboardMonthlyRecurringExpense');
                });
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'An unexpected error occurred. Please try again.', 'error');
        }
    });
}
</script>
