<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    include 'base/databaseConnection.php';

    $mainPageName = "Dashboard";
    $subPageName = "Employee Earning Master";

    // Get and decrypt user_id to fetch dynamic employee name and UPI ID
    $userIdEnc = $_GET['user_id'] ?? '';
    $userId = "";
    $employeeName = "Employee Not Found";
    $employeeUpiId = "";
    $employeeUpiPayData = "";
    $employeeUpiQrImage = "";

    if (!empty($userIdEnc)) {
        $userId = $function->dataDecryption($userIdEnc);
        $qEmp = mysqli_query($conn, "SELECT first_name, middle_name, last_name, upi_id FROM user_table WHERE user_id = '$userId'");
        if ($rEmp = mysqli_fetch_assoc($qEmp)) {
            $employeeName = trim($rEmp['first_name'] . ' ' . $rEmp['middle_name'] . ' ' . $rEmp['last_name']);
            $employeeUpiId = trim($rEmp['upi_id'] ?? '');
        }
    }

    // Dynamic UPI QR Code Data
    // QR will open any UPI app with this employee's UPI ID.
    if ($employeeUpiId != "") {
        $employeeUpiPayData = "upi://pay?pa=" . $employeeUpiId . "&pn=" . $employeeName . "&cu=INR";
        $employeeUpiQrImage = "https://api.qrserver.com/v1/create-qr-code/?size=320x320&margin=10&data=" . urlencode($employeeUpiPayData);
    }

    // Read selected month/year filter from URL parameters if available
    $filterMonth = isset($_GET['filter_month']) ? sprintf("%02d", (int)$_GET['filter_month']) : date('m');
    $filterYear  = isset($_GET['filter_year'])  ? (int)$_GET['filter_year']                  : (int)date('Y');

    // Calculate dynamic Financial Year (April to March cycle) based on filtered month/year
    $curMonth = (int) $filterMonth;
    $curYear = (int) $filterYear;
    if ($curMonth >= 4) {
        $financialYear = $curYear . '-' . ($curYear + 1);
    } else {
        $financialYear = ($curYear - 1) . '-' . $curYear;
    }

    $carriedForwardFromLastMonth = 0;
    $targetDateStr = sprintf('%04d-%02d-01', $filterYear, (int)$filterMonth);
    $prevMonthObj  = new DateTime($targetDateStr);
    $prevMonthObj->modify('-1 month');
    // Remark string mirrors listEmployeeEarningDetails.php exactly
    $lastMonthRemark = 'Carried forward due from salary generation of ' . $prevMonthObj->format('M Y');
    // Primary: SUM(ABS()) handles multiple carry-forward rows for the same remark
    $qCarryForwardLastMonth = mysqli_query($conn, "SELECT SUM(ABS(advance_amount)) AS amt FROM user_advance_table WHERE user_id='$userId' AND advance_remarks = '$lastMonthRemark'");
    if ($qCarryForwardLastMonth) {
        $rCarryForward = mysqli_fetch_assoc($qCarryForwardLastMonth);
        $carriedForwardFromLastMonth = (float)($rCarryForward['amt'] ?? 0);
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

            /* Modern Action Buttons */
            .modern-action-btn {
                border-radius: 20px;
                padding: 6px 16px;
                font-weight: 600;
                font-size: 0.8rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                display: inline-flex;
                align-items: center;
                gap: 6px;
                color: #fff !important;
                border: none;
                background-size: 200% auto;
                text-decoration: none;
            }
            .modern-action-btn:hover {
                background-position: right center;
                transform: translateY(-2px);
                box-shadow: 0 6px 15px rgba(0,0,0,0.15);
                color: #fff !important;
            }
            
            /* Modern Modal Styles */
            .modern-modal .modal-content {
                border: none;
                border-radius: 16px;
                box-shadow: 0 15px 35px rgba(0,0,0,0.2);
                overflow: hidden;
            }
            .modern-modal .modal-header {
                border-bottom: none;
                padding: 1.5rem;
            }
            .modern-modal .modal-title {
                font-weight: 700;
                letter-spacing: 0.5px;
            }
            .modern-modal .close {
                opacity: 0.8;
                text-shadow: none;
                transition: all 0.3s;
            }
            .modern-modal .close:hover {
                opacity: 1;
                transform: rotate(90deg);
            }
            .modern-modal .modal-body {
                padding: 1.5rem;
                background-color: #f8f9fa;
            }
            .modern-modal .modal-footer {
                border-top: 1px solid rgba(0,0,0,0.05);
                background-color: #fff;
                border-radius: 0 0 16px 16px;
                padding: 1rem 1.5rem;
            }
            /* Custom Table for Modal */
            .modal-table {
                border-collapse: separate;
                border-spacing: 0 8px;
                margin-top: -8px;
            }
            .modal-table thead th {
                border: none;
                background: transparent;
                color: #6c757d;
                font-size: 0.85rem;
                text-transform: uppercase;
                font-weight: 700;
                padding-bottom: 4px;
            }
            .modal-table tbody tr {
                background-color: #fff;
                box-shadow: 0 2px 6px rgba(0,0,0,0.04);
                border-radius: 8px;
                transition: transform 0.2s;
            }
            .modal-table tbody tr:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            }
            .modal-table tbody td {
                border: none;
                padding: 1rem;
                vertical-align: middle;
            }
            .modal-table tbody td:first-child { border-radius: 8px 0 0 8px; }
            .modal-table tbody td:last-child { border-radius: 0 8px 8px 0; }
            /* Custom Form Inputs */
            .modern-input {
                border-radius: 8px;
                border: 1px solid #e2e8f0;
                padding: 0.6rem 1rem;
                transition: all 0.3s;
                box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);
                background-color: #fff;
            }
            .modern-input:focus {
                border-color: #4A00E0;
                box-shadow: 0 0 0 3px rgba(74, 0, 224, 0.1);
            }
            .modern-label {
                font-weight: 600;
                color: #475569;
                margin-bottom: 0.5rem;
                display: block;
            }
            .modern-file-upload {
                border: 2px dashed #cbd5e1;
                border-radius: 8px;
                padding: 1.5rem;
                text-align: center;
                background: #f8fafc;
                transition: all 0.3s;
                cursor: pointer;
            }
            .modern-file-upload:hover {
                border-color: #4A00E0;
                background: #f1f5f9;
            }


            /* UPI QR Section */
            .upi-qr-trigger {
                width: 112px;
                min-width: 112px;
                border-radius: 16px;
                padding: 8px;
                background: rgba(255,255,255,0.14);
                border: 1px solid rgba(255,255,255,0.28);
                box-shadow: 0 10px 24px rgba(0,0,0,0.18);
                text-align: center;
                cursor: pointer;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .upi-qr-trigger:hover {
                transform: translateY(-3px) scale(1.02);
                background: rgba(255,255,255,0.22);
                box-shadow: 0 14px 30px rgba(0,0,0,0.25);
            }

            .upi-qr-hazy-box {
                width: 78px;
                height: 78px;
                margin: 0 auto 6px;
                border-radius: 12px;
                background: #ffffff;
                padding: 5px;
                position: relative;
                overflow: hidden;
            }

            .upi-qr-hazy-box img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 8px;
                filter: blur(2.4px);
                opacity: 0.70;
                transform: scale(1.06);
                transition: all 0.3s ease;
            }

            .upi-qr-trigger:hover .upi-qr-hazy-box img {
                filter: blur(1.2px);
                opacity: 0.85;
            }

            .upi-qr-hazy-box::after {
                content: "Click";
                position: absolute;
                inset: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #ffffff;
                font-size: 12px;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                background: rgba(15,23,42,0.32);
                text-shadow: 0 2px 6px rgba(0,0,0,0.45);
            }

            .upi-qr-trigger-title {
                display: block;
                color: #ffffff;
                font-size: 11px;
                font-weight: 900;
                line-height: 1.2;
            }

            .upi-qr-trigger-id {
                display: block;
                color: rgba(255,255,255,0.82);
                font-size: 9px;
                font-weight: 700;
                line-height: 1.2;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 92px;
                margin: 2px auto 0;
            }

            .upi-qr-empty {
                width: 78px;
                height: 78px;
                margin: 0 auto 6px;
                border-radius: 12px;
                background: rgba(255,255,255,0.22);
                color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 26px;
            }

            .upi-qr-modal .modal-dialog {
                max-width: 430px;
            }

            .upi-clear-qr-card {
                border-radius: 24px;
                background: linear-gradient(135deg, #ffffff, #f8fafc, #eef2ff);
                padding: 22px;
                text-align: center;
                box-shadow: 0 14px 35px rgba(15,23,42,0.12);
                border: 1px solid #dbeafe;
            }

            .upi-clear-qr-image {
                width: 285px;
                height: 285px;
                max-width: 100%;
                border-radius: 22px;
                background: #ffffff;
                padding: 14px;
                object-fit: contain;
                box-shadow: 0 12px 30px rgba(15,23,42,0.16);
                border: 1px solid #e2e8f0;
            }

            .upi-id-box {
                margin-top: 16px;
                padding: 13px 14px;
                border-radius: 16px;
                background: linear-gradient(135deg, #1e3a8a, #2563eb, #06b6d4);
                color: #ffffff;
                box-shadow: 0 10px 22px rgba(37,99,235,0.25);
            }

            .upi-id-box span {
                display: block;
                font-size: 11px;
                font-weight: 800;
                opacity: 0.85;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 4px;
            }

            .upi-id-box h5 {
                color: #ffffff;
                font-size: 18px;
                font-weight: 900;
                margin: 0;
                word-break: break-word;
            }

            .upi-copy-btn {
                border-radius: 999px;
                border: none;
                background: linear-gradient(135deg, #16a34a, #22c55e);
                color: #ffffff !important;
                font-weight: 900;
                padding: 8px 18px;
                margin-top: 13px;
                box-shadow: 0 8px 18px rgba(34,197,94,0.28);
            }

            .upi-no-data-box {
                border-radius: 20px;
                padding: 28px 18px;
                background: #fff7ed;
                color: #9a3412;
                border: 1px solid #fed7aa;
                text-align: center;
                font-weight: 800;
            }

            @media (max-width: 767.98px) {
                .earning-box.btn-grad-9 > .d-flex {
                    flex-direction: column;
                    align-items: flex-start !important;
                    gap: 14px;
                }

                .earning-box.btn-grad-9 h2 {
                    font-size: 20px;
                    line-height: 1.3;
                }

                .earning-box.btn-grad-9 p {
                    font-size: 12px;
                    line-height: 1.4;
                }

                .earning-box.btn-grad-9 .d-flex.align-items-center {
                    width: 100%;
                    flex-wrap: wrap;
                    gap: 9px;
                }

                .earning-box.btn-grad-9 .modern-action-btn {
                    width: 100%;
                    justify-content: center;
                    margin-right: 0 !important;
                }

                .upi-qr-trigger {
                    width: 100%;
                    min-width: 100%;
                    display: flex;
                    align-items: center;
                    justify-content: flex-start;
                    gap: 12px;
                    padding: 10px;
                    margin: 0 !important;
                }

                .upi-qr-hazy-box,
                .upi-qr-empty {
                    width: 62px;
                    height: 62px;
                    margin: 0;
                    flex: 0 0 62px;
                }

                .upi-qr-trigger-title,
                .upi-qr-trigger-id {
                    text-align: left;
                    max-width: calc(100vw - 120px);
                }

                .upi-qr-trigger-title {
                    font-size: 13px;
                }

                .upi-qr-trigger-id {
                    font-size: 11px;
                }

                .upi-clear-qr-card {
                    padding: 16px;
                }

                .upi-clear-qr-image {
                    width: 240px;
                    height: 240px;
                }

                .upi-id-box h5 {
                    font-size: 15px;
                }
            }
            .bapan td{
                padding: 0.1rem;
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
                    $firstDate = "$filterYear-$filterMonth-01 00:00:00";
                    $lastDate = date('Y-m-t 23:59:59', strtotime($firstDate));
                    $currentMonthPrefix = "$filterYear-$filterMonth-%";

                    $invoiceTotal = 0;
                    $walletData = [];

                    $qWallet = mysqli_query($conn, "SELECT collected_from, SUM(collection_amount) as total_amount, MAX(collection_date) as last_date FROM wallet_details WHERE user_id='$userId' AND transaction_type='Make Payment' AND admin_approve_status='1' AND collection_date BETWEEN '$firstDate' AND '$lastDate' GROUP BY collected_from ORDER BY total_amount DESC");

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
                    $qBasicSalary = mysqli_query($conn, "SELECT basic_amount, user_roll FROM user_table WHERE user_id='$userId'");
                    $rBasicSalary = mysqli_fetch_assoc($qBasicSalary);
                    $basicSalaryTotal = $rBasicSalary['basic_amount'] ?? 0;
                    $userRoll = $rBasicSalary['user_roll'] ?? '';
                    $isRole15 = ($userRoll == '15');
                    $baseSalaryDB = 0;
                    $salaryDeducted = 0;
                    $overtimePayment = 0;

                    if ($userRoll == '15') {
                        $presentMonthLastDate = date('t', strtotime($firstDate));
                        $presentMonth = $filterMonth;
                        $previousYear = $filterYear;

                        $firstDateSalary = $previousYear."-".$presentMonth."-01 00:00:00";
                        $lastDateSalary = $previousYear."-".$presentMonth."-".$presentMonthLastDate." 23:59:59";

                        $qAttendance = mysqli_query($conn, "SELECT * FROM user_attendance_count_details WHERE user_id='".$userId."' AND month='".$presentMonth."' AND year='".$previousYear."'");
                        $rAttendance = mysqli_fetch_assoc($qAttendance);
                        $hasValidCountRecord = ($rAttendance && $rAttendance['present_days'] != "" && $rAttendance['total_present_days'] != "");

                        if ($rAttendance && isset($rAttendance['total_working_days']) && $rAttendance['total_working_days'] != "") {
                            $totalWorkingDays = $rAttendance['total_working_days'];
                        } else {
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
                            $rowHolidayCount = mysqli_fetch_assoc($selectHolidayCount);
                            $holidayCountWeekdays = (int)$rowHolidayCount['cnt'];
                            $totalWorkingDays = $totalDays - $totalSundays - $holidayCountWeekdays;
                        }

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
                            $restHolQ = mysqli_query($conn, "SELECT COUNT(DISTINCT DATE(holiday_date)) as cnt FROM master_holiday_list WHERE DATE(holiday_date) BETWEEN '$restStartDate' AND '$monthEndDateCalc' AND DAYOFWEEK(DATE(holiday_date)) <> 1");
                            $restHol = ($restHolQ) ? mysqli_fetch_assoc($restHolQ)['cnt'] : 0;
                            $restDaysGlobal = max(0, $restTotal - $restSundays - $restHol);
                        }

                        $perDaySalary = ($totalWorkingDays > 0) ? ($basicSalaryTotal / $totalWorkingDays) : 0;

                        $salaryMonthStartDate = date('Y-m-d', strtotime($firstDateSalary));
                        $salaryMonthEndDate = date('Y-m-d', strtotime($lastDateSalary));

                        if ($hasValidCountRecord) {
                            $finalTotalPresentDaysTillDate = $rAttendance['present_days'];
                            $restDaysGlobal = 0;
                            $overtimeDaysCalc = $rAttendance['overtime_extras'];
                        } else {
                            $selectPunchDetailsTillDate = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND (STR_TO_DATE(fetched_date, '%d/%m/%Y') BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."' OR STR_TO_DATE(fetched_date, '%Y-%m-%d') BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."') AND ((TIME(in_time) < '11:00:00' AND TIME(work_time) >= '08:00:00') OR (TIME(in_time) >= '11:00:00' AND TIME(in_time) < '12:00:00' AND TIME(work_time) >= '09:00:00') OR (TIME(in_time) >= '13:30:00' AND TIME(in_time) <= '15:00:00' AND TIME(work_time) >= '08:00:00'))");
                            $totalPresentDaysTillDate = mysqli_num_rows($selectPunchDetailsTillDate);

                            $selectWorkNotCompleteDetailsTillDate = mysqli_query($conn, "
                                SELECT COUNT(DISTINCT wd.target_date) AS days_notcompleted_work
                                FROM ( SELECT target_date FROM lenspediamemes_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM lenspedia_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM purifylooks_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM lenstax_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM ticto_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM gaaoo_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM eveningdesk_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM revobin_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM floorsathi_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM chakraplus_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM solardharti_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' UNION SELECT target_date FROM wheelslap_work_details_table WHERE assign_to = '".$userId."' AND work_status_approval != '1' ) AS wd
                                JOIN master_attendance_punch_details ap ON (wd.target_date = STR_TO_DATE(ap.fetched_date, '%d/%m/%Y') OR wd.target_date = STR_TO_DATE(ap.fetched_date, '%Y-%m-%d'))
                                WHERE ap.employee_id = '".$userId."' AND ((TIME(ap.in_time) < '11:00:00' AND TIME(ap.work_time) >= '08:00:00') OR (TIME(ap.in_time) >= '11:00:00' AND TIME(ap.in_time) < '12:00:00' AND TIME(ap.work_time) >= '09:00:00') OR (TIME(ap.in_time) >= '13:30:00' AND TIME(ap.in_time) <= '15:00:00' AND TIME(ap.work_time) >= '08:00:00'))
                                AND wd.target_date BETWEEN '".$salaryMonthStartDate."' AND '".$salaryMonthEndDate."'
                            ");
                            $rowWorkNotCompleteDetailsTillDate = mysqli_fetch_array($selectWorkNotCompleteDetailsTillDate);
                            $totalNotWorkCompletedDaysTillDate = ($rowWorkNotCompleteDetailsTillDate) ? (int)$rowWorkNotCompleteDetailsTillDate['days_notcompleted_work'] : 0;
                            $finalTotalPresentDaysTillDate = $totalPresentDaysTillDate - $totalNotWorkCompletedDaysTillDate;

                            $queryTotalOT = mysqli_query($conn, "SELECT SUM(TIME_TO_SEC(rest_over_time)) as seconds FROM master_attendance_punch_details WHERE employee_id = '".$userId."' AND over_time_locked='0'");
                            $rowTotalOT = mysqli_fetch_array($queryTotalOT);
                            $totalOTSecs = ($rowTotalOT['seconds']) ? $rowTotalOT['seconds'] : 0;
                            $overtimeDaysCalc = floor($totalOTSecs / 36000); 
                        }

                        $defaultTotalPresentDays = $finalTotalPresentDaysTillDate + $restDaysGlobal + $overtimeDaysCalc;

                        // Calculate Role 15 Breakdown
                        $baseSalaryDB = $basicSalaryTotal; // The raw amount from user_table
                        $overtimePayment = round($overtimeDaysCalc * $perDaySalary);
                        
                        $diffDays = $totalWorkingDays - ($finalTotalPresentDaysTillDate + $restDaysGlobal);
                        
                        if ($diffDays > 0) {
                            $salaryAdjustmentAmt = round($diffDays * $perDaySalary);
                            $salaryAdjustmentLabel = "Salary Deducted";
                            $salaryAdjustmentDesc = $diffDays . " days absent";
                            $salaryAdjustmentColor = "linear-gradient(135deg, #cb2d3e 0%, #ef473a 100%)";
                            $basicSalaryTotal = round($baseSalaryDB - $salaryAdjustmentAmt + $overtimePayment);
                        } elseif ($diffDays < 0) {
                            $extraDays = abs($diffDays);
                            $salaryAdjustmentAmt = round($extraDays * $perDaySalary);
                            $salaryAdjustmentLabel = "Extra Days Pay";
                            $salaryAdjustmentDesc = $extraDays . " extra days";
                            $salaryAdjustmentColor = "linear-gradient(135deg, #f2994a 0%, #f2c94c 100%)";
                            $basicSalaryTotal = round($baseSalaryDB + $salaryAdjustmentAmt + $overtimePayment);
                        } else {
                            $salaryAdjustmentAmt = 0;
                            $salaryAdjustmentLabel = "Salary Deducted";
                            $salaryAdjustmentDesc = "0 days absent";
                            $salaryAdjustmentColor = "linear-gradient(135deg, #cb2d3e 0%, #ef473a 100%)";
                            $basicSalaryTotal = round($baseSalaryDB + $overtimePayment);
                        }
                    }

                    // Define month context flag (used throughout the page)
                    $isPastMonth = !($filterMonth == date('m') && $filterYear == date('Y'));

                    // Pending standalone Incentives Breakdown (admin_approval = 1, incentive_taken = 0)
                    $dmBreakdown = [];
                    $rmBreakdown = [];
                    $otherBreakdown = [];

                    $dmIncentiveTotal = 0;
                    $rmIncentiveTotal = 0;
                    $otherIncentiveTotal = 0;
                    $dmTableRows = []; // for wallet DM table
                    $rmTableRows = []; // for wallet RM table

                    $standaloneLenstaxInc = 0;
                    $qIncLenstax = mysqli_query($conn, "SELECT i.*, o.* FROM user_incentive_table i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.admin_approve = '1' AND i.incentive_taken = '0'");
                    while ($row = mysqli_fetch_assoc($qIncLenstax)) {
                        $standaloneLenstaxInc += $row['incentive_amount'];
                        $isDm = ($row['dedicated_manager'] == $userId);
                        $isRm = ($row['relationship_manager'] == $userId);
                        $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Lenstax Task';
                        $orgId = $row['organization_id'] ?? 0;
                        $leadSource = $row['lead_source'] ?? $row['source_of_lead'] ?? $row['lead_type'] ?? $row['lead_from'] ?? $row['org_source'] ?? 'Lenstax';
                        // Resolve transaction_id from wallet_details (same method as organizationLedger.php)
                        $transId = '';
                        if (!empty($orgId)) {
                            $qWTrans = mysqli_query($conn, "SELECT transaction_id FROM wallet_details WHERE collected_from='$orgId' AND transaction_type='Make Payment' AND admin_approve_status='1' ORDER BY id DESC LIMIT 1");
                            if ($qWTrans) { $wTRow = mysqli_fetch_assoc($qWTrans); $transId = $wTRow['transaction_id'] ?? ''; }
                        }
                        $invAmt = (float)($row['invoice_amount'] ?? $row['collection_amount'] ?? $row['total_amount'] ?? 0);
                        $profFee = (float)($row['prof_fee'] ?? $row['professional_fee'] ?? $row['professional_fees'] ?? 0);

                        $rowMeta = ['org' => $orgName, 'amount' => $row['incentive_amount'], 'source' => $leadSource, 'based_on_lead' => $row['based_on_lead'] ?? '', 'org_id' => $orgId, 'transaction_id' => $transId, 'invoice_amount' => $invAmt, 'prof_fee' => $profFee];
                        if ($isDm) {
                            $dmIncentiveTotal += $row['incentive_amount'];
                            $dmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                            $dmTableRows[] = $rowMeta;
                        } elseif ($isRm) {
                            $rmIncentiveTotal += $row['incentive_amount'];
                            $rmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                            $rmTableRows[] = $rowMeta;
                        } else {
                            $otherIncentiveTotal += $row['incentive_amount'];
                            $otherBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                        }
                    }

                    $standaloneTictoInc = 0;
                    $qIncTicto = mysqli_query($conn, "SELECT i.*, o.* FROM user_ticto_incentive i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.incentive_taken = '0'");
                    while ($row = mysqli_fetch_assoc($qIncTicto)) {
                        $standaloneTictoInc += $row['incentive_amount'];
                        $isDm = ($row['dedicated_manager'] == $userId);
                        $isRm = ($row['relationship_manager'] == $userId);
                        $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Ticto Task';
                        $orgId = $row['organization_id'] ?? 0;
                        $leadSource = $row['lead_source'] ?? $row['source_of_lead'] ?? $row['lead_type'] ?? $row['lead_from'] ?? $row['org_source'] ?? 'Ticto';
                        // Resolve transaction_id from wallet_details
                        $transId = '';
                        if (!empty($orgId)) {
                            $qWTrans = mysqli_query($conn, "SELECT transaction_id FROM wallet_details WHERE collected_from='$orgId' AND transaction_type='Make Payment' AND admin_approve_status='1' ORDER BY id DESC LIMIT 1");
                            if ($qWTrans) { $wTRow = mysqli_fetch_assoc($qWTrans); $transId = $wTRow['transaction_id'] ?? ''; }
                        }
                        $invAmt = (float)(isset($row['invoice_amount']) ? $row['invoice_amount'] : (isset($row['collection_amount']) ? $row['collection_amount'] : (isset($row['total_amount']) ? $row['total_amount'] : 0)));
                        $profFee = (float)(isset($row['prof_fee']) ? $row['prof_fee'] : (isset($row['professional_fee']) ? $row['professional_fee'] : (isset($row['professional_fees']) ? $row['professional_fees'] : 0)));

                        $rowMeta = ['org' => $orgName, 'amount' => $row['incentive_amount'], 'source' => $leadSource, 'org_id' => $orgId, 'transaction_id' => $transId, 'invoice_amount' => $invAmt, 'prof_fee' => $profFee];
                        if ($isDm) {
                            $dmIncentiveTotal += $row['incentive_amount'];
                            $dmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                            $dmTableRows[] = $rowMeta;
                        } elseif ($isRm) {
                            $rmIncentiveTotal += $row['incentive_amount'];
                            $rmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                            $rmTableRows[] = $rowMeta;
                        } else {
                            $otherIncentiveTotal += $row['incentive_amount'];
                            $otherBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                        }
                    }

                    $standaloneEveningInc = 0;
                    $qIncEvening = mysqli_query($conn, "SELECT i.*, o.* FROM user_eveningdesk_incentive i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.incentive_taken = '0'");
                    while ($row = mysqli_fetch_assoc($qIncEvening)) {
                        $standaloneEveningInc += $row['incentive_amount'];
                        $isDm = ($row['dedicated_manager'] == $userId);
                        $isRm = ($row['relationship_manager'] == $userId);
                        $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Eveningdesk Task';
                        $orgId = $row['organization_id'] ?? 0;
                        $leadSource = $row['lead_source'] ?? $row['source_of_lead'] ?? $row['lead_type'] ?? $row['lead_from'] ?? $row['org_source'] ?? 'Eveningdesk';
                        // Resolve transaction_id from wallet_details
                        $transId = '';
                        if (!empty($orgId)) {
                            $qWTrans = mysqli_query($conn, "SELECT transaction_id FROM wallet_details WHERE collected_from='$orgId' AND transaction_type='Make Payment' AND admin_approve_status='1' ORDER BY id DESC LIMIT 1");
                            if ($qWTrans) { $wTRow = mysqli_fetch_assoc($qWTrans); $transId = $wTRow['transaction_id'] ?? ''; }
                        }
                        $invAmt = (float)(isset($row['invoice_amount']) ? $row['invoice_amount'] : (isset($row['collection_amount']) ? $row['collection_amount'] : (isset($row['total_amount']) ? $row['total_amount'] : 0)));
                        $profFee = (float)(isset($row['prof_fee']) ? $row['prof_fee'] : (isset($row['professional_fee']) ? $row['professional_fee'] : (isset($row['professional_fees']) ? $row['professional_fees'] : 0)));

                        $rowMeta = ['org' => $orgName, 'amount' => $row['incentive_amount'], 'source' => $leadSource, 'based_on_lead' => $row['based_on_lead'] ?? '', 'org_id' => $orgId, 'transaction_id' => $transId, 'invoice_amount' => $invAmt, 'prof_fee' => $profFee];
                        if ($isDm) {
                            $dmIncentiveTotal += $row['incentive_amount'];
                            $dmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                            $dmTableRows[] = $rowMeta;
                        } elseif ($isRm) {
                            $rmIncentiveTotal += $row['incentive_amount'];
                            $rmBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                            $rmTableRows[] = $rowMeta;
                        } else {
                            $otherIncentiveTotal += $row['incentive_amount'];
                            $otherBreakdown[] = "<b>" . $orgName . "</b> : ₹" . number_format(round($row['incentive_amount']));
                        }
                    }

                    // Build tooltip for current month (pending incentives)
                    $tooltipSections = [];
                    if (!empty($dmBreakdown)) {
                        $sec = "<div style='color:#f9d423; font-weight:bold; border-bottom: 1px solid #444; margin-bottom: 4px; padding-bottom: 2px;'>DM Incentive: &#8377;" . number_format(round($dmIncentiveTotal)) . "</div>";
                        $sec .= implode("<br>", $dmBreakdown);
                        $tooltipSections[] = $sec;
                    }
                    if (!empty($rmBreakdown)) {
                        $sec = "<div style='color:#00c8f8; font-weight:bold; border-bottom: 1px solid #444; margin-bottom: 4px; padding-bottom: 2px;'>RM Incentive: &#8377;" . number_format(round($rmIncentiveTotal)) . "</div>";
                        $sec .= implode("<br>", $rmBreakdown);
                        $tooltipSections[] = $sec;
                    }
                    if (!empty($otherBreakdown)) {
                        $sec = "<div style='color:#ccc; font-weight:bold; border-bottom: 1px solid #444; margin-bottom: 4px; padding-bottom: 2px;'>Other Incentive: &#8377;" . number_format(round($otherIncentiveTotal)) . "</div>";
                        $sec .= implode("<br>", $otherBreakdown);
                        $tooltipSections[] = $sec;
                    }

                    // For past months, OVERRIDE with incentives TAKEN in the filter month
                    if ($isPastMonth) {
                        $dmIncentiveTotal = 0; $rmIncentiveTotal = 0; $otherIncentiveTotal = 0;
                        $dmBreakdown = []; $rmBreakdown = []; $otherBreakdown = [];
                        $dmTableRows = []; $rmTableRows = []; // reset for past-month data

                        // Lenstax incentives taken in filter month
                        $qIncLPast = mysqli_query($conn, "SELECT i.*, o.* FROM user_incentive_table i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.admin_approve='1' AND i.incentive_taken='1' AND i.incentive_taken_date >= '$firstDate' AND i.incentive_taken_date <= '$lastDate'");
                        while ($row = mysqli_fetch_assoc($qIncLPast)) {
                            $isDm = ($row['dedicated_manager'] == $userId); $isRm = ($row['relationship_manager'] == $userId);
                            $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Lenstax Task';
                            $orgId = $row['organization_id'] ?? 0;
                            $leadSource = $row['lead_source'] ?? $row['source_of_lead'] ?? $row['lead_type'] ?? $row['lead_from'] ?? $row['org_source'] ?? 'Lenstax';
                            $transId = '';
                            if (!empty($orgId)) {
                                $qWTrans = mysqli_query($conn, "SELECT transaction_id FROM wallet_details WHERE collected_from='$orgId' AND transaction_type='Make Payment' AND admin_approve_status='1' ORDER BY id DESC LIMIT 1");
                                if ($qWTrans) { $wTRow = mysqli_fetch_assoc($qWTrans); $transId = $wTRow['transaction_id'] ?? ''; }
                            }
                            $rowMeta = ['org' => $orgName, 'amount' => $row['incentive_amount'], 'source' => $leadSource, 'based_on_lead' => $row['based_on_lead'] ?? '', 'org_id' => $orgId, 'transaction_id' => $transId, 'invoice_amount' => (float)($row['invoice_amount'] ?? $row['collection_amount'] ?? $row['total_amount'] ?? 0), 'prof_fee' => (float)($row['prof_fee'] ?? $row['professional_fee'] ?? $row['professional_fees'] ?? 0)];
                            if ($isDm) { $dmIncentiveTotal += $row['incentive_amount']; $dmBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); $dmTableRows[] = $rowMeta; }
                            elseif ($isRm) { $rmIncentiveTotal += $row['incentive_amount']; $rmBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); $rmTableRows[] = $rowMeta; }
                            else { $otherIncentiveTotal += $row['incentive_amount']; $otherBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); }
                        }

                        // Ticto incentives taken in filter month
                        $qIncTPast = mysqli_query($conn, "SELECT i.*, o.* FROM user_ticto_incentive i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.incentive_taken='1' AND i.incentive_lock_date_time >= '$firstDate' AND i.incentive_lock_date_time <= '$lastDate'");
                        while ($row = mysqli_fetch_assoc($qIncTPast)) {
                            $isDm = ($row['dedicated_manager'] == $userId); $isRm = ($row['relationship_manager'] == $userId);
                            $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Ticto Task';
                            $orgId = $row['organization_id'] ?? 0;
                            $leadSource = $row['lead_source'] ?? $row['source_of_lead'] ?? $row['lead_type'] ?? $row['lead_from'] ?? $row['org_source'] ?? 'Ticto';
                            $transId = '';
                            if (!empty($orgId)) {
                                $qWTrans = mysqli_query($conn, "SELECT transaction_id FROM wallet_details WHERE collected_from='$orgId' AND transaction_type='Make Payment' AND admin_approve_status='1' ORDER BY id DESC LIMIT 1");
                                if ($qWTrans) { $wTRow = mysqli_fetch_assoc($qWTrans); $transId = $wTRow['transaction_id'] ?? ''; }
                            }
                            $rowMeta = ['org' => $orgName, 'amount' => $row['incentive_amount'], 'source' => $leadSource, 'based_on_lead' => $row['based_on_lead'] ?? '', 'org_id' => $orgId, 'transaction_id' => $transId, 'invoice_amount' => (float)($row['invoice_amount'] ?? $row['collection_amount'] ?? $row['total_amount'] ?? 0), 'prof_fee' => (float)($row['prof_fee'] ?? $row['professional_fee'] ?? $row['professional_fees'] ?? 0)];
                            if ($isDm) { $dmIncentiveTotal += $row['incentive_amount']; $dmBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); $dmTableRows[] = $rowMeta; }
                            elseif ($isRm) { $rmIncentiveTotal += $row['incentive_amount']; $rmBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); $rmTableRows[] = $rowMeta; }
                            else { $otherIncentiveTotal += $row['incentive_amount']; $otherBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); }
                        }

                        // Eveningdesk incentives taken in filter month
                        $qIncEPast = mysqli_query($conn, "SELECT i.*, o.* FROM user_eveningdesk_incentive i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.incentive_taken='1' AND i.incentive_lock_date_time >= '$firstDate' AND i.incentive_lock_date_time <= '$lastDate'");
                        while ($row = mysqli_fetch_assoc($qIncEPast)) {
                            $isDm = ($row['dedicated_manager'] == $userId); $isRm = ($row['relationship_manager'] == $userId);
                            $orgName = !empty($row['organization_name']) ? htmlspecialchars($row['organization_name'], ENT_QUOTES) : 'Eveningdesk Task';
                            $orgId = $row['organization_id'] ?? 0;
                            $leadSource = $row['lead_source'] ?? $row['source_of_lead'] ?? $row['lead_type'] ?? $row['lead_from'] ?? $row['org_source'] ?? 'Eveningdesk';
                            $transId = '';
                            if (!empty($orgId)) {
                                $qWTrans = mysqli_query($conn, "SELECT transaction_id FROM wallet_details WHERE collected_from='$orgId' AND transaction_type='Make Payment' AND admin_approve_status='1' ORDER BY id DESC LIMIT 1");
                                if ($qWTrans) { $wTRow = mysqli_fetch_assoc($qWTrans); $transId = $wTRow['transaction_id'] ?? ''; }
                            }
                            $rowMeta = ['org' => $orgName, 'amount' => $row['incentive_amount'], 'source' => $leadSource, 'based_on_lead' => $row['based_on_lead'] ?? '', 'org_id' => $orgId, 'transaction_id' => $transId, 'invoice_amount' => (float)($row['invoice_amount'] ?? $row['collection_amount'] ?? $row['total_amount'] ?? 0), 'prof_fee' => (float)($row['prof_fee'] ?? $row['professional_fee'] ?? $row['professional_fees'] ?? 0)];
                            if ($isDm) { $dmIncentiveTotal += $row['incentive_amount']; $dmBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); $dmTableRows[] = $rowMeta; }
                            elseif ($isRm) { $rmIncentiveTotal += $row['incentive_amount']; $rmBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); $rmTableRows[] = $rowMeta; }
                            else { $otherIncentiveTotal += $row['incentive_amount']; $otherBreakdown[] = "<b>".$orgName."</b> : &#8377;".number_format(round($row['incentive_amount'])); }
                        }

                        // Rebuild tooltip with past-month taken incentive breakdown
                        $tooltipSections = [];
                        if (!empty($dmBreakdown)) { $sec = "<div style='color:#f9d423;font-weight:bold;border-bottom:1px solid #444;margin-bottom:4px;padding-bottom:2px;'>DM Incentive: &#8377;".number_format(round($dmIncentiveTotal))."</div>"; $sec .= implode("<br>", $dmBreakdown); $tooltipSections[] = $sec; }
                        if (!empty($rmBreakdown)) { $sec = "<div style='color:#00c8f8;font-weight:bold;border-bottom:1px solid #444;margin-bottom:4px;padding-bottom:2px;'>RM Incentive: &#8377;".number_format(round($rmIncentiveTotal))."</div>"; $sec .= implode("<br>", $rmBreakdown); $tooltipSections[] = $sec; }
                        if (!empty($otherBreakdown)) { $sec = "<div style='color:#ccc;font-weight:bold;border-bottom:1px solid #444;margin-bottom:4px;padding-bottom:2px;'>Other Incentive: &#8377;".number_format(round($otherIncentiveTotal))."</div>"; $sec .= implode("<br>", $otherBreakdown); $tooltipSections[] = $sec; }
                        $incentiveTooltip = !empty($tooltipSections) ? implode("<br><br>", $tooltipSections) : "No incentives taken this month";
                    }

                    $incentiveTooltip = !empty($tooltipSections) ? implode("<br><br>", $tooltipSections) : "No pending incentives";

                    $totalIncentive = round($standaloneLenstaxInc + $standaloneTictoInc + $standaloneEveningInc);

                    // Advance Given Breakdown for the current month
                    $advanceTotal = 0;
                    $advanceList = [];
                    $qAdvance = mysqli_query($conn, "SELECT * FROM user_advance_table WHERE user_id='$userId' AND advance_amount > 0 AND created_on BETWEEN '$firstDate' AND '$lastDate'");
                    while ($row = mysqli_fetch_assoc($qAdvance)) {
                        $advanceTotal += $row['advance_amount'];
                        $advanceList[] = $row;
                    }

                    // Advance Adjusted Breakdown for the current month
                    $advanceAdjTotal = 0;
                    $advanceAdjBreakdown = [];
                    $qAdvanceAdj = mysqli_query($conn, "SELECT adjusted_amount, created_on, remarks FROM user_advance_table WHERE user_id='$userId' AND adjusted_amount > 0 AND created_on BETWEEN '$firstDate' AND '$lastDate'");
                    while ($row = mysqli_fetch_assoc($qAdvanceAdj)) {
                        $advanceAdjTotal += $row['adjusted_amount'];
                        $reason = !empty($row['remarks']) ? " <small class='opacity-75'>(" . htmlspecialchars($row['remarks'], ENT_QUOTES) . ")</small>" : "";
                        $advanceAdjBreakdown[] = "<b>" . date('d M Y', strtotime($row['created_on'])) . "</b> : ₹" . number_format(round($row['adjusted_amount'])) . $reason;
                    }
                    $advanceAdjTooltip = implode("<br>", $advanceAdjBreakdown);
                    if (empty($advanceAdjBreakdown))
                        $advanceAdjTooltip = "No advance adjusted";
                    // Logic for "Need To Pay" referenced from manageSalary.php
                    $presentMonth = $filterMonth;
                    $previousYear = $filterYear;
                    $showCarryForwardMessage = false;
                    $showSettledMessage = false;
                    
                    $currentMonthStartDate = $firstDate;
                    $currentMonthEndDate = $lastDate;

                    $qTictoPd = mysqli_query($conn,"SELECT SUM(incentive_amount) AS tictoIncentive FROM user_ticto_incentive WHERE user_id='$userId' AND incentive_taken='1' AND incentive_lock_date_time >= '$currentMonthStartDate' AND incentive_lock_date_time <= '$currentMonthEndDate'");
                    $tictoPaidInc = mysqli_fetch_assoc($qTictoPd)['tictoIncentive'] ?? 0;

                    $qEveningPd = mysqli_query($conn,"SELECT SUM(incentive_amount) AS eveningdeskIncentive FROM user_eveningdesk_incentive WHERE user_id='$userId' AND incentive_taken='1' AND incentive_lock_date_time >= '$currentMonthStartDate' AND incentive_lock_date_time <= '$currentMonthEndDate'");
                    $eveningPaidInc = mysqli_fetch_assoc($qEveningPd)['eveningdeskIncentive'] ?? 0;

                    $qLenstaxPd = mysqli_query($conn,"SELECT SUM(incentive_amount) AS paidIncentive FROM user_incentive_table WHERE user_id='$userId' AND incentive_taken='1' AND admin_approve='1' AND incentive_taken_date >= '$currentMonthStartDate' AND incentive_taken_date <= '$currentMonthEndDate'");
                    $lenstaxPaidInc = mysqli_fetch_assoc($qLenstaxPd)['paidIncentive'] ?? 0;

                    $totalPaidIncForSalary = $tictoPaidInc + $eveningPaidInc + $lenstaxPaidInc;

                    $qAdvSal = mysqli_query($conn,"SELECT SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount > 0");
                    $totalAdvForSalary = mysqli_fetch_assoc($qAdvSal)['advance'] ?? 0;

                    // Advance carried forward from previous months (given before current filter month, still unadjusted)
                    $currentMonthCutoff = sprintf('%04d-%02d-01', $filterYear, (int)$filterMonth);
                    $qPrevAdvance = mysqli_query($conn, "SELECT SUM(advance_amount - adjusted_amount) AS pending FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount > 0 AND DATE(created_on) < '$currentMonthCutoff' AND (advance_amount - adjusted_amount) > 0");
                    $prevMonthAdvancePending = (float)(mysqli_fetch_assoc($qPrevAdvance)['pending'] ?? 0);

                    // Advance given in the current filter month that is still unadjusted
                    $qCurrAdvance = mysqli_query($conn, "SELECT SUM(advance_amount - adjusted_amount) AS pending FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount > 0 AND DATE(created_on) >= '$currentMonthCutoff' AND (advance_amount - adjusted_amount) > 0");
                    $currentMonthAdvancePending = (float)(mysqli_fetch_assoc($qCurrAdvance)['pending'] ?? 0);

                    $dtFilter = DateTime::createFromFormat('m-Y', "$filterMonth-$filterYear");
                    $cfRemarkCurrentMonth = "Carried forward due from salary generation of " . $dtFilter->format('M Y');
                    $qAdvSalNeg = mysqli_query($conn,"SELECT SUM(advance_amount - adjusted_amount) AS advance FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount < 0 AND (advance_remarks IS NULL OR advance_remarks != '$cfRemarkCurrentMonth')");
                    $totalAdvNeg = abs(mysqli_fetch_assoc($qAdvSalNeg)['advance'] ?? 0);

                    $isPayslipGenerated = false;
                    $qSalaryDetails = mysqli_query($conn, "SELECT process_id, basic_salary, total_incentive, ticto_incentive, eveningdesk_incentive, net_salary, gross_salary FROM ems_salary_details WHERE user_id='$userId' AND salary_month='$presentMonth' AND salary_year='$previousYear'");
                    if ($qSalaryDetails && mysqli_num_rows($qSalaryDetails) > 0) {
                        $rowSal = mysqli_fetch_assoc($qSalaryDetails);
                        $processId = $rowSal['process_id'];
                        
                        $salBasic = $rowSal['basic_salary'] ?? 0;
                        $salLenstax = $rowSal['total_incentive'] ?? 0;
                        $salTicto = $rowSal['ticto_incentive'] ?? 0;
                        $salEvening = $rowSal['eveningdesk_incentive'] ?? 0;
                        $salInc = $salLenstax + $salTicto + $salEvening;
                        $salNet = $rowSal['net_salary'] ?? 0;
                        $salGross = $rowSal['gross_salary'] ?? 0;
                        
                        // Override dynamic calculations with exactly what was paid
                        $basicSalaryTotal = $salBasic;
                        $totalIncentive = $salInc;
                        // Extract carry-forward that was baked into gross at payslip generation time.
                        // gross_salary = basic + incentive + carry_forward, so CF = gross - basic - inc.
                        // This matches listEmployeeEarningDetails.php which reads gross directly from ems_salary_details.
                        $carriedForwardFromLastMonth = max(0, (float)$salGross - (float)$salBasic - (float)$salInc);
                        
                        $dtFilter = DateTime::createFromFormat('m-Y', "$presentMonth-$previousYear");
                        $cfRemarkFilter = "Carried forward due from salary generation of " . $dtFilter->format('M Y');
                        $qCfSearch = mysqli_query($conn, "SELECT id FROM user_advance_table WHERE user_id='$userId' AND advance_remarks='$cfRemarkFilter' LIMIT 1");
                        $hasCfThisMonth = ($qCfSearch && mysqli_num_rows($qCfSearch) > 0);

                        // Fetch the actual amount carried to the next month — written to user_advance_table at payslip generation.
                        // This is the single source of truth, matching listEmployeeEarningDetails.php's $netToPay = gross - advDeduct.
                        $carriedToNextMonth = 0;
                        if ($hasCfThisMonth) {
                            $qCfAmt = mysqli_query($conn, "SELECT SUM(ABS(advance_amount)) AS amt FROM user_advance_table WHERE user_id='$userId' AND advance_remarks='$cfRemarkFilter'");
                            if ($qCfAmt) {
                                $rCfAmt = mysqli_fetch_assoc($qCfAmt);
                                $carriedToNextMonth = (float)($rCfAmt['amt'] ?? 0);
                            }
                        }

                        if ($salNet > 0) {
                            if ($hasCfThisMonth) {
                                $showCarryForwardMessage = true;
                            } else {
                                $showCarryForwardMessage = false;
                                $showSettledMessage = true;
                            }
                        }
                        $isPayslipGenerated = true;

                        // Formula: net_salary - net unadjusted advance (positive - negative)
                        $needToPayAmount = $salNet - ($totalAdvForSalary - $totalAdvNeg);
                    } else {
                        $grossSalaryCalc = $basicSalaryTotal + $totalPaidIncForSalary;
                        $needToPayAmount = round($grossSalaryCalc + $totalIncentive - $totalAdvForSalary + $carriedForwardFromLastMonth);
                    }

                    // New total for pie chart and overall earnings
                    $salaryAndIncentiveTotal = (float) $basicSalaryTotal + (float) $totalIncentive;
                    $businessGiven = $invoiceTotal;

                    // When payslip is generated, gross_salary already includes CF — use it directly.
                    // When not yet generated, add CF to basic+incentive.
                    $overallNetEarnings = $isPayslipGenerated
                        ? (float)$salGross
                        : ($salaryAndIncentiveTotal + $carriedForwardFromLastMonth);
                    
                    // 1. ALL advances given this filter month (for Total Advance modal)
                    $currMonthAllAdvList = [];
                    $lastDateOnly = date('Y-m-d', strtotime($lastDate));
                    $qCurrAll = mysqli_query($conn, "SELECT * FROM user_advance_table WHERE user_id='$userId' AND advance_amount > 0 AND DATE(created_on) >= '$currentMonthCutoff' AND DATE(created_on) <= '$lastDateOnly' ORDER BY created_on DESC");
                    if ($qCurrAll) while ($row = mysqli_fetch_assoc($qCurrAll)) $currMonthAllAdvList[] = $row;

                    // 2. Advances given this month that have been (at least partially) adjusted (for Advance Adjusted modal)
                    $currMonthAdjList = [];
                    $qCurrAdj = mysqli_query($conn, "SELECT * FROM user_advance_table WHERE user_id='$userId' AND advance_amount > 0 AND DATE(created_on) >= '$currentMonthCutoff' AND DATE(created_on) <= '$lastDateOnly' AND adjusted_amount > 0 ORDER BY created_on DESC");
                    if ($qCurrAdj) while ($row = mysqli_fetch_assoc($qCurrAdj)) $currMonthAdjList[] = $row;

                    // 3. Advances given this month still pending / unadjusted (for Advance Carry Forward modal)
                    $currMonthCarryFwdList = [];
                    $qCurrCF = mysqli_query($conn, "SELECT * FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount > 0 AND DATE(created_on) >= '$currentMonthCutoff' AND DATE(created_on) <= '$lastDate' AND (advance_amount - adjusted_amount) > 0.01 ORDER BY created_on DESC");
                    if ($qCurrCF) while ($row = mysqli_fetch_assoc($qCurrCF)) $currMonthCarryFwdList[] = $row;

                    // Previous month pending advances (for Advance Carry Fwd from prev. month modal)
                    $prevMonthAdvList = [];
                    $qPrevAdvList = mysqli_query($conn, "SELECT * FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' AND advance_amount > 0 AND DATE(created_on) < '$currentMonthCutoff' AND (advance_amount - adjusted_amount) > 0 ORDER BY created_on DESC");
                    if ($qPrevAdvList) while ($row = mysqli_fetch_assoc($qPrevAdvList)) $prevMonthAdvList[] = $row;

                    // Carry forward amount = total given this month - total adjusted on this month's advances
                    $advanceCarryForwardAmt = $advanceTotal - $advanceAdjTotal;
                    ?>
                    <!-- Header Box -->
                    <div class="earning-box btn-grad-9 p-2 mb-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="text-white mb-0"><i class="fa-solid fa-user-tie"></i>
                                    <?php echo htmlspecialchars($employeeName); ?>
                                    <span style="font-size:0.9rem;font-weight:500;background:rgba(255,255,255,0.18);border-radius:20px;padding:2px 10px;margin-left:6px;vertical-align:middle;letter-spacing:.5px;">#<?php echo htmlspecialchars($userId); ?></span>
                                </h2>
                                <p class="text-white opacity-75 mb-0">Month: <?php echo date('F Y', strtotime($firstDate)); ?> |
                                    Employee Earning Master</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <?php
                                    // Compute previous month URL params
                                    $prevMonthUrlObj = new DateTime(sprintf('%04d-%02d-01', $filterYear, (int)$filterMonth));
                                    $prevMonthUrlObj->modify('-1 month');
                                    $prevMonthParam = (int)$prevMonthUrlObj->format('m');
                                    $prevYearParam  = (int)$prevMonthUrlObj->format('Y');
                                    $prevMonthLabel = $prevMonthUrlObj->format('M Y');
                                    $prevMonthUrl   = 'employeeEarningDetails?user_id=' . urlencode($userIdEnc) . '&filter_month=' . $prevMonthParam . '&filter_year=' . $prevYearParam;

                                    // Compute next month URL params — only show if it does not exceed current real month
                                    $nextMonthUrlObj = new DateTime(sprintf('%04d-%02d-01', $filterYear, (int)$filterMonth));
                                    $nextMonthUrlObj->modify('+1 month');
                                    $nextMonthParam = (int)$nextMonthUrlObj->format('m');
                                    $nextYearParam  = (int)$nextMonthUrlObj->format('Y');
                                    $nextMonthLabel = $nextMonthUrlObj->format('M Y');
                                    $nextMonthUrl   = 'employeeEarningDetails?user_id=' . urlencode($userIdEnc) . '&filter_month=' . $nextMonthParam . '&filter_year=' . $nextYearParam;
                                    // Check: next month must not be beyond the current real month
                                    $nowYear  = (int)date('Y');
                                    $nowMonth = (int)date('m');
                                    $showNextMonthBtn = ($nextYearParam < $nowYear) || ($nextYearParam == $nowYear && $nextMonthParam <= $nowMonth);
                                ?>
                                <a href="<?php echo $prevMonthUrl; ?>" class="btn modern-action-btn mr-1 shadow-sm" style="font-size: 0.95rem; padding: 10px 20px; background-image: linear-gradient(to right, #1a1a2e 0%, #16213e 51%, #0f3460 100%);">
                                    <i class="fa-solid fa-calendar-arrow-left"></i> Previous Month's Data
                                    <span style="font-size:0.78rem; opacity:0.85; margin-left:4px;">(<?php echo $prevMonthLabel; ?>)</span>
                                </a>
                                <?php if ($showNextMonthBtn): ?>
                                <a href="<?php echo $nextMonthUrl; ?>" class="btn modern-action-btn mr-3 shadow-sm" style="font-size: 0.95rem; padding: 10px 20px; background-image: linear-gradient(to right, #0f3460 0%, #16213e 51%, #1a1a2e 100%);">
                                    Next Month's Data
                                    <span style="font-size:0.78rem; opacity:0.85; margin-left:4px;">(<?php echo $nextMonthLabel; ?>)</span>
                                    <i class="fa-solid fa-calendar-arrow-right"></i>
                                </a>
                                <?php endif; ?>
                                <?php if (isset($_SESSION['userDataLenstaxCrm']['user_role']) && $_SESSION['userDataLenstaxCrm']['user_role'] == '1') { ?>
                                    <button type="button" class="btn modern-action-btn btn-grad-13 mr-3 shadow-sm" data-toggle="modal" data-target="#giveAdvanceModal" style="font-size: 0.95rem; padding: 10px 20px;">
                                        <i class="fa-solid fa-hand-holding-dollar"></i> Give Advance
                                    </button>
                                    <?php if ($qSalaryDetails && mysqli_num_rows($qSalaryDetails) > 0) { ?>
                                        <a href="<?php echo $isPayslipGenerated ? 'paySlipMonthWise?value=' . $function->dataEncryption($processId) : 'paySlip?value=' . $function->dataEncryption($userId); ?>" target="_blank" class="btn modern-action-btn btn-grad-7 mr-3 shadow-sm" style="font-size: 0.95rem; padding: 10px 20px;">
                                            <i class="fa-solid fa-file-invoice"></i> View Payslip
                                        </a>
                                    <?php } else { ?>
                                        <button type="button" class="btn modern-action-btn btn-grad-11 mr-3 shadow-sm" onclick="generatePayslip('<?php echo $userId; ?>', <?php echo $needToPayAmount; ?>)" style="font-size: 0.95rem; padding: 10px 20px;">
                                            <i class="fa-solid fa-file-invoice"></i> Generate Payslip
                                        </button>
                                    <?php } ?>
                                <?php } ?>

                                <div class="upi-qr-trigger mr-3" data-toggle="modal" data-target="#upiQrModal" title="Click to open clear UPI QR">
                                    <?php if ($employeeUpiQrImage != "") { ?>
                                        <div class="upi-qr-hazy-box">
                                            <img src="<?php echo htmlspecialchars($employeeUpiQrImage); ?>" alt="UPI QR Code">
                                        </div>
                                        <div>
                                            <span class="upi-qr-trigger-title"><i class="fa-solid fa-qrcode"></i> UPI QR</span>
                                            <span class="upi-qr-trigger-id"><?php echo htmlspecialchars($employeeUpiId); ?></span>
                                        </div>
                                    <?php } else { ?>
                                        <div class="upi-qr-empty">
                                            <i class="fa-solid fa-qrcode"></i>
                                        </div>
                                        <div>
                                            <span class="upi-qr-trigger-title">UPI QR</span>
                                            <span class="upi-qr-trigger-id">UPI ID not added</span>
                                        </div>
                                    <?php } ?>
                                </div>

                                <i class="fa-solid fa-chart-pie fa-3x opacity-25 blinking-text"></i>
                            </div>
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
                                                style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($item['amount'])); ?></span>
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
                            <div class="d-flex w-100 mb-2 flex-grow-1" style="gap: 12px;">
                                <!-- Overall Earning Box -->
                                <div class="earning-box btn-grad-11 p-2 text-center text-white w-50 d-flex flex-column justify-content-center mb-0">
                                    <h6 class="text-uppercase opacity-75" style="font-size: 0.85rem;">Overall Earning</h6>
                                    <h2 class="font-weight-bold mb-0 text-white blinking-text">
                                        ₹<?php echo number_format(round($overallNetEarnings)); ?></h2>
                                </div>
                                <!-- Need to Pay Box -->
                                <div class="earning-box btn-grad-8 p-2 text-center text-white w-50 d-flex flex-column justify-content-center mb-0">
                                    <?php
                                    // Pre-compute advance carry-forward flag for display in NTP box
                                    $isPastMonth = !($filterMonth == date('m') && $filterYear == date('Y'));
                                    $showAdvCF = $isPastMonth && $advanceCarryForwardAmt > 0;
                                    ?>
                                    <?php if ($showCarryForwardMessage) { ?>
                                        <h6 class="text-uppercase opacity-75" style="font-size: 0.85rem;">Carried Forward</h6>
                                        <h2 class="font-weight-bold mb-0 text-white blinking-text">₹<?php echo number_format(round($carriedToNextMonth)); ?></h2>
                                        <small class="text-white-50">to Next Month</small>
                                        <?php if ($showAdvCF): ?>
                                        <small class="text-white-50 mt-1 d-block" style="font-size:.75rem;"><i class="fa-solid fa-arrow-right-arrow-left"></i> Adv Carry Fwd: ₹<?php echo number_format(round($advanceCarryForwardAmt)); ?></small>
                                        <?php endif; ?>
                                    <?php } elseif ($needToPayAmount < 0 && $isPayslipGenerated) { ?>
                                        <h6 class="text-uppercase opacity-75" style="font-size: 0.85rem;">Advance Carry Forward</h6>
                                        <h2 class="font-weight-bold mb-0 text-white blinking-text">₹<?php echo number_format(round(abs($needToPayAmount))); ?></h2>
                                        <small class="text-white-50">to Next Month</small>
                                    <?php } elseif ($showAdvCF) { ?>
                                        <h6 class="text-uppercase opacity-75" style="font-size: 0.85rem;">Advance Carry Fwd</h6>
                                        <h2 class="font-weight-bold mb-0 text-white blinking-text">₹<?php echo number_format(round($advanceCarryForwardAmt)); ?></h2>
                                        <small class="text-white-50">to Next Month</small>
                                    <?php } elseif ($showSettledMessage) { ?>
                                        <h6 class="text-uppercase opacity-75" style="font-size: 0.85rem;">Amount Settled</h6>
                                        <h2 class="font-weight-bold mb-0 text-white blinking-text">₹<?php echo number_format(round($salNet)); ?></h2>
                                        <small class="text-white-50">Paid / Settled</small>
                                    <?php } else { ?>
                                        <h6 class="text-uppercase opacity-75" style="font-size: 0.85rem;">Need to Pay</h6>
                                        <h2 class="font-weight-bold mb-0 text-white blinking-text">
                                            ₹<?php echo number_format(round($needToPayAmount)); ?></h2>
                                    <?php } ?>
                                </div>
                            </div>
                            <!-- Total Business Box -->
                            <div
                                class="earning-box btn-grad-13 p-2 text-center text-white w-100 d-flex flex-column justify-content-center mb-0 flex-grow-1">
                                <h6 class="text-uppercase opacity-75">Total Business Given to Company</h6>
                                <h1 class="display-4 font-weight-bold mb-0 text-white blinking-text">
                                    ₹<?php echo number_format(round($businessGiven)); ?></h1>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 d-flex mb-3">
                            <div class="earning-box w-100 d-flex flex-column mb-0">
                                <div class="earning-box-header btn-grad-12">
                                    <i class="fa-solid fa-money-check-dollar"></i> Total Income
                                </div>
                                <div class="icon-btn-grid"
                                    style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); grid-auto-rows: 1fr;">
                                    <div class="icon-btn btn-grad-3">
                                        <span
                                            style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($basicSalaryTotal)); ?></span>
                                        <span class="btn-text">Basic Salary<br><small>Current</small></span>
                                    </div>
                                    <?php if ($isRole15 && isset($baseSalaryDB)) { ?>
                                    <div class="icon-btn btn-grad-13" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                                        <span style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($baseSalaryDB)); ?></span>
                                        <span class="btn-text">Base Salary<br><small>DB Default</small></span>
                                    </div>
                                    <div class="icon-btn btn-grad-14" style="background: <?php echo $salaryAdjustmentColor; ?>;">
                                        <span style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($salaryAdjustmentAmt)); ?></span>
                                        <span class="btn-text"><?php echo $salaryAdjustmentLabel; ?><br><small><?php echo $salaryAdjustmentDesc; ?></small></span>
                                    </div>
                                    <div class="icon-btn btn-grad-15" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                        <span style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($overtimePayment)); ?></span>
                                        <span class="btn-text">Overtime Payment<br><small><?php echo $overtimeDaysCalc; ?> days OT</small></span>
                                    </div>
                                    <?php } ?>
                                    <div class="icon-btn btn-grad-4" data-toggle="modal" data-target="#advanceDetailsModal" style="cursor: pointer;">
                                        <span
                                            style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($advanceTotal)); ?></span>
                                        <span class="btn-text">Total Advance<br><small>Given This Month</small></span>
                                    </div>
                                    <?php if ($prevMonthAdvancePending > 0): ?>
                                    <div class="icon-btn" style="background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%); cursor: pointer;" data-toggle="modal" data-target="#prevAdvanceDetailsModal">
                                        <span style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($prevMonthAdvancePending)); ?></span>
                                        <span class="btn-text">Advance Carry Fwd<br><small>From Prev. Month</small></span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="icon-btn btn-grad-8" data-toggle="modal" data-target="#advanceAdjModal" style="cursor: pointer;">
                                        <span
                                            style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($advanceAdjTotal)); ?></span>
                                        <span class="btn-text">Advance Adjusted<br><small><?php echo date('M Y', strtotime($firstDate)); ?></small></span>
                                    </div>
                                    <?php if ($advanceCarryForwardAmt > 0 && !($filterMonth == date('m') && $filterYear == date('Y'))): ?>
                                    <div class="icon-btn" style="background: linear-gradient(135deg, #d97706 0%, #fbbf24 100%); cursor: pointer;" data-toggle="modal" data-target="#advanceCarryFwdModal">
                                        <span style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($advanceCarryForwardAmt)); ?></span>
                                        <span class="btn-text">Advance Carry Fwd<br><small>To Next Month</small></span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="icon-btn btn-grad-13" data-toggle="tooltip" data-html="true"
                                        data-placement="bottom" title="<?php echo $incentiveTooltip; ?>">
                                        <span
                                            style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($totalIncentive)); ?></span>
                                        <span class="btn-text">Total Incentive<br><small>DM:
                                                ₹<?php echo number_format(round($dmIncentiveTotal)); ?> &nbsp;|&nbsp; RM:
                                                ₹<?php echo number_format(round($rmIncentiveTotal)); ?></small></span>
                                    </div>
                                    <?php if ($carriedForwardFromLastMonth > 0) { ?>
                                    <div class="icon-btn btn-grad-10">
                                        <span style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($carriedForwardFromLastMonth)); ?></span>
                                        <span class="btn-text">Carried Forward<br><small>From Last Month</small></span>
                                    </div>
                                    <?php } ?>
                                    <?php if (!empty($showCarryForwardMessage) && $carriedToNextMonth > 0) { ?>
                                    <div class="icon-btn btn-grad-11">
                                        <span style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round($carriedToNextMonth)); ?></span>
                                        <span class="btn-text">Carried Forward<br><small>To Next Month</small></span>
                                    </div>
                                    <?php } ?>
                                    <?php if ($needToPayAmount < 0 && $isPayslipGenerated) { ?>
                                    <div class="icon-btn btn-grad-12">
                                        <span style="font-size: 1.6rem; font-weight: bold;">₹<?php echo number_format(round(abs($needToPayAmount))); ?></span>
                                        <span class="btn-text">Advance Carry Forward<br><small>To Next Month</small></span>
                                    </div>
                                    <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 d-flex mb-3">  
                                <div class="earning-box w-100 d-flex flex-column mb-0">
                                    <div class="earning-box-header btn-grad-10">
                                        <i class="fa-solid fa-list-check"></i> Detailed Earnings Summary
                                    </div>
                                    <div class="card-body" style="background-color: #f3f4f6; padding: 1rem;">
                                        <div class="table-responsive" style="overflow-x: auto; padding: 0.5rem;">
                                            <table class="table history-table mb-0 bapan">
                                                <thead class="header-grad-cyan">
                                                    <tr>
                                                        <th>Component</th>
                                                        <th class="text-right">Amount (₹)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='avatar mr-1' style='background-color: rgba(115, 103, 240, 0.1); border-radius: 6px; padding: 0.3rem;'><div class='avatar-content'><i class='fa-solid fa-money-bill-wave text-primary' style='font-size: 1rem;'></i></div></div>
                                                                <span class='font-weight-bold text-dark' style='font-size: 0.9rem;'>Basic Salary</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right align-middle"><span class='badge badge-pill shadow-sm text-white' style='font-size: 0.85rem; padding: 6px 10px; background: linear-gradient(135deg, #7367F0 0%, #4839EB 100%);'>₹ <?php echo number_format(round($basicSalaryTotal)); ?></span></td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='avatar mr-1' style='background-color: rgba(40, 199, 111, 0.1); border-radius: 6px; padding: 0.3rem;'><div class='avatar-content'><i class='fa-solid fa-gift text-success' style='font-size: 1rem;'></i></div></div>
                                                                <span class='font-weight-bold text-dark' style='font-size: 0.9rem;'><?php echo $isPastMonth ? 'Incentive Paid' : 'Pending Incentive'; ?></span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right align-middle"><span class='badge badge-pill shadow-sm text-white' style='font-size: 0.85rem; padding: 6px 10px; background: linear-gradient(135deg, #28C76F 0%, #1D976C 100%);'>₹ <?php echo number_format(round($totalIncentive)); ?></span></td>
                                                    </tr>
                                                    <?php if ($carriedForwardFromLastMonth > 0) { ?>
                                                    <tr>
                                                        <td>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='avatar mr-1' style='background-color: rgba(255, 193, 7, 0.1); border-radius: 6px; padding: 0.3rem;'><div class='avatar-content'><i class='fa-solid fa-arrow-right-arrow-left text-warning' style='font-size: 1rem;'></i></div></div>
                                                                <span class='font-weight-bold text-dark' style='font-size: 0.9rem;'>Carry Forward <small class="text-muted" style="font-size: 0.75rem;">(from last month)</small></span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right align-middle"><span class='badge badge-pill shadow-sm text-white' style='font-size: 0.85rem; padding: 6px 10px; background: linear-gradient(135deg, #FFC107 0%, #FF9800 100%);'>₹ <?php echo number_format(round($carriedForwardFromLastMonth)); ?></span></td>
                                                    </tr>
                                                    <?php } ?>
                                                    <tr style="background-color: #e0f7fa; border-top: 2px solid #81d4fa;">
                                                        <td>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='avatar mr-1' style='background-color: rgba(0, 207, 232, 0.1); border-radius: 6px; padding: 0.3rem;'><div class='avatar-content'><i class='fa-solid fa-wallet text-info' style='font-size: 1rem;'></i></div></div>
                                                                <span class='font-weight-bold text-dark' style='font-size: 0.9rem;'>Overall Earning</span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right align-middle"><span class='badge badge-pill shadow-sm text-white' style='font-size: 0.95rem; padding: 6px 12px; background: linear-gradient(135deg, #00CFE8 0%, #17A2B8 100%);'>₹ <?php echo number_format(round($overallNetEarnings)); ?></span></td>
                                                    </tr>
                                                    <!-- Deductions Section -->
                                                    <tr style="background-color: #fff5f5; border-top: 2px solid #fecaca;">
                                                        <td>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='avatar mr-1' style='background-color: rgba(239, 68, 68, 0.1); border-radius: 6px; padding: 0.3rem;'><div class='avatar-content'><i class='fa-solid fa-arrow-down-wide-short text-danger' style='font-size: 1rem;'></i></div></div>
                                                                <span class='font-weight-bold text-dark' style='font-size: 0.9rem;'>Total Advance <small class="text-muted">(this month)</small></span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right align-middle"><span class='badge badge-pill shadow-sm text-white' style='font-size: 0.85rem; padding: 6px 10px; background: linear-gradient(135deg, #f87171 0%, #dc2626 100%);'>- ₹ <?php echo number_format(round($advanceTotal)); ?></span></td>
                                                    </tr>
                                                    <?php if ($prevMonthAdvancePending > 0): ?>
                                                    <tr style="background-color: #fff5f5;">
                                                        <td>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='avatar mr-1' style='background-color: rgba(239, 68, 68, 0.1); border-radius: 6px; padding: 0.3rem;'><div class='avatar-content'><i class='fa-solid fa-clock-rotate-left text-danger' style='font-size: 1rem;'></i></div></div>
                                                                <span class='font-weight-bold text-dark' style='font-size: 0.9rem;'>Advance Carry Fwd <small class="text-muted">(prev. month)</small></span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right align-middle"><span class='badge badge-pill shadow-sm text-white' style='font-size: 0.85rem; padding: 6px 10px; background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);'>- ₹ <?php echo number_format(round($prevMonthAdvancePending)); ?></span></td>
                                                    </tr>
                                                    <?php endif; ?>
                                                    <!-- Net Payable Section -->
                                                    <tr style="background-color: #f0fdf4; border-top: 2px solid #86efac;">
                                                        <td>
                                                            <div class='d-flex align-items-center'>
                                                                <div class='avatar mr-1' style='background-color: rgba(34, 197, 94, 0.1); border-radius: 6px; padding: 0.3rem;'><div class='avatar-content'><i class='fa-solid fa-money-bill-transfer text-success' style='font-size: 1rem;'></i></div></div>
                                                                <span class='font-weight-bold text-dark' style='font-size: 0.9rem;'>
                                                                    <?php echo ($needToPayAmount < 0 && $isPayslipGenerated) ? 'Advance to Carry Fwd' : 'Need To Pay'; ?>
                                                                </span>
                                                            </div>
                                                        </td>
                                                        <td class="text-right align-middle">
                                                            <span class='badge badge-pill shadow-sm text-white' style='font-size: 0.95rem; padding: 6px 12px; background: linear-gradient(135deg, #22c55e 0%, #15803d 100%);'>
                                                                ₹ <?php echo number_format(round(abs($needToPayAmount))); ?>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 d-flex mb-3">
                                <div class="earning-box w-100 d-flex flex-column mb-0">
                                    <div class="earning-box-header btn-grad-9">
                                        <i class="fa-solid fa-chart-pie"></i> Earnings Distribution
                                    </div>
                                    <div id="earningChart3D" style="height: 400px; width: 100%; background: #fff;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Wallet Details Table (current month only) -->
                    <?php if (!$isPastMonth): ?>
                    <div class="row align-items-stretch mt-3">
                        <div class="col-12 d-flex mb-3">
                            <div class="w-100" style="border-radius:14px; overflow:hidden; box-shadow:0 4px 24px rgba(255,140,0,0.12); border:1.5px solid rgba(255,140,0,0.15);">
                                <!-- DM Header -->
                                <div style="background:linear-gradient(135deg,#ff8c00,#ff5f1f); padding:12px 20px; display:flex; align-items:center; justify-content:space-between;">
                                    <span style="color:#fff; font-size:1rem; font-weight:700; letter-spacing:0.3px;"><i class="fa-solid fa-user-tie mr-2"></i>Wallet Details as DM &mdash; This Month</span>
                                    <span style="background:rgba(255,255,255,0.2); color:#fff; font-size:0.78rem; font-weight:600; border-radius:20px; padding:3px 12px;"><?php echo count($dmTableRows); ?> Record<?php echo count($dmTableRows) != 1 ? 's' : ''; ?></span>
                                </div>
                                <div style="background:#fff;">
                                    <!-- Column Headers -->
                                    <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr; background:#fff8f0; border-bottom:2px solid #ffe0b2; padding:8px 16px;">
                                        <div style="font-size:0.7rem; font-weight:700; color:#bf360c; text-transform:uppercase; letter-spacing:0.6px;">Organization</div>
                                        <div style="font-size:0.7rem; font-weight:700; color:#bf360c; text-transform:uppercase; letter-spacing:0.6px; text-align:center;">Invoice</div>
                                        <div style="font-size:0.7rem; font-weight:700; color:#bf360c; text-transform:uppercase; letter-spacing:0.6px; text-align:center;">Source</div>
                                        <div style="font-size:0.7rem; font-weight:700; color:#bf360c; text-transform:uppercase; letter-spacing:0.6px; text-align:center;">Lead Source</div>
                                        <div style="font-size:0.7rem; font-weight:700; color:#bf360c; text-transform:uppercase; letter-spacing:0.6px; text-align:right;">Incentive</div>
                                    </div>
                                    <?php if (!empty($dmTableRows)): foreach ($dmTableRows as $idx => $rowD):
                                        $rowBg = ($idx % 2 === 0) ? '#fff' : '#fffbf5'; ?>
                                    <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr; align-items:center; padding:9px 16px; background:<?php echo $rowBg; ?>; border-bottom:1px solid #f5e8d5; transition:background 0.15s;" onmouseover="this.style.background='#fff3e0'" onmouseout="this.style.background='<?php echo $rowBg; ?>'">
                                        <div>
                                            <div style="font-size:0.88rem; font-weight:700; color:#1a1a1a; margin-bottom:5px; line-height:1.2;"><?php echo htmlspecialchars($rowD['org']); ?></div>
                                            <div style="display:flex; flex-wrap:wrap; gap:5px;">
                                                <?php if (!empty($rowD['transaction_id'])): ?>
                                                <a href="taxInvoice?value=<?php echo $function->dataEncryption($rowD['transaction_id']); ?>" target="_blank" style="display:inline-flex; align-items:center; gap:4px; background:linear-gradient(135deg,#ff8c00,#ff5f1f); color:#fff; font-size:0.68rem; font-weight:600; padding:3px 9px; border-radius:12px; text-decoration:none; box-shadow:0 1px 4px rgba(255,140,0,0.3);"><i class="fa-solid fa-file-invoice" style="font-size:0.65rem;"></i>View Invoice</a>
                                                <?php endif; ?>
                                                <?php if (!empty($rowD['org_id'])): ?>
                                                <a href="organizationLedger?value=<?php echo $function->dataEncryption($rowD['org_id']); ?>" target="_blank" style="display:inline-flex; align-items:center; gap:4px; background:linear-gradient(135deg,#1976d2,#0d47a1); color:#fff; font-size:0.68rem; font-weight:600; padding:3px 9px; border-radius:12px; text-decoration:none; box-shadow:0 1px 4px rgba(25,118,210,0.3);"><i class="fa-solid fa-building-columns" style="font-size:0.65rem;"></i>Org Ledger</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div style="padding:4px 0;">
                                            <!-- Invoice ID + Amount side-by-side -->
                                            <div style="display:flex; flex-wrap:wrap; gap:6px; justify-content:center; align-items:flex-start; margin-bottom:5px;">
                                                <?php if (!empty($rowD['transaction_id'])): ?>
                                                <div style="background:#f3f0ff; border:1px solid #d4c5f9; border-radius:8px; padding:4px 10px; text-align:center; min-width:70px;">
                                                    <div style="font-size:0.58rem; color:#7c3aed; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">Invoice ID</div>
                                                    <div style="font-size:0.75rem; color:#4c1d95; font-weight:800; font-family:monospace;"><?php echo htmlspecialchars($rowD['transaction_id']); ?></div>
                                                </div>
                                                <?php endif; ?>
                                                <?php if (!empty($rowD['invoice_amount']) && $rowD['invoice_amount'] > 0): ?>
                                                <div style="background:linear-gradient(135deg,#f0fff4,#dcfce7); border:1px solid #86efac; border-radius:8px; padding:4px 10px; text-align:center; min-width:70px;">
                                                    <div style="font-size:0.58rem; color:#16a34a; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">Invoice Amt</div>
                                                    <div style="font-size:0.88rem; font-weight:900; color:#15803d;">&#8377;<?php echo number_format(round($rowD['invoice_amount'])); ?></div>
                                                </div>
                                                <?php else: ?>
                                                <span style="color:#ccc; font-size:0.85rem; align-self:center;">&mdash;</span>
                                                <?php endif; ?>
                                            </div>
                                            <!-- Prof Fee below -->
                                            <?php if (!empty($rowD['prof_fee']) && $rowD['prof_fee'] > 0): ?>
                                            <div style="text-align:center;">
                                                <div style="display:inline-block; background:linear-gradient(135deg,#6f42c1,#8860d0); color:#fff; font-size:0.72rem; font-weight:700; padding:3px 10px; border-radius:20px; box-shadow:0 2px 6px rgba(111,66,193,0.3);">Prof Fee: &#8377;<?php echo number_format(round($rowD['prof_fee'])); ?></div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div style="text-align:center;">
                                            <?php $srcColor=['Lenstax'=>'background:#e8f5e9;color:#2e7d32','Ticto'=>'background:#e3f2fd;color:#1565c0','Eveningdesk'=>'background:#fce4ec;color:#c62828'];
                                            $sc=$srcColor[$rowD['source']]??'background:#f0f4ff;color:#3730a3'; ?>
                                            <span style="<?php echo $sc; ?>; font-size:0.7rem; font-weight:700; padding:3px 10px; border-radius:20px; display:inline-block; max-width:100%; word-break:break-word;"><?php echo htmlspecialchars($rowD['source']); ?></span>
                                        </div>
                                        <!-- Lead Source column -->
                                        <div style="text-align:center;">
                                            <?php if (!empty($rowD['based_on_lead'])): ?>
                                            <span style="background:#fff8e1; color:#f57f17; border:1px solid #ffe082; font-size:0.68rem; font-weight:700; padding:3px 10px; border-radius:20px; display:inline-block; max-width:100%; word-break:break-word;"><i class="fa-solid fa-bullseye" style="font-size:0.6rem; margin-right:3px;"></i><?php echo htmlspecialchars($rowD['based_on_lead']); ?></span>
                                            <?php else: ?><span style="color:#ccc; font-size:0.8rem;">&mdash;</span><?php endif; ?>
                                        </div>
                                        <div style="text-align:right;">
                                            <div style="font-size:1rem; font-weight:800; color:#ff8c00;">₹<?php echo number_format(round($rowD['amount'])); ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; else: ?>
                                    <div style="text-align:center; padding:28px; color:#bbb; font-size:0.88rem;">
                                        <i class="fa-solid fa-folder-open" style="font-size:1.5rem; display:block; margin-bottom:8px; opacity:0.25;"></i>No DM incentive records for this month
                                    </div>
                                    <?php endif; ?>
                                    <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr; background:linear-gradient(135deg,#fff3e0,#ffe0b2); border-top:2px solid #ffcc80; padding:10px 16px; align-items:center;">
                                        <div style="grid-column:1/5; text-align:right; font-size:0.82rem; font-weight:700; color:#bf360c; padding-right:16px;">Total DM Incentive:</div>
                                        <div style="text-align:right; font-size:1.1rem; font-weight:800; color:#ff8c00;">₹<?php echo number_format(round($dmIncentiveTotal)); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Wallet Details Table as RM (current month only) -->
                    <div class="row align-items-stretch mt-2">
                        <div class="col-12 d-flex mb-3">
                            <div class="w-100" style="border-radius:14px; overflow:hidden; box-shadow:0 4px 24px rgba(0,200,248,0.12); border:1.5px solid rgba(0,200,248,0.18);">
                                <!-- RM Header -->
                                <div style="background:linear-gradient(135deg,#00c8f8,#0072ff); padding:12px 20px; display:flex; align-items:center; justify-content:space-between;">
                                    <span style="color:#fff; font-size:1rem; font-weight:700; letter-spacing:0.3px;"><i class="fa-solid fa-handshake mr-2"></i>Wallet Details as RM &mdash; This Month</span>
                                    <span style="background:rgba(255,255,255,0.2); color:#fff; font-size:0.78rem; font-weight:600; border-radius:20px; padding:3px 12px;"><?php echo count($rmTableRows); ?> Record<?php echo count($rmTableRows) != 1 ? 's' : ''; ?></span>
                                </div>
                                <div style="background:#fff;">
                                    <!-- Column Headers -->
                                    <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr; background:#f0faff; border-bottom:2px solid #b3e5fc; padding:8px 16px;">
                                        <div style="font-size:0.7rem; font-weight:700; color:#01579b; text-transform:uppercase; letter-spacing:0.6px;">Organization</div>
                                        <div style="font-size:0.7rem; font-weight:700; color:#01579b; text-transform:uppercase; letter-spacing:0.6px; text-align:center;">Invoice</div>
                                        <div style="font-size:0.7rem; font-weight:700; color:#01579b; text-transform:uppercase; letter-spacing:0.6px; text-align:center;">Source</div>
                                        <div style="font-size:0.7rem; font-weight:700; color:#01579b; text-transform:uppercase; letter-spacing:0.6px; text-align:center;">Lead Source</div>
                                        <div style="font-size:0.7rem; font-weight:700; color:#01579b; text-transform:uppercase; letter-spacing:0.6px; text-align:right;">Incentive</div>
                                    </div>
                                    <?php if (!empty($rmTableRows)): foreach ($rmTableRows as $idx => $rowR):
                                        $rowBg = ($idx % 2 === 0) ? '#fff' : '#f5fbff'; ?>
                                    <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr; align-items:center; padding:9px 16px; background:<?php echo $rowBg; ?>; border-bottom:1px solid #e1f5fe; transition:background 0.15s;" onmouseover="this.style.background='#e0f7fa'" onmouseout="this.style.background='<?php echo $rowBg; ?>'">
                                        <div>
                                            <div style="font-size:0.88rem; font-weight:700; color:#1a1a1a; margin-bottom:5px; line-height:1.2;"><?php echo htmlspecialchars($rowR['org']); ?></div>
                                            <div style="display:flex; flex-wrap:wrap; gap:5px;">
                                                <?php if (!empty($rowR['transaction_id'])): ?>
                                                <a href="taxInvoice?value=<?php echo $function->dataEncryption($rowR['transaction_id']); ?>" target="_blank" style="display:inline-flex; align-items:center; gap:4px; background:linear-gradient(135deg,#00c8f8,#0072ff); color:#fff; font-size:0.68rem; font-weight:600; padding:3px 9px; border-radius:12px; text-decoration:none; box-shadow:0 1px 4px rgba(0,200,248,0.3);"><i class="fa-solid fa-file-invoice" style="font-size:0.65rem;"></i>View Invoice</a>
                                                <?php endif; ?>
                                                <?php if (!empty($rowR['org_id'])): ?>
                                                <a href="organizationLedger?value=<?php echo $function->dataEncryption($rowR['org_id']); ?>" target="_blank" style="display:inline-flex; align-items:center; gap:4px; background:linear-gradient(135deg,#1976d2,#0d47a1); color:#fff; font-size:0.68rem; font-weight:600; padding:3px 9px; border-radius:12px; text-decoration:none; box-shadow:0 1px 4px rgba(25,118,210,0.3);"><i class="fa-solid fa-building-columns" style="font-size:0.65rem;"></i>Org Ledger</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div style="padding:4px 0;">
                                            <!-- Invoice ID + Amount side-by-side -->
                                            <div style="display:flex; flex-wrap:wrap; gap:6px; justify-content:center; align-items:flex-start; margin-bottom:5px;">
                                                <?php if (!empty($rowR['transaction_id'])): ?>
                                                <div style="background:#f3f0ff; border:1px solid #d4c5f9; border-radius:8px; padding:4px 10px; text-align:center; min-width:70px;">
                                                    <div style="font-size:0.58rem; color:#7c3aed; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">Invoice ID</div>
                                                    <div style="font-size:0.75rem; color:#4c1d95; font-weight:800; font-family:monospace;"><?php echo htmlspecialchars($rowR['transaction_id']); ?></div>
                                                </div>
                                                <?php endif; ?>
                                                <?php if (!empty($rowR['invoice_amount']) && $rowR['invoice_amount'] > 0): ?>
                                                <div style="background:linear-gradient(135deg,#f0fff4,#dcfce7); border:1px solid #86efac; border-radius:8px; padding:4px 10px; text-align:center; min-width:70px;">
                                                    <div style="font-size:0.58rem; color:#16a34a; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">Invoice Amt</div>
                                                    <div style="font-size:0.88rem; font-weight:900; color:#15803d;">&#8377;<?php echo number_format(round($rowR['invoice_amount'])); ?></div>
                                                </div>
                                                <?php else: ?>
                                                <span style="color:#ccc; font-size:0.85rem; align-self:center;">&mdash;</span>
                                                <?php endif; ?>
                                            </div>
                                            <!-- Prof Fee below -->
                                            <?php if (!empty($rowR['prof_fee']) && $rowR['prof_fee'] > 0): ?>
                                            <div style="text-align:center;">
                                                <div style="display:inline-block; background:linear-gradient(135deg,#6f42c1,#8860d0); color:#fff; font-size:0.72rem; font-weight:700; padding:3px 10px; border-radius:20px; box-shadow:0 2px 6px rgba(111,66,193,0.3);">Prof Fee: &#8377;<?php echo number_format(round($rowR['prof_fee'])); ?></div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div style="text-align:center;">
                                            <?php $srcColor=['Lenstax'=>'background:#e8f5e9;color:#2e7d32','Ticto'=>'background:#e3f2fd;color:#1565c0','Eveningdesk'=>'background:#fce4ec;color:#c62828'];
                                            $sc=$srcColor[$rowR['source']]??'background:#f0f4ff;color:#3730a3'; ?>
                                            <span style="<?php echo $sc; ?>; font-size:0.7rem; font-weight:700; padding:3px 10px; border-radius:20px; display:inline-block; max-width:100%; word-break:break-word;"><?php echo htmlspecialchars($rowR['source']); ?></span>
                                        </div>
                                        <!-- Lead Source column -->
                                        <div style="text-align:center;">
                                            <?php if (!empty($rowR['based_on_lead'])): ?>
                                            <span style="background:#fff8e1; color:#f57f17; border:1px solid #ffe082; font-size:0.68rem; font-weight:700; padding:3px 10px; border-radius:20px; display:inline-block; max-width:100%; word-break:break-word;"><i class="fa-solid fa-bullseye" style="font-size:0.6rem; margin-right:3px;"></i><?php echo htmlspecialchars($rowR['based_on_lead']); ?></span>
                                            <?php else: ?><span style="color:#ccc; font-size:0.8rem;">&mdash;</span><?php endif; ?>
                                        </div>
                                        <div style="text-align:right;">
                                            <div style="font-size:1rem; font-weight:800; color:#00c8f8;">₹<?php echo number_format(round($rowR['amount'])); ?></div>
                                        </div>
                                    </div>
                                    <?php endforeach; else: ?>
                                    <div style="text-align:center; padding:28px; color:#bbb; font-size:0.88rem;">
                                        <i class="fa-solid fa-folder-open" style="font-size:1.5rem; display:block; margin-bottom:8px; opacity:0.25;"></i>No RM incentive records for this month
                                    </div>
                                    <?php endif; ?>
                                    <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr; background:linear-gradient(135deg,#e0f7fa,#b3e5fc); border-top:2px solid #81d4fa; padding:10px 16px; align-items:center;">
                                        <div style="grid-column:1/5; text-align:right; font-size:0.82rem; font-weight:700; color:#01579b; padding-right:16px;">Total RM Incentive:</div>
                                        <div style="text-align:right; font-size:1.1rem; font-weight:800; color:#0072ff;">₹<?php echo number_format(round($rmIncentiveTotal)); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; // !$isPastMonth ?>
                </div>
            </div>
        </div>


        <!-- UPI QR Modal -->
        <div class="modal fade modern-modal upi-qr-modal" id="upiQrModal" tabindex="-1" role="dialog" aria-labelledby="upiQrModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header btn-grad-9 text-white">
                        <h5 class="modal-title text-white" id="upiQrModalLabel">
                            <i class="fa-solid fa-qrcode mr-1"></i> UPI Payment QR
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?php if ($employeeUpiQrImage != "") { ?>
                            <div class="upi-clear-qr-card">
                                <img class="upi-clear-qr-image" src="<?php echo htmlspecialchars($employeeUpiQrImage); ?>" alt="Clear UPI QR Code">
                                <div class="upi-id-box">
                                    <span>UPI ID</span>
                                    <h5><?php echo htmlspecialchars($employeeUpiId); ?></h5>
                                </div>
                                <button type="button" class="btn upi-copy-btn" onclick="copyEmployeeUpiId()">
                                    <i class="fa-solid fa-copy mr-1"></i> Copy UPI ID
                                </button>
                            </div>
                        <?php } else { ?>
                            <div class="upi-no-data-box">
                                <i class="fa-solid fa-circle-exclamation fa-2x mb-1"></i><br>
                                UPI ID is not added for this employee.<br>
                                Please update the <b>upi_id</b> in user details.
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Advance (This Month) Modal -->
        <div class="modal fade modern-modal" id="advanceDetailsModal" tabindex="-1" role="dialog" aria-labelledby="advanceDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header btn-grad-4 text-white">
                        <h5 class="modal-title text-white" id="advanceDetailsModalLabel"><i class="fa-solid fa-file-invoice-dollar mr-1"></i> Total Advance Given — <?php echo date('M Y', strtotime($firstDate)); ?></h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive" style="overflow-x: hidden;">
                            <table class="table modal-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th class="text-center">Original Amt</th>
                                        <th class="text-center">Adjusted Amt</th>
                                        <th class="text-center">Pending Amt</th>
                                        <th>Purpose</th>
                                        <th>Picture</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($currMonthAllAdvList)) {
                                        foreach ($currMonthAllAdvList as $adv) {
                                            $advDate = date('d M Y', strtotime($adv['created_on']));
                                            $originalAmount = (float) $adv['advance_amount'];
                                            $adjustedAmount = (float) $adv['adjusted_amount'];
                                            $pendingAmount = $originalAmount - $adjustedAmount;

                                            $advRemarks = $adv['advance_remarks'] ?? '';
                                            $purpose = $advRemarks;
                                            $screenshot = '';
                                            if (preg_match('/\(File: (.+?)\)/', $advRemarks, $matches)) {
                                                $screenshot = $matches[1];
                                                $purpose = trim(str_replace($matches[0], '', $advRemarks));
                                            }
                                            $purpose = !empty($purpose) ? htmlspecialchars($purpose) : 'N/A';
                                            
                                            $picHtml = '<span class="badge badge-light-secondary"><i class="fa-solid fa-image-slash"></i> N/A</span>';
                                            if (!empty($screenshot)) {
                                                $picHtml = '<a href="advanceFile/'.$screenshot.'" target="_blank" class="d-inline-flex align-items-center"><img src="advanceFile/'.$screenshot.'" alt="Screenshot" style="height: 45px; width: 45px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border: 2px solid #fff; transition: transform 0.2s;"><i class="fa-solid fa-magnifying-glass-plus ml-1 text-primary"></i></a>';
                                            }

                                            echo "<tr>
                                                    <td><i class='fa-regular fa-calendar text-muted mr-1'></i> {$advDate}</td>
                                                    <td class='text-center'><span class='badge badge-light-primary' style='font-size: 0.9rem;'>₹".number_format(round($originalAmount))."</span></td>
                                                    <td class='text-center'><span class='badge badge-light-warning' style='font-size: 0.9rem;'>₹".number_format(round($adjustedAmount))."</span></td>
                                                    <td class='text-center'><span class='badge badge-light-danger font-weight-bold' style='font-size: 0.9rem;'>₹".number_format(round($pendingAmount))."</span></td>
                                                    <td>{$purpose}</td>
                                                    <td>{$picHtml}</td>
                                                  </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center py-4'><i class='fa-solid fa-folder-open text-muted fa-3x mb-1 opacity-50'></i><br><span class='text-muted font-weight-bold'>No advance given this month</span></td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-outline-secondary round px-4 font-weight-bold" data-dismiss="modal">Close Window</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advance Carry Forward (Prev Month) Modal -->
        <div class="modal fade modern-modal" id="prevAdvanceDetailsModal" tabindex="-1" role="dialog" aria-labelledby="prevAdvanceDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #7c3aed 0%, #a78bfa 100%);">
                        <h5 class="modal-title text-white" id="prevAdvanceDetailsModalLabel"><i class="fa-solid fa-clock-rotate-left mr-1"></i> Advance Carried Forward from Previous Months</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive" style="overflow-x: hidden;">
                            <table class="table modal-table">
                                <thead>
                                    <tr>
                                        <th>Date Given</th>
                                        <th class="text-center">Original Amt</th>
                                        <th class="text-center">Adjusted Amt</th>
                                        <th class="text-center">Still Pending</th>
                                        <th>Purpose</th>
                                        <th>Picture</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($prevMonthAdvList)) {
                                        foreach ($prevMonthAdvList as $adv) {
                                            $advDate = date('d M Y', strtotime($adv['created_on']));
                                            $originalAmount = (float) $adv['advance_amount'];
                                            $adjustedAmount = (float) $adv['adjusted_amount'];
                                            $pendingAmount = $originalAmount - $adjustedAmount;

                                            $advRemarks = $adv['advance_remarks'] ?? '';
                                            $purpose = $advRemarks;
                                            $screenshot = '';
                                            if (preg_match('/\(File: (.+?)\)/', $advRemarks, $matches)) {
                                                $screenshot = $matches[1];
                                                $purpose = trim(str_replace($matches[0], '', $advRemarks));
                                            }
                                            $purpose = !empty($purpose) ? htmlspecialchars($purpose) : 'N/A';

                                            $picHtml = '<span class="badge badge-light-secondary"><i class="fa-solid fa-image-slash"></i> N/A</span>';
                                            if (!empty($screenshot)) {
                                                $picHtml = '<a href="advanceFile/'.$screenshot.'" target="_blank" class="d-inline-flex align-items-center"><img src="advanceFile/'.$screenshot.'" alt="Screenshot" style="height: 45px; width: 45px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border: 2px solid #fff;"><i class="fa-solid fa-magnifying-glass-plus ml-1 text-primary"></i></a>';
                                            }

                                            echo "<tr>
                                                    <td><i class='fa-regular fa-calendar text-muted mr-1'></i> {$advDate}</td>
                                                    <td class='text-center'><span class='badge badge-light-primary' style='font-size: 0.9rem;'>₹".number_format(round($originalAmount))."</span></td>
                                                    <td class='text-center'><span class='badge badge-light-warning' style='font-size: 0.9rem;'>₹".number_format(round($adjustedAmount))."</span></td>
                                                    <td class='text-center'><span class='badge badge-light-danger font-weight-bold' style='font-size: 0.9rem;'>₹".number_format(round($pendingAmount))."</span></td>
                                                    <td>{$purpose}</td>
                                                    <td>{$picHtml}</td>
                                                  </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center py-4'><i class='fa-solid fa-folder-open text-muted fa-3x mb-1 opacity-50'></i><br><span class='text-muted font-weight-bold'>No carry-forward advances from previous months</span></td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-outline-secondary round px-4 font-weight-bold" data-dismiss="modal">Close Window</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advance Adjusted (This Month) Modal -->
        <div class="modal fade modern-modal" id="advanceAdjModal" tabindex="-1" role="dialog" aria-labelledby="advanceAdjModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%);">
                        <h5 class="modal-title text-white" id="advanceAdjModalLabel"><i class="fa-solid fa-circle-check mr-1"></i> Advance Adjusted &mdash; <?php echo date('M Y', strtotime($firstDate)); ?></h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive" style="overflow-x: hidden;">
                            <table class="table modal-table">
                                <thead>
                                    <tr>
                                        <th>Date Given</th>
                                        <th class="text-center">Original Amt</th>
                                        <th class="text-center">Adjusted Amt</th>
                                        <th class="text-center">Still Pending</th>
                                        <th>Purpose</th>
                                        <th>Picture</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($currMonthAdjList)) {
                                        foreach ($currMonthAdjList as $adv) {
                                            $advDate = date('d M Y', strtotime($adv['created_on']));
                                            $originalAmount = (float) $adv['advance_amount'];
                                            $adjustedAmount = (float) $adv['adjusted_amount'];
                                            $pendingAmount = $originalAmount - $adjustedAmount;
                                            $advRemarks = $adv['advance_remarks'] ?? '';
                                            $purpose = $advRemarks; $screenshot = '';
                                            if (preg_match('/\(File: (.+?)\)/', $advRemarks, $matches)) { $screenshot = $matches[1]; $purpose = trim(str_replace($matches[0], '', $advRemarks)); }
                                            $purpose = !empty($purpose) ? htmlspecialchars($purpose) : 'N/A';
                                            $picHtml = '<span class="badge badge-light-secondary"><i class="fa-solid fa-image-slash"></i> N/A</span>';
                                            if (!empty($screenshot)) { $picHtml = '<a href="advanceFile/'.$screenshot.'" target="_blank" class="d-inline-flex align-items-center"><img src="advanceFile/'.$screenshot.'" alt="Screenshot" style="height:45px;width:45px;object-fit:cover;border-radius:8px;border:2px solid #fff;"><i class="fa-solid fa-magnifying-glass-plus ml-1 text-primary"></i></a>'; }
                                            echo "<tr>
                                                    <td><i class='fa-regular fa-calendar text-muted mr-1'></i> {$advDate}</td>
                                                    <td class='text-center'><span class='badge badge-light-primary' style='font-size:0.9rem;'>&#8377;".number_format(round($originalAmount))."</span></td>
                                                    <td class='text-center'><span class='badge badge-light-success font-weight-bold' style='font-size:0.9rem;'>&#8377;".number_format(round($adjustedAmount))."</span></td>
                                                    <td class='text-center'><span class='badge badge-light-danger font-weight-bold' style='font-size:0.9rem;'>&#8377;".number_format(round($pendingAmount))."</span></td>
                                                    <td>{$purpose}</td><td>{$picHtml}</td></tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center py-4'><i class='fa-solid fa-folder-open text-muted fa-3x mb-1 opacity-50'></i><br><span class='text-muted font-weight-bold'>No adjustments made this month</span></td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-outline-secondary round px-4 font-weight-bold" data-dismiss="modal">Close Window</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Advance Carry Forward To Next Month Modal -->
        <div class="modal fade modern-modal" id="advanceCarryFwdModal" tabindex="-1" role="dialog" aria-labelledby="advanceCarryFwdModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background: linear-gradient(135deg, #d97706 0%, #fbbf24 100%);">
                        <h5 class="modal-title text-white" id="advanceCarryFwdModalLabel"><i class="fa-solid fa-arrow-right-arrow-left mr-1"></i> Advance Carry Forward &mdash; To Next Month</h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive" style="overflow-x: hidden;">
                            <table class="table modal-table">
                                <thead>
                                    <tr>
                                        <th>Date Given</th>
                                        <th class="text-center">Original Amt</th>
                                        <th class="text-center">Adjusted Amt</th>
                                        <th class="text-center">Carry Fwd Amt</th>
                                        <th>Purpose</th>
                                        <th>Picture</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($currMonthCarryFwdList)) {
                                        foreach ($currMonthCarryFwdList as $adv) {
                                            $advDate = date('d M Y', strtotime($adv['created_on']));
                                            $originalAmount = (float) $adv['advance_amount'];
                                            $adjustedAmount = (float) $adv['adjusted_amount'];
                                            $pendingAmount = $originalAmount - $adjustedAmount;
                                            $advRemarks = $adv['advance_remarks'] ?? '';
                                            $purpose = $advRemarks; $screenshot = '';
                                            if (preg_match('/\(File: (.+?)\)/', $advRemarks, $matches)) { $screenshot = $matches[1]; $purpose = trim(str_replace($matches[0], '', $advRemarks)); }
                                            $purpose = !empty($purpose) ? htmlspecialchars($purpose) : 'N/A';
                                            $picHtml = '<span class="badge badge-light-secondary"><i class="fa-solid fa-image-slash"></i> N/A</span>';
                                            if (!empty($screenshot)) { $picHtml = '<a href="advanceFile/'.$screenshot.'" target="_blank" class="d-inline-flex align-items-center"><img src="advanceFile/'.$screenshot.'" alt="Screenshot" style="height:45px;width:45px;object-fit:cover;border-radius:8px;border:2px solid #fff;"><i class="fa-solid fa-magnifying-glass-plus ml-1 text-primary"></i></a>'; }
                                            echo "<tr>
                                                    <td><i class='fa-regular fa-calendar text-muted mr-1'></i> {$advDate}</td>
                                                    <td class='text-center'><span class='badge badge-light-primary' style='font-size:0.9rem;'>&#8377;".number_format(round($originalAmount))."</span></td>
                                                    <td class='text-center'><span class='badge badge-light-warning' style='font-size:0.9rem;'>&#8377;".number_format(round($adjustedAmount))."</span></td>
                                                    <td class='text-center'><span class='badge badge-light-danger font-weight-bold' style='font-size:0.9rem;'>&#8377;".number_format(round($pendingAmount))."</span></td>
                                                    <td>{$purpose}</td><td>{$picHtml}</td></tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center py-4'><i class='fa-solid fa-folder-open text-muted fa-3x mb-1 opacity-50'></i><br><span class='text-muted font-weight-bold'>No advance pending to carry forward</span></td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-outline-secondary round px-4 font-weight-bold" data-dismiss="modal">Close Window</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Give Advance Modal -->
        <?php if (isset($_SESSION['userDataLenstaxCrm']['user_role']) && $_SESSION['userDataLenstaxCrm']['user_role'] == '1') { ?>
        <div class="modal fade modern-modal" id="giveAdvanceModal" tabindex="-1" role="dialog" aria-labelledby="giveAdvanceModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <form id="giveAdvanceForm" method="POST" enctype="multipart/form-data" style="width: 100%;">
                    <div class="modal-content">
                        <div class="modal-header btn-grad-9 text-white">
                            <h5 class="modal-title text-white" id="giveAdvanceModalLabel"><i class="fa-solid fa-hand-holding-dollar mr-1"></i> Give Advance to <?php echo htmlspecialchars($employeeName); ?></h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                            </button>
                        </div>
                        <div class="modal-body px-4 py-3">
                            <input type="hidden" name="adv_user_id" value="<?php echo $userId; ?>">
                            
                            <div class="form-group mb-3">
                                <label class="modern-label" for="adv_date"><i class="fa-regular fa-calendar-check text-primary mr-50"></i> Advance Date</label>
                                <input type="date" class="form-control modern-input" id="adv_date" name="adv_date" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="modern-label" for="adv_amount"><i class="fa-solid fa-indian-rupee-sign text-success mr-50"></i> Advance Amount</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0" style="border-radius: 8px 0 0 8px; border: 1px solid #e2e8f0;"><i class="fa-solid fa-money-bill-wave text-success"></i></span>
                                    </div>
                                    <input type="number" step="0.01" class="form-control modern-input border-left-0" style="border-radius: 0 8px 8px 0;" id="adv_amount" name="adv_amount" placeholder="e.g. 5000" required>
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="modern-label" for="adv_purpose"><i class="fa-solid fa-pen-to-square text-warning mr-50"></i> Purpose</label>
                                <textarea class="form-control modern-input" id="adv_purpose" name="adv_purpose" rows="3" placeholder="Enter the reason for advance..." required></textarea>
                            </div>
                            
                            <div class="form-group mb-1">
                                <label class="modern-label" for="adv_screenshot"><i class="fa-solid fa-image text-info mr-50"></i> Picture / Screenshot</label>
                                <div class="modern-file-upload p-2">
                                    <input type="file" class="form-control-file d-none" id="adv_screenshot" name="adv_screenshot" accept="image/*" onchange="document.getElementById('fileNameDisplay').textContent = this.files[0] ? this.files[0].name : 'No file chosen'">
                                    <label for="adv_screenshot" class="mb-0 w-100" style="cursor: pointer;">
                                        <i class="fa-solid fa-cloud-arrow-up fa-2x text-primary mb-1"></i>
                                        <p class="mb-0 text-muted" id="fileNameDisplay">Click to browse or drag & drop image</p>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between px-4 py-3">
                            <button type="button" class="btn btn-outline-secondary round font-weight-bold" data-dismiss="modal">Cancel</button>
                            <button type="button" onclick="giveAdvance();" class="btn btn-success btn-grad-13 round px-4 font-weight-bold shadow-sm" style="background-image: linear-gradient(to right, #11998e 0%, #38ef7d 51%, #11998e 100%); background-size: 200% auto; transition: 0.5s;"><i class="fa-solid fa-paper-plane mr-50"></i> Submit Advance</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php } ?>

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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                                <?php if ($isPayslipGenerated) { ?>
                                    <?php if ($salLenstax > 0) { ?>, { name: 'Lenstax Incentive', y: <?php echo $salLenstax; ?>, color: '#f9d423' }<?php } ?>
                                    <?php if ($salTicto > 0) { ?>, { name: 'Ticto Incentive', y: <?php echo $salTicto; ?>, color: '#00c8f8' }<?php } ?>
                                    <?php if ($salEvening > 0) { ?>, { name: 'EveningDesk Incentive', y: <?php echo $salEvening; ?>, color: '#32CD32' }<?php } ?>
                                <?php } else { ?>
                                    <?php if ($dmIncentiveTotal > 0) { ?>, { name: 'Incentive as DM', y: <?php echo $dmIncentiveTotal; ?>, color: '#f9d423' }<?php } ?>
                                    <?php if ($rmIncentiveTotal > 0) { ?>, { name: 'Incentive as RM', y: <?php echo $rmIncentiveTotal; ?>, color: '#00c8f8' }<?php } ?>
                                    <?php if ($otherIncentiveTotal > 0) { ?>, { name: 'Other Incentive', y: <?php echo $otherIncentiveTotal; ?>, color: '#32CD32' }<?php } ?>
                                <?php } ?>
                                <?php if ($carriedForwardFromLastMonth > 0) { ?>, { name: 'Carried Forward', y: <?php echo $carriedForwardFromLastMonth; ?>, color: '#1FA2FF' }<?php } ?>
                        ]
                    }]
                });

                $('#walletTable').DataTable({
                    "order": [[0, "desc"]],
                    "pageLength": 25
                });
            });

            function copyEmployeeUpiId() {
                var upiId = <?php echo json_encode($employeeUpiId); ?>;

                if (!upiId) {
                    Swal.fire('UPI ID Missing', 'UPI ID is not added for this employee.', 'warning');
                    return;
                }

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(upiId).then(function () {
                        Swal.fire({
                            icon: 'success',
                            title: 'Copied!',
                            text: 'UPI ID copied successfully.',
                            timer: 1300,
                            showConfirmButton: false
                        });
                    });
                } else {
                    var tempInput = document.createElement('input');
                    tempInput.value = upiId;
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    document.execCommand('copy');
                    document.body.removeChild(tempInput);

                    Swal.fire({
                        icon: 'success',
                        title: 'Copied!',
                        text: 'UPI ID copied successfully.',
                        timer: 1300,
                        showConfirmButton: false
                    });
                }
            }

            function giveAdvance() {
                var form = document.getElementById('giveAdvanceForm');
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }
                
                var formData = new FormData(form);
                formData.append('action', 'giveAdvance');
                
                var submitBtn = $(form).find('button[onclick="giveAdvance();"]');
                var originalBtnHtml = submitBtn.html();
                submitBtn.html('<span class="spinner-border spinner-border-sm mr-50" role="status" aria-hidden="true"></span> Submitting...').prop('disabled', true);
                
                $.ajax({
                    url: 'backendFilesFolders/manageEmployeeTransactionBackend',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        submitBtn.html(originalBtnHtml).prop('disabled', false);
                        if (response.trim() == '1') {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Advance given successfully.',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        } else {
                            Swal.fire('Error', 'Failed to give advance. Database error.', 'error');
                        }
                    },
                    error: function() {
                        submitBtn.html(originalBtnHtml).prop('disabled', false);
                        Swal.fire('Error', 'Network error. Could not reach backend.', 'error');
                    }
                });
            }

            function generatePayslip(userId, netToPay) {
                let hasPositivePay = (parseFloat(netToPay) > 0);
                Swal.fire({
                    title: 'Are you sure?',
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
                        Swal.fire({
                            title: 'Generating...',
                            allowOutsideClick: false,
                            didOpen: () => { Swal.showLoading(); }
                        });
                        $.ajax({
                            url: 'backendFilesFolders/manageEmployeeTransactionBackend',
                            type: 'POST',
                            data: { action: 'generatePayslip', user_id: userId, is_settled: isSettled },
                            success: function(response) {
                                if (response.trim() == '1') {
                                    Swal.fire('Success!', 'Payslip generated successfully.', 'success').then(() => { location.reload(); });
                                } else if (response.trim() == 'already_generated') {
                                    Swal.fire('Info', 'Payslip already generated for this month.', 'info');
                                } else {
                                    Swal.fire('Error', 'Failed to generate payslip. ' + response, 'error');
                                }
                            },
                            error: function() { Swal.fire('Error', 'Network error.', 'error'); }
                        });
                    }
                });
            }
        </script>
    </body>

    </html>
    <?php
}
?>