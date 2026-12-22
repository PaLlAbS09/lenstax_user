<?php
    if (session_status() === PHP_SESSION_NONE) {
        ob_start();
        session_start();
    }
    if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")  
    {
        echo "0";
        exit;
    }
    
    include_once '../base/databaseConnection.php';

    if (php_sapi_name() === 'cli' && isset($argv[1]) && $argv[1] == 'generatePayslip') {
        $action = 'generatePayslip';
        $createdBy = 'CRON';
    } else {
        $action = isset($_POST['action']) ? $_POST['action'] : '';
        $createdBy = $_SESSION['userDataLenstaxCrm']['user_id'];
    }

    // ── Get Advance Details (for list page modal) ──────────────────────────────
    if ($action == "getAdvanceDetails") {
        $empId = isset($_POST['user_id']) ? mysqli_real_escape_string($conn, $_POST['user_id']) : '';
        $result = [];
        if (!empty($empId)) {
            $qAdv = mysqli_query($conn, "SELECT advance_amount, adjusted_amount, created_on, advance_remarks FROM user_advance_table WHERE user_id='$empId' AND advance_taken='0' AND advance_amount>0 ORDER BY created_on ASC");
            if ($qAdv) {
                while ($row = mysqli_fetch_assoc($qAdv)) {
                    if (($row['advance_amount'] - $row['adjusted_amount']) <= 0.01) continue;
                    $advRemarks = $row['advance_remarks'] ?? '';
                    $screenshot = '';
                    $purpose = $advRemarks;
                    if (preg_match('/\(File: (.+?)\)/', $advRemarks, $matches)) {
                        $screenshot = $matches[1];
                        $purpose = trim(str_replace($matches[0], '', $advRemarks));
                    }
                    $result[] = [
                        'date'            => date('d M Y', strtotime($row['created_on'])),
                        'advance_amount'  => $row['advance_amount'],
                        'adjusted_amount' => $row['adjusted_amount'],
                        'purpose'         => htmlspecialchars($purpose, ENT_QUOTES),
                        'screenshot'      => $screenshot,
                    ];
                }
            }
        }
        echo json_encode($result);
        exit;
    }

    if($action == "giveAdvance") {
        $empId = isset($_POST['adv_user_id']) ? mysqli_real_escape_string($conn, $_POST['adv_user_id']) : '';
        $advDate = isset($_POST['adv_date']) ? mysqli_real_escape_string($conn, $_POST['adv_date']) : '';
        $advAmount = isset($_POST['adv_amount']) ? mysqli_real_escape_string($conn, $_POST['adv_amount']) : '';
        $advPurpose = isset($_POST['adv_purpose']) ? mysqli_real_escape_string($conn, $_POST['adv_purpose']) : '';
        
        $fileName = '';
        if(isset($_FILES['adv_screenshot']) && $_FILES['adv_screenshot']['error'] == 0) {
            $allowedExtensions = array("jpg", "jpeg", "png", "gif", "pdf");
            $fileExtension = strtolower(pathinfo($_FILES['adv_screenshot']['name'], PATHINFO_EXTENSION));
            if(in_array($fileExtension, $allowedExtensions)) {
                $fileName = time() . '_' . rand(1000, 9999) . '.' . $fileExtension;
                $uploadPath = '../advanceFile/' . $fileName;
                if(!move_uploaded_file($_FILES['adv_screenshot']['tmp_name'], $uploadPath)) {
                    $fileName = '';
                }
            }
        }
        
        $createdOn = $advDate . date(' H:i:s');
        $advRemarks = $advPurpose;
        if (!empty($fileName)) {
            $advRemarks .= " (File: " . $fileName . ")";
        }
        
        $insertQ = "INSERT INTO user_advance_table SET user_id='$empId', advance_amount='$advAmount', advance_taken='0', adjusted_amount='0', created_on='$createdOn', created_by='$createdBy', status='ACTIVE', advance_remarks='$advRemarks'";
        
        if(mysqli_query($conn, $insertQ)) { 
            $empName = $empId;
            $nameQ = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id='$empId'");
            if ($nameR = mysqli_fetch_assoc($nameQ)) {
                $empName = trim($nameR['first_name'] . ' ' . $nameR['middle_name'] . ' ' . $nameR['last_name']);
            }
            $transactionId = "ADV-" . time();
            $particularDetails = "Advance given to " . $empName;
            $insertExpense = "INSERT INTO income_expense_details (transaction_id, transaction_date, transaction_type, particular_details, debit_amount, credit_amount, remarks, added_by, status) VALUES ('$transactionId', '$advDate', 'Expense', '$particularDetails', '$advAmount', '0.00', '$advPurpose', '$createdBy', '1')";
            mysqli_query($conn, $insertExpense);
            
            echo "1"; 
        } else { 
            echo "2"; 
        }
        exit;
    }

    if($action == "generatePayslip") {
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
        if(isset($_POST['user_id']) && !empty($_POST['user_id'])) {
            $userIds[] = mysqli_real_escape_string($conn, $_POST['user_id']);
        } else {
            $qUsers = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND salary_status='1' AND user_roll NOT IN ('17','18')");
            while($r = mysqli_fetch_assoc($qUsers)) {
                $userIds[] = $r['user_id'];
            }
        }

        $presentMonth = date('m');
        $previousYear = date('Y');
        $alreadyGenerated = false;

        foreach($userIds as $userId) {
            $checkQ = mysqli_query($conn, "SELECT * FROM ems_salary_details WHERE user_id='$userId' AND salary_month='$presentMonth' AND salary_year='$previousYear'");
            if(mysqli_num_rows($checkQ) > 0) {
                if(count($userIds) == 1) {
                    $alreadyGenerated = true;
                }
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

                $selectWorkNotCompleteDetailsTillDate = mysqli_query($conn, "SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work FROM ( SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM lenstax_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM ticto_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM eveningdesk_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' ) AS wd JOIN master_attendance_punch_details ap ON (wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') OR wd.target_date = STR_TO_DATE(ap.fetched_date, '%Y-%m-%d')) WHERE ap.employee_id = '".$userId."' AND ((TIME(ap.in_time) < '11:00:00' AND TIME(ap.work_time) >= '08:00:00') OR (TIME(ap.in_time) >= '11:00:00' AND TIME(ap.in_time) < '12:00:00' AND TIME(ap.work_time) >= '09:00:00') OR (TIME(ap.in_time) >= '13:30:00' AND TIME(ap.in_time) <= '15:00:00' AND TIME(ap.work_time) >= '08:00:00')) AND wd.target_date BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."'");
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

                $leaveCountOfPreviousMonth = $defaultTotalPresentDays - $totalWorkingDays;
                $prevMonth = date('m', strtotime('-1 month'));
                $prevYear = date('Y', strtotime('-1 month'));
                $qPrevLeave = mysqli_query($conn, "SELECT present_leave_count FROM user_attendance_count_details WHERE month='$prevMonth' AND year='$prevYear' AND user_id='$userId' LIMIT 1");
                $rPrevLeave = mysqli_fetch_assoc($qPrevLeave);
                $prevLeaveCount = $rPrevLeave['present_leave_count'] ?? 0;
                $finalLeaveCount = $prevLeaveCount + $leaveCountOfPreviousMonth;

                $qAttend = mysqli_query($conn, "SELECT id FROM user_attendance_count_details WHERE month='$presentMonth' AND year='$previousYear' AND user_id='$userId' LIMIT 1");
                if (mysqli_num_rows($qAttend) == 0) {
                    mysqli_query($conn, "INSERT INTO user_attendance_count_details SET user_id='$userId', month='$presentMonth', year='$previousYear', total_working_days='$totalWorkingDays', present_days='$finalTotalPresentDaysTillDate', overtime_extras='$overtimeDaysCalc', total_present_days='$defaultTotalPresentDays', previous_leave_count='$prevLeaveCount', present_leave_count='$finalLeaveCount', created_date_time='".date('Y-m-d H:i:s')."'");
                }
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

                if($deductionLeft > 0) {
                    $resAdv = mysqli_query($conn, "SELECT advance_amount, adjusted_amount, created_on FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount > 0 ORDER BY created_on ASC");
                    if($resAdv) {
                        while ($rowAdv = mysqli_fetch_array($resAdv)) {
                            if ($deductionLeft <= 0) break;
                            
                            $currentAdvance = $rowAdv['advance_amount'];
                            $currentAdjusted = $rowAdv['adjusted_amount'];
                            $remainingOnThis = $currentAdvance - $currentAdjusted;
                            
                            if ($remainingOnThis > 0) {
                                if ($deductionLeft >= $remainingOnThis) {
                                    $deductNow = $remainingOnThis;
                                    $newAdjusted = $currentAdjusted + $deductNow;
                                    $newAdvanceTaken = '1';
                                } else {
                                    $deductNow = $deductionLeft;
                                    $newAdjusted = $currentAdjusted + $deductNow;
                                    $newAdvanceTaken = '0';
                                }
                                
                                $updateQuery = "UPDATE user_advance_table SET adjusted_amount='$newAdjusted', advance_taken='$newAdvanceTaken', remarks='Adjusted from Salary Payslip Generation' ";
                                if ($newAdvanceTaken == '1') {
                                    $updateQuery .= ", advance_taken_date='".date('Y-m-d H:i:s')."' ";
                                }
                                $updateQuery .= " WHERE user_id='$userId' AND advance_amount='{$rowAdv['advance_amount']}' AND created_on='{$rowAdv['created_on']}' AND advance_taken='0' LIMIT 1";
                                
                                mysqli_query($conn, $updateQuery);
                                $deductionLeft -= $deductNow;
                            }
                        }
                    }
                }

                $unpaidEarnings = $grossSalary - $advanceAmountToRecord;
                $isSettled = isset($_POST['is_settled']) && $_POST['is_settled'] == '1';
                
                if ($isSettled && $unpaidEarnings > 0) {
                    $empName = $userId;
                    $nameQ = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id='$userId'");
                    if ($nameR = mysqli_fetch_assoc($nameQ)) {
                        $empName = trim($nameR['first_name'] . ' ' . $nameR['middle_name'] . ' ' . $nameR['last_name']);
                    }
                    $transactionId = "SAL-" . time();
                    $particularDetails = "Salary Paid to " . $empName;
                    $dtObj = DateTime::createFromFormat('m-Y', "$presentMonth-$previousYear");
                    $payRemarks = "Salary settled for month: " . $dtObj->format('F Y');
                    $paymentDate = date('Y-m-d');
                    
                    mysqli_query($conn, "INSERT INTO income_expense_details (transaction_id, transaction_date, transaction_type, particular_details, debit_amount, credit_amount, remarks, added_by, status) VALUES ('$transactionId', '$paymentDate', 'Expense', '$particularDetails', '".round($unpaidEarnings)."', '0.00', '$payRemarks', '$createdBy', '1')");
                } elseif ($unpaidEarnings > 0) {
                    $negAdvanceAmount = round(-1 * $unpaidEarnings);
                    $dtObj = DateTime::createFromFormat('m-Y', "$presentMonth-$previousYear");
                    $cfRemarks = "Carried forward due from salary generation of " . $dtObj->format('M Y');
                    $cfDate = date('Y-m-d H:i:s');
                    mysqli_query($conn, "INSERT INTO user_advance_table SET user_id='$userId', advance_amount='$negAdvanceAmount', advance_taken='0', adjusted_amount='0', created_on='$cfDate', created_by='$createdBy', status='ACTIVE', advance_remarks='$cfRemarks'");
                }
            }
        }
        if(isset($_POST['action'])) {
            if ($alreadyGenerated) {
                echo "already_generated";
            } else {
                echo "1";
            }
            exit;
        }
    }
?>