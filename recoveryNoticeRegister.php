<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    exit();
} else {
    $dbPath = file_exists('base/databaseConnection.php') ? 'base/databaseConnection.php' : 'D:/New folder (3)/testcrm/testcrm/base/databaseConnection.php';
    include_once $dbPath;

    $mainPageName = "Recovery Management";
    $subPageName = "Central Notice Register";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Central Notice Register | Lenstax CRM</title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        .earning-box {
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            border: 1px solid #e2e8f0;
            background: #fff;
        }
        .earning-box-header {
            padding: 1rem 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .table thead th { background-color: #f1f5f9 !important; font-size: 0.72rem; text-transform: uppercase; color: #475569 !important; }
    </style>
</head>

<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php if(file_exists('base/header.php')) include 'base/header.php'; ?>
    <?php if(file_exists('base/menubar.php')) include 'base/menubar.php'; ?>

    <div class="app-content content">
        <div class="content-wrapper">
            <?php if(file_exists('base/breadcrumb.php')) include 'base/breadcrumb.php'; ?>
            
            <div class="content-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h2 class="font-weight-bold text-dark mb-0"><i class="fa-solid fa-list-check text-primary mr-1"></i> Central Demand Notice Register</h2>
                        <p class="text-muted mb-0">Complete lifecycle audit from Draft -> Approval -> Dispatch -> Delivery -> Recovery</p>
                    </div>
                    <div class="d-flex" style="gap: 8px;">
                        <a href="recoveryDashboard" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left mr-50"></i> Recovery Dashboard</a>
                        <button type="button" class="btn btn-success" id="btnBulkApprove"><i class="fa-solid fa-check-double mr-50"></i> Bulk Approve Selected</button>
                        <button type="button" class="btn btn-info" id="btnBulkZipDownload"><i class="fa-solid fa-file-zipper mr-50"></i> Download Bulk ZIP</button>
                    </div>
                </div>

                <!-- Central Register Table Card -->
                <div class="earning-box">
                    <div class="earning-box-header">
                        <div><i class="fa-solid fa-table-list text-primary mr-50"></i> Generated Demand Notices & Ledger Statements</div>
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <select class="form-control form-control-sm" id="regStatusFilter" style="width: 170px;">
                                <option value="ALL">All Notice Statuses</option>
                                <option value="DRAFT">Draft</option>
                                <option value="APPROVED">Approved</option>
                                <option value="DISPATCHED">Dispatched</option>
                                <option value="DELIVERED">Delivered</option>
                                <option value="RETURNED_FAILED">Returned / Failed</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-content p-2">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center" id="noticesRegisterTable" style="width: 100%;">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 30px;"><input type="checkbox" id="checkAllNotices"></th>
                                        <th>Notice No.</th>
                                        <th>Client ID</th>
                                        <th class="text-left">Client Name</th>
                                        <th>Demand Total</th>
                                        <th>Cutoff Date</th>
                                        <th>Notice Status</th>
                                        <th>Dispatched</th>
                                        <th>Delivered</th>
                                        <th>Due Date</th>
                                        <th>Recovery Status</th>
                                        <th>PDF</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $regQ = mysqli_query($conn, "
                                        SELECT n.*, o.organization_name, c.mobile, c.email
                                        FROM recovery_notices n
                                        JOIN organization_master o ON n.organization_id = o.organization_id
                                        LEFT JOIN customer_master c ON o.customer_id = c.customer_id
                                        ORDER BY n.notice_id DESC
                                    ");
                                    if ($regQ && mysqli_num_rows($regQ) > 0) {
                                        while ($r = mysqli_fetch_assoc($regQ)) {
                                            $stClass = 'badge-secondary';
                                            if ($r['notice_status'] == 'APPROVED') $stClass = 'badge-success';
                                            if ($r['notice_status'] == 'DRAFT') $stClass = 'badge-warning';
                                            if ($r['notice_status'] == 'DISPATCHED') $stClass = 'badge-info';
                                            if ($r['notice_status'] == 'DELIVERED') $stClass = 'badge-primary';
                                            if ($r['notice_status'] == 'RETURNED_FAILED') $stClass = 'badge-danger';

                                            $recClass = 'badge-secondary';
                                            if ($r['recovery_status'] == 'SETTLED') $recClass = 'badge-success';
                                            if ($r['recovery_status'] == 'PARTIAL') $recClass = 'badge-info';
                                            if ($r['recovery_status'] == 'DISPUTED') $recClass = 'badge-danger';
                                            ?>
                                            <tr>
                                                <td><input type="checkbox" class="notice-row-check" value="<?php echo $r['notice_id']; ?>"></td>
                                                <td class="font-weight-bold"><?php echo htmlspecialchars($r['notice_number']); ?></td>
                                                <td><span class="badge badge-light-primary">LENS<?php echo $r['organization_id']; ?></span></td>
                                                <td class="text-left font-weight-bold"><?php echo htmlspecialchars($r['organization_name']); ?></td>
                                                <td class="text-danger font-weight-bold">₹<?php echo number_format($r['total_demand_amount'], 2); ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($r['ledger_cutoff_date'])); ?></td>
                                                <td><span class="badge <?php echo $stClass; ?>"><?php echo $r['notice_status']; ?></span></td>
                                                <td><?php echo !empty($r['dispatch_date']) ? date('d-m-Y', strtotime($r['dispatch_date'])) : '-'; ?></td>
                                                <td><?php echo !empty($r['delivery_date']) ? date('d-m-Y', strtotime($r['delivery_date'])) : '-'; ?></td>
                                                <td><?php echo date('d-m-Y', strtotime($r['payment_due_date'])); ?></td>
                                                <td><span class="badge <?php echo $recClass; ?>"><?php echo $r['recovery_status']; ?></span></td>
                                                <td>
                                                    <a href="backendFilesFolders/recoveryBackend?action=view_notice_pdf&notice_id=<?php echo $r['notice_id']; ?>" target="_blank" class="btn btn-sm btn-icon btn-outline-danger" title="View / Download Notice PDF"><i class="fa-solid fa-file-pdf"></i></a>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <?php if ($r['notice_status'] == 'DRAFT' || $r['notice_status'] == 'PENDING_APPROVAL'): ?>
                                                            <button type="button" class="btn btn-outline-success btn-approve-notice" data-id="<?php echo $r['notice_id']; ?>" title="Approve Notice"><i class="fa-solid fa-check"></i></button>
                                                        <?php endif; ?>
                                                        <?php if ($r['notice_status'] == 'APPROVED'): ?>
                                                            <button type="button" class="btn btn-outline-info btn-dispatch-modal" data-id="<?php echo $r['notice_id']; ?>" data-org="<?php echo $r['organization_id']; ?>" data-email="<?php echo htmlspecialchars($r['email'] ?? ''); ?>" data-mobile="<?php echo htmlspecialchars($r['mobile'] ?? ''); ?>" title="Record Dispatch (Post/Email/WhatsApp)"><i class="fa-solid fa-paper-plane"></i></button>
                                                        <?php endif; ?>
                                                        <?php if ($r['notice_status'] == 'DISPATCHED'): ?>
                                                            <button type="button" class="btn btn-outline-primary btn-delivery-modal" data-id="<?php echo $r['notice_id']; ?>" title="Update Delivery Status"><i class="fa-solid fa-truck"></i></button>
                                                        <?php endif; ?>
                                                        <button type="button" class="btn btn-outline-warning btn-payment-modal" data-id="<?php echo $r['notice_id']; ?>" data-due="<?php echo $r['remaining_balance']; ?>" title="Record Recovery Payment"><i class="fa-solid fa-indian-rupee-sign"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                        }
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

    <!-- Modal: Record Dispatch -->
    <div class="modal fade" id="modalDispatch" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formRecordDispatch">
                    <input type="hidden" name="action" value="record_dispatch">
                    <input type="hidden" name="notice_id" id="dispatch_notice_id">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title text-white"><i class="fa-solid fa-paper-plane mr-50"></i> Record Notice Dispatch</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-2">
                        <div class="form-group">
                            <label class="font-weight-bold">Dispatch Channel</label>
                            <select class="form-control" name="dispatch_channel" id="dispChannel">
                                <option value="POST">Speed Post / Registered Post</option>
                                <option value="EMAIL">Official Email (accounts@lenstax.com)</option>
                                <option value="WHATSAPP">WhatsApp Business API</option>
                            </select>
                        </div>
                        <div id="postalFields">
                            <div class="form-group">
                                <label class="font-weight-bold">Courier / Postal Service</label>
                                <input type="text" class="form-control" name="courier_name" value="India Post - Speed Post">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Postal Consignment / Tracking Number</label>
                                <input type="text" class="form-control" name="tracking_number" placeholder="e.g. EW123456789IN">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Dispatch Date</label>
                            <input type="date" class="form-control" name="dispatch_date" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Notes / Instructions</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="Dispatch reference details..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info">Save Dispatch Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Update Delivery -->
    <div class="modal fade" id="modalDelivery" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formUpdateDelivery">
                    <input type="hidden" name="action" value="update_delivery">
                    <input type="hidden" name="notice_id" id="delivery_notice_id">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white"><i class="fa-solid fa-truck-ramp-box mr-50"></i> Update Postal / Delivery Status</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-2">
                        <div class="form-group">
                            <label class="font-weight-bold">Delivery Status</label>
                            <select class="form-control" name="delivery_status" id="delivStatusSelect">
                                <option value="DELIVERED">Delivered Successfully</option>
                                <option value="RETURNED_FAILED">Delivery Failed / Returned to Sender</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Delivery / Event Date</label>
                            <input type="date" class="form-control" name="delivery_date" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group" id="returnedReasonGroup" style="display: none;">
                            <label class="font-weight-bold">Return Reason</label>
                            <input type="text" class="form-control" name="returned_reason" placeholder="e.g. Left without address, Door locked, Addressee moved">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Record Recovery Payment -->
    <div class="modal fade" id="modalPaymentRecovery" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formPaymentRecovery">
                    <input type="hidden" name="action" value="record_recovery_payment">
                    <input type="hidden" name="notice_id" id="payment_notice_id">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title text-white"><i class="fa-solid fa-indian-rupee-sign mr-50"></i> Record Payment Recovery</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-2">
                        <div class="form-group">
                            <label class="font-weight-bold">Remaining Overdue Demand</label>
                            <input type="text" class="form-control" id="payment_remaining_due" readonly>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Amount Recovered (₹)</label>
                            <input type="number" step="0.01" class="form-control font-weight-bold text-success" name="recovered_amount" id="payment_recovered_amt" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Bank Reference / UTR Number</label>
                            <input type="text" class="form-control" name="payment_reference" placeholder="e.g. ICICI/UTR123456789" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Record Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if(file_exists('base/footer.php')) include 'base/footer.php'; ?>

    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="app-assets/vendors/js/tables/datatable/datatables.bootstrap4.min.js"></script>
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>

    <script>
        $(document).ready(function() {
            const table = $('#noticesRegisterTable').DataTable({
                "pageLength": 25,
                "order": [[0, "desc"]]
            });

            $('#checkAllNotices').change(function() {
                $('.notice-row-check').prop('checked', $(this).prop('checked'));
            });

            // Single Approve
            $('.btn-approve-notice').click(function() {
                const id = $(this).data('id');
                if (confirm('Officially approve Notice #' + id + '? This will generate the signed legal document.')) {
                    $.post('backendFilesFolders/recoveryBackend', {
                        action: 'approve_notices',
                        notice_ids: [id]
                    }, function(res) {
                        alert(res.message);
                        location.reload();
                    }, 'json');
                }
            });

            // Bulk Approve
            $('#btnBulkApprove').click(function() {
                const ids = [];
                $('.notice-row-check:checked').each(function() { ids.push($(this).val()); });
                if (ids.length === 0) {
                    alert('Please select at least one notice using checkboxes.');
                    return;
                }
                if (confirm('Approve ' + ids.length + ' selected notices?')) {
                    $.post('backendFilesFolders/recoveryBackend', {
                        action: 'approve_notices',
                        notice_ids: ids
                    }, function(res) {
                        alert(res.message);
                        location.reload();
                    }, 'json');
                }
            });

            // Bulk ZIP Download
            $('#btnBulkZipDownload').click(function() {
                const ids = [];
                $('.notice-row-check:checked').each(function() { ids.push($(this).val()); });
                let url = 'backendFilesFolders/recoveryZipDownloader';
                if (ids.length > 0) {
                    url += '?notice_ids=' + ids.join(',');
                }
                window.location.href = url;
            });

            // Open Dispatch Modal
            $('.btn-dispatch-modal').click(function() {
                $('#dispatch_notice_id').val($(this).data('id'));
                $('#modalDispatch').modal('show');
            });

            $('#formRecordDispatch').submit(function(e) {
                e.preventDefault();
                $.post('backendFilesFolders/recoveryBackend', $(this).serialize(), function(res) {
                    alert(res.message);
                    if (res.status) location.reload();
                }, 'json');
            });

            // Open Delivery Modal
            $('.btn-delivery-modal').click(function() {
                $('#delivery_notice_id').val($(this).data('id'));
                $('#modalDelivery').modal('show');
            });

            $('#delivStatusSelect').change(function() {
                if ($(this).val() === 'RETURNED_FAILED') {
                    $('#returnedReasonGroup').show();
                } else {
                    $('#returnedReasonGroup').hide();
                }
            });

            $('#formUpdateDelivery').submit(function(e) {
                e.preventDefault();
                $.post('backendFilesFolders/recoveryBackend', $(this).serialize(), function(res) {
                    alert(res.message);
                    if (res.status) location.reload();
                }, 'json');
            });

            // Open Payment Modal
            $('.btn-payment-modal').click(function() {
                $('#payment_notice_id').val($(this).data('id'));
                $('#payment_remaining_due').val('₹' + Number($(this).data('due')).toFixed(2));
                $('#payment_recovered_amt').val($(this).data('due'));
                $('#modalPaymentRecovery').modal('show');
            });

            $('#formPaymentRecovery').submit(function(e) {
                e.preventDefault();
                $.post('backendFilesFolders/recoveryBackend', $(this).serialize(), function(res) {
                    alert(res.message);
                    if (res.status) location.reload();
                }, 'json');
            });
        });
    </script>
</body>
</html>
<?php
}
?>

