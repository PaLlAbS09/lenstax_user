<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    exit();
} else {
    $dbPath = file_exists('base/databaseConnection.php') ? 'base/databaseConnection.php' : 'D:/New folder (3)/testcrm/testcrm/base/databaseConnection.php';
    include_once $dbPath;

    require_once __DIR__ . '/backendFilesFolders/recoveryCore.php';

    $mainPageName = "Recovery Management";
    $subPageName = "Notice Template & System Configuration";

    // Handle form save
    $saveMsg = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
        foreach ($_POST['settings'] as $k => $v) {
            $kEsc = mysqli_real_escape_string($conn, $k);
            $vEsc = mysqli_real_escape_string($conn, trim($v));
            mysqli_query($conn, "INSERT INTO recovery_settings (setting_key, setting_value, updated_by) 
                                 VALUES ('{$kEsc}', '{$vEsc}', '{$_SESSION['userDataLenstaxCrm']['user_id']}')
                                 ON DUPLICATE KEY UPDATE setting_value = '{$vEsc}', updated_by = '{$_SESSION['userDataLenstaxCrm']['user_id']}'");
        }

        if (isset($_POST['template_body'])) {
            $tplBody = mysqli_real_escape_string($conn, trim($_POST['template_body']));
            $tplSub = mysqli_real_escape_string($conn, trim($_POST['subject_line']));
            mysqli_query($conn, "UPDATE recovery_templates 
                                 SET template_body = '{$tplBody}', subject_line = '{$tplSub}' 
                                 WHERE is_default = 1");
        }
        $saveMsg = '<div class="alert alert-success"><i class="fa-solid fa-check mr-50"></i> Recovery settings and notice template saved successfully.</div>';
    }

    $settings = getRecoverySettings($conn);
    $tplQ = mysqli_query($conn, "SELECT * FROM recovery_templates WHERE is_default = 1 LIMIT 1");
    $template = ($tplQ && mysqli_num_rows($tplQ) > 0) ? mysqli_fetch_assoc($tplQ) : null;
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Recovery Template & Settings | Lenstax CRM</title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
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
                        <h2 class="font-weight-bold text-dark mb-0"><i class="fa-solid fa-sliders text-primary mr-1"></i> Notice Template & Recovery Configuration</h2>
                        <p class="text-muted mb-0">Edit dynamic placeholders, remittance banking instructions & legal limitation thresholds</p>
                    </div>
                    <div>
                        <a href="recoveryDashboard" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left mr-50"></i> Dashboard</a>
                    </div>
                </div>

                <?php echo $saveMsg; ?>

                <form method="POST">
                    <input type="hidden" name="save_settings" value="1">
                    <div class="row">
                        <!-- Company & Bank Details -->
                        <div class="col-md-5">
                            <div class="earning-box">
                                <div class="earning-box-header">
                                    <div><i class="fa-solid fa-building-columns text-primary mr-50"></i> Company Remittance Instructions</div>
                                </div>
                                <div class="card-body p-2">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Company Name</label>
                                        <input type="text" class="form-control" name="settings[company_name]" value="<?php echo htmlspecialchars($settings['company_name']); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold">Corporate Address</label>
                                        <textarea class="form-control" name="settings[company_address]" rows="2" required><?php echo htmlspecialchars($settings['company_address']); ?></textarea>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold">Official Email</label>
                                            <input type="email" class="form-control" name="settings[company_email]" value="<?php echo htmlspecialchars($settings['company_email']); ?>" required>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold">Recovery Phone</label>
                                            <input type="text" class="form-control" name="settings[company_phone]" value="<?php echo htmlspecialchars($settings['company_phone']); ?>" required>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold">Bank Name</label>
                                            <input type="text" class="form-control" name="settings[bank_name]" value="<?php echo htmlspecialchars($settings['bank_name']); ?>" required>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold">Branch Name</label>
                                            <input type="text" class="form-control" name="settings[bank_branch]" value="<?php echo htmlspecialchars($settings['bank_branch']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold">Account Number</label>
                                            <input type="text" class="form-control" name="settings[bank_account_number]" value="<?php echo htmlspecialchars($settings['bank_account_number']); ?>" required>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold">IFSC Code</label>
                                            <input type="text" class="form-control" name="settings[bank_ifsc_code]" value="<?php echo htmlspecialchars($settings['bank_ifsc_code']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold">Company UPI ID</label>
                                            <input type="text" class="form-control" name="settings[bank_upi_id]" value="<?php echo htmlspecialchars($settings['bank_upi_id']); ?>" required>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-bold">Grace Days (Notice Due Date)</label>
                                            <input type="number" class="form-control" name="settings[default_payment_grace_days]" value="<?php echo htmlspecialchars($settings['default_payment_grace_days']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold">Limitation Period Screening (Years)</label>
                                        <input type="number" class="form-control" name="settings[limitation_period_years]" value="<?php echo htmlspecialchars($settings['limitation_period_years']); ?>" required>
                                        <small class="text-muted">Accounts older than this will be flagged for pre-contact review.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Template Editor -->
                        <div class="col-md-7">
                            <div class="earning-box">
                                <div class="earning-box-header">
                                    <div><i class="fa-solid fa-file-signature text-primary mr-50"></i> Standard Reusable Demand Notice Template</div>
                                </div>
                                <div class="card-body p-2">
                                    <div class="alert alert-light-primary py-50 mb-1 font-small-2">
                                        <strong>Available Placeholders:</strong> <code>{{COMPANY_NAME}}</code>, <code>{{NOTICE_NUMBER}}</code>, <code>{{NOTICE_DATE}}</code>, <code>{{CLIENT_NAME}}</code>, <code>{{CLIENT_ID}}</code>, <code>{{CLIENT_ADDRESS}}</code>, <code>{{CLIENT_MOBILE}}</code>, <code>{{OUTSTANDING_AMOUNT}}</code>, <code>{{AMOUNT_IN_WORDS}}</code>, <code>{{LEDGER_CUTOFF_DATE}}</code>, <code>{{PAYMENT_DUE_DATE}}</code>, <code>{{BANK_NAME}}</code>, <code>{{ACCOUNT_NUMBER}}</code>, <code>{{IFSC_CODE}}</code>, <code>{{UPI_ID}}</code>
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold">Notice Subject Line</label>
                                        <input type="text" class="form-control" name="subject_line" value="<?php echo htmlspecialchars($template['subject_line'] ?? 'Demand for Payment of Outstanding Dues of ₹{{OUTSTANDING_AMOUNT}}'); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold">Demand Notice Body Content</label>
                                        <textarea class="form-control font-small-3" name="template_body" rows="18" style="font-family: monospace; line-height: 1.5;" required><?php echo htmlspecialchars($template['template_body'] ?? ''); ?></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-floppy-disk mr-50"></i> Save Settings & Notice Template</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if(file_exists('base/footer.php')) include 'base/footer.php'; ?>

    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <script src="app-assets/js/core/app-menu.js"></script>
    <script src="app-assets/js/core/app.js"></script>
</body>
</html>
<?php
}
?>

