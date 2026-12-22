<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    include 'base/databaseConnection.php';
    $mainPageName = "Reports";
    $subPageName = "Employee Due Incentive Report";

    $userIdEnc = $_GET['user_id'] ?? '';
    $userId = $userIdEnc;
    if (isset($function) && !empty($userIdEnc)) {
        // Attempt decryption if it looks like an encrypted string
        if (strlen($userIdEnc) > 10) {
            $userId = $function->dataDecryption($userIdEnc);
        }
    }

    $empName = "Unknown Employee";
    $qEmp = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id='$userId'");
    if($qEmp && $rEmp = mysqli_fetch_assoc($qEmp)) {
        $empName = trim($rEmp['first_name'] . ' ' . $rEmp['middle_name'] . ' ' . $rEmp['last_name']);
    }

    ?>
    <!DOCTYPE html>
    <html class="loading" lang="en" data-textdirection="ltr">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <title>Due Incentive Report | Lenstax</title>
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
            
            .table.incentive-report-table {
                margin-bottom: 0;
                border-collapse: collapse;
            }
            
            .incentive-report-table thead th {
                background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
                color: white !important;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                padding: 15px;
                border: none;
                font-size: 0.85rem;
            }
            
            .incentive-report-table tbody tr {
                transition: all 0.3s ease;
            }
            
            .incentive-report-table tbody tr:hover {
                background-color: #f8fafc;
                transform: translateY(-2px);
                box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                position: relative;
                z-index: 10;
            }
            
            .incentive-report-table tbody td {
                padding: 14px 15px;
                vertical-align: middle;
                border-top: 1px solid #f1f5f9;
                color: #334155;
                font-weight: 500;
            }
            
            .incentive-report-table tfoot th {
                background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
                color: white !important;
                padding: 16px 15px;
                font-size: 1.05rem;
                border: none;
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
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h4 class="card-title"><i class="fa-solid fa-gift text-warning mr-1"></i> Due Incentive Report - <?php echo htmlspecialchars($empName); ?></h4>
                                    </div>
                                    <div class="card-content">
                                        <div class="card-body card-dashboard">
                                            <div class="table-responsive report-table-container">
                                                <table class="table zero-configuration incentive-report-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Organization / Task Name</th>
                                                            <th>Lead</th>
                                                            <th>Role (DM/RM/Other)</th>
                                                            <th>Invoice ID</th>
                                                            <th>Invoice Amount</th>
                                                            <th>Professional Fees</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $totalIncentive = 0;
                                                        $totalInvoiceAmt = 0;
                                                        $totalProfFees = 0;
                                                        
                                                        if (!function_exists('getInvoiceDetails')) {
                                                            function getInvoiceDetails($conn, $row) {
                                                                $invoiceAmt = $row['invoice_amount'] ?? $row['total_invoice_amount'] ?? 0;
                                                                $profFees = $row['professional_fees'] ?? $row['total_professional_fees'] ?? 0;
                                                                $foundInvId = $row['invoice_id'] ?? $row['payment_id'] ?? '';
                                                        
                                                                if ($invoiceAmt == 0 || $profFees == 0 || empty($foundInvId)) {
                                                                    $invId = $row['invoice_id'] ?? $row['payment_id'] ?? '';
                                                                    $orgId = $row['organization_id'] ?? '';
                                                                    $whereClause = "";
                                                                    if (!empty($invId)) {
                                                                        $whereClause = "id='$invId' OR invoice_id='$invId'";
                                                                    } elseif (!empty($orgId)) {
                                                                        $whereClause = "organization_id='$orgId'";
                                                                    }
                                                                    
                                                                    if (!empty($whereClause)) {
                                                                        $qInv = mysqli_query($conn, "SELECT * FROM invoice_payment_details WHERE $whereClause ORDER BY id DESC LIMIT 1");
                                                                        if ($qInv && $rInv = mysqli_fetch_assoc($qInv)) {
                                                                            $invoiceAmt = $invoiceAmt ?: ($rInv['total_amount'] ?? $rInv['invoice_amount'] ?? $rInv['paid_amount'] ?? $rInv['invoice_total_amount'] ?? $rInv['total_invoice_amount'] ?? 0);
                                                                            $profFees = $profFees ?: ($rInv['total_professional_fees'] ?? $rInv['professional_fees'] ?? 0);
                                                                            if (empty($foundInvId)) { $foundInvId = $rInv['invoice_id'] ?? $rInv['id'] ?? ''; }
                                                                        }
                                                                    }
                                                                }
                                                                return [(float)$invoiceAmt, (float)$profFees, $foundInvId];
                                                            }
                                                        }

                                                        if (!function_exists('getLeadBadgeClass')) {
                                                            function getLeadBadgeClass($lead) {
                                                                if (stripos($lead, 'new') !== false) {
                                                                    return 'badge-light-success';
                                                                } elseif (stripos($lead, 'lenstax') !== false) {
                                                                    return 'badge-light-primary';
                                                                }
                                                                return 'badge-light-info';
                                                            }
                                                        }
                                                        
                                                        // Lenstax
                                                        $qIncLenstax = mysqli_query($conn, "SELECT i.*, o.organization_name, o.dedicated_manager, o.relationship_manager, o.based_on_lead FROM user_incentive_table i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.admin_approve = '1' AND i.incentive_taken = '0'");
                                                        while ($row = mysqli_fetch_assoc($qIncLenstax)) {
                                                            $totalIncentive += $row['incentive_amount'];
                                                            $isDm = ($row['dedicated_manager'] == $userId);
                                                            $isRm = ($row['relationship_manager'] == $userId);
                                                            $role = $isDm ? 'DM' : ($isRm ? 'RM' : 'Other');
                                                            $orgName = !empty($row['organization_name']) ? $row['organization_name'] : 'Lenstax Task';
                                                            
                                                            list($invAmt, $profFees, $invId) = getInvoiceDetails($conn, $row);
                                                            $totalInvoiceAmt += $invAmt;
                                                            $totalProfFees += $profFees;
                                                            ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($orgName); ?></td>
                                                                <td><span class="badge <?php echo getLeadBadgeClass($row['based_on_lead'] ?? ''); ?>"><?php echo htmlspecialchars($row['based_on_lead'] ?? 'N/A'); ?></span></td>
                                                                <td><span class="badge badge-light-secondary"><?php echo $role; ?></span></td>
                                                                <td>
                                                                    <?php if (!empty($invId)) { ?>
                                                                        <a href="taxInvoice?value=<?php echo urlencode(isset($function) ? $function->dataEncryption($invId) : $invId); ?>" target="_blank" class="text-info font-weight-bold" style="text-decoration: none; border-bottom: 1px dashed #0284c7; padding-bottom: 2px;">
                                                                            <?php echo htmlspecialchars($invId); ?>
                                                                        </a>
                                                                    <?php } else { echo 'N/A'; } ?>
                                                                </td>
                                                                <td>₹<?php echo number_format($invAmt, 2); ?></td>
                                                                <td>₹<?php echo number_format($profFees, 2); ?></td>
                                                                <td class="font-weight-bold text-success">₹<?php echo number_format($row['incentive_amount'], 2); ?></td>
                                                            </tr>
                                                            <?php
                                                        }

                                                        // Ticto
                                                        $qIncTicto = mysqli_query($conn, "SELECT i.*, o.organization_name, o.dedicated_manager, o.relationship_manager, o.based_on_lead FROM user_ticto_incentive i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.incentive_taken = '0'");
                                                        while ($row = mysqli_fetch_assoc($qIncTicto)) {
                                                            $totalIncentive += $row['incentive_amount'];
                                                            $isDm = ($row['dedicated_manager'] == $userId);
                                                            $isRm = ($row['relationship_manager'] == $userId);
                                                            $role = $isDm ? 'DM' : ($isRm ? 'RM' : 'Other');
                                                            $orgName = !empty($row['organization_name']) ? $row['organization_name'] : 'Ticto Task';
                                                            
                                                            list($invAmt, $profFees, $invId) = getInvoiceDetails($conn, $row);
                                                            $totalInvoiceAmt += $invAmt;
                                                            $totalProfFees += $profFees;
                                                            ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($orgName); ?></td>
                                                                <td><span class="badge <?php echo getLeadBadgeClass($row['based_on_lead'] ?? ''); ?>"><?php echo htmlspecialchars($row['based_on_lead'] ?? 'N/A'); ?></span></td>
                                                                <td><span class="badge badge-light-secondary"><?php echo $role; ?></span></td>
                                                                <td>
                                                                    <?php if (!empty($invId)) { ?>
                                                                        <a href="taxInvoice?value=<?php echo urlencode(isset($function) ? $function->dataEncryption($invId) : $invId); ?>" target="_blank" class="text-info font-weight-bold" style="text-decoration: none; border-bottom: 1px dashed #0284c7; padding-bottom: 2px;">
                                                                            <?php echo htmlspecialchars($invId); ?>
                                                                        </a>
                                                                    <?php } else { echo 'N/A'; } ?>
                                                                </td>
                                                                <td>₹<?php echo number_format($invAmt, 2); ?></td>
                                                                <td>₹<?php echo number_format($profFees, 2); ?></td>
                                                                <td class="font-weight-bold text-success">₹<?php echo number_format($row['incentive_amount'], 2); ?></td>
                                                            </tr>
                                                            <?php
                                                        }

                                                        // Eveningdesk
                                                        $qIncEvening = mysqli_query($conn, "SELECT i.*, o.organization_name, o.dedicated_manager, o.relationship_manager, o.based_on_lead FROM user_eveningdesk_incentive i LEFT JOIN organization_master o ON i.organization_id = o.organization_id WHERE i.user_id='$userId' AND i.incentive_taken = '0'");
                                                        while ($row = mysqli_fetch_assoc($qIncEvening)) {
                                                            $totalIncentive += $row['incentive_amount'];
                                                            $isDm = ($row['dedicated_manager'] == $userId);
                                                            $isRm = ($row['relationship_manager'] == $userId);
                                                            $role = $isDm ? 'DM' : ($isRm ? 'RM' : 'Other');
                                                            $orgName = !empty($row['organization_name']) ? $row['organization_name'] : 'Eveningdesk Task';
                                                            
                                                            list($invAmt, $profFees, $invId) = getInvoiceDetails($conn, $row);
                                                            $totalInvoiceAmt += $invAmt;
                                                            $totalProfFees += $profFees;
                                                            ?>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($orgName); ?></td>
                                                                <td><span class="badge <?php echo getLeadBadgeClass($row['based_on_lead'] ?? ''); ?>"><?php echo htmlspecialchars($row['based_on_lead'] ?? 'N/A'); ?></span></td>
                                                                <td><span class="badge badge-light-secondary"><?php echo $role; ?></span></td>
                                                                <td>
                                                                    <?php if (!empty($invId)) { ?>
                                                                        <a href="taxInvoice?value=<?php echo urlencode(isset($function) ? $function->dataEncryption($invId) : $invId); ?>" target="_blank" class="text-info font-weight-bold" style="text-decoration: none; border-bottom: 1px dashed #0284c7; padding-bottom: 2px;">
                                                                            <?php echo htmlspecialchars($invId); ?>
                                                                        </a>
                                                                    <?php } else { echo 'N/A'; } ?>
                                                                </td>
                                                                <td>₹<?php echo number_format($invAmt, 2); ?></td>
                                                                <td>₹<?php echo number_format($profFees, 2); ?></td>
                                                                <td class="font-weight-bold text-success">₹<?php echo number_format($row['incentive_amount'], 2); ?></td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        ?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="font-weight-bold">
                                                            <th colspan="4" class="text-right" style="font-size: 1.1rem;">Total Due Incentive:</th>
                                                            <th style="font-size: 1.1rem;">₹<?php echo number_format($totalInvoiceAmt, 2); ?></th>
                                                            <th style="font-size: 1.1rem;">₹<?php echo number_format($totalProfFees, 2); ?></th>
                                                            <th style="font-size: 1.1rem; color: #4ade80 !important;">₹<?php echo number_format($totalIncentive, 2); ?></th>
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
        <script>
            $(document).ready(function() {
                $('.zero-configuration').DataTable({
                    "order": [[ 0, "asc" ]],
                    "pageLength": 50,
                    "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]]
                });
            });
        </script>
    </body>
    </html>
    <?php
}
?>