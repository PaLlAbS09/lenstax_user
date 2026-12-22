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
    $subPageName = "Total Dues List Negative Org";

    // Pre-fetch all active users mapping for manager names
    $userMap = [];
    $userQ = mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name FROM user_table");
    while ($u = mysqli_fetch_assoc($userQ)) {
        $userMap[$u['user_id']] = trim($u['first_name'] . ' ' . $u['middle_name'] . ' ' . $u['last_name']);
    }
    ?>
    <!DOCTYPE html>
    <html class="loading" lang="en" data-textdirection="ltr">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Total Dues List Negative Org | Lenstax</title>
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
        <style>
            .btn-grad-1 { background-image: linear-gradient(to right, #314755 0%, #26a0da 51%, #314755 100%); color: white !important; }
            .btn-grad-9 { background-image: linear-gradient(to right, #8E2DE2 0%, #4A00E0 51%, #8E2DE2 100%); color: white !important; }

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

            .earning-box-header i { margin-right: 10px; font-size: 1.5rem; }
            .table thead th { background-color: #f1f5f9 !important; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; }

            .blinking-text { animation: blinker 1.5s linear infinite; }
            @keyframes blinker {
                0%, 100% { opacity: 1.0; }
                50% { opacity: 0.4; }
            }

            .bg-white, .bg-white td { color: #000 !important; }
            .bg-white thead th { color: #334155 !important; border-bottom: 2px solid #cbd5e1 !important; }
            .bg-white .table-bordered, .bg-white .table-bordered td, .bg-white .table-bordered th { border: 1px solid #cbd5e1 !important; }
            .bg-white label, .bg-white .dataTables_info, .bg-white .paginate_button { color: #000 !important; }
            .bg-white input, .bg-white select { color: #000 !important; background-color: #fff !important; border: 1px solid #ccc !important; }
        </style>
    </head>

    <body class="vertical-layout vertical-menu-modern 2-columns  navbar-floating footer-static" data-open="click"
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
                                <h2 class="text-white mb-0"><i class="fa-solid fa-building"></i> Total Dues Negative Organizations</h2>
                                <p class="text-white opacity-75 mb-0">Overview of all Negative organizations with pending due amounts (~1,300 left clients)</p>
                            </div>
                            <div class="d-flex align-items-center">
                                <a href="recoveryDashboard" class="btn btn-warning font-weight-bold text-dark mr-2 shadow"><i class="fa-solid fa-scale-balanced mr-50"></i> Recovery & Demand Notice System</a>
                                <i class="fa-solid fa-file-invoice-dollar fa-3x opacity-25 blinking-text"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Due Bills Details Table -->
                    <div class="row align-items-stretch mt-3">
                        <div class="col-12 d-flex mb-3">
                            <div class="earning-box w-100 d-flex flex-column mb-0">
                                <div class="earning-box-header btn-grad-1" style="border-radius: 14px 14px 0 0;">
                                    <i class="fa-solid fa-list"></i> Negative Organization Due Details
                                </div>
                                <div class="card-content bg-white text-dark"
                                    style="border-radius: 0 0 14px 14px; color: black !important;">
                                    <div class="card-body card-dashboard">
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped mb-0 text-center"
                                                id="dueListTable">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>#</th>
                                                        <th class="text-left">Organization Name</th>
                                                        <th class="text-left">Dedicated Manager</th>
                                                        <th class="text-left">Relationship Manager</th>
                                                        <th>Prof. Due</th>
                                                        <th>Govt. Due</th>
                                                        <th>Other Due</th>
                                                        <th>Total Due</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $counter = 1;
                                                    $overallProfDue = 0;
                                                    $overallGovtDue = 0;
                                                    $overallOtherDue = 0;
                                                    $overallTotalDue = 0;

                                                    // Aggregate dues per organization
                                                    $query = "
                                                        SELECT o.organization_id, o.organization_name, o.dedicated_manager, o.relationship_manager,
                                                               SUM(p.total_professional_fees - p.paid_professional_fees) as prof_due,
                                                               SUM(p.govt_fees - p.paid_govt_fees) as govt_due,
                                                               SUM(p.other_fees - p.paid_other_fees) as other_due
                                                        FROM organization_master o
                                                        JOIN payment_details p ON o.organization_id = p.organization_id
                                                        WHERE o.status = '0' 
                                                          AND (p.total_professional_fees != p.paid_professional_fees 
                                                               OR p.govt_fees != p.paid_govt_fees 
                                                               OR p.other_fees != p.paid_other_fees)
                                                        GROUP BY o.organization_id
                                                    ";
                                                    $result = mysqli_query($conn, $query);

                                                    if ($result && mysqli_num_rows($result) > 0) {
                                                        while ($row = mysqli_fetch_array($result)) {
                                                            $profDue = $row['prof_due'];
                                                            $govtDue = $row['govt_due'];
                                                            $otherDue = $row['other_due'];
                                                            $totalOrgDue = $profDue + $govtDue + $otherDue;

                                                            $overallProfDue += $profDue;
                                                            $overallGovtDue += $govtDue;
                                                            $overallOtherDue += $otherDue;
                                                            $overallTotalDue += $totalOrgDue;

                                                            $dmName = isset($userMap[$row['dedicated_manager']]) ? $userMap[$row['dedicated_manager']] : 'Not Assigned';
                                                            $rmName = isset($userMap[$row['relationship_manager']]) ? $userMap[$row['relationship_manager']] : 'Not Assigned';
                                                            ?>
                                                            <tr>
                                                                <td class="align-middle"><?php echo $counter++; ?></td>
                                                                <td class="align-middle font-weight-bold text-left">
                                                                    <a href="manageOrganization?activeTab=information&value=<?php echo $function->dataEncryption($row['organization_id']); ?>" target="_blank" class="text-dark">
                                                                        <?php echo htmlspecialchars($row['organization_name']); ?><br>
                                                                        <small class="text-primary">[ LENS<?php echo $row['organization_id']; ?> ]</small>
                                                                    </a>
                                                                </td>
                                                                <td class="align-middle text-left"><?php echo htmlspecialchars($dmName); ?></td>
                                                                <td class="align-middle text-left"><?php echo htmlspecialchars($rmName); ?></td>
                                                                <td class="align-middle font-weight-bold text-danger">₹<?php echo number_format($profDue, 2); ?></td>
                                                                <td class="align-middle font-weight-bold text-danger">₹<?php echo number_format($govtDue, 2); ?></td>
                                                                <td class="align-middle font-weight-bold text-danger">₹<?php echo number_format($otherDue, 2); ?></td>
                                                                <td class="align-middle font-weight-bold text-danger">₹<?php echo number_format($totalOrgDue, 2); ?></td>
                                                            </tr>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                                <tfoot class="thead-light">
                                                    <tr>
                                                        <th colspan="4" class="text-right font-weight-bold" style="font-size: 1.1em; color: #000;">Grand Total:</th>
                                                        <th class="font-weight-bold text-danger" style="font-size: 1.1em;">₹<?php echo number_format($overallProfDue, 2); ?></th>
                                                        <th class="font-weight-bold text-danger" style="font-size: 1.1em;">₹<?php echo number_format($overallGovtDue, 2); ?></th>
                                                        <th class="font-weight-bold text-danger" style="font-size: 1.1em;">₹<?php echo number_format($overallOtherDue, 2); ?></th>
                                                        <th class="font-weight-bold text-danger" style="font-size: 1.1em;">₹<?php echo number_format($overallTotalDue, 2); ?></th>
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
        <?php include 'base/footer.php'; ?>
        
        <script src="app-assets/vendors/js/vendors.min.js"></script>
        <script src="app-assets/vendors/js/forms/select/select2.full.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
        <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
        <script src="app-assets/js/core/app-menu.js"></script>
        <script src="app-assets/js/core/app.js"></script>
        <script>
            $(document).ready(function () {
                $('#dueListTable').DataTable({
                    "order": [[7, "desc"]], // Default sorting by the Total Due column descending
                    "pageLength": 25
                });
            });
        </script>
    </body>

    </html>
    <?php
}
?>