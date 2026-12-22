<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    include 'base/databaseConnection.php';
    $mainPageName = "Due Master";
    $subPageName = "Employee Due Bills Summary";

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

    // Summary calculation logic
    $summaryData = [];
    $totalOpeningAll = 0;
    $totalDebitAll = 0;
    $totalCreditAll = 0;
    $totalDueAll = 0;

    $selectOrg = mysqli_query($conn, "SELECT * FROM organization_master WHERE '" . $userId . "' IN (dedicated_manager, relationship_manager) and status = '1'");
    while ($rowOrg = mysqli_fetch_array($selectOrg)) {
        $orgId = $rowOrg['organization_id'];
        $openingBalance = $rowOrg['opening_balance'] ?? 0;

        $qLedger = mysqli_query($conn, "SELECT SUM(debit_amount) as tot_deb, SUM(credit_amount) as tot_cred FROM organization_ledger_statement WHERE organization_id='$orgId'");
        $rLedger = mysqli_fetch_assoc($qLedger);
        $totDeb = $rLedger['tot_deb'] ?? 0;
        $totCred = $rLedger['tot_cred'] ?? 0;

        $totalDue = ($totDeb + $openingBalance) - $totCred;

        if ($totalDue > 0) {
            $summaryData[] = [
                'organization_id' => $orgId,
                'organization_name' => $rowOrg['organization_name'],
                'opening_balance' => $openingBalance,
                'tot_deb' => $totDeb,
                'tot_cred' => $totCred,
                'total_due' => $totalDue
            ];

            $totalOpeningAll += $openingBalance;
            $totalDebitAll += $totDeb;
            $totalCreditAll += $totCred;
            $totalDueAll += $totalDue;
        }
    }

    ?>
    <!DOCTYPE html>
    <html class="loading" lang="en" data-textdirection="ltr">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Employee Due Bills Summary | Lenstax</title>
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
        <link rel="stylesheet" type="text/css" href="assets/css/style.css">
        <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
        <style>
            .btn-grad-9 {
                background-image: linear-gradient(to right, #8E2DE2 0%, #4A00E0 51%, #8E2DE2 100%);
                color: white !important;
            }

            .btn-grad-1 {
                background-image: linear-gradient(to right, #314755 0%, #26a0da 51%, #314755 100%);
                color: white !important;
            }

            .earning-box {
                border-radius: 14px;
                overflow: hidden;
                box-shadow: 0 4px 24px 0 rgba(0, 0, 0, 0.1);
                margin-bottom: 2rem;
                border: 1px solid #4e4e4e59;
            }

            .earning-box-header {
                padding: 1.5rem;
                font-weight: 700;
                display: flex;
                align-items: center;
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

            .bg-white,
            .bg-white td {
                color: #000 !important;
            }

            .bg-white thead th {
                color: #334155 !important;
                border-bottom: 2px solid #cbd5e1 !important;
            }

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

            .org-link {
                text-decoration: none;
                color: #1e40af;
                font-weight: 600;
                transition: color 0.2s;
            }

            .total-due-highlight {
                font-size: 1.5rem;
                font-weight: 800;
                animation: coloring-blink 2s infinite;
            }

            .Organizations-with-Dues {
                font-size: 1.5rem;
            }

            @keyframes coloring-blink {
                /* 
                    0%,
                    100% {
                        color: #ffffff;
                    }

                    50% {
                        color: #ffeb3b;
                    } */

                /* High-visibility yellow blink */
            }

            .org-link:hover {
                color: #1e3a8a;
                text-decoration: underline;
            }

            .total-due-highlight .amount-value {
                color: #dc3545;
                font-size: 1.5rem !important;
                font-weight: 900 !important;
                /* Red color for the amount */
                /* No animation on this specific part, it will be static red */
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
                                <p class="text-white opacity-75 mb-0">Due Bills Summary by Organization</p>
                            </div>
                            <i class="fa-solid fa-file-invoice-dollar fa-3x opacity-25 blinking-text"></i>
                        </div>
                    </div>

                    <!-- Summary Table -->
                    <div class="row align-items-stretch mt-3">
                        <div class="col-12 d-flex mb-3">
                            <div class="earning-box w-100 d-flex flex-column mb-0">
                                <div class="earning-box-header btn-grad-1 justify-content-between"
                                    style="border-radius: 14px 14px 0 0;">
                                    <span class="Organizations-with-Dues"><i class="fa-solid fa-building"></i> Organizations
                                        with Dues</span>
                                    <span class="total-due-highlight">মোট বকেয়া বিল সংগ্রহ
                                        করতে হবে : <span class="amount-value">₹ <?php echo number_format($totalDueAll, 2); ?></span></span>

                                </div>
                                <div class="card-content bg-white text-dark"
                                    style="border-radius: 0 0 14px 14px; color: black !important;">
                                    <div class="card-body card-dashboard">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped mb-0 text-center"
                                                id="summaryTable">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th class="text-left">Organization</th>
                                                        <th>Opening Balance</th>
                                                        <th>Total Debit</th>
                                                        <th>Total Credit</th>
                                                        <th>Total Due Amount</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $counter = 1;
                                                    foreach ($summaryData as $row) {
                                                        $orgIdEnc = $function->dataEncryption($row['organization_id']);
                                                        $detailsUrl = "employeeDueBillDetails?user_id=" . urlencode($userIdEnc) . "&org_id=" . urlencode($orgIdEnc);
                                                        ?>
                                                        <tr>
                                                            <td class="align-middle"><?php echo $counter++; ?></td>
                                                            <td class="align-middle font-weight-bold text-left">
                                                                <a href="<?php echo $detailsUrl; ?>" class="org-link">
                                                                    <?php echo htmlspecialchars($row['organization_name']); ?><br>
                                                                    <small class="text-primary">[
                                                                        LENS<?php echo $row['organization_id']; ?> ]</small>
                                                                </a>
                                                            </td>
                                                            <td class="align-middle font-weight-bold text-dark">
                                                                ₹<?php echo number_format($row['opening_balance'], 2); ?></td>
                                                            <td class="align-middle font-weight-bold text-dark">
                                                                ₹<?php echo number_format($row['tot_deb'], 2); ?></td>
                                                            <td class="align-middle font-weight-bold text-success">
                                                                ₹<?php echo number_format($row['tot_cred'], 2); ?></td>
                                                            <td class="align-middle text-danger font-weight-bold"
                                                                style="font-size: 1.1em;">
                                                                ₹<?php echo number_format($row['total_due'], 2); ?></td>
                                                            <td class="align-middle">
                                                                <a href="<?php echo $detailsUrl; ?>"
                                                                    class="btn btn-sm btn-outline-primary">
                                                                    <i class="feather icon-eye"></i> View Details
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                </tbody>
                                                <tfoot class="thead-light">
                                                    <tr>
                                                        <th colspan="2" class="text-right font-weight-bold"
                                                            style="font-size: 1.1em; color: #000;">Overall Due:</th>
                                                        <th class="font-weight-bold text-dark" style="font-size: 1.1em;">
                                                            ₹<?php echo number_format($totalOpeningAll, 2); ?></th>
                                                        <th class="font-weight-bold text-dark" style="font-size: 1.1em;">
                                                            ₹<?php echo number_format($totalDebitAll, 2); ?></th>
                                                        <th class="font-weight-bold text-success" style="font-size: 1.1em;">
                                                            ₹<?php echo number_format($totalCreditAll, 2); ?></th>
                                                        <th class="font-weight-bold text-danger" style="font-size: 1.2em;">
                                                            ₹<?php echo number_format($totalDueAll, 2); ?></th>
                                                        <th></th>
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
        <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script>
            $(document).ready(function () {
                $('#summaryTable').DataTable({
                    "order": [[5, "desc"]], // Order by Total Due Amount descending
                    "pageLength": 25
                });
            });
        </script>
    </body>

    </html>
    <?php
}
?>