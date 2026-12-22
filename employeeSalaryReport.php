<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    include 'base/databaseConnection.php';
    $mainPageName = "Reports";
    $subPageName = "Employee Salary Report";

    ?>
    <!DOCTYPE html>
    <html class="loading" lang="en" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Employee Salary Report | Lenstax</title>
        <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
        <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
        <style>
            .report-table-container {
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 8px 25px 0 rgba(0,0,0,0.1);
                border: 1px solid #e2e8f0;
                background-color: #fff;
            }
            
            .table.salary-report-table {
                margin-bottom: 0;
                border-collapse: collapse;
            }
            
            .salary-report-table thead th {
                background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
                color: white !important;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                padding: 15px;
                border: none;
                font-size: 0.85rem;
            }
            
            .salary-report-table tbody tr {
                transition: all 0.3s ease;
            }
            
            .salary-report-table tbody tr:hover {
                background-color: #f8fafc;
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                position: relative;
                z-index: 10;
            }
            
            .salary-report-table tbody td {
                padding: 14px 15px;
                vertical-align: middle;
                border-top: 1px solid #f1f5f9;
                color: #334155;
                font-weight: 500;
            }
            
            .salary-report-table tbody td:nth-child(1) {
                font-weight: 700;
                color: #0f172a;
                border-left: 4px solid #3b82f6;
            }
            
            .salary-report-table tbody td:nth-child(2) { color: #0284c7; }
            .salary-report-table tbody td:nth-child(3) { color: #d946ef; }
            .salary-report-table tbody td:nth-child(4) { color: #ea580c; }
            .salary-report-table tbody td:nth-child(5) { color: #16a34a; }
            
            .salary-report-table tfoot th {
                background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
                color: white !important;
                padding: 16px 15px;
                font-size: 1.05rem;
                border: none;
            }

            .val-negative {
                background-color: #fee2e2;
                color: #dc2626 !important;
                border-radius: 6px;
                padding: 5px 10px;
                display: inline-block;
                border: 1px solid #f87171;
            }
            
            .val-positive {
                background-color: #dcfce7;
                color: #16a34a !important;
                border-radius: 6px;
                padding: 5px 10px;
                display: inline-block;
                border: 1px solid #4ade80;
            }
        </style>
    </head>
    <body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
        <?php include 'base/header.php'; ?>
        <?php include 'base/menubar.php'; ?>
        <div class="app-content content">
            <div class="content-wrapper">
                <?php include 'base/breadcrumb.php'; ?>
                <div class="content-body">
                    <section id="basic-datatable">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Employee Salary Report</h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body card-dashboard">
                                            <div class="table-responsive report-table-container">
                                                <table class="table zero-configuration salary-report-table">
                                                    <thead>
                                                        <tr>
                                                            <th>User Name</th>
                                                            <th>Basic Salary</th>
                                                            <th>Incentive</th>
                                                            <th>Advance Given</th>
                                                            <th>Salary Given</th>
                                                            <th>Need to Pay</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $loggedInUserId = $_SESSION['userDataLenstaxCrm']['user_id'];
                                                        $loggedInUserRole = $_SESSION['userDataLenstaxCrm']['user_role'] ?? '';
                                                        
                                                        $queryStr = "SELECT user_id, first_name, middle_name, last_name, basic_amount FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')";
                                                        
                                                        // Restrict to the logged-in employee if they are not an admin (role '1')
                                                        if ($loggedInUserRole != '1') {
                                                            $queryStr .= " AND user_id = '$loggedInUserId'";
                                                        }
                                                        $queryStr .= " ORDER BY first_name ASC";

                                                        $allEmployeesQuery = mysqli_query($conn, $queryStr);
                                                        $allEmployees = [];
                                                        while ($emp = mysqli_fetch_assoc($allEmployeesQuery)) {
                                                            $allEmployees[] = $emp;
                                                        }
                                                        
                                                        // Pre-calculate Need To Pay for all employees
                                                        $presentMonth = date('m');
                                                        $previousYear = date('Y');
                                                        $currentMonthStartDate = date('Y-m-01 00:00:00');
                                                        $currentMonthEndDate = date('Y-m-t 23:59:59');

                                                        $tictoPaidIncMap = [];
                                                        $qTictoPd = mysqli_query($conn,"SELECT user_id, SUM(incentive_amount) AS tictoIncentive FROM user_ticto_incentive WHERE incentive_taken='1' AND incentive_lock_date_time >= '$currentMonthStartDate' AND incentive_lock_date_time <= '$currentMonthEndDate' GROUP BY user_id");
                                                        if($qTictoPd){ while($r = mysqli_fetch_assoc($qTictoPd)){ $tictoPaidIncMap[$r['user_id']] = $r['tictoIncentive']; } }

                                                        $eveningPaidIncMap = [];
                                                        $qEveningPd = mysqli_query($conn,"SELECT user_id, SUM(incentive_amount) AS eveningdeskIncentive FROM user_eveningdesk_incentive WHERE incentive_taken='1' AND incentive_lock_date_time >= '$currentMonthStartDate' AND incentive_lock_date_time <= '$currentMonthEndDate' GROUP BY user_id");
                                                        if($qEveningPd){ while($r = mysqli_fetch_assoc($qEveningPd)){ $eveningPaidIncMap[$r['user_id']] = $r['eveningdeskIncentive']; } }

                                                        $lenstaxPaidIncMap = [];
                                                        $qLenstaxPd = mysqli_query($conn,"SELECT user_id, SUM(incentive_amount) AS paidIncentive FROM user_incentive_table WHERE incentive_taken='1' AND admin_approve='1' AND incentive_taken_date >= '$currentMonthStartDate' AND incentive_taken_date <= '$currentMonthEndDate' GROUP BY user_id");
                                                        if($qLenstaxPd){ while($r = mysqli_fetch_assoc($qLenstaxPd)){ $lenstaxPaidIncMap[$r['user_id']] = $r['paidIncentive']; } }

                                                        $totalAdvForSalaryMap = [];
                                                        $qAdvSal = mysqli_query($conn,"SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE advance_taken='0' GROUP BY user_id");
                                                        if($qAdvSal){ while($r = mysqli_fetch_assoc($qAdvSal)){ $totalAdvForSalaryMap[$r['user_id']] = $r['advance']; } }

                                                        $standaloneLenstaxIncMap = [];
                                                        $qIncLenstax = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_incentive_table WHERE admin_approve = '1' AND incentive_taken = '0' GROUP BY user_id");
                                                        if($qIncLenstax){ while($r = mysqli_fetch_assoc($qIncLenstax)){ $standaloneLenstaxIncMap[$r['user_id']] = $r['amt']; } }

                                                        $standaloneTictoIncMap = [];
                                                        $qIncTicto = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_ticto_incentive WHERE incentive_taken = '0' GROUP BY user_id");
                                                        if($qIncTicto){ while($r = mysqli_fetch_assoc($qIncTicto)){ $standaloneTictoIncMap[$r['user_id']] = $r['amt']; } }

                                                        $standaloneEveningIncMap = [];
                                                        $qIncEvening = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_eveningdesk_incentive WHERE incentive_taken = '0' GROUP BY user_id");
                                                        if($qIncEvening){ while($r = mysqli_fetch_assoc($qIncEvening)){ $standaloneEveningIncMap[$r['user_id']] = $r['amt']; } }

                                                        $salaryDetailsMap = [];
                                                        $qSalaryDetails = mysqli_query($conn, "SELECT user_id, gross_salary, advance_amount, net_salary FROM ems_salary_details WHERE salary_month='$presentMonth' AND salary_year='$previousYear'");
                                                        if($qSalaryDetails){ while($r = mysqli_fetch_assoc($qSalaryDetails)){ $salaryDetailsMap[$r['user_id']] = $r; } }

                                                        $sumBasicSalary = 0;
                                                        $sumIncentive = 0;
                                                        $sumAdvanceGiven = 0;
                                                        $sumSalaryGiven = 0;
                                                        $sumNeedToPay = 0;

                                                        foreach ($allEmployees as $emp) {
                                                            $uId = $emp['user_id'];
                                                            $employeeFullName = trim($emp['first_name'] . ' ' . $emp['middle_name'] . ' ' . $emp['last_name']);
                                                            $basicSalary = $emp['basic_amount'] ?? 0;
                                                            $totalPaidInc = ($tictoPaidIncMap[$uId] ?? 0) + ($eveningPaidIncMap[$uId] ?? 0) + ($lenstaxPaidIncMap[$uId] ?? 0);
                                                            $totalAdv = $totalAdvForSalaryMap[$uId] ?? 0;
                                                            $totalInc = round(($standaloneLenstaxIncMap[$uId] ?? 0) + ($standaloneTictoIncMap[$uId] ?? 0) + ($standaloneEveningIncMap[$uId] ?? 0));
                                                            
                                                            $grossSal = $basicSalary + $totalPaidInc;
                                                            $needToPay = round($grossSal + $totalInc - $totalAdv);
                                                            $salaryGiven = 0;
                                                            $encryptedId = isset($function) ? $function->dataEncryption($uId) : $uId;

                                                            if (isset($salaryDetailsMap[$uId])) {
                                                                $salaryGiven = $salaryDetailsMap[$uId]['net_salary'];
                                                                $needToPay = round($salaryDetailsMap[$uId]['gross_salary'] + $totalInc - $salaryDetailsMap[$uId]['advance_amount']) - $salaryDetailsMap[$uId]['net_salary'];
                                                            }

                                                            $sumBasicSalary += $basicSalary;
                                                            $sumIncentive += $totalInc;
                                                            $sumAdvanceGiven += $totalAdv;
                                                            $sumSalaryGiven += $salaryGiven;
                                                            $sumNeedToPay += $needToPay;
                                                            ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($employeeFullName); ?></td>
                                                                <td>₹<?php echo number_format($basicSalary, 2); ?></td>
                                                                <td>
                                                                    <a href="employeeDueIncentiveReport?user_id=<?php echo urlencode($encryptedId); ?>" target="_blank" class="text-info font-weight-bold" style="text-decoration: none; border-bottom: 1px dashed #0284c7; padding-bottom: 2px; transition: 0.2s;">
                                                                        ₹<?php echo number_format($totalInc, 2); ?>
                                                                    </a>
                                                                </td>
                                                                <td>₹<?php echo number_format($totalAdv, 2); ?></td>
                                                                <td>₹<?php echo number_format($salaryGiven, 2); ?></td>
                                                                <td class="font-weight-bold">
                                                                    <span class="<?php echo $needToPay > 0 ? 'val-negative' : 'val-positive'; ?>">₹<?php echo number_format($needToPay, 2); ?></span>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="font-weight-bold">
                                                            <th>Total</th>
                                                            <th>₹<?php echo number_format($sumBasicSalary, 2); ?></th>
                                                            <th>₹<?php echo number_format($sumIncentive, 2); ?></th>
                                                            <th>₹<?php echo number_format($sumAdvanceGiven, 2); ?></th>
                                                            <th>₹<?php echo number_format($sumSalaryGiven, 2); ?></th>
                                                            <th>
                                                                <span class="<?php echo $sumNeedToPay > 0 ? 'val-negative' : 'val-positive'; ?>" style="border: none;">₹<?php echo number_format($sumNeedToPay, 2); ?></span>
                                                            </th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
        <div class="sidenav-overlay"></div>
        <div class="drag-target"></div>
        <script src="app-assets/vendors/js/vendors.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
    </body>
    </html>
    <?php
}
?>