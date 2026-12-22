<?php
ob_start();
session_start();

// 1. Connect to Lenstax for the Session and UI Shell
include 'base/databaseConnection.php';

if (isset($_SESSION['userDataLenstaxCrm']['user_id']) && $_SESSION['userDataLenstaxCrm']['user_id'] != "") {
    if (isset($_GET['userId']) && $_GET['userId'] != "") {

        // 2. Secondary Connection: Connect to Purifylooks for the Data
        $purifyServer = "localhost";
        $purifyUser = "purifylooksuser_db_user";
        $purifyPass = "fI1mn8i)Oz7jfvbn@#$%^&#$%^&3456789";
        $purifyDb = "purifylooksuser_db";
        $purifyConn = mysqli_connect($purifyServer, $purifyUser, $purifyPass, $purifyDb);

        if (!$purifyConn) {
            die("Purifylooks Database Connection Failed.");
        }

        // Fetch actual table names dynamically to avoid any mismatches causing 0 values
        $tables = [];
        $qTables = mysqli_query($purifyConn, "SHOW TABLES");
        if ($qTables) {
            while ($row = mysqli_fetch_row($qTables)) {
                $tables[] = $row[0];
            }
        }

        $masterUserDetailsTbl = in_array('master_user_details', $tables) ? 'master_user_details' : 'master_user_table';
        $invoiceDetailsTbl = in_array('invoice_details', $tables) ? 'invoice_details' : 'invoice_details_table';
        $userIncentiveTblDetails = in_array('user_incentive_details', $tables) ? 'user_incentive_details' : 'user_incentive_table';
        $emsTransactionTblDetails = in_array('ems_transaction_details', $tables) ? 'ems_transaction_details' : 'ems_transaction_table';

        $invoicePaymentDetailsTbl = 'invoice_payments_details';
        if (!in_array('invoice_payments_details', $tables)) {
            $invoicePaymentDetailsTbl = in_array('invoice_payment_table', $tables) ? 'invoice_payment_table' : 'invoice_payment_details_table';
        }

        // Fix spaces converted from plus signs in URL and Decrypt using Lenstax Function
        $rawUserId = str_replace(' ', '+', $_GET['userId']);
        $userId = mysqli_real_escape_string($purifyConn, $function->dataDecryption($rawUserId));

        // Fetch dynamic user name from Purifylooks
        $resUser = mysqli_query($purifyConn, "SELECT name, basic_amount,upi_id FROM $masterUserDetailsTbl WHERE user_id = '$userId'");
        $userName = 'Employee';
        $basicSalary = 0;
        if ($resUser && mysqli_num_rows($resUser) > 0) {
            $userData = mysqli_fetch_assoc($resUser);
            $userName = $userData['name'] ?? 'Employee';
            $basicSalary = (float) ($userData['basic_amount'] ?? 0);
            $upiId = $userData['upi_id'] ?? '';
        }

        // Dynamic UPI QR data
        $upiQrData = '';
        $upiQrImage = '';
        if ($upiId != '') {
            // Sanitize payee name for UPI string
            $upiPayeeName = trim(preg_replace('/\s+/', ' ', $userName));
            $upiQrData = 'upi://pay?pa=' . rawurlencode($upiId) . '&pn=' . rawurlencode($upiPayeeName) . '&cu=INR';
            $upiQrImage = 'https://api.qrserver.com/v1/create-qr-code/?size=350x350&margin=12&data=' . urlencode($upiQrData);
        }

        $mainPageName = "Purifylooks Employee Earning";
        $subPageName = "Earning Details of " . $userName;

        $fromDateFull = date('Y-m-01 00:00:00');
        $toDateFull = date('Y-m-t 23:59:59');

        // Purifylooks queries using $purifyConn
        $queryMainStylist = "SELECT COUNT(DISTINCT invoice_id) as cnt FROM $invoiceDetailsTbl WHERE stylist_id = '$userId' AND status != '2' AND created_date_time BETWEEN '$fromDateFull' AND '$toDateFull'";
        $resMainStylist = mysqli_query($purifyConn, $queryMainStylist);
        $mainStylistCount = 0;
        if ($resMainStylist) {
            $rowMainStylist = mysqli_fetch_assoc($resMainStylist);
            $mainStylistCount = $rowMainStylist['cnt'] ?? 0;
        }

        $queryHelper = "SELECT COUNT(DISTINCT invoice_id) as cnt FROM $invoiceDetailsTbl WHERE junior_stylist_id = '$userId' AND status != '2' AND created_date_time BETWEEN '$fromDateFull' AND '$toDateFull'";
        $resHelper = mysqli_query($purifyConn, $queryHelper);
        $helperCount = 0;
        if ($resHelper) {
            $rowHelper = mysqli_fetch_assoc($resHelper);
            $helperCount = $rowHelper['cnt'] ?? 0;
        }

        $queryIncentive = "SELECT SUM(inc_amount) AS total_incentive FROM (SELECT MAX(incentive_amount) AS inc_amount FROM $userIncentiveTblDetails WHERE user_id = '$userId' AND transaction_approval = '1' AND created_date_time BETWEEN '$fromDateFull' AND '$toDateFull' GROUP BY invoice_id) AS temp";
        $resIncentive = mysqli_query($purifyConn, $queryIncentive);
        $totalIncentive = 0;
        if ($resIncentive) {
            $rowIncentive = mysqli_fetch_assoc($resIncentive);
            $totalIncentive = (float) ($rowIncentive['total_incentive'] ?? 0);
        }

        $queryAdvance = "SELECT SUM(transaction_amount) as total_advance FROM $emsTransactionTblDetails WHERE user_id = '$userId' AND transaction_type = 'Advance' AND created_date_time BETWEEN '$fromDateFull' AND '$toDateFull'";
        $resAdvance = mysqli_query($purifyConn, $queryAdvance);
        $totalAdvance = 0;
        if ($resAdvance) {
            $rowAdvance = mysqli_fetch_assoc($resAdvance);
            $totalAdvance = (float) ($rowAdvance['total_advance'] ?? 0);
        }

        $queryAdjusted = "SELECT SUM(transaction_amount) as total_adjusted FROM $emsTransactionTblDetails WHERE user_id = '$userId' AND transaction_type = 'Advance' AND adjust_with_salary = '1' AND created_date_time BETWEEN '$fromDateFull' AND '$toDateFull'";
        $resAdjusted = mysqli_query($purifyConn, $queryAdjusted);
        $totalAdjusted = 0;
        if ($resAdjusted) {
            $rowAdjusted = mysqli_fetch_assoc($resAdjusted);
            $totalAdjusted = (float) ($rowAdjusted['total_adjusted'] ?? 0);
        }

        $queryIncentiveUnlocked = "SELECT SUM(inc_amount) AS total_unlocked FROM (SELECT MAX(incentive_amount) AS inc_amount FROM $userIncentiveTblDetails WHERE user_id = '$userId' AND transaction_approval = '1' AND incentive_lock = '0' GROUP BY invoice_id) AS temp";
        $resIncentiveUnlocked = mysqli_query($purifyConn, $queryIncentiveUnlocked);
        $totalIncentiveUnlocked = 0;
        if ($resIncentiveUnlocked) {
            $rowIncentiveUnlocked = mysqli_fetch_assoc($resIncentiveUnlocked);
            $totalIncentiveUnlocked = (float) ($rowIncentiveUnlocked['total_unlocked'] ?? 0);
        }

        $queryIncentiveLocked = "SELECT SUM(inc_amount) as total_locked FROM (SELECT DISTINCT invoice_id, incentive_amount AS inc_amount FROM $userIncentiveTblDetails WHERE user_id = '$userId' AND transaction_approval = '1' AND incentive_lock = '1' AND incentive_lock_date_time BETWEEN '$fromDateFull' AND '$toDateFull') as temp";
        $resIncentiveLocked = mysqli_query($purifyConn, $queryIncentiveLocked);
        $totalIncentiveLocked = 0;
        if ($resIncentiveLocked) {
            $rowIncentiveLocked = mysqli_fetch_assoc($resIncentiveLocked);
            $totalIncentiveLocked = (float) ($rowIncentiveLocked['total_locked'] ?? 0);
        }

        // Fetch previous month due (unlocked) incentive
        $prevMonthStart = date('Y-m-01 00:00:00', strtotime('first day of last month'));
        $prevMonthEnd = date('Y-m-t 23:59:59', strtotime('last day of last month'));
        $queryPrevDue = "SELECT SUM(inc_amount) AS total_prev_due FROM (SELECT MAX(incentive_amount) AS inc_amount FROM $userIncentiveTblDetails WHERE user_id = '$userId' AND transaction_approval = '1' AND incentive_lock = '0' AND created_date_time BETWEEN '$prevMonthStart' AND '$prevMonthEnd' GROUP BY invoice_id) AS temp";
        $resPrevDue = mysqli_query($purifyConn, $queryPrevDue);
        $prevMonthDueIncentive = 0;
        if ($resPrevDue) {
            $rowPrevDue = mysqli_fetch_assoc($resPrevDue);
            $prevMonthDueIncentive = (float) ($rowPrevDue['total_prev_due'] ?? 0);
        }

        $queryBusiness = "SELECT SUM(total_invoice_amount) as total_business FROM $invoicePaymentDetailsTbl WHERE invoice_id IN (SELECT DISTINCT invoice_id FROM $userIncentiveTblDetails WHERE user_id = '$userId' AND transaction_approval = '1' AND created_date_time BETWEEN '$fromDateFull' AND '$toDateFull') AND invoice_id IN (SELECT DISTINCT invoice_id FROM $invoiceDetailsTbl WHERE stylist_id = '$userId')";
        $resBusiness = mysqli_query($purifyConn, $queryBusiness);
        $totalBusiness = 0;
        $businessError = "";
        if ($resBusiness) {
            $rowBusiness = mysqli_fetch_assoc($resBusiness);
            $totalBusiness = (float) ($rowBusiness['total_business'] ?? 0);
        } else {
            $businessError = mysqli_error($purifyConn);
        }

        // Fetch Carry Forward (Arrear) amount
        $currentMonthYear = date('F Y');
        $nextMonthYear = date('F Y', strtotime('+1 month'));
        $queryArrear = "SELECT SUM(transaction_amount) as total_arrear FROM $emsTransactionTblDetails WHERE user_id = '$userId' AND transaction_type = 'Carry Forward' AND (target_month = '$currentMonthYear' OR (adjust_with_salary = '0' AND (target_month != '$nextMonthYear' OR target_month IS NULL)))";
        $resArrear = mysqli_query($purifyConn, $queryArrear);
        $totalArrear = 0;
        if ($resArrear) {
            $rowArrear = mysqli_fetch_assoc($resArrear);
            $totalArrear = (float) ($rowArrear['total_arrear'] ?? 0);
        }

        $totalIncentiveForSalary = round($totalIncentiveUnlocked) + round($totalIncentiveLocked); // Already rounded
        $overallEarning = round($basicSalary + $totalIncentiveForSalary + $totalArrear);
        $needToPay = round($overallEarning - $totalAdvance);
        ?>
        <!DOCTYPE html>
        <html class="loading" lang="en" data-textdirection="ltr">

        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
            <title><?php echo $subPageName; ?></title>
            <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
            <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
            <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
            <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
            <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/charts/apexcharts.css">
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
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>
            <style>
                body {
                    background-color: #ebf0f7;
                    font-family: 'Montserrat', sans-serif;
                }

                /* Modern Hero Card */
                .hero-card {
                    background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
                    background-size: 400% 400%;
                    animation: gradientBG 10s ease infinite;
                    color: white;
                    border-radius: 15px;
                    border: none;
                    padding: 1.25rem 1.5rem;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
                }

                @keyframes gradientBG {
                    0% {
                        background-position: 0% 50%;
                    }

                    50% {
                        background-position: 100% 50%;
                    }

                    100% {
                        background-position: 0% 50%;
                    }
                }

                .hero-card h1 {
                    font-weight: 700;
                    font-size: 1.8rem;
                    color: white;
                }

                .hero-card .payable-badge {
                    background: rgba(0, 0, 0, 0.25);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    padding: 8px 15px;
                    border-radius: 10px;
                    backdrop-filter: blur(10px);
                }

                /* Clean Stat Boxes */
                .stat-box {
                    border-radius: 15px;
                    border: none;
                    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
                    transition: all 0.3s ease;
                    padding: 1rem 1.25rem;
                    display: flex;
                    flex-direction: column;
                    position: relative;
                    overflow: hidden;
                    color: white;
                }

                .stat-box:hover {
                    transform: translateY(-6px) scale(1.02);
                    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
                }

                .stat-box .bg-icon {
                    position: absolute;
                    right: -10%;
                    bottom: -10%;
                    font-size: 6rem;
                    opacity: 0.15;
                    transform: rotate(-15deg);
                    transition: all 0.4s ease;
                }

                .stat-box:hover .bg-icon {
                    transform: rotate(0deg) scale(1.2);
                    opacity: 0.25;
                }

                /* Colors */
                .card-grad-1 {
                    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
                }

                /* Cyan/Blue */
                .card-grad-2 {
                    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                }

                /* Green */
                .card-grad-3 {
                    background: linear-gradient(135deg, #FF512F 0%, #DD2476 100%);
                }

                /* Orange/Pink */
                .card-grad-4 {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                }

                /* Purple */
                .card-grad-5 {
                    background: linear-gradient(135deg, #ff0844 0%, #ffb199 100%);
                }

                /* Red/Peach */
                .card-grad-6 {
                    background: linear-gradient(135deg, #b224ef 0%, #7579ff 100%);
                }

                /* Violet/Blue */
                .card-grad-7 {
                    background: linear-gradient(135deg, #F09819 0%, #EDDE5D 100%);
                }

                /* Orange/Yellow */
                .card-grad-8 {
                    background: linear-gradient(135deg, #cc2b5e 0%, #753a88 100%);
                }

                /* Magenta/Purple */

                .stat-box h3 {
                    font-weight: 800;
                    margin: 0;
                    font-size: 1.4rem;
                    color: white;
                    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                    z-index: 1;
                }

                .stat-box p {
                    margin: 0 0 3px 0;
                    color: rgba(255, 255, 255, 0.9);
                    font-size: 0.75rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    z-index: 1;
                }

                /* Content Cards */
                .table-card {
                    background: white;
                    border-radius: 15px;
                    border: none;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
                    overflow: hidden;
                }

                .table-card .card-header {
                    background: #1E1E2D;
                    border-bottom: none;
                    padding: 1rem 1.25rem;
                }

                .table-card .card-title {
                    font-weight: 700;
                    color: white;
                    font-size: 1.1rem;
                }

                .custom-table td {
                    border-bottom: 1px solid #f1f5f9;
                    padding: 0.6rem 1.25rem;
                    color: #334155;
                    font-weight: 500;
                    vertical-align: middle;
                    font-size: 0.9rem;
                }

                .custom-table tr:last-child td {
                    border-bottom: none;
                }
            </style>
        </head>
        <style>
            /* =========================================================
                        UPI QR CODE & MODAL STYLING - CHINSURAH BRANCH
                    ========================================================= */
            .hero-actions-wrapper {
                display: flex;
                align-items: center;
                gap: 1.25rem;
            }

            .upi-purple-card {
                width: 120px !important;
                min-height: 150px !important;
                border-radius: 18px !important;
                padding: 10px 9px !important;
                /* background: linear-gradient(145deg, rgba(124, 45, 255, 0.85), rgba(168, 85, 247, 0.88), rgba(109, 40, 217, 0.85)) !important; */
                border: 1px solid rgba(255, 255, 255, 0.35) !important;
                box-shadow: 0 12px 26px rgba(88, 28, 135, 0.35) !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
                text-align: center !important;
                transition: all 0.25s ease !important;
                backdrop-filter: blur(5px);
            }

            .upi-purple-card:hover {
                transform: translateY(-4px) scale(1.03) !important;
                box-shadow: 0 16px 34px rgba(88, 28, 135, 0.48) !important;
            }

            .upi-purple-qr-box {
                width: 80px !important;
                height: 80px !important;
                border-radius: 15px !important;
                background: rgba(255, 255, 255, 0.92) !important;
                padding: 6px !important;
                overflow: hidden !important;
                position: relative !important;
                box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.5), 0 8px 18px rgba(0, 0, 0, 0.18) !important;
            }

            .upi-purple-qr-box img {
                width: 100% !important;
                height: 100% !important;
                object-fit: cover !important;
                border-radius: 10px !important;
                filter: blur(2.3px) grayscale(15%) !important;
                opacity: 0.75 !important;
            }

            .upi-click-text {
                position: absolute !important;
                inset: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                color: #ffffff !important;
                font-size: 13px !important;
                font-weight: 900 !important;
                letter-spacing: 0.5px !important;
                text-shadow: 0 2px 7px rgba(0, 0, 0, 0.75) !important;
                z-index: 2 !important;
            }

            .upi-purple-title {
                margin-top: 8px !important;
                color: #ffffff !important;
                font-size: 13px !important;
                font-weight: 900 !important;
                line-height: 1.1 !important;
                letter-spacing: 0.3px !important;
            }

            .upi-purple-title i {
                font-size: 12px !important;
                margin-right: 3px !important;
            }

            .upi-purple-id {
                margin-top: 3px !important;
                color: #ffffff !important;
                font-size: 11px !important;
                font-weight: 900 !important;
                line-height: 1.15 !important;
                max-width: 125px !important;
                word-break: break-all !important;
                opacity: 0.96 !important;
            }

            .upi-qr-modal .modal-dialog {
                max-width: 430px;
            }

            .upi-qr-modal .modal-content {
                border: none;
                border-radius: 26px;
                overflow: hidden;
                box-shadow: 0 28px 75px rgba(15, 23, 42, 0.45);
                background: #ffffff;
            }

            .upi-qr-modal .modal-header {
                border: none;
                padding: 18px 20px;
                background: linear-gradient(135deg, #4c1d95, #2563eb, #06b6d4);
                color: #ffffff;
            }

            .upi-qr-modal .modal-title {
                color: #ffffff;
                font-size: 18px;
                font-weight: 900;
                display: flex;
                align-items: center;
                gap: 9px;
            }

            .upi-qr-modal .close {
                color: #ffffff;
                opacity: 1;
                text-shadow: none;
                outline: none;
            }

            .upi-qr-modal-body {
                padding: 24px 20px 22px;
                background: linear-gradient(135deg, #f8fafc, #eef2ff, #ecfeff);
                text-align: center;
            }

            .upi-qr-clear-box {
                width: 285px;
                height: 285px;
                max-width: 100%;
                margin: 0 auto 18px;
                border-radius: 24px;
                background: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 16px;
                box-shadow: 0 20px 45px rgba(37, 99, 235, 0.22);
                border: 1px solid #dbeafe;
            }

            .upi-qr-clear-box img {
                width: 100%;
                height: 100%;
                object-fit: contain;
            }

            .upi-id-display {
                border-radius: 18px;
                background: #ffffff;
                border: 1px solid #bfdbfe;
                padding: 13px 14px;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
                margin-bottom: 14px;
            }

            .upi-id-display span {
                display: block;
                color: #475569;
                font-size: 11px;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: 0.4px;
                margin-bottom: 3px;
            }

            .upi-id-display strong {
                display: block;
                color: #0f172a;
                font-size: 16px;
                font-weight: 900;
                word-break: break-word;
            }

            .upi-copy-btn {
                border: none;
                border-radius: 999px;
                padding: 10px 20px;
                color: #ffffff !important;
                font-weight: 900;
                background: linear-gradient(135deg, #16a34a, #22c55e, #06b6d4);
                box-shadow: 0 12px 26px rgba(34, 197, 94, 0.28);
                transition: all 0.25s ease;
            }

            .upi-copy-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 16px 32px rgba(34, 197, 94, 0.35);
            }

            #upiIdText{
                color: #0f172a !important;
            }

            .modal-header .close{
                margin: 0rem 0rem 0rem auto;
            }

            .modal .modal-header .close{
                background: #626262 !important;
            }

            @media (max-width: 767px) {
                .hero-card .d-flex.justify-content-between {
                    flex-direction: column;
                    align-items: flex-start !important;
                }

                .hero-actions-wrapper {
                    width: 100%;
                    justify-content: space-between;
                    margin-top: 1rem;
                }

                .upi-purple-card {
                    width: 110px !important;
                    min-height: 120px !important;
                    padding: 8px;
                }

                .upi-purple-qr-box {
                    width: 70px !important;
                    height: 70px !important;
                }

                .upi-purple-title {
                    font-size: 12px !important;
                }

                .upi-purple-id {
                    font-size: 9px !important;
                }

                .upi-qr-modal .modal-dialog {
                    margin: 10px;
                }

                .upi-qr-clear-box {
                    width: 240px;
                    height: 240px;
                }
            }
        </style>

        <body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click"
            data-menu="vertical-menu-modern" data-col="2-columns">

            <!-- Lenstax UI Shell -->
            <?php include 'base/header.php'; ?>
            <?php include 'base/menubar.php'; ?>

            <div class="app-content content">
                <div class="content-overlay"></div>
                <div class="header-navbar-shadow"></div>
                <div class="content-wrapper">
                    <?php include 'base/breadcrumb.php'; ?>

                    <div class="content-body">
                        <!-- Hero Section -->
                        <div class="hero-card mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div
                                        style="background: rgba(255,255,255,0.2); width: 55px; height: 55px; font-size: 1.8rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.4);">
                                        <i class="fa-solid fa-user-tie text-white"></i>
                                    </div>
                                    <div class="ml-2">
                                        <h1 class="mb-0"><?php echo $userName; ?></h1>
                                        <p class="mb-0" style="opacity: 0.85;">Earnings Dashboard • <?php echo date('F Y'); ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="hero-actions-wrapper">
                                    <div class="payable-badge text-right">
                                        <p class="mb-0 text-warning"
                                            style="font-size: 0.85rem; text-transform: uppercase; font-weight: 800; letter-spacing: 1px;">
                                            Net Payable</p>
                                        <h2 class="mb-0 text-white"
                                            style="font-weight: 800; text-shadow: 0 2px 5px rgba(0,0,0,0.3);">₹
                                            <?php echo number_format($needToPay); ?></h2>
                                    </div>
                                    <?php if ($upiId != '' && $upiQrImage != '') { ?>
                                        <div class="upi-purple-card" data-toggle="modal" data-target="#upiQrModal"
                                            title="Click to open clear UPI QR">
                                            <div class="upi-purple-qr-box">
                                                <img src="<?php echo htmlspecialchars($upiQrImage, ENT_QUOTES); ?>" alt="UPI QR">
                                                <div class="upi-click-text">CLICK</div>
                                            </div>
                                            <div class="upi-purple-title">
                                                <i class="fa-solid fa-qrcode"></i> UPI QR
                                            </div>
                                            <div class="upi-purple-id">
                                                <?php echo htmlspecialchars($upiId, ENT_QUOTES); ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-1 font-weight-bold text-uppercase"
                            style="color: #495057; letter-spacing: 1px; font-size: 0.85rem;"><i
                                class="fa-solid fa-chart-line text-primary mr-50"></i> Financial Overview</h5>
                        <div class="row match-height">
                            <div class="col-xl-3 col-md-6 col-sm-6 mb-2">
                                <div class="stat-box card-grad-1">
                                    <i class="fa-solid fa-money-bill-wave bg-icon"></i>
                                    <p>Basic Salary</p>
                                    <h3>₹ <?php echo number_format($basicSalary); ?></h3>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 col-sm-6 mb-2">
                                <div class="stat-box card-grad-2">
                                    <i class="fa-solid fa-gift bg-icon"></i>
                                    <p>Total Incentives</p>
                                    <h3>₹ <?php echo number_format($totalIncentive); ?></h3>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 col-sm-6 mb-2">
                                <div class="stat-box card-grad-3">
                                    <i class="fa-solid fa-hand-holding-dollar bg-icon"></i>
                                    <p>Advance Deducted</p>
                                    <h3>₹ <?php echo number_format($totalAdvance); ?></h3>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 col-sm-6 mb-2">
                                <div class="stat-box card-grad-4">
                                    <i class="fa-solid fa-wallet bg-icon"></i>
                                    <p>Overall Earning</p>
                                    <h3>₹ <?php echo number_format($overallEarning); ?></h3>
                                </div>
                            </div>
                        </div>

                        <h5 class="mb-1 mt-1 font-weight-bold text-uppercase"
                            style="color: #495057; letter-spacing: 1px; font-size: 0.85rem;"><i
                                class="fa-solid fa-briefcase text-warning mr-50"></i> Work Performance</h5>
                        <div class="row match-height">
                            <div class="col-xl-3 col-md-6 col-sm-6 mb-2">
                                <div class="stat-box card-grad-5">
                                    <i class="fa-solid fa-scissors bg-icon"></i>
                                    <p>Main Stylist Work</p>
                                    <h3><?php echo $mainStylistCount; ?></h3>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 col-sm-6 mb-2">
                                <div class="stat-box card-grad-6">
                                    <i class="fa-solid fa-hands-helping bg-icon"></i>
                                    <p>Helper Work</p>
                                    <h3><?php echo $helperCount; ?></h3>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 col-sm-6 mb-2">
                                <div class="stat-box card-grad-7">
                                    <i class="fa-solid fa-building-columns bg-icon"></i>
                                    <p title="Total Business Given to Company this month">Total Business Given</p>
                                    <h3>₹ <?php echo number_format($totalBusiness); ?></h3>
                                    <?php if (!empty($businessError)) { ?>
                                        <small class="text-warning" style="font-size: 10px; line-height: 1.1; margin-top: 5px;">Err:
                                            <?php echo htmlspecialchars($businessError); ?></small>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 col-sm-6 mb-2">
                                <div class="stat-box card-grad-8">
                                    <i class="fa-solid fa-scale-balanced bg-icon"></i>
                                    <p>Advance Adjusted</p>
                                    <h3>₹ <?php echo number_format($totalAdjusted); ?></h3>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-7 mb-2">
                                <div class="table-card h-100">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0"><i class="fa-solid fa-chart-pie mr-50 text-info"></i>
                                            Earnings Breakdown Analysis</h4>
                                    </div>
                                    <div class="card-body p-2 d-flex align-items-center justify-content-center">
                                        <div id="earning-pie-chart" class="w-100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 mb-2">
                                <div class="table-card h-100">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0"><i class="fa-solid fa-receipt mr-50 text-warning"></i>
                                            Summary</h4>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table custom-table w-100 mb-0">
                                            <tbody>
                                                <tr>
                                                    <td>Basic Salary</td>
                                                    <td class="text-right font-weight-bold" style="color: #4facfe;">₹
                                                        <?php echo number_format($basicSalary); ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Total Incentives</td>
                                                    <td class="text-right font-weight-bold" style="color: #11998e;">+ ₹
                                                        <?php echo number_format($totalIncentive); ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Carry Forward (Arrear)</td>
                                                    <td class="text-right font-weight-bold" style="color: #F09819;">+ ₹
                                                        <?php echo number_format($totalArrear); ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Previous Month Due Incentive</td>
                                                    <td class="text-right font-weight-bold" style="color: #11998e;">+ ₹
                                                        <?php echo number_format($prevMonthDueIncentive); ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Unlocked Incentives</td>
                                                    <td class="text-right font-weight-bold" style="color: #11998e;">+ ₹
                                                        <?php echo number_format($totalIncentiveUnlocked); ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Advance Deducted</td>
                                                    <td class="text-right font-weight-bold" style="color: #ff0844;">- ₹
                                                        <?php echo number_format($totalAdvance); ?></td>
                                                </tr>
                                                <tr style="background: rgba(102, 126, 234, 0.1);">
                                                    <td class="font-weight-bold text-uppercase"
                                                        style="font-size: 1.05rem; color: #667eea; letter-spacing: 0.5px;">Net
                                                        Payable</td>
                                                    <td class="text-right font-weight-bolder"
                                                        style="font-size: 1.25rem; color: #667eea;">₹
                                                        <?php echo number_format($needToPay); ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- UPI QR Modal -->
            <div class="modal fade upi-qr-modal" id="upiQrModal" tabindex="-1" role="dialog" aria-labelledby="upiQrModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="upiQrModalLabel">
                                <i class="fa-solid fa-qrcode"></i> Employee UPI QR
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
                            </button>
                        </div>
                        <div class="upi-qr-modal-body">
                            <?php if ($upiId != '' && $upiQrImage != '') { ?>
                                <div class="upi-qr-clear-box">
                                    <img src="<?php echo htmlspecialchars($upiQrImage, ENT_QUOTES); ?>" alt="UPI QR Code">
                                </div>

                                <div class="upi-id-display">
                                    <span class="text-dark">UPI ID</span>
                                    <strong id="upiIdText"><?php echo htmlspecialchars($upiId, ENT_QUOTES); ?></strong>
                                </div>

                                <button type="button" class="btn upi-copy-btn" onclick="copyUpiId()">
                                    <i class="fa-solid fa-copy mr-50"></i> Copy UPI ID
                                </button>
                            <?php } else { ?>
                                <div class="p-3 text-center text-danger">
                                    <i class="fa-solid fa-triangle-exclamation fa-2x mb-1"></i><br>
                                    UPI ID is not available for this employee.
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidenav-overlay"></div>
            <div class="drag-target"></div>
            <?php include 'base/footer.php'; ?>
            <script src="app-assets/vendors/js/vendors.min.js"></script>
            <script src="app-assets/vendors/js/charts/apexcharts.min.js"></script>
            <script src="app-assets/js/core/app-menu.js"></script>
            <script src="app-assets/js/core/app.js"></script>
            <script>
                function copyUpiId() {
                    const upiId = document.getElementById('upiIdText').innerText;
                    navigator.clipboard.writeText(upiId).then(function () {
                        alert('UPI ID copied: ' + upiId);
                    }, function (err) {
                        alert('Failed to copy UPI ID.');
                    });
                }

                $(document).ready(function () {
                    var options = {
                        chart: { type: 'pie', height: 400 },
                        series: [<?php echo $basicSalary; ?>, <?php echo $totalIncentive; ?>],
                        labels: ['Basic Salary', 'Total Incentives'],
                        colors: ['#4facfe', '#28C76F'],
                        legend: { position: 'bottom' },
                        dataLabels: { enabled: true, formatter: function (val) { return val.toFixed(1) + "%" }, style: { fontSize: '14px', fontWeight: 'bold' } },
                        responsive: [{ breakpoint: 480, options: { chart: { width: 300 }, legend: { position: 'bottom' } } }]
                    };
                    var chart = new ApexCharts(document.querySelector("#earning-pie-chart"), options);
                    chart.render();
                });
            </script>
        </body>

        </html>
        <?php
    } else {
        echo "<script>alert('No Employee Selected.');window.close();</script>";
    }
} else {
    echo "<script>alert('You Need to LogIn Again.');location.href='index';</script>";
}
?>