<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "")
{
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
}
else
{
    include 'base/databaseConnection.php';
    $mainPageName = "Due Master";
    $subPageName = "Employee Due Bill Details";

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
    
    $orgIdEnc = $_GET['org_id'] ?? '';
    $orgCondition = "";
    if (!empty($orgIdEnc)) {
        $orgId = $function->dataDecryption($orgIdEnc);
        $orgCondition = " AND organization_id = '$orgId' ";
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
                    <!-- Header Box -->
                    <div class="earning-box btn-grad-9 p-2 mb-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="text-white mb-0"><i class="fa-solid fa-user-tie"></i>
                                    <?php echo htmlspecialchars($employeeName); ?></h2>
                                <p class="text-white opacity-75 mb-0">Due Bill Details</p>
                            </div>
                            <i class="fa-solid fa-file-invoice-dollar fa-3x opacity-25 blinking-text"></i>
                        </div>
                    </div>

                    <!-- Due Bill Details Table -->
                    <div class="row align-items-stretch mt-3">
                        <div class="col-12 d-flex mb-3">
                            <div class="earning-box w-100 d-flex flex-column mb-0">
                                <div class="earning-box-header btn-grad-1" style="border-radius: 14px 14px 0 0;">
                                    <i class="fa-solid fa-list"></i> Due Bills
                                </div>
                                <div class="card-content bg-white text-dark"
                                    style="border-radius: 0 0 14px 14px; color: black !important;">
                                    <div class="card-body card-dashboard">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped mb-0 text-center"
                                                id="dueBillTable">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th class="text-left">Organization</th>
                                                        <th>Transaction Date</th>
                                                        <th>Transaction ID</th>
                                                        <th class="text-left">Details</th>
                                                        <th>Debit (Total Amount)</th>
                                                        <th>Credit (Paid Amount)</th>
                                                        <th>Balance Due</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $counter = 1;
                                                    $totalDueAll = 0;
                                                    $selectOrg = mysqli_query($conn,"SELECT * FROM organization_master WHERE '".$userId."' IN (dedicated_manager, relationship_manager) and status = '1' $orgCondition");
                                                    while($rowOrg = mysqli_fetch_array($selectOrg))
                                                    {
                                                        $orgId = $rowOrg['organization_id'];
                                                        $obDue = ($rowOrg['opening_balance'] ?? 0) - ($rowOrg['deducted_amount'] ?? 0);
                                                        if ($obDue > 0) {
                                                            $totalDueAll += $obDue;
                                                            ?>
                                                            <tr>
                                                                <td class="align-middle"><?php echo $counter++; ?></td>
                                                                <td class="align-middle font-weight-bold text-left">
                                                                    <a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrg['organization_id']); ?>" target="_blank" class="text-dark">
                                                                        <?php echo htmlspecialchars($rowOrg['organization_name']); ?><br>
                                                                        <small class="text-primary">[ LENS<?php echo $rowOrg['organization_id']; ?> ]</small>
                                                                    </a>
                                                                </td>
                                                                <td class="align-middle text-left">-</td>
                                                                <td class="align-middle">Opening Balance</td>
                                                                <td class="align-middle text-left">Opening Balance</td>
                                                                <td class="align-middle font-weight-bold text-dark">₹<?php echo number_format($rowOrg['opening_balance'], 2); ?></td>
                                                                <td class="align-middle font-weight-bold text-success">₹<?php echo number_format($rowOrg['deducted_amount'], 2); ?></td>
                                                                <td class="align-middle font-weight-bold text-danger">₹<?php echo number_format($obDue, 2); ?></td>
                                                            </tr>
                                                            <?php
                                                        }

                                                        $selectStatement = mysqli_query($conn, "select * from organization_ledger_statement where organization_id='" . $orgId . "' order by transaction_date ASC, transaction_id ASC");
                                                        while ($rowStatement = mysqli_fetch_array($selectStatement)) {
                                                            if ($rowStatement['transaction_type'] != "Payment" && $rowStatement['transaction_type'] != "Cash Receive" && $rowStatement['transaction_type'] != "Forfeit Amount") {
                                                                $debitAmount = $rowStatement['debit_amount'] ?? 0;
                                                                
                                                                $paymentDetails = mysqli_query($conn, "select * from payment_details where transaction_type='" . $rowStatement['transaction_type'] . "' and transaction_id='" . $rowStatement['transaction_id'] . "' and organization_id='" . $orgId . "'");
                                                                $rowPaymentDetails = mysqli_fetch_array($paymentDetails);
                                                                
                                                                $tottalPaidPayment = ($rowPaymentDetails['paid_professional_fees'] ?? 0) + ($rowPaymentDetails['paid_govt_fees'] ?? 0) + ($rowPaymentDetails['paid_other_fees'] ?? 0);
                                                                $creditAmount1 = $debitAmount - $tottalPaidPayment;
                                                                
                                                                if ($creditAmount1 > 0) {
                                                                    $details = "";
                                                                    if($rowStatement['transaction_type']=="Service")
                                                                    {
                                                                        $selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$rowStatement['transaction_id']."'");
                                                                        $rowServiceLog = mysqli_fetch_array($selectServiceLog);
                                                                        $selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
                                                                        $rowServiceName = mysqli_fetch_array($selectServiceName);
                                                                        $details = "Service Name : ".$rowServiceName['service_name']."<br>Period : ".$rowServiceLog['for_period']."<br>Particuler : ".$rowServiceLog['perticuler_details'];
                                                                    }
                                                                    else
                                                                    {
                                                                        $selectOrderMaster = mysqli_query($conn,"select * from order_product_details where id='".$rowStatement['transaction_id']."'");
                                                                        $rowOrderMaster = mysqli_fetch_array($selectOrderMaster);
                                                                        $selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$rowOrderMaster['product_id']."'");
                                                                        $rowProductName = mysqli_fetch_array($selectProductName);
                                                                        $details = "Product Name : ".$rowProductName['product_name']."<br>Particuler : ".$rowOrderMaster['perticuler_details'];
                                                                    }

                                                                    $totalDueAll += $creditAmount1;
                                                                    ?>
                                                                    <tr>
                                                                        <td class="align-middle"><?php echo $counter++; ?></td>
                                                                        <td class="align-middle font-weight-bold text-left">
                                                                            <a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($rowOrg['organization_id']); ?>" target="_blank" class="text-dark">
                                                                                <?php echo htmlspecialchars($rowOrg['organization_name']); ?><br>
                                                                                <small class="text-primary">[ LENS<?php echo $rowOrg['organization_id']; ?> ]</small>
                                                                            </a>
                                                                        </td>
                                                                        <td class="align-middle text-left"><?php echo $rowStatement['transaction_date']; ?></td>
                                                                        <td class="align-middle">
                                                                            <a href="singleDueBill?value=<?php echo $function->dataEncryption($rowStatement['transaction_type'] . "~" . $rowStatement['transaction_id']); ?>" target="_blank"><?php echo $rowStatement['transaction_id'];?></a>
                                                                        </td>
                                                                        <td class="align-middle text-left"><?php echo $details; ?></td>
                                                                        <td class="align-middle font-weight-bold text-dark">₹<?php echo number_format($debitAmount, 2); ?></td>
                                                                        <td class="align-middle font-weight-bold text-success">₹<?php echo number_format($tottalPaidPayment, 2); ?></td>
                                                                        <td class="align-middle font-weight-bold text-danger">₹<?php echo number_format($creditAmount1, 2); ?></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                                <tfoot class="thead-light">
                                                    <tr>
                                                        <th colspan="7" class="text-right font-weight-bold" style="font-size: 1.1em; color: #000;">Total Outstanding Balance:</th>
                                                        <th class="font-weight-bold text-danger" style="font-size: 1.2em;">₹<?php echo number_format($totalDueAll, 2); ?></th>
                                                    </tr>
                                                </tfoot>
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

                $('#dueBillTable').DataTable({
                    "order": [[0, "asc"]],
                    "pageLength": 25
                });
            });
        </script>
    </body>

    </html>
    <?php
}
?>