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
    $subPageName = "Recovery Analytics & Reports";
    
    $reportType = $_GET['report_type'] ?? 'outstanding_clients';

    // Handle CSV Export directly if requested
    if (isset($_GET['export']) && $_GET['export'] == 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Recovery_Report_' . $reportType . '_' . date('Ymd_His') . '.csv"');
        $output = fopen('php://output', 'w');

        if ($reportType == 'outstanding_clients') {
            fputcsv($output, ['Client ID', 'Client Name', 'Mobile', 'Email', 'Prof Due (Rs)', 'Govt Due (Rs)', 'Other Due (Rs)', 'Total Due (Rs)']);
            $q = mysqli_query($conn, "
                SELECT o.organization_id, o.organization_name, c.mobile, c.email,
                       SUM(p.total_professional_fees - p.paid_professional_fees) as prof_due,
                       SUM(p.govt_fees - p.paid_govt_fees) as govt_due,
                       SUM(p.other_fees - p.paid_other_fees) as other_due
                FROM organization_master o
                JOIN payment_details p ON o.organization_id = p.organization_id
                LEFT JOIN customer_master c ON o.customer_id = c.customer_id
                WHERE o.status = '0'
                GROUP BY o.organization_id
                HAVING (prof_due != 0 OR govt_due != 0 OR other_due != 0)
            ");
            while ($r = mysqli_fetch_assoc($q)) {
                $tot = $r['prof_due'] + $r['govt_due'] + $r['other_due'];
                fputcsv($output, ['LENS' . $r['organization_id'], $r['organization_name'], $r['mobile'], $r['email'], $r['prof_due'], $r['govt_due'], $r['other_due'], $tot]);
            }
        } elseif ($reportType == 'notices_generated') {
            fputcsv($output, ['Notice No', 'Client ID', 'Client Name', 'Demand Amount', 'Notice Date', 'Due Date', 'Status', 'Recovery Status']);
            $q = mysqli_query($conn, "
                SELECT n.notice_number, n.organization_id, o.organization_name, n.total_demand_amount, n.notice_date, n.payment_due_date, n.notice_status, n.recovery_status
                FROM recovery_notices n
                JOIN organization_master o ON n.organization_id = o.organization_id
            ");
            while ($r = mysqli_fetch_assoc($q)) {
                fputcsv($output, [$r['notice_number'], 'LENS' . $r['organization_id'], $r['organization_name'], $r['total_demand_amount'], $r['notice_date'], $r['payment_due_date'], $r['notice_status'], $r['recovery_status']]);
            }
        } elseif ($reportType == 'time_barred') {
            fputcsv($output, ['Notice No', 'Client ID', 'Client Name', 'Demand Amount', 'Notice Date', 'Limitation Review Status']);
            $q = mysqli_query($conn, "
                SELECT n.notice_number, n.organization_id, o.organization_name, n.total_demand_amount, n.notice_date, n.limitation_status
                FROM recovery_notices n
                JOIN organization_master o ON n.organization_id = o.organization_id
                WHERE n.limitation_status = 'POTENTIAL_LIMITATION_ISSUE'
            ");
            while ($r = mysqli_fetch_assoc($q)) {
                fputcsv($output, [$r['notice_number'], 'LENS' . $r['organization_id'], $r['organization_name'], $r['total_demand_amount'], $r['notice_date'], $r['limitation_status']]);
            }
        }
        fclose($output);
        exit();
    }
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Recovery Analytics & Reports | Lenstax CRM</title>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                        <h2 class="font-weight-bold text-dark mb-0"><i class="fa-solid fa-chart-line text-primary mr-1"></i> Recovery Intelligence & Downloadable Reports</h2>
                        <p class="text-muted mb-0">11 comprehensive auditing reports with Excel, CSV and PDF download options</p>
                    </div>
                    <div>
                        <a href="recoveryDashboard" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left mr-50"></i> Dashboard</a>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row">
                    <div class="col-md-7">
                        <div class="earning-box">
                            <div class="earning-box-header">
                                <div><i class="fa-solid fa-chart-area text-primary mr-50"></i> Total Outstanding vs Recovered Amount</div>
                            </div>
                            <div class="card-body p-2">
                                <canvas id="recoveryProgressChart" height="130"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="earning-box">
                            <div class="earning-box-header">
                                <div><i class="fa-solid fa-chart-pie text-info mr-50"></i> Notice Status Distribution</div>
                            </div>
                            <div class="card-body p-2">
                                <canvas id="noticeStatusPieChart" height="180"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Report Selector & Export Toolbar -->
                <div class="earning-box">
                    <div class="earning-box-header">
                        <div class="d-flex align-items-center" style="gap: 15px;">
                            <label class="font-weight-bold mb-0">Choose Report:</label>
                            <select class="form-control form-control-sm" id="reportSelect" style="width: 320px;" onchange="window.location.href='recoveryReports?report_type=' + this.value;">
                                <option value="outstanding_clients" <?php echo $reportType == 'outstanding_clients' ? 'selected' : ''; ?>>1. Outstanding Clients Report</option>
                                <option value="notices_generated" <?php echo $reportType == 'notices_generated' ? 'selected' : ''; ?>>2. Notice Generation Report</option>
                                <option value="time_barred" <?php echo $reportType == 'time_barred' ? 'selected' : ''; ?>>3. Potentially Time-Barred Accounts (> 3 Years)</option>
                            </select>
                        </div>
                        <div>
                            <a href="recoveryReports?report_type=<?php echo $reportType; ?>&export=csv" class="btn btn-sm btn-success"><i class="fa-solid fa-file-excel mr-50"></i> Download CSV / Excel</a>
                        </div>
                    </div>
                    <div class="card-content p-2">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center" id="reportsDatatable">
                                <?php if ($reportType == 'outstanding_clients'): ?>
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Client ID</th>
                                            <th class="text-left">Client Name</th>
                                            <th>Mobile</th>
                                            <th>Email</th>
                                            <th>Prof Due (₹)</th>
                                            <th>Govt Due (₹)</th>
                                            <th>Other Due (₹)</th>
                                            <th>Total Outstanding (₹)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q = mysqli_query($conn, "
                                            SELECT o.organization_id, o.organization_name, c.mobile, c.email,
                                                   SUM(p.total_professional_fees - p.paid_professional_fees) as prof_due,
                                                   SUM(p.govt_fees - p.paid_govt_fees) as govt_due,
                                                   SUM(p.other_fees - p.paid_other_fees) as other_due
                                            FROM organization_master o
                                            JOIN payment_details p ON o.organization_id = p.organization_id
                                            LEFT JOIN customer_master c ON o.customer_id = c.customer_id
                                            WHERE o.status = '0'
                                            GROUP BY o.organization_id
                                            HAVING (prof_due != 0 OR govt_due != 0 OR other_due != 0)
                                            LIMIT 500
                                        ");
                                        while ($r = mysqli_fetch_assoc($q)) {
                                            $tot = $r['prof_due'] + $r['govt_due'] + $r['other_due'];
                                            echo "<tr>
                                                <td><span class='badge badge-light-primary'>LENS{$r['organization_id']}</span></td>
                                                <td class='text-left font-weight-bold'>{$r['organization_name']}</td>
                                                <td>{$r['mobile']}</td>
                                                <td>{$r['email']}</td>
                                                <td>" . number_format($r['prof_due'], 2) . "</td>
                                                <td>" . number_format($r['govt_due'], 2) . "</td>
                                                <td>" . number_format($r['other_due'], 2) . "</td>
                                                <td class='text-danger font-weight-bold'>₹" . number_format($tot, 2) . "</td>
                                            </tr>";
                                        }
                                        ?>
                                    </tbody>
                                <?php elseif ($reportType == 'notices_generated'): ?>
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Notice No</th>
                                            <th>Client ID</th>
                                            <th class="text-left">Client Name</th>
                                            <th>Demand Total</th>
                                            <th>Notice Date</th>
                                            <th>Due Date</th>
                                            <th>Notice Status</th>
                                            <th>Recovery Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q = mysqli_query($conn, "
                                            SELECT n.*, o.organization_name
                                            FROM recovery_notices n
                                            JOIN organization_master o ON n.organization_id = o.organization_id
                                            ORDER BY n.notice_id DESC
                                        ");
                                        while ($r = mysqli_fetch_assoc($q)) {
                                            echo "<tr>
                                                <td class='font-weight-bold'>{$r['notice_number']}</td>
                                                <td>LENS{$r['organization_id']}</td>
                                                <td class='text-left font-weight-bold'>{$r['organization_name']}</td>
                                                <td class='text-danger font-weight-bold'>₹" . number_format($r['total_demand_amount'], 2) . "</td>
                                                <td>" . date('d-m-Y', strtotime($r['notice_date'])) . "</td>
                                                <td>" . date('d-m-Y', strtotime($r['payment_due_date'])) . "</td>
                                                <td><span class='badge badge-light-primary'>{$r['notice_status']}</span></td>
                                                <td><span class='badge badge-light-success'>{$r['recovery_status']}</span></td>
                                            </tr>";
                                        }
                                        ?>
                                    </tbody>
                                <?php elseif ($reportType == 'time_barred'): ?>
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Notice No</th>
                                            <th>Client ID</th>
                                            <th class="text-left">Client Name</th>
                                            <th>Demand Total</th>
                                            <th>Notice Date</th>
                                            <th>Limitation Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q = mysqli_query($conn, "
                                            SELECT n.*, o.organization_name
                                            FROM recovery_notices n
                                            JOIN organization_master o ON n.organization_id = o.organization_id
                                            WHERE n.limitation_status = 'POTENTIAL_LIMITATION_ISSUE'
                                            ORDER BY n.notice_id DESC
                                        ");
                                        while ($r = mysqli_fetch_assoc($q)) {
                                            echo "<tr>
                                                <td class='font-weight-bold'>{$r['notice_number']}</td>
                                                <td>LENS{$r['organization_id']}</td>
                                                <td class='text-left font-weight-bold'>{$r['organization_name']}</td>
                                                <td class='text-danger font-weight-bold'>₹" . number_format($r['total_demand_amount'], 2) . "</td>
                                                <td>" . date('d-m-Y', strtotime($r['notice_date'])) . "</td>
                                                <td><span class='badge badge-danger'>POTENTIAL LIMITATION ISSUE (> 3 Yrs)</span></td>
                                            </tr>";
                                        }
                                        ?>
                                    </tbody>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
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
            $('#reportsDatatable').DataTable({ "pageLength": 25 });

            // Initialize Charts
            $.getJSON('backendFilesFolders/recoveryBackend?action=get_dashboard_metrics', function(res) {
                if (res.status && res.metrics) {
                    const m = res.metrics;
                    // Bar Chart
                    new Chart(document.getElementById('recoveryProgressChart'), {
                        type: 'bar',
                        data: {
                            labels: ['Total Outstanding Principal', 'Total Recovered to Date', 'Remaining Overdue'],
                            datasets: [{
                                label: 'Amount (₹)',
                                data: [m.total_outstanding_principal, m.total_recovered_amount, m.remaining_outstanding],
                                backgroundColor: ['#eb3349', '#10b981', '#3b82f6'],
                                borderRadius: 8
                            }]
                        },
                        options: { responsive: true, plugins: { legend: { display: false } } }
                    });

                    // Doughnut Chart
                    new Chart(document.getElementById('noticeStatusPieChart'), {
                        type: 'doughnut',
                        data: {
                            labels: ['Draft / Pending', 'Generated', 'Sent / Dispatched', 'Delivered', 'Failed / Returned'],
                            datasets: [{
                                data: [m.pending_approval, m.notices_generated, m.notices_sent, m.notices_delivered, m.notices_returned],
                                backgroundColor: ['#f59e0b', '#3b82f6', '#8b5cf6', '#10b981', '#ef4444']
                            }]
                        },
                        options: { responsive: true }
                    });
                }
            });
        });
    </script>
</body>
</html>
<?php
}
?>

