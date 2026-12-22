<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    include 'base/databaseConnection.php';
    $mainPageName = "Earning Master";
    $subPageName = "Employee Earning Master";

    // Get and decrypt user_id to fetch dynamic employee name
    $userIdEnc = $_GET['user_id'] ?? '';
    $employeeName = "Employee Not Found";
    if (!empty($userIdEnc)) {
        $userId = $function->dataDecryption($userIdEnc);
        $qEmp = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id = '$userId'");
        if ($rEmp = mysqli_fetch_assoc($qEmp)) {
            $employeeName = trim($rEmp['first_name'] . ' ' . $rEmp['middle_name'] . ' ' . $rEmp['last_name']);
        }
    }

    // Calculate dynamic Financial Year (April to March cycle)
    $curMonth = (int) date('m');
    $curYear = (int) date('Y');
    if ($curMonth >= 4) {
        $financialYear = $curYear . '-' . ($curYear + 1);
    } else {
        $financialYear = ($curYear - 1) . '-' . $curYear;
    }
    ?>
    <!DOCTYPE html>
    <html class="loading" lang="en" data-textdirection="ltr">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Employee Earning Details | Lenstax</title>
        <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
        <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
        <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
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
        <!-- Highcharts for 3D Pie Chart -->
        <script src="https://code.highcharts.com/highcharts.js"></script>
        <script src="https://code.highcharts.com/highcharts-3d.js"></script>
        <style>
            .btn-grad-1 {
                background-image: linear-gradient(to right, #314755 0%, #26a0da 51%, #314755 100%);
                color: white !important;
            }

            .btn-grad-2 {
                background-image: linear-gradient(to right, #2b5876 0%, #4e4376 51%, #2b5876 100%);
                color: white !important;
            }

            .btn-grad-3 {
                background-image: linear-gradient(to right, #e65c00 0%, #F9D423 51%, #e65c00 100%);
                color: white !important;
            }

            .btn-grad-4 {
                background-image: linear-gradient(to right, #1488CC 0%, #2B32B2 51%, #1488CC 100%);
                color: white !important;
            }

            .btn-grad-8 {
                background-image: linear-gradient(to right, #b92b27 0%, #1565C0 51%, #b92b27 100%);
                color: white !important;
            }

            .btn-grad-9 {
                background-image: linear-gradient(to right, #8E2DE2 0%, #4A00E0 51%, #8E2DE2 100%);
                color: white !important;
            }

            .btn-grad-11 {
                background-image: linear-gradient(to right, #FF512F 0%, #DD2476 51%, #FF512F 100%);
                color: white !important;
            }

            .btn-grad-10 {
                background-image: linear-gradient(to right, #1FA2FF 0%, #12D8FA 51%, #A6FFCB 100%);
                color: white !important;
            }

            .btn-grad-12 {
                background-image: linear-gradient(to right, #FF5F6D 0%, #FFC371 51%, #FF5F6D 100%);
                color: white !important;
            }

            .btn-grad-13 {
                background-image: linear-gradient(to right, #11998e 0%, #38ef7d 51%, #11998e 100%);
                color: white !important;
            }

            .btn-grad-7 {
                background-image: linear-gradient(to right, #2193b0 0%, #6dd5ed 51%, #2193b0 100%);
                color: white !important;
            }

            .icon-btn-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 1.2rem;
                padding: 1.5rem;
            }

            .icon-btn {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                min-height: 110px;
                width: 100%;
                border-radius: 12px;
                color: #ffffff;
                text-align: center;
                transition: all 0.3s ease;
                padding: 15px;
                border: none;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                background-size: 200% auto;
            }

            .icon-btn:hover {
                background-position: right center;
                transform: translateY(-3px);
            }

            .icon-btn .btn-text {
                font-size: 0.85rem;
                margin-top: 8px;
                font-weight: 600;
                line-height: 1.3;
            }

            .earning-box {
                border-radius: 14px;
                overflow: hidden;
                box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.1);
                margin-bottom: 2rem;
                /* background: #fff; */
                border: 1px solid #4e4e4e59;
            }

            .earning-box-header {
                padding: 1.5rem;
                font-weight: 700;
                display: flex;
                align-items: center;
            }

            .earning-box-header i {
                margin-right: 10px;
                font-size: 1.5rem;
            }

            .total-row {
                font-weight: bold;
                background-color: #f8fafc;
            }

            .table thead th {
                background-color: #f1f5f9 !important;
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 0.5px;
            }

            .blinking-text {
                animation: blinker 1.5s linear infinite;
            }

            @keyframes blinker {

                0%,
                100% {
                    opacity: 1.0;
                }

                50% {
                    opacity: 0.4;
                }
            }

            /* Ensure white cards have black text in dark mode */
            .bg-white,
            .bg-white td {
                color: #000 !important;
            }

            .bg-white thead th {
                color: #334155 !important;
                border-bottom: 2px solid #cbd5e1 !important;
            }

            /* Ensure table borders are clearly visible in light mode */
            .bg-white .table-bordered,
            .bg-white .table-bordered td,
            .bg-white .table-bordered th {
                border: 1px solid #cbd5e1 !important;
            }

            .bg-white label,
            .bg-white .dataTables_info,
            .bg-white .paginate_button {
                color: #000 !important;
            }

            .bg-white input,
            .bg-white select {
                color: #000 !important;
                background-color: #fff !important;
                border: 1px solid #ccc !important;
            }

            /* Custom Tooltip Styling for attractive hover */
            .tooltip-inner {
                max-width: 350px !important;
                padding: 12px 16px;
                font-size: 13px;
                border-radius: 8px;
                text-align: left !important;
                background-color: #1e1e2d;
                border: 1px solid #333;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            }

            .tooltip.bs-tooltip-bottom .arrow::before,
            .tooltip.bs-tooltip-auto[x-placement^="bottom"] .arrow::before {
                border-bottom-color: #1e1e2d;
            }

            .tooltip.bs-tooltip-top .arrow::before,
            .tooltip.bs-tooltip-auto[x-placement^="top"] .arrow::before {
                border-top-color: #1e1e2d;
            }
        </style>
    </head>

    <body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static  " data-open="click"
        data-menu="vertical-menu-modern" data-col="2-columns">
        <?php include 'base/header.php'; ?>
        <?php include 'base/menubar.php'; ?>
        <div class="app-content content">
            <div class="content-wrapper">
                <?php include 'base/breadcrumb.php'; ?>
                <div class="content-body">
                    <?php
                    $firstDate = date('Y-m-01');
                    $lastDate = date('Y-m-t 23:59:59');
                    $currentMonthPrefix = date("Y-m") . "-%";

                    $invoiceTotal = 0;
                    $walletData = [];

                    $qWallet = mysqli_query($conn, "SELECT collected_from, SUM(collection_amount) as total_amount, MAX(collection_date) as last_date FROM wallet_details WHERE user_id='$userId' AND transaction_type='Make Payment' AND collection_date BETWEEN '$firstDate' AND '$lastDate' GROUP BY collected_from ORDER BY total_amount DESC");

                    if ($qWallet) {
                        while ($w = mysqli_fetch_assoc($qWallet)) {
                            $orgId = $w['collected_from'];
                            $orgName = "Unknown Org";
                            $qOrg = mysqli_query($conn, "SELECT organization_name FROM organization_master WHERE organization_id='$orgId'");
                            if ($rOrg = mysqli_fetch_assoc($qOrg)) {
                                $orgName = $rOrg['organization_name'];
                            }
                            $walletData[] = [
                                'org_name' => $orgName,
                                'amount' => $w['total_amount'],
                                'date' => $w['last_date']
                            ];
                            $invoiceTotal += $w['total_amount'];
                        }
                    }

                    // Basic Salary from user_table
                    $qBasicSalary = mysqli_query($conn, "SELECT basic_amount FROM user_table WHERE user_id='$userId'");
                    $basicSalaryTotal = mysqli_fetch_assoc($qBasicSalary)['basic_amount'] ?? 0;

                    // Pending standalone Incentives Breakdown (admin_approval = 1, incentive_taken = 0)
                    $dmBreakdown = [];
                    $rmBreakdown = [];
                    $otherBreakdown = [];

                    $dmIncentiveTotal = 0;
                    $rmIncentiveTotal = 0;
                    $otherIncentiveTotal = 0;

                    $standaloneLenstaxInc = 0;
                    $qIncLenstax = mysqli_query($conn, "SELECT i.incentive_amount, o.organization_name, o.dedicated_manager, o.relationship_manager FROM user_incentive_table i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.admin_approve = '1' AND i.incentive_taken = '0'");
                    while ($row = mysqli_fetch_assoc($qIncLenstax)) {
                        $standaloneLenstaxInc += $row['incentive_amount'];
                        $isDm = ($row['dedicated_manager'] == $userId);
                        $isRm = ($row['relationship_manager'] == $userId);
                        $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Lenstax Task';

                        if ($isDm) {
                            $dmIncentiveTotal += $row['incentive_amount'];
                            $dmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        } elseif ($isRm) {
                            $rmIncentiveTotal += $row['incentive_amount'];
                            $rmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        } else {
                            $otherIncentiveTotal += $row['incentive_amount'];
                            $otherBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        }
                    }

                    $standaloneTictoInc = 0;
                    $qIncTicto = mysqli_query($conn, "SELECT i.incentive_amount, o.organization_name, o.dedicated_manager, o.relationship_manager FROM user_ticto_incentive i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.incentive_taken = '0'");
                    while ($row = mysqli_fetch_assoc($qIncTicto)) {
                        $standaloneTictoInc += $row['incentive_amount'];
                        $isDm = ($row['dedicated_manager'] == $userId);
                        $isRm = ($row['relationship_manager'] == $userId);
                        $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Ticto Task';

                        if ($isDm) {
                            $dmIncentiveTotal += $row['incentive_amount'];
                            $dmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        } elseif ($isRm) {
                            $rmIncentiveTotal += $row['incentive_amount'];
                            $rmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        } else {
                            $otherIncentiveTotal += $row['incentive_amount'];
                            $otherBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        }
                    }

                    $standaloneEveningInc = 0;
                    $qIncEvening = mysqli_query($conn, "SELECT i.incentive_amount, o.organization_name, o.dedicated_manager, o.relationship_manager FROM user_eveningdesk_incentive i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.incentive_taken = '0'");
                    while ($row = mysqli_fetch_assoc($qIncEvening)) {
                        $standaloneEveningInc += $row['incentive_amount'];
                        $isDm = ($row['dedicated_manager'] == $userId);
                        $isRm = ($row['relationship_manager'] == $userId);
                        $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Eveningdesk Task';

                        if ($isDm) {
                            $dmIncentiveTotal += $row['incentive_amount'];
                            $dmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        } elseif ($isRm) {
                            $rmIncentiveTotal += $row['incentive_amount'];
                            $rmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        } else {
                            $otherIncentiveTotal += $row['incentive_amount'];
                            $otherBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format($row['incentive_amount'], 2);
                        }
                    }

                    $tooltipSections = [];
                    if (!empty($dmBreakdown)) {
                        $sec = "<div style='color:#f9d423; font-weight:bold; border-bottom: 1px solid #444; margin-bottom: 4px; padding-bottom: 2px;'>DM Incentive: ₹" . number_format($dmIncentiveTotal, 2) . "</div>";
                        $sec .= implode("<br>", $dmBreakdown);
                        $tooltipSections[] = $sec;
                    }
                    if (!empty($rmBreakdown)) {
                        $sec = "<div style='color:#00c8f8; font-weight:bold; border-bottom: 1px solid #444; margin-bottom: 4px; padding-bottom: 2px;'>RM Incentive: ₹" . number_format($rmIncentiveTotal, 2) . "</div>";
                        $sec .= implode("<br>", $rmBreakdown);
                        $tooltipSections[] = $sec;
                    }
                    if (!empty($otherBreakdown)) {
                        $sec = "<div style='color:#ccc; font-weight:bold; border-bottom: 1px solid #444; margin-bottom: 4px; padding-bottom: 2px;'>Other Incentive: ₹" . number_format($otherIncentiveTotal, 2) . "</div>";
                        $sec .= implode("<br>", $otherBreakdown);
                        $tooltipSections[] = $sec;
                    }

                    $incentiveTooltip = implode("<br><br>", $tooltipSections);
                    if (empty($incentiveTooltip)) {
                        $incentiveTooltip = "No pending incentives";
                    }
                    $totalIncentive = round($standaloneLenstaxInc + $standaloneTictoInc + $standaloneEveningInc);

                    // Advance Given Breakdown for the current month
                    $advanceTotal = 0;
                    $advanceBreakdown = [];
                    $qAdvance = mysqli_query($conn, "SELECT advance_amount, created_on FROM user_advance_table WHERE user_id='$userId' AND advance_amount > 0 AND created_on BETWEEN '$firstDate' AND '$lastDate'");
                    while ($row = mysqli_fetch_assoc($qAdvance)) {
                        $advanceTotal += $row['advance_amount'];
                        $advanceBreakdown[] = "<b>" . date('d M Y', strtotime($row['created_on'])) . "</b> : ₹" . number_format($row['advance_amount'], 2);
                    }
                    $advanceTooltip = implode("<br>", $advanceBreakdown);
                    if (empty($advanceBreakdown))
                        $advanceTooltip = "No advance given";

                    // Advance Adjusted Breakdown for the current month
                    $advanceAdjTotal = 0;
                    $advanceAdjBreakdown = [];
                    $qAdvanceAdj = mysqli_query($conn, "SELECT adjusted_amount, created_on, remarks FROM user_advance_table WHERE user_id='$userId' AND adjusted_amount > 0 AND created_on BETWEEN '$firstDate' AND '$lastDate'");
                    while ($row = mysqli_fetch_assoc($qAdvanceAdj)) {
                        $advanceAdjTotal += $row['adjusted_amount'];
                        $reason = !empty($row['remarks']) ? " <small class='opacity-75'>(" . htmlspecialchars($row['remarks'], ENT_QUOTES) . ")</small>" : "";
                        $advanceAdjBreakdown[] = "<b>" . date('d M Y', strtotime($row['created_on'])) . "</b> : ₹" . number_format($row['adjusted_amount'], 2) . $reason;
                    }
                    $advanceAdjTooltip = implode("<br>", $advanceAdjBreakdown);
                    if (empty($advanceAdjBreakdown))
                        $advanceAdjTooltip = "No advance adjusted";

                    // New total for pie chart and overall earnings
                    $salaryAndIncentiveTotal = (float) $basicSalaryTotal + (float) $totalIncentive;
                    $businessGiven = $invoiceTotal;

                    $overallNetEarnings = $salaryAndIncentiveTotal;
                    ?>
                    <!-- Header Box -->
                    <div class="earning-box btn-grad-9 p-2 mb-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="text-white mb-0"><i class="fa-solid fa-user-tie"></i>
                                    <?php echo htmlspecialchars($employeeName); ?></h2>
                                <!-- <p class="text-white opacity-75 mb-0">Financial Year: <?php echo $financialYear; ?> |
                                    Employee Earning Master</p> -->
                            </div>
                            <i class="fa-solid fa-chart-pie fa-3x opacity-25 blinking-text"></i>
                        </div>
                    </div>

                    <div class="row align-items-stretch">
                        <div class="col-lg-8 d-flex mb-3">
                            <div class="earning-box w-100 d-flex flex-column mb-0">
                                <div class="earning-box-header btn-grad-7">
                                    <i class="fa-solid fa-file-invoice-dollar"></i> Invoice Payments
                                </div>
                                <div class="icon-btn-grid flex-grow-1"
                                    style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); grid-auto-rows: 1fr;">
                                    <?php
                                    $colorClasses = ['btn-grad-1', 'btn-grad-2', 'btn-grad-3', 'btn-grad-4', 'btn-grad-8'];
                                    $cIdx = 0;
                                    foreach ($walletData as $item) {
                                        $cls = $colorClasses[$cIdx % count($colorClasses)];
                                        $cIdx++;
                                        ?>
                                        <div class="icon-btn <?php echo $cls; ?>">
                                            <span
                                                style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format($item['amount'], 2); ?></span>
                                            <span class="btn-text"><?php echo htmlspecialchars($item['org_name']); ?><br><small>Date:
                                                    <?php echo date('Y-m-d', strtotime($item['date'])); ?></small></span>
                                        </div>
                                        <?php
                                    }
                                    if (empty($walletData)) {
                                        echo '<div class="icon-btn btn-grad-1"><span class="btn-text">No Payments Found</span></div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 d-flex flex-column mb-3">
                            <!-- Overall Earning Box -->
                            <div
                                class="earning-box btn-grad-11 p-2 text-center text-white w-100 d-flex flex-column justify-content-center mb-2 flex-grow-1">
                                <h6 class="text-uppercase opacity-75">Overall Earning</h6>
                                <h1 class="display-4 font-weight-bold mb-0 text-white blinking-text">
                                    ₹<?php echo number_format($overallNetEarnings, 2); ?></h1>
                            </div>
                            <!-- Total Business Box -->
                            <div
                                class="earning-box btn-grad-13 p-2 text-center text-white w-100 d-flex flex-column justify-content-center mb-0 flex-grow-1">
                                <h6 class="text-uppercase opacity-75">Total Business Given to Company</h6>
                                <h1 class="display-4 font-weight-bold mb-0 text-white blinking-text">
                                    ₹<?php echo number_format($businessGiven, 2); ?></h1>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-7 d-flex mb-3">
                            <div class="earning-box w-100 d-flex flex-column mb-0">
                                <div class="earning-box-header btn-grad-12">
                                    <i class="fa-solid fa-money-check-dollar"></i> Total Income
                                </div>
                                <div class="icon-btn-grid"
                                    style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); grid-auto-rows: 1fr;">
                                    <div class="icon-btn btn-grad-3">
                                        <span
                                            style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format($basicSalaryTotal, 2); ?></span>
                                        <span class="btn-text">Basic Salary<br><small>Current</small></span>
                                    </div>
                                    <div class="icon-btn btn-grad-4" data-toggle="tooltip" data-html="true"
                                        data-placement="bottom" title="<?php echo $advanceTooltip; ?>">
                                        <span
                                            style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format($advanceTotal, 2); ?></span>
                                        <span class="btn-text">Advance Amount<br><small>Month:
                                                <?php echo date('M Y'); ?></small></span>
                                    </div>
                                    <div class="icon-btn btn-grad-8" data-toggle="tooltip" data-html="true"
                                        data-placement="bottom" title="<?php echo $advanceAdjTooltip; ?>">
                                        <span
                                            style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format($advanceAdjTotal, 2); ?></span>
                                        <span class="btn-text">Advance Adjusted<br><small>Month:
                                                <?php echo date('M Y'); ?></small></span>
                                    </div>
                                    <div class="icon-btn btn-grad-13" data-toggle="tooltip" data-html="true"
                                        data-placement="bottom" title="<?php echo $incentiveTooltip; ?>">
                                        <span
                                            style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format($totalIncentive, 2); ?></span>
                                        <span class="btn-text">Total Incentive<br><small>DM:
                                                ₹<?php echo number_format($dmIncentiveTotal, 2); ?> &nbsp;|&nbsp; RM:
                                                ₹<?php echo number_format($rmIncentiveTotal, 2); ?></small></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 d-flex mb-3">
                            <div class="earning-box w-100 d-flex flex-column mb-0">
                                <div class="earning-box-header btn-grad-9">
                                    <i class="fa-solid fa-chart-pie"></i> Earnings Distribution
                                </div>
                                <div id="earningChart3D" style="height: 400px; width: 100%; background: #fff;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Wallet Details Table -->
                    <div class="row align-items-stretch mt-3">
                        <div class="col-12 d-flex mb-3">
                            <div class="earning-box w-100 d-flex flex-column mb-0">
                                <div class="earning-box-header btn-grad-1" style="border-radius: 14px 14px 0 0;">
                                    <i class="fa-solid fa-list"></i> Wallet Details as DM for This Month
                                </div>
                                <div class="card-content bg-white text-dark"
                                    style="border-radius: 0 0 14px 14px; color: black !important;">
                                    <div class="card-body card-dashboard">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped mb-0 text-center"
                                                id="walletTable">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Collection Date</th>
                                                        <th class="text-left">Organization Name</th>
                                                        <th>Transaction Type</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $qWalletDetails = mysqli_query($conn, " SELECT w.collection_date, w.transaction_type, w.collection_amount, o.organization_name FROM wallet_details w LEFT JOIN organization_master o ON w.collected_from = o.organization_id WHERE w.user_id='$userId' AND w.transaction_type='Make Payment' AND w.collection_date BETWEEN '$firstDate' AND '$lastDate' ORDER BY w.collection_date DESC");
                                                    if ($qWalletDetails && mysqli_num_rows($qWalletDetails) > 0) {
                                                        while ($rowW = mysqli_fetch_assoc($qWalletDetails)) {
                                                            $orgNameD = $rowW['organization_name'] ? $rowW['organization_name'] : "Unknown Org";
                                                            ?>
                                                            <tr>
                                                                <td class="align-middle"
                                                                    data-sort="<?php echo strtotime($rowW['collection_date']); ?>">
                                                                    <?php echo date('d M Y, h:i A', strtotime($rowW['collection_date'])); ?>
                                                                </td>
                                                                <td class="align-middle text-left">
                                                                    <?php echo htmlspecialchars($orgNameD); ?>
                                                                </td>
                                                                <td class="align-middle"><span
                                                                        class="badge badge-success"><?php echo htmlspecialchars($rowW['transaction_type']); ?></span>
                                                                </td>
                                                                <td class="align-middle font-weight-bold text-success">
                                                                    ₹<?php echo number_format($rowW['collection_amount'], 2); ?>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='4'>No wallet details found for this month</td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="sidenav-overlay"></div>
        <div class="drag-target"></div>
        <footer class="footer footer-static footer-light">
            <p class="clearfix blue-grey lighten-2 mb-0"><span
                    class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a
                        class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio"
                        target="_blank">Pixinvent,</a>All rights Reserved</span><span
                    class="float-md-right d-none d-md-block">Hand-crafted & Made with<i
                        class="feather icon-heart pink"></i></span>
                <button class="btn btn-primary btn-icon scroll-top" type="button"><i
                        class="feather icon-arrow-up"></i></button>
            </p>
        </footer>
        <script src="app-assets/vendors/js/vendors.min.js"></script>
        <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
        <script src="app-assets/vendors/js/forms/validation/jqBootstrapValidation.js"></script>
        <script src="app-assets/vendors/js/pickers/pickadate/picker.js"></script>
        <script src="app-assets/vendors/js/pickers/pickadate/picker.date.js"></script>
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
        <script>
            $(document).ready(function () {
                $('.select2').select2();
                $('[data-toggle="tooltip"]').tooltip();

                // 3D Pie Chart Implementation
                Highcharts.chart('earningChart3D', {
                    chart: {
                        type: 'pie',
                        options3d: {
                            enabled: true,
                            alpha: 45,
                            beta: 0
                        },
                        backgroundColor: 'transparent'
                    },
                    title: {
                        text: ''
                    },
                    accessibility: {
                        point: {
                            valueSuffix: '%'
                        }
                    },
                    tooltip: {
                        pointFormat: '{series.name}: {point.percentage:.1f}%',
                        style: {
                            fontSize: '15px',
                            fontWeight: '300'
                        }
                    },
                    plotOptions: {
                        pie: {
                            allowPointSelect: true,
                            cursor: 'pointer',
                            depth: 35,
                            shadow: true, // Add shadow for more depth
                            dataLabels: {
                                enabled: true,
                                format: '{point.name}',
                                style: {
                                    fontSize: '16px',
                                    fontWeight: '300',
                                    textOutline: '1px #000000' // Add text outline for better readability on colorful backgrounds
                                }
                            }
                        }
                    },
                    series: [{
                        type: 'pie',
                        name: 'Income Distribution',
                        data: [
                            { name: 'Basic Salary', y: <?php echo $basicSalaryTotal; ?>, color: '#FF8C00', sliced: true, selected: true }
                                    <?php if ($dmIncentiveTotal > 0) { ?>, { name: 'Incentive as DM', y: <?php echo $dmIncentiveTotal; ?>, color: '#f9d423' }<?php } ?>
                                    <?php if ($rmIncentiveTotal > 0) { ?>, { name: 'Incentive as RM', y: <?php echo $rmIncentiveTotal; ?>, color: '#00c8f8' }<?php } ?>
                                    <?php if ($otherIncentiveTotal > 0) { ?>, { name: 'Other Incentive', y: <?php echo $otherIncentiveTotal; ?>, color: '#32CD32' }<?php } ?>
                        ]
                    }]
                });

                $('#walletTable').DataTable({
                    "order": [[0, "desc"]],
                    "pageLength": 25
                });
            });
        </script>
    </body>

    </html>
    <?php
}
?>