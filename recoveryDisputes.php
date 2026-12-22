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
    $subPageName = "Dispute & Grievance Review Queue";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Dispute & Response Management | Lenstax CRM</title>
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
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        .earning-box { border-radius: 14px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); margin-bottom: 2rem; border: 1px solid #e2e8f0; background: #fff; }
        .earning-box-header { padding: 1rem 1.5rem; font-weight: 700; display: flex; align-items: center; justify-content: space-between; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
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
                        <h2 class="font-weight-bold text-dark mb-0"><i class="fa-solid fa-shield-halved text-warning mr-1"></i> Client Response & Dispute Review Queue</h2>
                        <p class="text-muted mb-0">Under Indian accounting rules, accounts with unresolved disputes pause active recovery pressure until reconciliation</p>
                    </div>
                    <div class="d-flex" style="gap: 8px;">
                        <a href="recoveryDashboard" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left mr-50"></i> Dashboard</a>
                        <button type="button" class="btn btn-warning text-dark font-weight-bold" data-toggle="modal" data-target="#modalRegisterDispute"><i class="fa-solid fa-plus mr-50"></i> Register New Dispute / Response</button>
                    </div>
                </div>

                <div class="earning-box">
                    <div class="earning-box-header">
                        <div><i class="fa-solid fa-scale-unbalanced text-warning mr-50"></i> Disputed Accounts Review Queue</div>
                        <div><span class="badge badge-warning text-dark">Active Review Hold Active</span></div>
                    </div>
                    <div class="card-content p-2">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center" id="disputesTable" style="width: 100%;">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Dispute ID</th>
                                        <th>Client Name</th>
                                        <th>Notice No.</th>
                                        <th>Dispute Category</th>
                                        <th>Disputed Amount</th>
                                        <th class="text-left">Client Remarks</th>
                                        <th>Review Status</th>
                                        <th>Recovery Hold</th>
                                        <th>Proof File</th>
                                        <th>Logged Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $dq = mysqli_query($conn, "
                                        SELECT d.*, o.organization_name, n.notice_number
                                        FROM recovery_disputes d
                                        JOIN organization_master o ON d.organization_id = o.organization_id
                                        LEFT JOIN recovery_notices n ON d.notice_id = n.notice_id
                                        ORDER BY d.dispute_id DESC
                                    ");
                                    if ($dq && mysqli_num_rows($dq) > 0) {
                                        while ($r = mysqli_fetch_assoc($dq)) {
                                            $stBadge = 'badge-warning';
                                            if ($r['review_status'] == 'ACCEPTED') $stBadge = 'badge-success';
                                            if ($r['review_status'] == 'REJECTED') $stBadge = 'badge-danger';
                                            ?>
                                            <tr>
                                                <td>#DSP-<?php echo $r['dispute_id']; ?></td>
                                                <td class="font-weight-bold"><?php echo htmlspecialchars($r['organization_name']); ?></td>
                                                <td><?php echo htmlspecialchars($r['notice_number'] ?? 'N/A'); ?></td>
                                                <td><span class="badge badge-light-primary"><?php echo str_replace('_', ' ', $r['dispute_category']); ?></span></td>
                                                <td class="font-weight-bold text-danger">₹<?php echo number_format($r['disputed_amount'] ?? 0, 2); ?></td>
                                                <td class="text-left font-small-3"><?php echo htmlspecialchars($r['client_remarks']); ?></td>
                                                <td><span class="badge <?php echo $stBadge; ?>"><?php echo $r['review_status']; ?></span></td>
                                                <td>
                                                    <?php if ($r['hold_recovery'] == 1): ?>
                                                        <span class="badge badge-danger"><i class="fa-solid fa-lock mr-50"></i>ON HOLD</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-success">ACTIVE</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($r['evidence_attachment'])): ?>
                                                        <a href="<?php echo htmlspecialchars($r['evidence_attachment']); ?>" target="_blank" class="btn btn-sm btn-icon btn-outline-info"><i class="fa-solid fa-paperclip"></i></a>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo date('d-m-Y', strtotime($r['created_at'])); ?></td>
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

    <!-- Modal: Register Dispute -->
    <div class="modal fade" id="modalRegisterDispute" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formRegisterDispute" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="log_dispute">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title font-weight-bold"><i class="fa-solid fa-shield-halved mr-50"></i> Log Debtor Dispute / Grievance</h5>
                        <button type="button" class="close text-dark" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-2">
                        <div class="form-group">
                            <label class="font-weight-bold">Select Client / Organization</label>
                            <select class="form-control" name="organization_id" required>
                                <option value="">-- Choose Debtor Client --</option>
                                <?php
                                $cQ = mysqli_query($conn, "SELECT organization_id, organization_name FROM organization_master WHERE status = '0' ORDER BY organization_name ASC LIMIT 300");
                                if ($cQ) {
                                    while ($c = mysqli_fetch_assoc($cQ)) {
                                        echo "<option value='{$c['organization_id']}'>{$c['organization_name']} (LENS{$c['organization_id']})</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Dispute Category</label>
                            <select class="form-control" name="dispute_category">
                                <option value="PAYMENT_ALREADY_MADE">Payment Already Made / Paid Offline</option>
                                <option value="BALANCE_DISPUTED">Balance Disputed (Amount Mismatch)</option>
                                <option value="SERVICE_DISPUTE">Service-Related Grievance / Incomplete Task</option>
                                <option value="REQUEST_INSTALMENTS">Request for Installment Plan</option>
                                <option value="REQUEST_WAIVER">Request for Waiver / Discount</option>
                                <option value="REQUEST_SETTLEMENT">Request for One-Time Settlement (OTS)</option>
                                <option value="INCORRECT_DETAILS">Incorrect Client / Billing Details</option>
                                <option value="OTHER">Other Dispute</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Disputed Amount (₹)</label>
                            <input type="number" step="0.01" class="form-control" name="disputed_amount" placeholder="Amount claimed in dispute...">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Client's Explanation & Remarks</label>
                            <textarea class="form-control" name="client_remarks" rows="3" placeholder="Provide full details of client's claim, transaction references, or service complaint..." required></textarea>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Upload Supporting Evidence / Proof (PDF, PNG, JPG)</label>
                            <input type="file" class="form-control-file" name="evidence_file">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning text-dark font-weight-bold">Register & Hold Recovery</button>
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
            $('#disputesTable').DataTable({ "pageLength": 25 });

            $('#formRegisterDispute').submit(function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                $.ajax({
                    url: 'backendFilesFolders/recoveryBackend',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function(res) {
                        alert(res.message);
                        if (res.status) location.reload();
                    }
                });
            });
        });
    </script>
</body>
</html>
<?php
}
?>

