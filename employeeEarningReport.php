<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    include 'base/databaseConnection.php';
    $mainPageName = "Dashboard";
    $subPageName = "Employee Earning Report";

    // Get selected month and year or default to current
    $selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('m');
    $selectedYear = isset($_GET['year']) ? $_GET['year'] : date('Y');

    if ($selectedYear == 2026 && (int)$selectedMonth < 6) {
        $selectedMonth = '06';
    }

    $startDate = date("$selectedYear-$selectedMonth-01 00:00:00");
    $endDate = date("Y-m-t 23:59:59", strtotime($startDate));

    // Fetch all active employees
    $allEmployeesQuery = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name, basic_amount FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029') ORDER BY first_name ASC");
    $allEmployees = [];
    while ($emp = mysqli_fetch_assoc($allEmployeesQuery)) {
        $allEmployees[] = $emp;
    }

    // Calculations Map
    $tictoPaidIncMap = [];
    $qTictoPd = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS tictoIncentive FROM user_ticto_incentive WHERE incentive_taken='1' AND incentive_lock_date_time >= '$startDate' AND incentive_lock_date_time <= '$endDate' GROUP BY user_id");
    if ($qTictoPd) { while ($r = mysqli_fetch_assoc($qTictoPd)) { $tictoPaidIncMap[$r['user_id']] = $r['tictoIncentive']; } }

    $eveningPaidIncMap = [];
    $qEveningPd = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS eveningdeskIncentive FROM user_eveningdesk_incentive WHERE incentive_taken='1' AND incentive_lock_date_time >= '$startDate' AND incentive_lock_date_time <= '$endDate' GROUP BY user_id");
    if ($qEveningPd) { while ($r = mysqli_fetch_assoc($qEveningPd)) { $eveningPaidIncMap[$r['user_id']] = $r['eveningdeskIncentive']; } }

    $lenstaxPaidIncMap = [];
    $qLenstaxPd = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) AS paidIncentive FROM user_incentive_table WHERE incentive_taken='1' AND admin_approve='1' AND incentive_taken_date >= '$startDate' AND incentive_taken_date <= '$endDate' GROUP BY user_id");
    if ($qLenstaxPd) { while ($r = mysqli_fetch_assoc($qLenstaxPd)) { $lenstaxPaidIncMap[$r['user_id']] = $r['paidIncentive']; } }

    $totalAdvForSalaryMap = [];
    $qAdvSal = mysqli_query($conn, "SELECT user_id, SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE advance_taken='0' GROUP BY user_id");
    if ($qAdvSal) { while ($r = mysqli_fetch_assoc($qAdvSal)) { $totalAdvForSalaryMap[$r['user_id']] = $r['advance']; } }

    $standaloneLenstaxIncMap = [];
    $qIncLenstax = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_incentive_table WHERE admin_approve = '1' AND incentive_taken = '0' GROUP BY user_id");
    if ($qIncLenstax) { while ($r = mysqli_fetch_assoc($qIncLenstax)) { $standaloneLenstaxIncMap[$r['user_id']] = $r['amt']; } }

    $standaloneTictoIncMap = [];
    $qIncTicto = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_ticto_incentive WHERE incentive_taken = '0' GROUP BY user_id");
    if ($qIncTicto) { while ($r = mysqli_fetch_assoc($qIncTicto)) { $standaloneTictoIncMap[$r['user_id']] = $r['amt']; } }

    $standaloneEveningIncMap = [];
    $qIncEvening = mysqli_query($conn, "SELECT user_id, SUM(incentive_amount) as amt FROM user_eveningdesk_incentive WHERE incentive_taken = '0' GROUP BY user_id");
    if ($qIncEvening) { while ($r = mysqli_fetch_assoc($qIncEvening)) { $standaloneEveningIncMap[$r['user_id']] = $r['amt']; } }

    $salaryDetailsMap = [];
    $qSalaryDetails = mysqli_query($conn, "SELECT user_id, basic_salary, total_incentive, ticto_incentive, eveningdesk_incentive, net_salary FROM ems_salary_details WHERE salary_month='$selectedMonth' AND salary_year='$selectedYear'");
    if ($qSalaryDetails) { while ($r = mysqli_fetch_assoc($qSalaryDetails)) { $salaryDetailsMap[$r['user_id']] = $r; } }
    ?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Employee Earning Report</title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <style>
        .filter-card {
            background: linear-gradient(30deg, #1e3a8a, #0f172a);
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        .filter-card label {
            color: #fff;
            font-weight: 600;
        }
        .modern-table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }
        .modern-table thead th {
            background: linear-gradient(135deg, #7c31e8, #1349c8);
            color: #ffffff !important;
            border: none;
            padding: 15px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .modern-table thead th:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }
        .modern-table thead th:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }
        .modern-table tbody tr {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .modern-table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .modern-table tbody td {
            border: none;
            padding: 15px;
            vertical-align: middle;
            color: #333;
            font-weight: 500;
        }
        .modern-table tbody td:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }
        .modern-table tbody td:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }
        .val-badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13px;
        }
        .badge-basic { background: #e0e7ff; color: #4f46e5; border: 1px solid #c7d2fe; }
        .badge-incentive { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-advance { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-need { background: #fef3c7; color: #9a3412; border: 1px solid #fde68a; font-size: 15px; }
        .modern-table tbody tr.row-settled { background-color: #d1fae5 !important; }
        .modern-table tbody tr.row-negative { background-color: #fee2e2 !important; }
        .dark-layout .modern-table tbody tr { background-color: #1e1e2d; }
        .dark-layout .modern-table tbody tr.row-settled { background-color: rgba(16, 185, 129, 0.15) !important; }
        .dark-layout .modern-table tbody tr.row-negative { background-color: rgba(220, 38, 38, 0.15) !important; }
        .dark-layout .modern-table tbody td { color: #d0d2d6; }
        .dark-layout .badge-basic { background: rgba(79, 70, 229, 0.2); border-color: rgba(79, 70, 229, 0.5); color: #818cf8; }
        .dark-layout .badge-incentive { background: rgba(22, 163, 74, 0.2); border-color: rgba(22, 163, 74, 0.5); color: #4ade80; }
        .dark-layout .badge-advance { background: rgba(220, 38, 38, 0.2); border-color: rgba(220, 38, 38, 0.5); color: #f87171; }
        .dark-layout .badge-need { background: rgba(217, 119, 6, 0.2); border-color: rgba(217, 119, 6, 0.5); color: #fbbf24; }
    </style>
</head>
<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php include 'base/header.php'; ?>
    <?php include 'base/menubar.php'; ?>
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <?php include 'base/breadcrumb.php'; ?>
            <div class="content-body">
                <section>
                    <div class="row">
                        <div class="col-12">
                            <div class="card filter-card mb-3">
                                <div class="card-body">
                                    <form action="" method="GET">
                                        <div class="row align-items-end">
                                            <div class="col-md-4">
                                                <div class="form-group mb-0">
                                                    <label for="year">Select Year</label>
                                                    <select name="year" id="year" class="form-control">
                                                        <?php
                                                        $currentYear = date('Y');
                                                        $endYear = max(2026, $currentYear + 3);
                                                        for ($y=2026; $y<=$endYear; $y++) {
                                                            $selected = ($y == $selectedYear) ? 'selected' : '';
                                                            echo "<option value='$y' $selected>$y</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group mb-0">
                                                    <label for="month">Select Month</label>
                                                    <select name="month" id="month" class="form-control">
                                                        <?php
                                                        for ($m=1; $m<=12; $m++) {
                                                            $monthVal = str_pad($m, 2, "0", STR_PAD_LEFT);
                                                            $monthName = date('F', mktime(0, 0, 0, $m, 1));
                                                            $selected = ($monthVal == $selectedMonth) ? 'selected' : '';
                                                            $disabled = ($selectedYear == 2026 && $m < 6) ? 'disabled' : '';
                                                            echo "<option value='$monthVal' $selected $disabled>$monthName</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="submit" class="btn btn-success btn-block mt-2 mt-md-0"><i class="fa-solid fa-filter"></i> Filter Report</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card" style="border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                                <div class="card-header border-bottom">
                                    <h4 class="card-title"><i class="fa-solid fa-money-bill-wave text-primary"></i> Employee Earning Report - <?php echo date('F Y', strtotime($startDate)); ?></h4>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table modern-table zero-configuration">
                                                <thead>
                                                    <tr>
                                                        <th>User Id</th>
                                                        <th>User Name</th>
                                                        <th>Basic Salary</th>
                                                        <th>Total Incentive</th>
                                                        <th>Advanced Amount</th>
                                                        <th>Need To Pay</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $totalBasic = 0;
                                                    $totalIncentiveAll = 0;
                                                    $totalAdvance = 0;
                                                    $totalNeedToPay = 0;

                                                    foreach ($allEmployees as $emp) {
                                                        $uId = $emp['user_id'];
                                                        $empName = trim($emp['first_name'] . ' ' . $emp['middle_name'] . ' ' . $emp['last_name']);
                                                        
                                                        // Fallback logic if salary not finalized
                                                        $basicSalary = $emp['basic_amount'] ?? 0;
                                                        $totalPaidInc = ($tictoPaidIncMap[$uId] ?? 0) + ($eveningPaidIncMap[$uId] ?? 0) + ($lenstaxPaidIncMap[$uId] ?? 0);
                                                        $totalAdv = $totalAdvForSalaryMap[$uId] ?? 0;
                                                        $totalInc = round(($standaloneLenstaxIncMap[$uId] ?? 0) + ($standaloneTictoIncMap[$uId] ?? 0) + ($standaloneEveningIncMap[$uId] ?? 0));
                                                        
                                                        $grossSal = $basicSalary + $totalPaidInc;
                                                        $needToPay = round($grossSal + $totalInc - $totalAdv);

                                                        $displayInc = $totalInc + $totalPaidInc;
                                                        
                                                        if (isset($salaryDetailsMap[$uId])) {
                                                            $salBasic = $salaryDetailsMap[$uId]['basic_salary'] ?? 0;
                                                            $salInc = ($salaryDetailsMap[$uId]['total_incentive'] ?? 0) + ($salaryDetailsMap[$uId]['ticto_incentive'] ?? 0) + ($salaryDetailsMap[$uId]['eveningdesk_incentive'] ?? 0);
                                                            $salNet = $salaryDetailsMap[$uId]['net_salary'] ?? 0;
                                                            
                                                            $basicSalary = $salBasic;
                                                            $displayInc = $salInc;

                                                            $needToPay = round(($salBasic + $salInc) - $salNet - $totalAdv);
                                                        }

                                                        $totalBasic += $basicSalary;
                                                        $totalIncentiveAll += $displayInc;
                                                        $totalAdvance += $totalAdv;
                                                        $totalNeedToPay += $needToPay;

                                                        $encryptedEmpId = isset($function) ? $function->dataEncryption($uId) : $uId;
                                                        $earningUrl = "employeeEarningDetails.php?user_id=" . urlencode($encryptedEmpId);
                                                        $rowClass = '';
                                                        if ($needToPay == 0) {
                                                            $rowClass = 'row-settled';
                                                        } elseif ($needToPay < 0) {
                                                            $rowClass = 'row-negative';
                                                        }
                                                        ?>
                                                        <tr class="<?php echo $rowClass; ?>">
                                                            <td><strong><?php echo htmlspecialchars($uId); ?></strong></td>
                                                            <td>
                                                                <a href="<?php echo $earningUrl; ?>" target="_blank" style="font-weight: 600; color: #1349c8; text-decoration: none;">
                                                                    <i class="fa-solid fa-user-tie"></i> <?php echo htmlspecialchars($empName); ?>
                                                                </a>
                                                            </td>
                                                            <td><span class="val-badge badge-basic">₹<?php echo number_format($basicSalary, 2); ?></span></td>
                                                            <td><span class="val-badge badge-incentive">₹<?php echo number_format($displayInc, 2); ?></span></td>
                                                            <td><span class="val-badge badge-advance">₹<?php echo number_format($totalAdv, 2); ?></span></td>
                                                            <td><span class="val-badge badge-need"><i class="fa-solid fa-wallet"></i> ₹<?php echo number_format($needToPay, 2); ?></span></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr style="background-color: #f8fafc; font-weight: bold; border-top: 2px solid #cbd5e1;">
                                                        <td colspan="2" class="text-right text-dark">GRAND TOTAL :</td>
                                                        <td class="text-dark">₹<?php echo number_format($totalBasic, 2); ?></td>
                                                        <td class="text-dark">₹<?php echo number_format($totalIncentiveAll, 2); ?></td>
                                                        <td class="text-dark">₹<?php echo number_format($totalAdvance, 2); ?></td>
                                                        <td><span style="font-size: 16px; color: #b91c1c;">₹<?php echo number_format($totalNeedToPay, 2); ?></span></td>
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
    <?php include 'base/footer.php'; ?>
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>
    <script>
        $(document).ready(function() {
            $('.zero-configuration').DataTable({
                "pageLength": 50,
                "ordering": false
            });

            function updateMonths() {
                var year = $('#year').val();
                $('#month option').each(function() {
                    var m = parseInt($(this).val(), 10);
                    if (year == '2026' && m < 6) {
                        $(this).prop('disabled', true);
                    } else {
                        $(this).prop('disabled', false);
                    }
                });
                if ($('#month option:selected').is(':disabled')) {
                    $('#month').val('06');
                }
            }

            $('#year').on('change', updateMonths);
        });
    </script>
</body>
</html>
<?php
}
?>