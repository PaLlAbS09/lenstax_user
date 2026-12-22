<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    exit;
}

include 'base/databaseConnection.php';

$mainPageName = "Dashboard";
$subPageName = "Employee Earning Master";

// ─────────────────────────────────────────────
// 1. Month / Year Filter
// ─────────────────────────────────────────────
$filterMonth = isset($_GET['filter_month']) ? sprintf("%02d", (int)$_GET['filter_month']) : date('m');
$filterYear  = isset($_GET['filter_year'])  ? (int)$_GET['filter_year']                  : (int)date('Y');

$currentMonthStartDate = sprintf('%04d-%02d-01 00:00:00', $filterYear, (int)$filterMonth);
$currentMonthEndDate   = date('Y-m-t 23:59:59', strtotime($currentMonthStartDate));
$filterMonthLabel      = date('F Y', strtotime($currentMonthStartDate));

$isCurrentMonth = ($filterMonth == date('m') && $filterYear == (int)date('Y'));
$isAdmin        = (isset($_SESSION['userDataLenstaxCrm']['user_role']) && $_SESSION['userDataLenstaxCrm']['user_role'] == '1');

// Remark string used when salary backend carries forward a balance from prev month
$targetDateStr = sprintf('%04d-%02d-01', $filterYear, (int)$filterMonth);
$prevMonthObj  = new DateTime($targetDateStr);
$prevMonthObj->modify('-1 month');
$lastMonthRemark = 'Carried forward due from salary generation of ' . $prevMonthObj->format('M Y');
$cfRemarkCurrentMonth = 'Carried forward due from salary generation of ' . date('M Y', strtotime($targetDateStr));

// ─────────────────────────────────────────────
// 2. Helper: calculate basic salary (mirrors employeeEarningDetails.php exactly)
// ─────────────────────────────────────────────
if (!function_exists('calcBasicSalary')) {
    function calcBasicSalary($conn, $userId, $basicAmount, $userRoll, $filterYear, $filterMonth)
    {
        if ($userRoll != '15') {
            return (float)$basicAmount;
        }
        $yr  = (int)$filterYear;
        $mo  = (int)$filterMonth;
        $monthStart  = sprintf('%04d-%02d-01', $yr, $mo);
        $monthEnd    = date('Y-m-t', strtotime($monthStart));
        $totalDays   = (int)date('t', strtotime($monthStart));

        $totalSundays = 0;
        for ($i = 1; $i <= $totalDays; $i++) {
            if ((int)date('w', strtotime(sprintf('%04d-%02d-%02d', $yr, $mo, $i))) === 0) $totalSundays++;
        }
        $qHol = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) AS cnt FROM master_holiday_list WHERE DATE(holiday_date) >= '$monthStart' AND DATE(holiday_date) <= '$monthEnd' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
        $holidayCount    = (int)(mysqli_fetch_assoc($qHol)['cnt'] ?? 0);
        $totalWorkDays   = max(0, $totalDays - $totalSundays - $holidayCount);
        $perDaySalary    = ($totalWorkDays > 0) ? ((float)$basicAmount / $totalWorkDays) : 0;

        // Rest days (future days in current month only)
        $restDaysGlobal = 0;
        $today = date('Y-m-d');
        if ($filterYear == (int)date('Y') && $filterMonth == date('m') && $today < $monthEnd) {
            $restStart  = date('Y-m-d', strtotime('+1 day'));
            $dtRS = new DateTime($restStart);
            $dtRE = new DateTime($monthEnd);
            $restTotal = $dtRE->diff($dtRS)->format('%a') + 1;
            $restSuns  = 0;
            $rPeriod   = new DatePeriod($dtRS, new DateInterval('P1D'), (new DateTime($monthEnd))->modify('+1 day'));
            foreach ($rPeriod as $rp) { if ($rp->format('N') == 7) $restSuns++; }
            $qRH = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) as cnt FROM master_holiday_list WHERE DATE(holiday_date) BETWEEN '$restStart' AND '$monthEnd' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
            $restHol = (int)(mysqli_fetch_assoc($qRH)['cnt'] ?? 0);
            $restDaysGlobal = max(0, $restTotal - $restSuns - $restHol);
        }

        $qPunch = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id='$userId' AND (STR_TO_DATE(fetched_date,'%d/%m/%Y') BETWEEN '$monthStart' AND '$monthEnd' OR STR_TO_DATE(fetched_date,'%Y-%m-%d') BETWEEN '$monthStart' AND '$monthEnd') AND ((TIME(in_time)<'11:00:00' AND TIME(work_time)>='08:00:00') OR (TIME(in_time)>='11:00:00' AND TIME(in_time)<'12:00:00' AND TIME(work_time)>='09:00:00') OR (TIME(in_time)>='13:30:00' AND TIME(in_time)<='15:00:00' AND TIME(work_time)>='08:00:00'))");
        $presentDays = mysqli_num_rows($qPunch);

        $qWork = mysqli_query($conn, "SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work FROM (SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to='$userId' AND work_status_approval!='1' UNION SELECT target_date FROM lenspedia_work_details_table WHERE assign_to='$userId' AND work_status_approval!='1' UNION SELECT target_date FROM purifylooks_work_details_table WHERE assign_to='$userId' AND work_status_approval!='1' UNION SELECT target_date FROM lenstax_work_details_table WHERE assign_to='$userId' AND work_status_approval!='1' UNION SELECT target_date FROM ticto_work_details_table WHERE assign_to='$userId' AND work_status_approval!='1' UNION SELECT target_date FROM gaaoo_work_details_table WHERE assign_to='$userId' AND work_status_approval!='1' UNION SELECT target_date FROM eveningdesk_work_details_table WHERE assign_to='$userId' AND work_status_approval!='1') AS wd JOIN master_attendance_punch_details ap ON (wd.target_date=STR_TO_DATE(ap.fetched_date,'%d/%m/%Y') OR wd.target_date=STR_TO_DATE(ap.fetched_date,'%Y-%m-%d')) WHERE ap.employee_id='$userId' AND ((TIME(ap.in_time)<'11:00:00' AND TIME(ap.work_time)>='08:00:00') OR (TIME(ap.in_time)>='11:00:00' AND TIME(ap.in_time)<'12:00:00' AND TIME(ap.work_time)>='09:00:00') OR (TIME(ap.in_time)>='13:30:00' AND TIME(ap.in_time)<='15:00:00' AND TIME(ap.work_time)>='08:00:00')) AND wd.target_date BETWEEN '$monthStart' AND '$monthEnd'");
        $notCompleted = (int)(mysqli_fetch_assoc($qWork)['days_notcompleted_work'] ?? 0);
        $finalPresent = $presentDays - $notCompleted;

        $qOT = mysqli_query($conn, "SELECT SUM(TIME_TO_SEC(rest_over_time)) as seconds FROM master_attendance_punch_details WHERE employee_id='$userId' AND over_time_locked='0'");
        $totalOTSecs = (int)(mysqli_fetch_assoc($qOT)['seconds'] ?? 0);
        $otDays = floor($totalOTSecs / 36000);

        $totalPresent = $finalPresent + $restDaysGlobal + $otDays;
        return (float)($totalPresent * $perDaySalary);
    }
}

// ─────────────────────────────────────────────
// 3. CSV Export (handle before any HTML output)
// ─────────────────────────────────────────────
$exportType = $_GET['export'] ?? '';
if (in_array($exportType, ['incentive', 'salary'])) {
    // --- Fetch all needed data for export ---
    $empQ = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name, basic_amount, user_roll FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029') ORDER BY first_name ASC");
    $exportEmps = [];
    while ($e = mysqli_fetch_assoc($empQ)) { $exportEmps[] = $e; }

    // Incentive maps (taken in this month)
    $tictoMap = $eveningMap = $lenstaxMap = $salMap = $cfMap = [];

    $qT = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_ticto_incentive WHERE incentive_taken='1' AND incentive_lock_date_time>='$currentMonthStartDate' AND incentive_lock_date_time<='$currentMonthEndDate' GROUP BY user_id");
    if ($qT) while ($r = mysqli_fetch_assoc($qT)) $tictoMap[$r['user_id']] = (float)$r['amt'];

    $qE = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_eveningdesk_incentive WHERE incentive_taken='1' AND incentive_lock_date_time>='$currentMonthStartDate' AND incentive_lock_date_time<='$currentMonthEndDate' GROUP BY user_id");
    if ($qE) while ($r = mysqli_fetch_assoc($qE)) $eveningMap[$r['user_id']] = (float)$r['amt'];

    $qL = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_incentive_table WHERE admin_approve='1' AND incentive_taken='1' AND incentive_taken_date>='$currentMonthStartDate' AND incentive_taken_date<='$currentMonthEndDate' GROUP BY user_id");
    if ($qL) while ($r = mysqli_fetch_assoc($qL)) $lenstaxMap[$r['user_id']] = (float)$r['amt'];

    $qS = mysqli_query($conn, "SELECT user_id, process_id, basic_salary, total_incentive, ticto_incentive, eveningdesk_incentive, gross_salary, advance_amount, net_salary FROM ems_salary_details WHERE salary_month='$filterMonth' AND salary_year='$filterYear'");
    if ($qS) while ($r = mysqli_fetch_assoc($qS)) $salMap[$r['user_id']] = $r;

    $qCF = mysqli_query($conn, "SELECT user_id, SUM(ABS(advance_amount)) AS amt FROM user_advance_table WHERE advance_remarks='$lastMonthRemark' GROUP BY user_id");
    if ($qCF) while ($r = mysqli_fetch_assoc($qCF)) $cfMap[$r['user_id']] = (float)$r['amt'];
    // Fallback: older salary generations wrote carry-forward to the EMS transaction table
    if (!empty($emsTransactionTblDetails)) {
        $cfTargetMonth2 = date('F Y', strtotime($currentMonthStartDate));
        $qCF2b = mysqli_query($conn, "SELECT user_id, SUM(transaction_amount) AS amt FROM $emsTransactionTblDetails WHERE transaction_type = 'Carry Forward' AND target_month = '$cfTargetMonth2' GROUP BY user_id");
        if ($qCF2b) while ($r = mysqli_fetch_assoc($qCF2b)) { if (empty($cfMap[$r['user_id']])) $cfMap[$r['user_id']] = (float)$r['amt']; }
    }

    // All pending unadjusted positive advances — no date filter so excess from prior months carry over
    $qAdv = mysqli_query($conn, "SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE advance_taken='0' AND advance_amount>0 GROUP BY user_id");
    $advMap = [];
    if ($qAdv) while ($r = mysqli_fetch_assoc($qAdv)) $advMap[$r['user_id']] = abs((float)$r['advance']);

    // Negative advances (excess advance carry-forward deduction credits)
    $advNegMap = [];
    $qAdvNeg = mysqli_query($conn, "SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE user_id IN (" . (count($exportEmps) ? implode(',', array_map(fn($e) => "'" . $e['user_id'] . "'", $exportEmps)) : "'0'") . ") AND advance_taken='0' AND advance_amount<0 AND (advance_remarks IS NULL OR advance_remarks != '$cfRemarkCurrentMonth') GROUP BY user_id");
    if ($qAdvNeg) while ($r = mysqli_fetch_assoc($qAdvNeg)) $advNegMap[$r['user_id']] = abs((float)$r['advance']);

    // Fetch pending incentives if exporting for the current month
    $lenstaxPendingMap = $tictoPendingMap = $eveningPendingMap = [];
    if ($isCurrentMonth) {
        $qLP = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_incentive_table WHERE admin_approve='1' AND incentive_taken='0' GROUP BY user_id");
        if ($qLP) while ($r = mysqli_fetch_assoc($qLP)) $lenstaxPendingMap[$r['user_id']] = (float)$r['amt'];

        $qTP = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_ticto_incentive WHERE incentive_taken='0' GROUP BY user_id");
        if ($qTP) while ($r = mysqli_fetch_assoc($qTP)) $tictoPendingMap[$r['user_id']] = (float)$r['amt'];

        $qEP = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_eveningdesk_incentive WHERE incentive_taken='0' GROUP BY user_id");
        if ($qEP) while ($r = mysqli_fetch_assoc($qEP)) $eveningPendingMap[$r['user_id']] = (float)$r['amt'];
    }

    ob_end_clean();

    if ($exportType === 'incentive') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Incentive_Report_' . $filterMonthLabel . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Employee Name', 'Employee ID', 'Month', 'Lenstax Incentive (INR)', 'Ticto Incentive (INR)', 'Eveningdesk Incentive (INR)', 'Total Incentive (INR)']);
        foreach ($exportEmps as $emp) {
            $uid  = $emp['user_id'];
            $name = trim($emp['first_name'] . ' ' . $emp['middle_name'] . ' ' . $emp['last_name']);
            // For historical months use salary details if available
            if (isset($salMap[$uid])) {
                $lInc = (float)($salMap[$uid]['total_incentive'] ?? 0);
                $tInc = (float)($salMap[$uid]['ticto_incentive'] ?? 0);
                $eInc = (float)($salMap[$uid]['eveningdesk_incentive'] ?? 0);
            } else {
                $lInc = ($lenstaxMap[$uid] ?? 0) + ($isCurrentMonth ? ($lenstaxPendingMap[$uid] ?? 0) : 0);
                $tInc = ($tictoMap[$uid] ?? 0) + ($isCurrentMonth ? ($tictoPendingMap[$uid] ?? 0) : 0);
                $eInc = ($eveningMap[$uid] ?? 0) + ($isCurrentMonth ? ($eveningPendingMap[$uid] ?? 0) : 0);
            }
            $total = round($lInc + $tInc + $eInc);
            fputcsv($out, [
                $name, 
                $uid, 
                $filterMonthLabel, 
                round(round($lInc)), 
                round(round($tInc)), 
                round(round($eInc)), 
                round($total)
            ]);
        }
        fclose($out);
        exit;
    }

    if ($exportType === 'salary') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Salary_Payment_Report_' . $filterMonthLabel . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Employee Name', 'Employee ID', 'Month', 'Basic Salary (INR)', 'Total Incentive (INR)', 'Carried Forward (INR)', 'Gross Total (INR)', 'Advance Deducted (INR)', 'Salary Settled (INR)', 'Carry to Next Month (INR)', 'Need to Pay (INR)', 'Payslip Status']);
        foreach ($exportEmps as $emp) {
            $uid  = $emp['user_id'];
            $name = trim($emp['first_name'] . ' ' . $emp['middle_name'] . ' ' . $emp['last_name']);
            $cf   = $cfMap[$uid] ?? 0;
            if (isset($salMap[$uid])) {
                $basic     = (float)($salMap[$uid]['basic_salary'] ?? 0);
                $totalInc  = round(($salMap[$uid]['total_incentive'] ?? 0) + ($salMap[$uid]['ticto_incentive'] ?? 0) + ($salMap[$uid]['eveningdesk_incentive'] ?? 0));
                $gross     = (float)($salMap[$uid]['gross_salary'] ?? 0);
                $advDeduct = (float)($salMap[$uid]['advance_amount'] ?? 0);
                $netSal    = (float)($salMap[$uid]['net_salary'] ?? 0);

                // Remaining unadjusted advances after payslip
                $totalAdv = $advMap[$uid] ?? 0;
                $totalAdvNeg = $advNegMap[$uid] ?? 0;

                // Formula: basic + totalInc + carry forward from prev month - advance deducted
                $netToPay = round($basic + $totalInc + $cf - $advDeduct);

                // Check if there was a carry-forward record created for this month
                $dtFilter = DateTime::createFromFormat('m-Y', "$filterMonth-$filterYear");
                $cfRemarkFilter = "Carried forward due from salary generation of " . $dtFilter->format('M Y');
                $qCfSearch = mysqli_query($conn, "SELECT id FROM user_advance_table WHERE user_id='$uid' AND advance_remarks='$cfRemarkFilter' LIMIT 1");
                $hasCfThisMonth = ($qCfSearch && mysqli_num_rows($qCfSearch) > 0);

                if ($advDeduct == 0 && $netSal == 0) {
                    $netToPayVal = 0;
                    $carryNextMonth = 0;
                } elseif ($netSal > 0 && !$hasCfThisMonth) {
                    $netToPayVal = 0;
                    $carryNextMonth = 0;
                } else {
                    $netToPayVal = 0;
                    $carryNextMonth = $netToPay;
                }

                // Salary Settled check
                $salSettled = 0;
                if ($netSal > 0 && !$hasCfThisMonth) {
                    $salSettled = $netSal;
                }

                $status    = 'Generated';
            } else {
                $basic    = calcBasicSalary($conn, $uid, $emp['basic_amount'] ?? 0, $emp['user_roll'] ?? '', $filterYear, $filterMonth);
                $lInc     = ($lenstaxMap[$uid] ?? 0) + ($isCurrentMonth ? ($lenstaxPendingMap[$uid] ?? 0) : 0);
                $tInc     = ($tictoMap[$uid] ?? 0) + ($isCurrentMonth ? ($tictoPendingMap[$uid] ?? 0) : 0);
                $eInc     = ($eveningMap[$uid] ?? 0) + ($isCurrentMonth ? ($eveningPendingMap[$uid] ?? 0) : 0);
                $totalInc = round($lInc + $tInc + $eInc);
                $gross    = $basic + $totalInc + $cf;
                $totalAdv = $advMap[$uid] ?? 0;
                $advDeduct = $totalAdv;

                // Formula: basicSalary + totalPaidInc + totalInc + cf - totalAdv
                $netToPay = round($basic + $totalInc + $cf - $totalAdv);
                $netToPayVal = $netToPay;

                $carryNextMonth = 0;
                $salSettled = 0;
                $status   = 'Pending';
            }
            fputcsv($out, [$name, $uid, $filterMonthLabel, round($basic), round($totalInc), round($cf), round($gross), round($advDeduct), round($salSettled), round($carryNextMonth), round($netToPayVal), $status]);
        }
        fclose($out);
        exit;
    }
}

// ─────────────────────────────────────────────
// 4. Fetch Data For Page Display
// ─────────────────────────────────────────────
$allEmpQ = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name, basic_amount, user_roll, image_file FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029') ORDER BY first_name ASC");
$allEmployees = [];
while ($emp = mysqli_fetch_assoc($allEmpQ)) { $allEmployees[] = $emp; }

// --- Incentive maps: taken/locked in filtered month ---
// Lenstax: taken in this month
$lenstaxIncMap = [];
$qL = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_incentive_table WHERE admin_approve='1' AND incentive_taken='1' AND incentive_taken_date>='$currentMonthStartDate' AND incentive_taken_date<='$currentMonthEndDate' GROUP BY user_id");
if ($qL) while ($r = mysqli_fetch_assoc($qL)) $lenstaxIncMap[$r['user_id']] = (float)$r['amt'];
// If current month and no salary generated yet, also include pending (incentive_taken=0)
$lenstaxPendingMap = [];
if ($isCurrentMonth) {
    $qLP = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_incentive_table WHERE admin_approve='1' AND incentive_taken='0' GROUP BY user_id");
    if ($qLP) while ($r = mysqli_fetch_assoc($qLP)) $lenstaxPendingMap[$r['user_id']] = (float)$r['amt'];
}
// Ticto: taken in this month
$tictoIncMap = [];
$qT = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_ticto_incentive WHERE incentive_taken='1' AND incentive_lock_date_time>='$currentMonthStartDate' AND incentive_lock_date_time<='$currentMonthEndDate' GROUP BY user_id");
if ($qT) while ($r = mysqli_fetch_assoc($qT)) $tictoIncMap[$r['user_id']] = (float)$r['amt'];
$tictoPendingMap = [];
if ($isCurrentMonth) {
    $qTP = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_ticto_incentive WHERE incentive_taken='0' GROUP BY user_id");
    if ($qTP) while ($r = mysqli_fetch_assoc($qTP)) $tictoPendingMap[$r['user_id']] = (float)$r['amt'];
}
// Eveningdesk: taken in this month
$eveningIncMap = [];
$qE = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_eveningdesk_incentive WHERE incentive_taken='1' AND incentive_lock_date_time>='$currentMonthStartDate' AND incentive_lock_date_time<='$currentMonthEndDate' GROUP BY user_id");
if ($qE) while ($r = mysqli_fetch_assoc($qE)) $eveningIncMap[$r['user_id']] = (float)$r['amt'];
$eveningPendingMap = [];
if ($isCurrentMonth) {
    $qEP = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS amt FROM user_eveningdesk_incentive WHERE incentive_taken='0' GROUP BY user_id");
    if ($qEP) while ($r = mysqli_fetch_assoc($qEP)) $eveningPendingMap[$r['user_id']] = (float)$r['amt'];
}

// --- Carried forward from LAST month ---
// Primary: negative advance_amount entries written by salary generation with the specific remark.
// We do NOT filter by advance_amount sign here — the remark is unique and some older records
// may have been written with a positive amount. We also do NOT filter by advance_taken so we
// capture records already consumed by a subsequent month's salary generation.
$carriedForwardMap = [];
$qCF = mysqli_query($conn, "SELECT user_id, SUM(ABS(advance_amount)) AS amt FROM user_advance_table WHERE advance_remarks='$lastMonthRemark' GROUP BY user_id");
if ($qCF) while ($r = mysqli_fetch_assoc($qCF)) $carriedForwardMap[$r['user_id']] = (float)$r['amt'];

// Fallback: older salary generation wrote carry-forward data to the EMS transaction log table.
// Only fill in employees that were not already found via user_advance_table.
if (!empty($emsTransactionTblDetails)) {
    $cfTargetMonth = date('F Y', strtotime($currentMonthStartDate));
    $qCF2 = mysqli_query($conn, "SELECT user_id, SUM(transaction_amount) AS amt FROM $emsTransactionTblDetails WHERE transaction_type = 'Carry Forward' AND target_month = '$cfTargetMonth' GROUP BY user_id");
    if ($qCF2) {
        while ($r = mysqli_fetch_assoc($qCF2)) {
            if (empty($carriedForwardMap[$r['user_id']])) {
                $carriedForwardMap[$r['user_id']] = (float)$r['amt'];
            }
        }
    }
}

// All pending unadjusted positive advances — no date/remark filter.
// This correctly picks up excess advances from prior months (e.g. ₹40k advance, ₹35k salary → ₹5k remaining).
// Mirrors employeeEarningDetails.php line 629.
$advForSalaryMap = [];
$qAdv = mysqli_query($conn, "SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE advance_taken='0' AND advance_amount>0 GROUP BY user_id");
if ($qAdv) while ($r = mysqli_fetch_assoc($qAdv)) $advForSalaryMap[$r['user_id']] = abs((float)$r['advance']);

// Advance given in PREVIOUS months that is still unadjusted (carried forward into current month)
$prevMonthAdvMap = [];
$qPrevAdv = mysqli_query($conn, "SELECT user_id, SUM(advance_amount - adjusted_amount) AS pending FROM user_advance_table WHERE advance_taken='0' AND advance_amount>0 AND DATE(created_on) < '" . sprintf('%04d-%02d-01', $filterYear, (int)$filterMonth) . "' AND (advance_amount - adjusted_amount) > 0 GROUP BY user_id");
if ($qPrevAdv) while ($r = mysqli_fetch_assoc($qPrevAdv)) $prevMonthAdvMap[$r['user_id']] = (float)$r['pending'];

// Negative advances (excess advance carry-forward deduction credits)
$advNegMap = [];
$qAdvNeg = mysqli_query($conn, "SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE user_id IN (" . (count($allEmployees) ? implode(',', array_map(fn($e) => "'" . $e['user_id'] . "'", $allEmployees)) : "'0'") . ") AND advance_taken='0' AND advance_amount<0 AND (advance_remarks IS NULL OR advance_remarks != '$cfRemarkCurrentMonth') GROUP BY user_id");
if ($qAdvNeg) while ($r = mysqli_fetch_assoc($qAdvNeg)) $advNegMap[$r['user_id']] = abs((float)$r['advance']);

// --- Salary details (if payslip generated) ---
$salaryDetailsMap = [];
$qSal = mysqli_query($conn, "SELECT user_id, process_id, basic_salary, total_incentive, ticto_incentive, eveningdesk_incentive, gross_salary, advance_amount, net_salary FROM ems_salary_details WHERE salary_month='$filterMonth' AND salary_year='$filterYear'");
if ($qSal) while ($r = mysqli_fetch_assoc($qSal)) $salaryDetailsMap[$r['user_id']] = $r;

// ─────────────────────────────────────────────
// 5. Compute summary totals
// ─────────────────────────────────────────────
$summaryTotalSalary    = 0;
$summaryTotalIncentive = 0;
$summaryTotalAdvance   = 0;
$summaryTotalGross     = 0;
$summaryTotalSettled   = 0;
$summaryTotalNetPay    = 0;
$summaryGenCount       = 0;
$summaryPendCount      = 0;

foreach ($allEmployees as $emp) {
    $uid = $emp['user_id'];
    $isGen = isset($salaryDetailsMap[$uid]);
    $cfAmount = $carriedForwardMap[$uid] ?? 0;
    $totalAdv = $advForSalaryMap[$uid] ?? 0;
    
    if ($isGen) {
        $sd        = $salaryDetailsMap[$uid];
        $basic     = (float)($sd['basic_salary'] ?? 0);
        $lInc      = (float)($sd['total_incentive'] ?? 0);
        $tInc      = (float)($sd['ticto_incentive'] ?? 0);
        $eInc      = (float)($sd['eveningdesk_incentive'] ?? 0);
        $totalInc  = round($lInc + $tInc + $eInc);
        $gross     = (float)($sd['gross_salary'] ?? ($basic + $totalInc + $cfAmount));
        $advDeduct = (float)($sd['advance_amount'] ?? 0);
        $netSal    = (float)($sd['net_salary'] ?? 0);

        $dtFilter = DateTime::createFromFormat('m-Y', "$filterMonth-$filterYear");
        $cfRemarkFilter = "Carried forward due from salary generation of " . $dtFilter->format('M Y');
        $qCfSearch = mysqli_query($conn, "SELECT id FROM user_advance_table WHERE user_id='$uid' AND advance_remarks='$cfRemarkFilter' LIMIT 1");
        $hasCfThisMonth = ($qCfSearch && mysqli_num_rows($qCfSearch) > 0);

        $summaryTotalGross     += $gross;
        $summaryTotalSalary    += $basic;
        $summaryTotalIncentive += $totalInc;
        $summaryTotalAdvance   += $advDeduct;
        
        if ($netSal > 0 && !$hasCfThisMonth) {
            $summaryTotalSettled += $netSal;
        } else {
            $summaryTotalSettled += ($gross - $advDeduct);
        }

        $summaryGenCount++;
    } else {
        $bs  = calcBasicSalary($conn, $uid, $emp['basic_amount'] ?? 0, $emp['user_roll'] ?? '', $filterYear, $filterMonth);
        $lI  = ($lenstaxIncMap[$uid] ?? 0) + ($isCurrentMonth ? ($lenstaxPendingMap[$uid] ?? 0) : 0);
        $tI  = ($tictoIncMap[$uid] ?? 0) + ($isCurrentMonth ? ($tictoPendingMap[$uid] ?? 0) : 0);
        $eI  = ($eveningIncMap[$uid] ?? 0) + ($isCurrentMonth ? ($eveningPendingMap[$uid] ?? 0) : 0);
        $cf  = $carriedForwardMap[$uid] ?? 0;
        
        $totalInc = round($lI + $tI + $eI);
        $gross = $bs + $totalInc + $cf;

        $summaryTotalGross     += $gross;
        $summaryTotalSalary    += $bs;
        $summaryTotalIncentive += $totalInc;
        $summaryTotalAdvance   += $totalAdv;
        $summaryPendCount++;
    }
}

$summaryTotalNetPay = max(0, round($summaryTotalGross - $summaryTotalAdvance - $summaryTotalSettled));
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Employee Earnings List | Lenstax</title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/select/select2.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/pages/app-user.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        /* Apply Premium Plus Jakarta Sans Typography globally to key elements */
        body, .app-content, h1, h2, h3, h4, h5, h6, table, button, select, input, label {
            font-family: 'Plus Jakarta Sans', 'Montserrat', sans-serif !important;
        }

        /* ── Redefined Custom Gradient Buttons ── */
        .btn-grad-1  { background-image: linear-gradient(to right, #475569 0%, #64748b 51%, #475569 100%); }
        .btn-grad-3  { background-image: linear-gradient(to right, #ea580c 0%, #f59e0b 51%, #ea580c 100%); }
        .btn-grad-7  { background-image: linear-gradient(to right, #0284c7 0%, #38bdf8 51%, #0284c7 100%); }
        .btn-grad-9  { background-image: linear-gradient(to right, #4f46e5 0%, #818cf8 51%, #4f46e5 100%); }
        .btn-grad-11 { background-image: linear-gradient(to right, #e11d48 0%, #fb7185 51%, #e11d48 100%); }
        .btn-grad-12 { background-image: linear-gradient(to right, #f43f5e 0%, #fca5a5 51%, #f43f5e 100%); }
        .btn-grad-13 { background-image: linear-gradient(to right, #0d9488 0%, #10b981 51%, #0d9488 100%); }

        /* ── Premium Earning Header Banner with Shift Gradient Animation ── */
        .premium-header-banner {
            border-radius: 20px !important;
            background-image: linear-gradient(45deg, #4f46e5, #9333ea, #db2777, #2563eb) !important;
            background-size: 400% 400% !important;
            -webkit-animation: premiumHeaderShift 10s ease infinite !important;
            animation: premiumHeaderShift 10s ease infinite !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: 0 12px 40px rgba(147, 51, 234, 0.25) !important;
            position: relative;
            overflow: hidden;
        }
        @-webkit-keyframes premiumHeaderShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes premiumHeaderShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ── Modern Action Buttons with Shine Sweep Animation ── */
        .modern-action-btn {
            border-radius: 24px !important;
            padding: 8px 20px !important;
            font-weight: 700;
            font-size: 0.82rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #fff !important;
            border: none;
            background-size: 200% auto;
            text-decoration: none;
            margin: 2px;
            position: relative;
            overflow: hidden;
        }
        .modern-action-btn::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transition: all 0.6s ease;
        }
        .modern-action-btn:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            color: #fff !important;
        }
        .modern-action-btn:hover::after {
            left: 100%;
        }

        /* ── Cards ── */
        .earning-box {
            border-radius: 20px !important;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.03);
            margin-bottom: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.8);
            background: #fff;
        }
        .earning-box-header {
            padding: 1.35rem 2rem;
            font-weight: 800;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
            border: none;
            letter-spacing: 0.5px;
        }

        /* ── Sleek Stat Cards with bottom color paths ── */
        .stat-card {
            border-radius: 20px !important;
            padding: 1.75rem 1.25rem;
            color: #1e293b;
            text-align: center;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 150px;
        }
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.07);
        }
        .stat-card .stat-value {
            font-size: 1.9rem;
            font-weight: 800;
            line-height: 1.2;
            color: #0f172a;
            text-shadow: none;
        }
        .stat-card .stat-label {
            font-size: 0.78rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 6px;
            font-weight: 700;
            opacity: 1;
        }
        .stat-card .stat-icon {
            font-size: 2.2rem;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            opacity: 1;
        }
        .stat-card:hover .stat-icon {
            transform: scale(1.2) rotate(8deg);
        }

        .stat-card-total { border-bottom: 5px solid #6366f1 !important; }
        .stat-card-total .stat-icon { background: linear-gradient(135deg, #818cf8, #4f46e5); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .stat-card-basic { border-bottom: 5px solid #0d9488 !important; }
        .stat-card-basic .stat-icon { background: linear-gradient(135deg, #14b8a6, #0d9488); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .stat-card-incentive { border-bottom: 5px solid #d97706 !important; }
        .stat-card-incentive .stat-icon { background: linear-gradient(135deg, #fbbf24, #d97706); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .stat-card-net { border-bottom: 5px solid #e11d48 !important; }
        .stat-card-net .stat-icon { background: linear-gradient(135deg, #fb7185, #e11d48); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        /* ── Sleek Table Styling ── */
        #earningsTable {
            border-collapse: separate;
            border-spacing: 0;
            width: 100% !important;
        }
        #earningsTable thead th {
            background: #f8fafc !important;
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 1px;
            color: #475569 !important;
            border-top: none;
            border-bottom: 2px solid #e2e8f0 !important;
            border-left: none;
            border-right: none;
            white-space: nowrap;
            padding: 16px 12px !important;
            font-weight: 800;
        }
        #earningsTable tbody td {
            vertical-align: middle;
            padding: 16px 12px !important;
            color: #334155;
            font-weight: 600;
            border-bottom: 1px solid #f1f5f9;
            border-left: none;
            border-right: none;
        }
        #earningsTable tbody tr {
            transition: all 0.2s ease;
        }
        #earningsTable tbody tr:hover {
            background-color: #f8fafc !important;
        }
        .tfoot-total td {
            font-weight: 800;
            background: #f8fafc !important;
            border-top: 2px solid #cbd5e1 !important;
            border-bottom: none;
            color: #0f172a !important;
            padding: 16px 12px !important;
        }

        /* ── Modern Badge Pills ── */
        .badge-generated {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 30px;
            padding: 6px 12px;
            font-size: .75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .badge-pending {
            background: rgba(217, 119, 6, 0.1);
            color: #d97706;
            border: 1px solid rgba(217, 119, 6, 0.2);
            border-radius: 30px;
            padding: 6px 12px;
            font-size: .75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .badge-settled {
            background: rgba(14, 165, 233, 0.1);
            color: #0284c7;
            border: 1px solid rgba(14, 165, 233, 0.2);
            border-radius: 30px;
            padding: 6px 12px;
            font-size: .75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .badge-cf {
            background: rgba(79, 70, 229, 0.08);
            color: #4f46e5;
            border: 1px solid rgba(79, 70, 229, 0.15);
            border-radius: 20px;
            padding: 4px 10px;
            font-size: .72rem;
            font-weight: 600;
        }
        .badge-cf-adv {
            background: rgba(225, 29, 72, 0.08);
            color: #e11d48;
            border: 1px solid rgba(225, 29, 72, 0.15);
            border-radius: 20px;
            padding: 4px 10px;
            font-size: .72rem;
            font-weight: 600;
        }
        .badge-cf-to {
            background: rgba(217, 119, 6, 0.08);
            color: #d97706;
            border: 1px solid rgba(217, 119, 6, 0.15);
            border-radius: 20px;
            padding: 4px 10px;
            font-size: .72rem;
            font-weight: 600;
        }

        /* ── Filter Bar ── */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            padding: 1.25rem 2rem;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            margin-bottom: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-left: 5px solid #4f46e5 !important;
        }
        .filter-bar h4 {
            margin: 0;
            color: #0f172a;
            font-weight: 800;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .filter-bar select {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding: 0.5rem 1rem;
            font-size: 0.88rem;
            font-weight: 600;
            background-color: #f8fafc;
            color: #334155;
            transition: all 0.2s ease;
            height: auto !important;
        }
        .filter-bar select:focus {
            border-color: #6366f1;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
            outline: none;
        }

        /* ── Modal ── */
        .modern-modal .modal-content { border: none; border-radius: 16px; box-shadow: 0 15px 35px rgba(0,0,0,.2); overflow: hidden; }
        .modern-modal .modal-header  { border-bottom: none; padding: 1.5rem; }
        .modern-modal .modal-body    { padding: 1.5rem; background: #f8f9fa; }
        .modern-modal .modal-footer  { border-top: 1px solid rgba(0,0,0,.05); background:#fff; border-radius: 0 0 16px 16px; padding: 1rem 1.5rem; }
        .modern-input { border-radius: 8px; border: 1px solid #e2e8f0; padding: .6rem 1rem; width: 100%; }
        .modern-label { font-weight: 600; color: #475569; margin-bottom: .4rem; display: block; }
        .modern-file-upload { border: 2px dashed #cbd5e1; border-radius: 8px; padding: 1.25rem; text-align: center; background: #f8fafc; transition: all .3s; cursor: pointer; }
        .modern-file-upload:hover { border-color: #4A00E0; background: #f1f5f9; }

        /* ── Advance Modal Table ── */
        .adv-table tbody tr { background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,.04); border-radius: 8px; }
        .adv-table tbody td { border: none; padding: .85rem; }
        .adv-table tbody td:first-child { border-radius: 8px 0 0 8px; }
        .adv-table tbody td:last-child  { border-radius: 0 8px 8px 0; }

        /* ── Blinking ── */
        .blink { animation: blinker 1.5s linear infinite; }
        @keyframes blinker { 0%,100%{opacity:1} 50%{opacity:.4} }

        /* ── Download buttons ── */
        .download-btn-row { display: flex; flex-wrap: wrap; gap: 10px; }

        /* ── Tooltip ── */
        .tooltip-inner { max-width:320px; padding:10px 14px; font-size:12px; border-radius:8px; text-align:left; background:#1e1e2d; border:1px solid #333; }
        .tooltip.bs-tooltip-bottom .arrow::before { border-bottom-color:#1e1e2d; }
        .tooltip.bs-tooltip-top    .arrow::before { border-top-color:#1e1e2d; }

        /* ── Net-to-Pay cell ── */
        .ntp-positive { color: #059669; font-weight: 700; }
        .ntp-zero     { color: #64748b; font-weight: 600; }
        .ntp-negative { color: #e11d48; font-weight: 700; }
        .ntp-settled  { color: #0284c7; font-weight: 700; }

        /* ── Settled badge ── */
        .badge-settled { background: #dbeafe; color: #1e40af; border-radius: 20px; padding: 3px 9px; font-size: .72rem; font-weight: 600; }

        /* ── Total Incentive column background (class-based so DataTables sorts correctly) ── */
        .td-total-inc { background: rgba(16, 185, 129, 0.03) !important; cursor: help; }
    </style>
</head>

<body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php include 'base/header.php'; ?>
    <?php include 'base/menubar.php'; ?>

    <div class="app-content content">
        <div class="content-wrapper">
            <?php include 'base/breadcrumb.php'; ?>
            <div class="content-body">

                <!-- ══════════════════════════════════════
                     HEADER BANNER
                ══════════════════════════════════════ -->
                <div class="earning-box premium-header-banner p-3 mb-3" style="border-radius:14px;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap:12px;">
                        <div>
                            <h3 class="text-white mb-0"><i class="fa-solid fa-users"></i> Employee Earnings List</h3>
                            <p class="text-white mb-0" style="opacity:.8;">Showing data for: <strong><?php echo $filterMonthLabel; ?></strong>
                                <?php if ($isCurrentMonth): ?>
                                    &nbsp;<span class="badge" style="background:rgba(255,255,255,.25);color:#fff;border-radius:20px;padding:3px 10px;font-size:.75rem;">Current Month</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="download-btn-row">
                            <a href="?filter_month=<?php echo $filterMonth; ?>&filter_year=<?php echo $filterYear; ?>&export=incentive"
                               class="btn modern-action-btn btn-grad-3" style="font-size:.88rem;padding:8px 18px;">
                                <i class="fa-solid fa-file-arrow-down"></i> Incentive Report
                            </a>
                            <a href="?filter_month=<?php echo $filterMonth; ?>&filter_year=<?php echo $filterYear; ?>&export=salary"
                               class="btn modern-action-btn btn-grad-13" style="font-size:.88rem;padding:8px 18px;">
                                <i class="fa-solid fa-file-arrow-down"></i> Salary Report
                            </a>
                        </div>
                    </div>
                </div>

                <!-- ══════════════════════════════════════
                     FILTER BAR
                ══════════════════════════════════════ -->
                <div class="filter-bar">
                    <h4><i class="fa-solid fa-filter text-primary"></i> Filter</h4>
                    <form method="GET" class="d-flex align-items-center flex-wrap" style="gap:10px;margin:0;">
                        <select name="filter_month" class="form-control" style="width:170px;" id="filterMonthSelect">
                            <?php for ($m = 1; $m <= 12; $m++):
                                $mv  = sprintf('%02d', $m);
                                $mlb = date('F', mktime(0,0,0,$m,1,date('Y')));
                                $sel = ($mv == $filterMonth) ? 'selected' : ''; ?>
                                <option value="<?php echo $mv; ?>" <?php echo $sel; ?>><?php echo $mlb; ?></option>
                            <?php endfor; ?>
                        </select>
                        <select name="filter_year" class="form-control" style="width:130px;" id="filterYearSelect">
                            <?php
                            $cy = (int)date('Y');
                            for ($y = $cy - 3; $y <= $cy + 1; $y++):
                                $sel = ($y == $filterYear) ? 'selected' : ''; ?>
                                <option value="<?php echo $y; ?>" <?php echo $sel; ?>><?php echo $y; ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="btn modern-action-btn btn-grad-9" style="padding:8px 20px;font-size:.88rem;">
                            <i class="fa-solid fa-magnifying-glass"></i> Show
                        </button>
                    </form>
                    <div class="ml-auto text-muted" style="font-size:.85rem;">
                        <i class="fa-solid fa-circle-info text-info"></i>
                        <?php if ($isCurrentMonth): ?>
                            Payslip generation is <strong class="text-success">enabled</strong> for current month.
                        <?php else: ?>
                            Payslip generation is <strong class="text-danger">disabled</strong> for past months.
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ══════════════════════════════════════
                     SUMMARY STAT CARDS
                ══════════════════════════════════════ -->
                <div class="row mb-3">
                    <div class="col-6 col-md-3 mb-2">
                        <div class="stat-card stat-card-total">
                            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                            <div class="stat-value"><?php echo count($allEmployees); ?></div>
                            <div class="stat-label">Total Employees</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="stat-card stat-card-basic">
                            <div class="stat-icon"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                            <div class="stat-value blink">₹<?php echo number_format($summaryTotalSalary, 0); ?></div>
                            <div class="stat-label">Total Basic Salary</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="stat-card stat-card-incentive">
                            <div class="stat-icon"><i class="fa-solid fa-trophy"></i></div>
                            <div class="stat-value blink">₹<?php echo number_format($summaryTotalIncentive, 0); ?></div>
                            <div class="stat-label">Total Incentives</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <div class="stat-card stat-card-net">
                            <div class="stat-icon"><i class="fa-solid fa-money-bill-transfer"></i></div>
                            <div class="stat-value blink">₹<?php echo number_format($summaryTotalNetPay, 0); ?></div>
                            <div class="stat-label">Total Need to Pay</div>
                        </div>
                    </div>
                </div>

                <!-- ══════════════════════════════════════
                     PAYSLIP STATUS SUMMARY ROW
                ══════════════════════════════════════ -->
                <div class="d-flex align-items-center mb-3" style="gap:12px;flex-wrap:wrap;">
                    <span class="badge-generated" style="font-size:.85rem;padding:7px 16px;">
                        <i class="fa-solid fa-check-circle"></i> <?php echo $summaryGenCount; ?> Payslips Generated
                    </span>
                    <span class="badge-pending" style="font-size:.85rem;padding:7px 16px;">
                        <i class="fa-solid fa-clock"></i> <?php echo $summaryPendCount; ?> Payslips Pending
                    </span>
                    <span class="text-muted" style="font-size:.82rem;">
                        <i class="fa-solid fa-circle-info"></i> Advance Deducted (Total): <strong>₹<?php echo number_format(round($summaryTotalAdvance)); ?></strong>
                    </span>
                </div>

                <!-- ══════════════════════════════════════
                     MAIN TABLE
                ══════════════════════════════════════ -->
                <div class="earning-box bg-white">
                    <div class="earning-box-header btn-grad-1" style="border-radius:14px 14px 0 0;">
                        <i class="fa-solid fa-table-list"></i> Employee Earnings — <?php echo $filterMonthLabel; ?>
                    </div>
                    <div class="card-content">
                        <div class="card-body card-dashboard p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center mb-0" id="earningsTable" style="font-size:.85rem;">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-left" style="min-width:160px;">#&nbsp; Employee</th>
                                            <th style="min-width:110px;">Basic Salary</th>
                                            <th style="min-width:100px;">Lenstax Inc.</th>
                                            <th style="min-width:100px;">Ticto Inc.</th>
                                            <th style="min-width:110px;">Eveningdesk Inc.</th>
                                            <th style="min-width:110px;">Total Incentive</th>
                                            <th style="min-width:110px;">Carried Fwd.</th>
                                            <th style="min-width:120px;">Gross Total</th>
                                            <th style="min-width:110px;">Adv. Deducted</th>
                                            <th style="min-width:120px;">Salary Settled</th>
                                            <th style="min-width:130px;">Need to Pay</th>
                                            <th style="min-width:100px;">Status</th>
                                            <th style="min-width:240px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $rowNum = 0;
                                        $colTotBasic = $colTotLInc = $colTotTInc = $colTotEInc = $colTotInc = $colTotCF = $colTotGross = $colTotAdv = $colTotSettled = $colTotNet = 0;
                                        foreach ($allEmployees as $emp):
                                            $uid     = $emp['user_id'];
                                            $empName = trim($emp['first_name'] . ' ' . $emp['middle_name'] . ' ' . $emp['last_name']);
                                            $encId   = $function->dataEncryption($uid);
                                            $isGen   = isset($salaryDetailsMap[$uid]);
                                            
                                            $payslipLink = "paySlip?value=" . urlencode($encId);
                                            if ($isGen) {
                                                $payslipLink = "paySlipMonthWise?value=" . urlencode($function->dataEncryption($salaryDetailsMap[$uid]['process_id']));
                                            }
                                            $rowNum++;

                                            // Carry-forward from last month
                                            $cfAmount = $carriedForwardMap[$uid] ?? 0;

                                            if ($isGen) {
                                                // ── After payslip generated ── use ems_salary_details values
                                                $sd        = $salaryDetailsMap[$uid];
                                                $basic     = (float)($sd['basic_salary'] ?? 0);
                                                $lInc      = (float)($sd['total_incentive'] ?? 0);
                                                $tInc      = (float)($sd['ticto_incentive'] ?? 0);
                                                $eInc      = (float)($sd['eveningdesk_incentive'] ?? 0);
                                                $totalInc  = round($lInc + $tInc + $eInc);
                                                $gross     = (float)($sd['gross_salary'] ?? ($basic + $totalInc + $cfAmount));
                                                $advDeduct = (float)($sd['advance_amount'] ?? 0);
                                                $netSal    = (float)($sd['net_salary'] ?? 0);

                                                // Remaining unadjusted advances after payslip
                                                $totalAdv = $advForSalaryMap[$uid] ?? 0;
                                                $totalAdvNeg = $advNegMap[$uid] ?? 0;

                                                // Formula: basic + totalInc + cfAmount (from prev month) - advance deducted
                                                $netToPay = round($basic + $totalInc + $cfAmount - $advDeduct);

                                                // Check if there was a carry-forward record created for this month
                                                $dtFilter = DateTime::createFromFormat('m-Y', "$filterMonth-$filterYear");
                                                $cfRemarkFilter = "Carried forward due from salary generation of " . $dtFilter->format('M Y');
                                                $qCfSearch = mysqli_query($conn, "SELECT id FROM user_advance_table WHERE user_id='$uid' AND advance_remarks='$cfRemarkFilter' LIMIT 1");
                                                $hasCfThisMonth = ($qCfSearch && mysqli_num_rows($qCfSearch) > 0);

                                                // ── Fully Settled: payslip generated, zero advance deducted and zero net_salary
                                                if ($advDeduct == 0 && $netSal == 0) {
                                                    $ntpLabel   = 'Fully Settled';
                                                    $ntpClass   = 'ntp-settled';
                                                    $ntpBadge   = '<br><span class="badge-settled mt-1 d-inline-block"><i class="fa-solid fa-circle-check"></i> Amount Settled</span>';
                                                    $ntpDisplay = '—';

                                                // ── Paid / Settled (net salary > 0 but not carried forward)
                                                } elseif ($netSal > 0 && !$hasCfThisMonth) {
                                                    $ntpLabel   = 'Amount Settled';
                                                    $ntpClass   = 'ntp-settled';
                                                    $ntpBadge   = '<br><span class="badge-settled mt-1 d-inline-block"><i class="fa-solid fa-circle-check"></i> Paid / Settled</span>';
                                                    $ntpDisplay = '—';

                                                // ── No advance given, full salary carried to next month
                                                } elseif ($advDeduct == 0 && $netSal > 0) {
                                                    $ntpLabel   = 'Carried Forward';
                                                    $ntpClass   = 'ntp-zero';
                                                    $ntpBadge   = '<br><span class="badge-cf-to mt-1 d-inline-block">→ ₹' . number_format(round($netToPay)) . ' to Next Month</span>';
                                                    $ntpDisplay = '—';

                                                // ── Advance was given, remainder after deduction is carried forward
                                                } else {
                                                    if ($netToPay > 0) {
                                                        $ntpLabel   = 'Carried Forward';
                                                        $ntpClass   = 'ntp-zero';
                                                        $ntpBadge   = '<br><span class="badge-cf-to mt-1 d-inline-block">→ ₹' . number_format(round($netToPay)) . ' to Next Month</span>';
                                                        $ntpDisplay = '—';
                                                    } elseif ($netToPay == 0) {
                                                        $ntpLabel   = 'Balanced';
                                                        $ntpClass   = 'ntp-zero';
                                                        $ntpBadge   = '';
                                                        $ntpDisplay = '—';
                                                    } else {
                                                        $ntpLabel   = 'Excess Advance';
                                                        $ntpClass   = 'ntp-zero';
                                                        $ntpBadge   = '<br><span class="badge-cf-adv mt-1 d-inline-block">→ ₹' . number_format(round(abs($netToPay))) . ' to Next Month</span>';
                                                        $ntpDisplay = '—';
                                                    }
                                                }

                                            } else {
                                                // ── Before payslip generated ── calculate live
                                                $basic = calcBasicSalary($conn, $uid, $emp['basic_amount'] ?? 0, $emp['user_roll'] ?? '', $filterYear, $filterMonth);

                                                // Pending incentives (for current month, include not-yet-taken)
                                                if ($isCurrentMonth) {
                                                    $lInc = ($lenstaxIncMap[$uid] ?? 0) + ($lenstaxPendingMap[$uid] ?? 0);
                                                    $tInc = ($tictoIncMap[$uid] ?? 0) + ($tictoPendingMap[$uid] ?? 0);
                                                    $eInc = ($eveningIncMap[$uid] ?? 0) + ($eveningPendingMap[$uid] ?? 0);
                                                } else {
                                                    $lInc = $lenstaxIncMap[$uid] ?? 0;
                                                    $tInc = $tictoIncMap[$uid] ?? 0;
                                                    $eInc = $eveningIncMap[$uid] ?? 0;
                                                }

                                                $advDeduct = $advForSalaryMap[$uid] ?? 0;
                                                $totalInc  = round($lInc + $tInc + $eInc);
                                                $gross     = $basic + $totalInc + $cfAmount;

                                                // Formula: basicSalary + totalPaidInc + totalInc + cfAmount - totalAdv
                                                $netToPay = round($basic + $totalInc + $cfAmount - $advDeduct);

                                                // Note: carry-to-next-month badge is NOT shown pre-payslip
                                                // because the carry-forward only materialises when the payslip is generated.
                                                if ($netToPay > 0) {
                                                    $ntpLabel   = 'Need to Pay';
                                                    $ntpClass   = 'ntp-positive';
                                                    $ntpBadge   = '';
                                                    $ntpDisplay = '₹' . number_format(round($netToPay));
                                                } elseif ($netToPay == 0) {
                                                    $ntpLabel   = 'Balanced';
                                                    $ntpClass   = 'ntp-zero';
                                                    $ntpBadge   = '';
                                                    $ntpDisplay = '₹0.00';
                                                } else {
                                                    // Excess advance before generation — show raw minus amount
                                                    $ntpLabel   = 'Excess Advance';
                                                    $ntpClass   = 'ntp-negative';
                                                    $ntpBadge   = '';
                                                    $ntpDisplay = '₹' . number_format(round(abs($netToPay)));
                                                }
                                            }

                                            // Accumulate column totals
                                            $colTotBasic  += $basic;
                                            $colTotLInc   += $lInc;
                                            $colTotTInc   += $tInc;
                                            $colTotEInc   += $eInc;
                                            $colTotInc    += $totalInc;
                                            $colTotCF     += $cfAmount;
                                            $colTotGross  += $gross;
                                            $colTotAdv    += $advDeduct;

                                            // Salary Settled check
                                            $salSettledAmount = 0;
                                            if ($isGen) {
                                                if ($netSal > 0 && !$hasCfThisMonth) {
                                                    $salSettledAmount = $netSal;
                                                    $colTotSettled += $salSettledAmount;
                                                } else {
                                                    $colTotSettled += ($gross - $advDeduct);
                                                }
                                            }

                                            $colTotNet    += max(0, $netToPay);

                                            // Incentive tooltip (pending breakdown) — use single quotes in style attrs
                                            // so they don't break the outer title="..." HTML attribute
                                            $incTooltip = '';
                                            if ($lInc > 0) $incTooltip .= "<b style='color:#f9d423'>Lenstax:</b> \u20b9" . number_format(round($lInc)) . '<br>';
                                            if ($tInc > 0) $incTooltip .= "<b style='color:#00c8f8'>Ticto:</b> \u20b9"    . number_format(round($tInc)) . '<br>';
                                            if ($eInc > 0) $incTooltip .= "<b style='color:#7affa0'>Evening:</b> \u20b9"  . number_format(round($eInc));
                                            if (empty($incTooltip)) $incTooltip = 'No incentive';
                                        ?>
                                        <tr>
                                            <!-- Employee -->
                                            <td class="text-left">
                                                <strong><?php echo htmlspecialchars($empName); ?></strong>
                                                <br><small class="text-muted">ID: <?php echo $uid; ?></small>
                                            </td>

                                            <!-- Basic Salary -->
                                            <td>₹<?php echo number_format(round(round($basic))); ?></td>

                                            <!-- Lenstax Inc. -->
                                            <td class="text-success">₹<?php echo number_format(round($lInc)); ?></td>

                                            <!-- Ticto Inc. -->
                                            <td class="text-success">₹<?php echo number_format(round($tInc)); ?></td>

                                            <!-- Eveningdesk Inc. -->
                                            <td class="text-success">₹<?php echo number_format(round($eInc)); ?></td>

                                            <!-- Total Incentive -->
                                            <td class="font-weight-bold text-success" style="cursor:default;">
                                                ₹<?php echo number_format($totalInc, 0); ?>
                                            </td>

                                            <!-- Carried Forward from Last Month -->
                                            <td>
                                                <?php if ($cfAmount > 0): ?>
                                                    <span class="badge-cf" style="display:inline-block;">₹<?php echo number_format(round($cfAmount)); ?></span>
                                                    <br><small class="text-muted" style="font-size:.7rem;">from prev. month</small>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Gross Total -->
                                            <td class="font-weight-bold text-primary">₹<?php echo number_format(round($gross)); ?></td>

                                            <!-- Advance Deducted -->
                                            <td class="text-danger font-weight-bold">
                                                <?php if ($advDeduct > 0): ?>
                                                    <?php if ($isAdmin): ?>
                                                    <a href="#" onclick="openAdvanceDetailsModal('<?php echo $uid; ?>', '<?php echo htmlspecialchars($empName, ENT_QUOTES); ?>')"
                                                       style="color:#dc2626;text-decoration:none;" title="View advance details">
                                                        ₹<?php echo number_format(round(round($advDeduct))); ?> <i class="fa-solid fa-eye" style="font-size:.75rem;"></i>
                                                    </a>
                                                    <?php else: ?>
                                                        ₹<?php echo number_format(round(round($advDeduct))); ?>
                                                    <?php endif; ?>
                                                <?php elseif ($isGen): ?>
                                                    <?php /* Payslip generated, zero advance deducted — nothing to show */ ?>
                                                    <span class="text-muted">—</span>
                                                <?php else: ?>
                                                    <?php /* Payslip not yet generated — show ₹0.00 so it's clear there's no pending advance */ ?>
                                                    <small class="text-muted" style="font-size:.82rem;">₹0.00</small>
                                                <?php endif; ?>
                                                <?php $prevAdv = $prevMonthAdvMap[$uid] ?? 0; if ($prevAdv > 0): ?>
                                                    <br><span style="display:inline-block;background:rgba(124,58,237,0.1);color:#7c3aed;border:1px solid rgba(124,58,237,0.2);border-radius:20px;padding:2px 8px;font-size:.7rem;font-weight:600;margin-top:3px;">
                                                        <i class="fa-solid fa-clock-rotate-left" style="font-size:.65rem;"></i> ₹<?php echo number_format(round($prevAdv)); ?> from prev. month
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                             <!-- Salary Settled -->
                                             <td class="text-success font-weight-bold">
                                                 <?php if ($salSettledAmount > 0): ?>
                                                     ₹<?php echo number_format(round($salSettledAmount)); ?>
                                                 <?php else: ?>
                                                     <span class="text-muted">—</span>
                                                 <?php endif; ?>
                                             </td>

                                             <!-- Need to Pay -->
                                            <td>
                                                <span class="<?php echo $ntpClass; ?>"><?php echo $ntpDisplay; ?></span>
                                                <?php echo $ntpBadge; ?>
                                                <?php if ($cfAmount > 0 && !$isGen): ?>
                                                    <br><span class="badge-cf mt-1 d-inline-block"><i class="fa-solid fa-arrow-up"></i> Incl. ₹<?php echo number_format(round($cfAmount)); ?> carry fwd</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Status -->
                                            <td>
                                                <?php if ($isGen): ?>
                                                    <span class="badge-generated"><i class="fa-solid fa-check-circle"></i> Generated</span>
                                                <?php else: ?>
                                                    <span class="badge-pending"><i class="fa-solid fa-clock"></i> Pending</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Actions -->
                                            <td>
                                                <!-- View Details (current month only) -->
                                                <?php if ($isCurrentMonth): ?>
                                                <a href="employeeEarningDetails?user_id=<?php echo urlencode($encId); ?>&filter_month=<?php echo $filterMonth; ?>&filter_year=<?php echo $filterYear; ?>"
                                                   target="_blank" class="modern-action-btn btn-grad-7" title="View Full Details">
                                                    <i class="fa-solid fa-eye"></i> Details
                                                </a>
                                                <?php endif; ?>

                                                <?php if ($isAdmin): ?>

                                                    <!-- Give Advance — ONLY for current month AND payslip NOT yet generated -->
                                                    <?php if ($isCurrentMonth && !$isGen): ?>
                                                    <button type="button"
                                                        class="modern-action-btn btn-grad-13"
                                                        onclick="openAdvanceModal('<?php echo $uid; ?>', '<?php echo htmlspecialchars($empName, ENT_QUOTES); ?>')"
                                                        title="Give Advance">
                                                        <i class="fa-solid fa-hand-holding-dollar"></i> Advance
                                                    </button>
                                                    <?php elseif ($isCurrentMonth && $isGen): ?>
                                                    <span class="badge-generated" title="Salary already generated — advance cannot be given this month" style="cursor:default;font-size:.72rem;">
                                                        <i class="fa-solid fa-lock"></i> Salary Done
                                                    </span>
                                                    <?php endif; ?>

                                                    <!-- Payslip — ONLY for current month -->
                                                    <?php if ($isCurrentMonth): ?>
                                                        <?php if ($isGen): ?>
                                                        <a href="<?php echo $payslipLink; ?>"
                                                           target="_blank" class="modern-action-btn btn-grad-9" title="View Payslip">
                                                            <i class="fa-solid fa-file-invoice"></i> Payslip
                                                        </a>
                                                        <?php else: ?>
                                                        <button type="button"
                                                            class="modern-action-btn btn-grad-11"
                                                            onclick="generatePayslipList('<?php echo $uid; ?>', <?php echo $netToPay; ?>)"
                                                            title="Generate Payslip">
                                                            <i class="fa-solid fa-gears"></i> Gen. Payslip
                                                        </button>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <!-- Past month: show view-only payslip link if it exists -->
                                                        <?php if ($isGen): ?>
                                                        <a href="<?php echo $payslipLink; ?>"
                                                           target="_blank" class="modern-action-btn btn-grad-9" title="View Payslip">
                                                            <i class="fa-solid fa-file-invoice"></i> Payslip
                                                        </a>
                                                        <?php else: ?>
                                                        <span class="badge-pending" title="Payslip can only be generated for the current month" style="cursor:default;">
                                                            <i class="fa-solid fa-lock"></i> Past Month
                                                        </span>
                                                        <?php endif; ?>
                                                    <?php endif; ?>

                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                         <?php endforeach; 
                                         $colTotNet = max(0, round($colTotGross - $colTotAdv - $colTotSettled));
                                         ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="tfoot-total">
                                            <td class="text-left font-weight-bold">TOTALS</td>
                                            <td>₹<?php echo number_format(round($colTotBasic)); ?></td>
                                            <td>₹<?php echo number_format(round($colTotLInc)); ?></td>
                                            <td>₹<?php echo number_format(round($colTotTInc)); ?></td>
                                            <td>₹<?php echo number_format(round($colTotEInc)); ?></td>
                                            <td>₹<?php echo number_format($colTotInc,    0); ?></td>
                                            <td>₹<?php echo number_format(round($colTotCF)); ?></td>
                                            <td>₹<?php echo number_format(round($colTotGross)); ?></td>
                                            <td>₹<?php echo number_format(round($colTotAdv)); ?></td>
                                            <td>₹<?php echo number_format(round($colTotSettled)); ?></td>
                                            <td>₹<?php echo number_format(round($colTotNet)); ?></td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- /content-body -->
        </div><!-- /content-wrapper -->
    </div><!-- /app-content -->

    <!-- ══════════════════════════════════════
         MODAL: Give Advance (Admin only)
    ══════════════════════════════════════ -->
    <?php if ($isAdmin): ?>
    <div class="modal fade modern-modal" id="globalGiveAdvanceModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form id="giveAdvanceForm" method="POST" enctype="multipart/form-data" style="width:100%;">
                <div class="modal-content">
                    <div class="modal-header btn-grad-9 text-white">
                        <h5 class="modal-title text-white">
                            <i class="fa-solid fa-hand-holding-dollar mr-1"></i> Give Advance to <span id="advEmpNameDisplay"></span>
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal">
                            <span><i class="fa-solid fa-xmark"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="adv_user_id" name="adv_user_id" value="">
                        <div class="form-group mb-3">
                            <label class="modern-label" for="adv_date"><i class="fa-regular fa-calendar text-primary mr-1"></i> Advance Date</label>
                            <input type="date" class="modern-input" id="adv_date" name="adv_date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="modern-label" for="adv_amount"><i class="fa-solid fa-indian-rupee-sign text-success mr-1"></i> Advance Amount</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0" style="border-radius:8px 0 0 8px;border:1px solid #e2e8f0;">
                                        <i class="fa-solid fa-money-bill-wave text-success"></i>
                                    </span>
                                </div>
                                <input type="number" step="0.01" class="form-control border-left-0" style="border-radius:0 8px 8px 0;border:1px solid #e2e8f0;" id="adv_amount" name="adv_amount" placeholder="e.g. 5000" required>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="modern-label" for="adv_purpose"><i class="fa-solid fa-pen-to-square text-warning mr-1"></i> Purpose</label>
                            <textarea class="modern-input" id="adv_purpose" name="adv_purpose" rows="3" placeholder="Enter reason for advance..." required></textarea>
                        </div>
                        <div class="form-group mb-1">
                            <label class="modern-label" for="adv_screenshot_list"><i class="fa-solid fa-image text-info mr-1"></i> Picture / Screenshot</label>
                            <div class="modern-file-upload p-2">
                                <input type="file" class="form-control-file d-none" id="adv_screenshot_list" name="adv_screenshot"
                                    accept="image/*"
                                    onchange="document.getElementById('fileNameDisplayList').textContent = this.files[0] ? this.files[0].name : 'No file chosen'">
                                <label for="adv_screenshot_list" class="mb-0 w-100" style="cursor:pointer;">
                                    <i class="fa-solid fa-cloud-arrow-up fa-2x text-primary mb-1"></i>
                                    <p class="mb-0 text-muted" id="fileNameDisplayList">Click to browse or drag &amp; drop image</p>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-outline-secondary round font-weight-bold" data-dismiss="modal">Cancel</button>
                        <button type="button" onclick="submitGlobalAdvance();" class="btn modern-action-btn btn-grad-13" style="font-size:.9rem;padding:9px 22px;">
                            <i class="fa-solid fa-paper-plane"></i> Submit Advance
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ══════════════════════════════════════
         MODAL: Advance Details Viewer (per employee)
    ══════════════════════════════════════ -->
    <div class="modal fade modern-modal" id="advanceDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header btn-grad-9 text-white">
                    <h5 class="modal-title text-white">
                        <i class="fa-solid fa-file-invoice-dollar mr-1"></i> Pending Advances — <span id="advDetailEmpName"></span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span><i class="fa-solid fa-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="advDetailLoader" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted">Loading advance details...</p>
                    </div>
                    <div id="advDetailContent" style="display:none;">
                        <div class="table-responsive">
                            <table class="table adv-table" id="advDetailTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th class="text-center">Original Amt</th>
                                        <th class="text-center">Adjusted</th>
                                        <th class="text-center">Pending</th>
                                        <th>Purpose</th>
                                        <th>Picture</th>
                                    </tr>
                                </thead>
                                <tbody id="advDetailTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                    <div id="advDetailEmpty" class="text-center py-4" style="display:none;">
                        <i class="fa-solid fa-folder-open fa-3x text-muted opacity-50"></i>
                        <p class="text-muted mt-2 font-weight-bold">No pending advances found.</p>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-outline-secondary round px-4 font-weight-bold" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <footer class="footer footer-static footer-light">
        <p class="clearfix blue-grey lighten-2 mb-0">
            <span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019
                <a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a> All rights Reserved
            </span>
            <button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
        </p>
    </footer>

    <!-- Scripts -->
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/buttons.bootstrap.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>
    <script src="app-assets/js/scripts/components.js"></script>
    <script src="app-assets/js/scripts/pages/app-user.js"></script>
    <script src="app-assets/js/scripts/navs/navs.js"></script>
    <script src="app-assets/js/scripts/datatables/datatable.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {
            // Tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // DataTable init
            $('#earningsTable').DataTable({
                "order": [[0, "asc"]],   // sort by Employee Name ascending
                "pageLength": 25,
                "language": { "search": "Search Employees:" },
                "columnDefs": [
                    { "orderable": false, "targets": [12] }   // Actions column not sortable
                ]
            });
        });

        // ─── Give Advance Modal ───────────────────
        function openAdvanceModal(userId, userName) {
            $('#giveAdvanceForm')[0].reset();
            $('#adv_user_id').val(userId);
            $('#advEmpNameDisplay').text(userName);
            $('#adv_date').val('<?php echo date('Y-m-d'); ?>');
            $('#fileNameDisplayList').text('Click to browse or drag & drop image');
            $('#globalGiveAdvanceModal').modal('show');
        }

        function submitGlobalAdvance() {
            var form = document.getElementById('giveAdvanceForm');
            if (!form.checkValidity()) { form.reportValidity(); return; }
            var formData = new FormData(form);
            formData.append('action', 'giveAdvance');
            var btn = $(form).find('button[onclick="submitGlobalAdvance();"]');
            var origHtml = btn.html();
            btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);
            $.ajax({
                url: 'backendFilesFolders/manageEmployeeTransactionBackend',
                type: 'POST', data: formData, contentType: false, processData: false,
                success: function(res) {
                    if (res.trim() === '1') {
                        Swal.fire('Success!', 'Advance recorded successfully.', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', 'Database error. Please try again.', 'error');
                        btn.html(origHtml).prop('disabled', false);
                    }
                },
                error: function() { Swal.fire('Error', 'Network error.', 'error'); btn.html(origHtml).prop('disabled', false); }
            });
        }

        // ─── Generate Payslip ─────────────────────
        function generatePayslipList(userId, netToPay) {
            let hasPositivePay = (parseFloat(netToPay) > 0);
            Swal.fire({
                title: 'Generate Payslip?',
                text: hasPositivePay 
                    ? 'This employee has a positive payable amount (₹' + parseFloat(netToPay).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '). Choose whether to pay and settle it now or skip and carry it forward.'
                    : 'This will generate the payslip for the current month and carry forward any due balances.',
                icon: 'warning',
                showCancelButton: true,
                showDenyButton: hasPositivePay,
                confirmButtonText: hasPositivePay ? 'Skip & Continue' : 'Yes, generate it!',
                denyButtonText: 'Pay & Continue',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                denyButtonColor: '#28a745',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed || result.isDenied) {
                    let isSettled = result.isDenied ? 1 : 0;
                    Swal.fire({ title: 'Generating...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                    $.ajax({
                        url: 'backendFilesFolders/manageEmployeeTransactionBackend',
                        type: 'POST',
                        data: { action: 'generatePayslip', user_id: userId, is_settled: isSettled },
                        success: function(res) {
                            if (res.trim() === '1') {
                                Swal.fire('Success!', 'Payslip generated successfully.', 'success').then(() => location.reload());
                            } else if (res.trim() === 'already_generated') {
                                Swal.fire('Info', 'Payslip already generated for this month.', 'info').then(() => location.reload());
                            } else {
                                Swal.fire('Error', 'Failed to generate payslip. ' + res, 'error');
                            }
                        },
                        error: function() { Swal.fire('Error', 'Network error.', 'error'); }
                    });
                }
            });
        }

        // ─── Advance Details Modal (per employee) ─
        function openAdvanceDetailsModal(userId, userName) {
            $('#advDetailEmpName').text(userName);
            $('#advDetailLoader').show();
            $('#advDetailContent').hide();
            $('#advDetailEmpty').hide();
            $('#advanceDetailsModal').modal('show');

            $.ajax({
                url: 'backendFilesFolders/manageEmployeeTransactionBackend',
                type: 'POST',
                data: { action: 'getAdvanceDetails', user_id: userId },
                success: function(res) {
                    $('#advDetailLoader').hide();
                    try {
                        var data = JSON.parse(res);
                        if (data.length === 0) {
                            $('#advDetailEmpty').show();
                            return;
                        }
                        var html = '';
                        data.forEach(function(adv) {
                            var pending = (parseFloat(adv.advance_amount) - parseFloat(adv.adjusted_amount)).toFixed(2);
                            var pic = '<span class="badge badge-light-secondary"><i class="fa-solid fa-image-slash"></i> N/A</span>';
                            if (adv.screenshot) {
                                pic = '<a href="advanceFile/' + adv.screenshot + '" target="_blank"><img src="advanceFile/' + adv.screenshot + '" style="height:42px;width:42px;object-fit:cover;border-radius:8px;border:2px solid #fff;box-shadow:0 2px 4px rgba(0,0,0,.15);"></a>';
                            }
                            html += '<tr>' +
                                '<td><i class="fa-regular fa-calendar text-muted mr-1"></i>' + adv.date + '</td>' +
                                '<td class="text-center"><span class="badge badge-light-primary" style="font-size:.88rem;">₹' + parseFloat(adv.advance_amount).toFixed(2) + '</span></td>' +
                                '<td class="text-center"><span class="badge badge-light-warning" style="font-size:.88rem;">₹' + parseFloat(adv.adjusted_amount).toFixed(2) + '</span></td>' +
                                '<td class="text-center"><span class="badge badge-light-danger font-weight-bold" style="font-size:.88rem;">₹' + pending + '</span></td>' +
                                '<td>' + (adv.purpose || 'N/A') + '</td>' +
                                '<td>' + pic + '</td>' +
                                '</tr>';
                        });
                        $('#advDetailTableBody').html(html);
                        $('#advDetailContent').show();
                    } catch(e) {
                        $('#advDetailEmpty').show();
                    }
                },
                error: function() {
                    $('#advDetailLoader').hide();
                    $('#advDetailEmpty').show();
                }
            });
        }
    </script>
</body>
</html>