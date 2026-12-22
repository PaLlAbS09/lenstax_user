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
    $subPageName = "Payment Follow-up Management";
    
    $selectedOrgId = isset($_GET['org_id']) ? (int)$_GET['org_id'] : 0;
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Payment Follow-up Management | Lenstax CRM</title>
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
        .timeline { list-style-type: none; position: relative; padding-left: 30px; }
        .timeline:before { content: ' '; background: #cbd5e1; display: inline-block; position: absolute; left: 9px; width: 2px; top: 0; bottom: 0; }
        .timeline-item { margin-bottom: 25px; position: relative; }
        .timeline-badge { width: 20px; height: 20px; border-radius: 50%; position: absolute; left: -30px; top: 0px; background: #3b82f6; border: 3px solid #fff; }
        .timeline-badge.success { background: #10b981; }
        .timeline-badge.danger { background: #ef4444; }
        .timeline-badge.warning { background: #f59e0b; }
        .timeline-content { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; }
        .earning-box { border-radius: 14px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); margin-bottom: 2rem; border: 1px solid #e2e8f0; background: #fff; }
        .earning-box-header { padding: 1rem 1.5rem; font-weight: 700; display: flex; align-items: center; justify-content: space-between; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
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
                        <h2 class="font-weight-bold text-dark mb-0"><i class="fa-solid fa-phone-volume text-primary mr-1"></i> Payment Follow-up & Promise-to-Pay Tracker</h2>
                        <p class="text-muted mb-0">Record debtor communications, promise-to-pay dates, reminder schedules & reassignments</p>
                    </div>
                    <div class="d-flex" style="gap: 8px;">
                        <a href="recoveryDashboard" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left mr-50"></i> Dashboard</a>
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalAddFollowup"><i class="fa-solid fa-plus mr-50"></i> Add New Follow-up</button>
                    </div>
                </div>

                <div class="row">
                    <!-- Left: Upcoming & Overdue Reminders -->
                    <div class="col-md-5">
                        <div class="earning-box">
                            <div class="earning-box-header">
                                <div><i class="fa-solid fa-bell text-danger mr-50"></i> Promise-to-Pay & Overdue Reminders</div>
                            </div>
                            <div class="card-body p-2" style="max-height: 550px; overflow-y: auto;">
                                <?php
                                $remQ = mysqli_query($conn, "
                                    SELECT f.*, o.organization_name, o.organization_id
                                    FROM recovery_followups f
                                    JOIN organization_master o ON f.organization_id = o.organization_id
                                    WHERE f.next_followup_date IS NOT NULL OR f.promise_to_pay_date IS NOT NULL
                                    ORDER BY COALESCE(f.promise_to_pay_date, f.next_followup_date) ASC
                                    LIMIT 30
                                ");
                                if ($remQ && mysqli_num_rows($remQ) > 0) {
                                    while ($rem = mysqli_fetch_assoc($remQ)) {
                                        $pDate = $rem['promise_to_pay_date'];
                                        $nDate = $rem['next_followup_date'];
                                        $isOverdue = ($pDate && $pDate < date('Y-m-d')) || ($nDate && $nDate < date('Y-m-d'));
                                        $alertClass = $isOverdue ? 'border-danger' : 'border-primary';
                                        ?>
                                        <div class="card mb-1 <?php echo $alertClass; ?> border shadow-none">
                                            <div class="card-body p-1">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="font-weight-bold mb-0">
                                                        <a href="recoveryFollowup?org_id=<?php echo $rem['organization_id']; ?>" class="text-dark">
                                                            <?php echo htmlspecialchars($rem['organization_name']); ?>
                                                        </a>
                                                    </h6>
                                                    <?php if ($isOverdue): ?>
                                                        <span class="badge badge-danger">OVERDUE</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-light-primary">SCHEDULED</span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($rem['promise_to_pay_amount'] > 0): ?>
                                                    <p class="mb-0 text-success font-weight-bold font-small-3">Promise: ₹<?php echo number_format($rem['promise_to_pay_amount'], 2); ?> on <?php echo date('d-m-Y', strtotime($pDate)); ?></p>
                                                <?php endif; ?>
                                                <p class="mb-0 font-small-2 text-muted"><?php echo htmlspecialchars($rem['discussion_notes']); ?></p>
                                                <div class="d-flex justify-content-between font-small-1 text-muted mt-50">
                                                    <span>Next Call: <?php echo !empty($nDate) ? date('d-m-Y', strtotime($nDate)) : 'N/A'; ?></span>
                                                    <span>Agent: <?php echo htmlspecialchars($rem['assigned_employee_id']); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                } else {
                                    echo '<div class="text-center py-4 text-muted"><i class="fa-solid fa-calendar-check fa-2x mb-1"></i><p>No pending reminders at this time.</p></div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Client Activity Timeline -->
                    <div class="col-md-7">
                        <div class="earning-box">
                            <div class="earning-box-header">
                                <div><i class="fa-solid fa-timeline text-primary mr-50"></i> Communication History & Audit Timeline</div>
                                <?php if ($selectedOrgId > 0): ?>
                                    <span class="badge badge-primary">Filtered Client: LENS<?php echo $selectedOrgId; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-3" style="max-height: 550px; overflow-y: auto;">
                                <ul class="timeline">
                                    <?php
                                    $timeWhere = $selectedOrgId > 0 ? "WHERE f.organization_id = '{$selectedOrgId}'" : "";
                                    $tQ = mysqli_query($conn, "
                                        SELECT f.*, o.organization_name
                                        FROM recovery_followups f
                                        JOIN organization_master o ON f.organization_id = o.organization_id
                                        {$timeWhere}
                                        ORDER BY f.followup_date DESC
                                        LIMIT 40
                                    ");
                                    if ($tQ && mysqli_num_rows($tQ) > 0) {
                                        while ($t = mysqli_fetch_assoc($tQ)) {
                                            $badgeColor = 'success';
                                            if ($t['communication_mode'] == 'CALL') $badgeColor = 'primary';
                                            if ($t['recovery_status_outcome'] == 'DISPUTED') $badgeColor = 'danger';
                                            ?>
                                            <li class="timeline-item">
                                                <div class="timeline-badge <?php echo $badgeColor; ?>"></div>
                                                <div class="timeline-content">
                                                    <div class="d-flex justify-content-between align-items-center mb-50">
                                                        <h6 class="font-weight-bold mb-0">
                                                            <span class="badge badge-light-primary mr-50"><?php echo $t['communication_mode']; ?></span>
                                                            <?php echo htmlspecialchars($t['organization_name']); ?>
                                                        </h6>
                                                        <small class="text-muted"><?php echo date('d-m-Y H:i', strtotime($t['followup_date'])); ?></small>
                                                    </div>
                                                    <p class="mb-50 font-small-3"><?php echo nl2br(htmlspecialchars($t['discussion_notes'])); ?></p>
                                                    <?php if ($t['promise_to_pay_amount'] > 0): ?>
                                                        <div class="alert alert-light-success py-50 mb-50 font-small-2">
                                                            <strong><i class="fa-solid fa-handshake mr-50"></i> Promise to Pay:</strong> ₹<?php echo number_format($t['promise_to_pay_amount'], 2); ?> due on <?php echo date('d-m-Y', strtotime($t['promise_to_pay_date'])); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="d-flex justify-content-between font-small-2 text-muted">
                                                        <span>Logged by: <?php echo htmlspecialchars($t['created_by']); ?></span>
                                                        <span>Outcome: <strong><?php echo $t['recovery_status_outcome']; ?></strong></span>
                                                    </div>
                                                </div>
                                            </li>
                                            <?php
                                        }
                                    } else {
                                        echo '<div class="text-center py-4 text-muted"><p>Select a client or add a follow-up record to see history.</p></div>';
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Add New Follow-up -->
    <div class="modal fade" id="modalAddFollowup" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formAddFollowup">
                    <input type="hidden" name="action" value="add_followup">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white"><i class="fa-solid fa-phone mr-50"></i> Log Debtor Follow-up Call / Interaction</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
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
                                        $sel = ($c['organization_id'] == $selectedOrgId) ? 'selected' : '';
                                        echo "<option value='{$c['organization_id']}' {$sel}>{$c['organization_name']} (LENS{$c['organization_id']})</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Communication Mode</label>
                            <select class="form-control" name="communication_mode">
                                <option value="CALL">Phone Call</option>
                                <option value="WHATSAPP">WhatsApp Reminder</option>
                                <option value="EMAIL">Email Communication</option>
                                <option value="OFFICE_VISIT">Office In-Person Visit</option>
                                <option value="PHYSICAL_VISIT">Field / Premises Visit</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Discussion Notes & Remarks</label>
                            <textarea class="form-control" name="discussion_notes" rows="3" placeholder="Summary of conversation, excuses, reason for delay, promises..." required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Promise-to-Pay Amount (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="promise_amount" placeholder="0.00">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Promise-to-Pay Date</label>
                                <input type="date" class="form-control" name="promise_date">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Next Follow-up Date</label>
                                <input type="date" class="form-control" name="next_followup_date">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Interaction Outcome</label>
                                <select class="form-control" name="recovery_outcome">
                                    <option value="PENDING">Pending Payment</option>
                                    <option value="PARTIAL">Promised Partial Payment</option>
                                    <option value="SETTLED">Ready for Full Settlement</option>
                                    <option value="DISPUTED">Disputing Invoice / Service</option>
                                    <option value="NO_RESPONSE">Call Not Picked / Switched Off</option>
                                    <option value="WRONG_CONTACT">Wrong Contact Number</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Follow-up</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if(file_exists('base/footer.php')) include 'base/footer.php'; ?>

    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>

    <script>
        $(document).ready(function() {
            $('#formAddFollowup').submit(function(e) {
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

