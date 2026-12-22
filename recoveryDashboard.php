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
    $subPageName = "Outstanding Recovery Dashboard";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Outstanding Recovery Dashboard | Lenstax CRM</title>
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
        .metric-card {
            border-radius: 12px;
            padding: 16px 20px;
            color: #fff;
            margin-bottom: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(.25,.8,.25,1);
        }
        .metric-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .metric-card .icon-bg {
            position: absolute; right: 15px; bottom: 10px; font-size: 3.5rem; opacity: 0.15;
        }
        .metric-title { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85; margin-bottom: 4px; font-weight: 600; }
        .metric-value { font-size: 1.6rem; font-weight: 800; line-height: 1.2; }
        
        .grad-primary { background: linear-gradient(135deg, #4A00E0 0%, #8E2DE2 100%); }
        .grad-danger { background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); }
        .grad-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .grad-warning { background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); color: #333 !important; }
        .grad-warning .metric-title, .grad-warning .metric-value { color: #1e293b !important; }
        .grad-info { background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%); }
        .grad-dark { background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); }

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
        .badge-status { font-size: 0.75rem; padding: 5px 10px; border-radius: 20px; font-weight: 700; }
        .table thead th { background-color: #f1f5f9 !important; font-size: 0.75rem; text-transform: uppercase; color: #475569 !important; }
        .pulse-badge { animation: pulseAnim 2s infinite; }
        @keyframes pulseAnim { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }
    </style>
</head>

<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php if(file_exists('base/header.php')) include 'base/header.php'; ?>
    <?php if(file_exists('base/menubar.php')) include 'base/menubar.php'; ?>

    <div class="app-content content">
        <div class="content-wrapper">
            <?php if(file_exists('base/breadcrumb.php')) include 'base/breadcrumb.php'; ?>
            
            <div class="content-body">
                <!-- Top Navigation & Action Header -->
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h2 class="font-weight-bold text-dark mb-0"><i class="fa-solid fa-scale-balanced text-primary mr-1"></i> Client Outstanding Recovery Dashboard</h2>
                        <p class="text-muted mb-0">Automated ledger-linked recovery, personalized demand notice generator & follow-up tracking</p>
                    </div>
                    <div class="d-flex" style="gap: 8px;">
                        <a href="recoveryNoticeRegister" class="btn btn-outline-primary"><i class="fa-solid fa-list-check mr-50"></i> Notice Register</a>
                        <a href="recoveryFollowup" class="btn btn-outline-info"><i class="fa-solid fa-phone-volume mr-50"></i> Follow-ups</a>
                        <a href="recoveryDisputes" class="btn btn-outline-warning"><i class="fa-solid fa-shield-halved mr-50"></i> Disputes Queue</a>
                        <a href="recoveryReports" class="btn btn-outline-secondary"><i class="fa-solid fa-file-excel mr-50"></i> Reports</a>
                        <button type="button" class="btn btn-primary" id="btnOpenBulkGen"><i class="fa-solid fa-bolt mr-50"></i> Bulk Notice Generator</button>
                    </div>
                </div>

                <!-- 16 Metric Summary Cards Grid -->
                <div class="row">
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="metric-card grad-danger">
                            <div class="metric-title">Clients with Dues</div>
                            <div class="metric-value" id="card_total_clients">Loading...</div>
                            <small class="opacity-75">~1,300 Accounts Target</small>
                            <i class="fa-solid fa-users-slash icon-bg"></i>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="metric-card grad-danger">
                            <div class="metric-title">Total Outstanding Dues</div>
                            <div class="metric-value" id="card_total_dues">Loading...</div>
                            <small class="opacity-75">Verified Principal Balance</small>
                            <i class="fa-solid fa-money-bill-wave icon-bg"></i>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="metric-card grad-success">
                            <div class="metric-title">Total Recovered</div>
                            <div class="metric-value" id="card_total_recovered">₹0.00</div>
                            <small class="opacity-75">Collected into Bank</small>
                            <i class="fa-solid fa-hand-holding-dollar icon-bg"></i>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="metric-card grad-dark">
                            <div class="metric-title">Remaining Dues</div>
                            <div class="metric-value" id="card_remaining_dues">Loading...</div>
                            <small class="opacity-75">Net Unrecovered Balance</small>
                            <i class="fa-solid fa-chart-pie icon-bg"></i>
                        </div>
                    </div>

                    <!-- Workflow Cards -->
                    <div class="col-xl-2 col-md-4 col-sm-6 col-12">
                        <div class="metric-card grad-primary py-1">
                            <div class="metric-title">Pending Approval</div>
                            <div class="metric-value" id="card_pending_approval">0</div>
                            <i class="fa-solid fa-clock-rotate-left icon-bg"></i>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6 col-12">
                        <div class="metric-card grad-info py-1">
                            <div class="metric-title">Notices Generated</div>
                            <div class="metric-value" id="card_notices_generated">0</div>
                            <i class="fa-solid fa-file-invoice icon-bg"></i>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6 col-12">
                        <div class="metric-card grad-primary py-1">
                            <div class="metric-title">Notices Sent</div>
                            <div class="metric-value" id="card_notices_sent">0</div>
                            <i class="fa-solid fa-paper-plane icon-bg"></i>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6 col-12">
                        <div class="metric-card grad-success py-1">
                            <div class="metric-title">Notices Delivered</div>
                            <div class="metric-value" id="card_notices_delivered">0</div>
                            <i class="fa-solid fa-envelope-circle-check icon-bg"></i>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6 col-12">
                        <div class="metric-card grad-danger py-1">
                            <div class="metric-title">Delivery Failed</div>
                            <div class="metric-value" id="card_notices_returned">0</div>
                            <i class="fa-solid fa-triangle-exclamation icon-bg"></i>
                        </div>
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6 col-12">
                        <div class="metric-card grad-warning py-1">
                            <div class="metric-title">Disputed Accounts</div>
                            <div class="metric-value" id="card_clients_disputed">0</div>
                            <i class="fa-solid fa-shield-halved icon-bg"></i>
                        </div>
                    </div>
                </div>

                <!-- Interactive Filters & Selection Toolbar -->
                <div class="earning-box mb-2">
                    <div class="earning-box-header">
                        <div><i class="fa-solid fa-filter text-primary mr-50"></i> Filter & Screen Outstanding Clients</div>
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <span class="badge badge-primary" id="selectedCountBadge">0 Clients Selected</span>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="btnSelectPage">Select Current Page</button>
                            <button type="button" class="btn btn-sm btn-outline-dark" id="btnSelectFiltered">Select All Filtered</button>
                            <button type="button" class="btn btn-sm btn-success" id="btnBulkGenSelected" disabled><i class="fa-solid fa-file-pdf mr-50"></i> Generate Notices for Selected</button>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="font-small-3 font-weight-bold">Search (Name, Mobile, ID)</label>
                                <input type="text" class="form-control" id="tableSearch" placeholder="Type keyword...">
                            </div>
                            <div class="col-md-3">
                                <label class="font-small-3 font-weight-bold">Client Scope</label>
                                <select class="form-control form-control-sm" id="filterOrgStatus">
                                    <option value="0" selected>Negative / Left Clients (Status 0)</option>
                                    <option value="1">Active Clients (Status 1)</option>
                                    <option value="ALL">All Clients with Dues</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="font-small-3 font-weight-bold">Notice Status</label>
                                <select class="form-control form-control-sm" id="filterNoticeStatus">
                                    <option value="ALL" selected>All Notice Statuses</option>
                                    <option value="NOT_GENERATED">Not Yet Generated</option>
                                    <option value="DRAFT">Draft</option>
                                    <option value="APPROVED">Approved</option>
                                    <option value="DISPATCHED">Dispatched</option>
                                    <option value="DELIVERED">Delivered</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="font-small-3 font-weight-bold">Limitation Review</label>
                                <select class="form-control form-control-sm" id="filterLimitation">
                                    <option value="ALL" selected>All Accounts</option>
                                    <option value="POTENTIAL_LIMITATION_ISSUE">&gt; 3 Years (Flagged)</option>
                                    <option value="NOT_REQUIRED">&lt; 3 Years</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-sm btn-primary w-100" id="btnApplyFilter"><i class="fa-solid fa-magnifying-glass mr-50"></i> Apply Filters</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Client Listing Table -->
                <div class="earning-box">
                    <div class="earning-box-header">
                        <div><i class="fa-solid fa-building-columns text-primary mr-50"></i> Outstanding Accounts Master Register</div>
                        <div><small class="text-muted">Server-side paginated | Immutable ledger snapshots enabled</small></div>
                    </div>
                    <div class="card-content p-2">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center" id="recoveryClientsTable" style="width: 100%;">
                                <thead class="thead-light">
                                    <tr>
                                        <th style="width: 30px;"><input type="checkbox" id="selectAllCheckbox"></th>
                                        <th>Client ID</th>
                                        <th class="text-left">Client / Organization Name</th>
                                        <th>Mobile</th>
                                        <th>Verified Outstanding</th>
                                        <th>Notice Status</th>
                                        <th>Last Notice</th>
                                        <th>Next Follow-up</th>
                                        <th>Limitation Flag</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Ledger Snapshot & Discrepancy Verification Modal -->
    <div class="modal fade" id="modalLedgerVerification" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white"><i class="fa-solid fa-scale-balanced mr-50"></i> Client Verified Ledger & Snapshot Preview</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-2" id="ledgerModalBody">
                    <div class="text-center py-4"><i class="fa-solid fa-spinner fa-spin fa-2x text-primary"></i><p>Calculating verified ledger balances...</p></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="btnConfirmGenerateNotice"><i class="fa-solid fa-file-pdf mr-50"></i> Generate Immutable Demand Notice</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Bulk Generation Progress & Confirmation -->
    <div class="modal fade" id="modalBulkProgress" tabindex="-1" role="dialog" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title text-white"><i class="fa-solid fa-gears mr-50"></i> Batch Notice Generation Engine</h5>
                </div>
                <div class="modal-body p-3">
                    <h6 id="bulkStatusText" class="font-weight-bold">Preparing batch queue...</h6>
                    <div class="progress progress-bar-primary mb-2" style="height: 20px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" id="bulkProgressBar" role="progressbar" style="width: 0%">0%</div>
                    </div>
                    <div class="d-flex justify-content-between font-small-3">
                        <span id="bulkProcessedCount">Processed: 0</span>
                        <span id="bulkSuccessCount" class="text-success font-weight-bold">Success: 0</span>
                        <span id="bulkFailedCount" class="text-danger font-weight-bold">Failed: 0</span>
                    </div>
                    <div id="bulkErrorContainer" class="mt-2 text-danger font-small-2" style="max-height: 100px; overflow-y: auto;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="btnCloseBulkModal" disabled data-dismiss="modal">Close</button>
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
        let selectedClientIds = new Set();
        let clientsTable = null;
        let activeVerifyingOrgId = null;

        $(document).ready(function() {
            loadDashboardMetrics();
            initClientsTable();

            // Auto-reload table when filter changes
            $('#filterOrgStatus, #filterNoticeStatus, #filterLimitation').on('change', function() {
                if (clientsTable) clientsTable.ajax.reload();
            });

            // Search and filters
            $('#btnApplyFilter').click(function() {
                clientsTable.ajax.reload();
            });
            $('#tableSearch').keyup(function(e) {
                if (e.keyCode === 13) clientsTable.ajax.reload();
            });

            // Checkbox selection logic
            $('#selectAllCheckbox').change(function() {
                const checked = $(this).prop('checked');
                $('.row-client-checkbox').prop('checked', checked);
                updateSelectedList();
            });

            $(document).on('change', '.row-client-checkbox', function() {
                updateSelectedList();
            });

            $('#btnSelectPage').click(function() {
                $('.row-client-checkbox').prop('checked', true);
                updateSelectedList();
            });

            $('#btnSelectFiltered').click(function() {
                alert('Selecting all ' + clientsTable.page.info().recordsTotal + ' filtered clients.');
                // For batch processing, an empty selected list triggers automated sequential queue
                selectedClientIds.clear();
                $('#selectedCountBadge').text(clientsTable.page.info().recordsTotal + ' Clients Selected');
                $('#btnBulkGenSelected').prop('disabled', false);
            });

            // Single Notice Generate Button Click
            $(document).on('click', '.btn-verify-ledger', function() {
                const orgId = $(this).data('id');
                activeVerifyingOrgId = orgId;
                openLedgerVerificationModal(orgId);
            });

            $('#btnConfirmGenerateNotice').click(function() {
                if (!activeVerifyingOrgId) return;
                generateNoticeSingle(activeVerifyingOrgId);
            });

            // Bulk Generator
            $('#btnOpenBulkGen, #btnBulkGenSelected').click(function() {
                const count = selectedClientIds.size > 0 ? selectedClientIds.size : 'all eligible ungenerated';
                if (confirm('Start batch notice generation for ' + count + ' clients?')) {
                    startBatchGeneration(Array.from(selectedClientIds));
                }
            });
        });

        function loadDashboardMetrics() {
            $.getJSON('backendFilesFolders/recoveryBackend?action=get_dashboard_metrics', function(res) {
                if (res.status && res.metrics) {
                    const m = res.metrics;
                    $('#card_total_clients').text(Number(m.total_outstanding_clients).toLocaleString('en-IN'));
                    $('#card_total_dues').text('₹' + Number(m.total_outstanding_principal).toLocaleString('en-IN', {minimumFractionDigits: 2}));
                    $('#card_total_recovered').text('₹' + Number(m.total_recovered_amount).toLocaleString('en-IN', {minimumFractionDigits: 2}));
                    $('#card_remaining_dues').text('₹' + Number(m.remaining_outstanding).toLocaleString('en-IN', {minimumFractionDigits: 2}));

                    $('#card_pending_approval').text(m.pending_approval);
                    $('#card_notices_generated').text(m.notices_generated);
                    $('#card_notices_sent').text(m.notices_sent);
                    $('#card_notices_delivered').text(m.notices_delivered);
                    $('#card_notices_returned').text(m.notices_returned);
                    $('#card_clients_disputed').text(m.clients_disputed);
                }
            });
        }

        function initClientsTable() {
            $.fn.dataTable.ext.errMode = 'none';
            $('#recoveryClientsTable').on('error.dt', function(e, settings, techNote, message) {
                console.warn('DataTables notification:', message);
            });

            clientsTable = $('#recoveryClientsTable').DataTable({
                "processing": true,
                "serverSide": true,
                "pageLength": 25,
                "deferRender": true,
                "columnDefs": [
                    { "defaultContent": "-", "targets": "_all" }
                ],
                "ajax": {
                    "url": "backendFilesFolders/recoveryBackend?action=get_clients_table",
                    "type": "POST",
                    "data": function(d) {
                        d.quickSearch = $('#tableSearch').val();
                        d.org_status = $('#filterOrgStatus').val();
                        d.notice_status = $('#filterNoticeStatus').val();
                        d.limitation_status = $('#filterLimitation').val();
                    },
                    "error": function(xhr, error, thrown) {
                        console.error('DataTables AJAX error: ', thrown, xhr.responseText);
                    }
                },
                "columns": [
                    {
                        "data": "organization_id",
                        "orderable": false,
                        "render": function(data) {
                            return `<input type="checkbox" class="row-client-checkbox" value="${data}">`;
                        }
                    },
                    {
                        "data": "client_code",
                        "render": function(data, type, row) {
                            return `<span class="badge badge-light-primary font-weight-bold">${data}</span>`;
                        }
                    },
                    {
                        "data": "organization_name",
                        "className": "text-left",
                        "render": function(data, type, row) {
                            return `<strong>${data}</strong><br><small class="text-muted"><i class="fa-solid fa-user mr-50"></i>${row.spoc_name}</small>`;
                        }
                    },
                    { "data": "mobile" },
                    {
                        "data": "outstanding_formatted",
                        "render": function(data) {
                            return `<span class="text-danger font-weight-bold" style="font-size: 1.05rem;">${data}</span>`;
                        }
                    },
                    {
                        "data": "notice_status",
                        "render": function(data) {
                            let badgeClass = 'badge-secondary';
                            if (data === 'APPROVED') badgeClass = 'badge-success';
                            if (data === 'DRAFT') badgeClass = 'badge-warning';
                            if (data === 'DISPATCHED') badgeClass = 'badge-info';
                            if (data === 'DELIVERED') badgeClass = 'badge-primary';
                            return `<span class="badge ${badgeClass}">${data}</span>`;
                        }
                    },
                    { "data": "last_notice_date" },
                    { "data": "next_followup" },
                    {
                        "data": "limitation_status",
                        "render": function(data) {
                            if (data === 'POTENTIAL_LIMITATION_ISSUE') {
                                return `<span class="badge badge-light-danger pulse-badge" title="Debt older than 3 years. Review before legal enforcement."><i class="fa-solid fa-clock mr-50"></i>> 3 Yrs (Review)</span>`;
                            }
                            return `<span class="badge badge-light-success">< 3 Yrs</span>`;
                        }
                    },
                    {
                        "data": null,
                        "orderable": false,
                        "render": function(data, type, row) {
                            let pdfBtn = '';
                            if (row.pdf_view_url || row.pdf_file_path || row.notice_id) {
                                const pdfTarget = row.pdf_view_url || row.pdf_file_path || ('backendFilesFolders/recoveryBackend?action=view_notice_pdf&notice_id=' + row.notice_id);
                                pdfBtn = `<a href="${pdfTarget}" target="_blank" class="btn btn-sm btn-icon btn-outline-success mr-50" title="View / Download Notice PDF"><i class="fa-solid fa-file-pdf"></i></a>`;
                            }
                            return `
                                <div class="d-inline-flex">
                                    ${pdfBtn}
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-primary mr-50 btn-verify-ledger" data-id="${row.organization_id}" title="Verify Ledger & Generate Notice"><i class="fa-solid fa-calculator"></i></button>
                                    <a href="recoveryFollowup?org_id=${row.organization_id}" class="btn btn-sm btn-icon btn-outline-info" title="Manage Follow-up"><i class="fa-solid fa-phone"></i></a>
                                </div>
                            `;
                        }
                    }
                ]
            });
        }

        function updateSelectedList() {
            $('.row-client-checkbox').each(function() {
                const val = $(this).val();
                if ($(this).is(':checked')) {
                    selectedClientIds.add(val);
                } else {
                    selectedClientIds.delete(val);
                }
            });
            $('#selectedCountBadge').text(selectedClientIds.size + ' Clients Selected');
            $('#btnBulkGenSelected').prop('disabled', selectedClientIds.size === 0);
        }

        function openLedgerVerificationModal(orgId) {
            $('#modalLedgerVerification').modal('show');
            $('#ledgerModalBody').html('<div class="text-center py-4"><i class="fa-solid fa-spinner fa-spin fa-2x text-primary"></i><p>Reconciling client ledger against payment transactions...</p></div>');

            $.getJSON('backendFilesFolders/recoveryBackend?action=preview_client_ledger&organization_id=' + orgId, function(res) {
                if (!res.status) {
                    $('#ledgerModalBody').html(`<div class="alert alert-danger">${res.message}</div>`);
                    return;
                }

                let reconHtml = '';
                if (res.is_reconciled) {
                    reconHtml = `<div class="alert alert-success py-1 mb-2"><i class="fa-solid fa-circle-check mr-50"></i> <strong>Ledger Reconciled:</strong> Payment Details match Ledger closing balance perfectly.</div>`;
                    $('#btnConfirmGenerateNotice').prop('disabled', false);
                } else {
                    reconHtml = `<div class="alert alert-danger py-1 mb-2"><i class="fa-solid fa-circle-xmark mr-50"></i> <strong>Reconciliation Blocked:</strong> ${res.discrepancy_details}</div>`;
                    $('#btnConfirmGenerateNotice').prop('disabled', true);
                }

                let limAlert = '';
                if (res.limitation_status === 'POTENTIAL_LIMITATION_ISSUE') {
                    limAlert = `<div class="alert alert-warning py-1 mb-2"><i class="fa-solid fa-triangle-exclamation mr-50"></i> <strong>Limitation Review Indicator:</strong> Last activity occurred ${res.days_overdue} days ago (> 3 years). Notice will be flagged for non-legal contact.</div>`;
                }

                let txRows = '';
                (res.transactions || []).forEach(function(tx) {
                    txRows += `
                        <tr>
                            <td>${tx.transaction_date}</td>
                            <td>${tx.transaction_id || '-'}</td>
                            <td>${tx.transaction_type}</td>
                            <td class="text-left">${tx.particular_details}</td>
                            <td class="text-right">${Number(tx.debit_amount).toFixed(2)}</td>
                            <td class="text-right">${Number(tx.credit_amount).toFixed(2)}</td>
                            <td class="text-right font-weight-bold">${Number(tx.running_balance).toFixed(2)}</td>
                        </tr>
                    `;
                });

                let html = `
                    ${reconHtml}
                    ${limAlert}
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <h5>${res.organization_name} <span class="badge badge-light-primary">LENS${res.organization_id}</span></h5>
                            <p class="mb-0 text-muted">SPOC: ${res.customer_name} | Mobile: ${res.customer_mobile}</p>
                            <p class="text-muted">${res.organization_address || res.customer_address}</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <h4 class="text-danger font-weight-bold mb-0">₹${Number(res.closing_balance).toLocaleString('en-IN', {minimumFractionDigits: 2})}</h4>
                            <small class="text-muted">Closing Ledger Outstanding Dues</small>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 340px; overflow-y: auto;">
                        <table class="table table-sm table-bordered text-center">
                            <thead class="thead-light">
                                <tr>
                                    <th>Date</th><th>Ref</th><th>Type</th><th class="text-left">Particulars</th><th>Debit (₹)</th><th>Credit (₹)</th><th>Balance (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-light font-weight-bold">
                                    <td colspan="4" class="text-left">Opening Balance</td>
                                    <td class="text-right">${Number(res.opening_balance).toFixed(2)}</td>
                                    <td class="text-right">0.00</td>
                                    <td class="text-right">${Number(res.opening_balance).toFixed(2)}</td>
                                </tr>
                                ${txRows}
                            </tbody>
                        </table>
                    </div>
                `;
                $('#ledgerModalBody').html(html);
            });
        }

        function generateNoticeSingle(orgId) {
            $('#btnConfirmGenerateNotice').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin mr-50"></i> Generating...');
            $.post('backendFilesFolders/recoveryBackend', {
                action: 'generate_single_notice',
                organization_id: orgId
            }, function(res) {
                $('#btnConfirmGenerateNotice').html('<i class="fa-solid fa-file-pdf mr-50"></i> Generate Immutable Demand Notice');
                if (res.status) {
                    alert(res.message);
                    $('#modalLedgerVerification').modal('hide');
                    loadDashboardMetrics();
                    clientsTable.ajax.reload();
                    const pdfOpenUrl = res.pdf_view_url || res.pdf_path || ('backendFilesFolders/recoveryBackend?action=view_notice_pdf&notice_id=' + res.notice_id);
                    if (pdfOpenUrl) {
                        window.open(pdfOpenUrl, '_blank');
                    }
                } else {
                    alert(res.message);
                    $('#btnConfirmGenerateNotice').prop('disabled', false);
                }
            }, 'json');
        }

        function startBatchGeneration(idArray) {
            $('#modalBulkProgress').modal('show');
            $('#btnCloseBulkModal').prop('disabled', true);
            $('#bulkProgressBar').css('width', '0%').text('0%');
            $('#bulkProcessedCount').text('Processed: 0');
            $('#bulkSuccessCount').text('Success: 0');
            $('#bulkFailedCount').text('Failed: 0');
            $('#bulkErrorContainer').empty();

            runBatchChunk(idArray, 0, 0, 0);
        }

        function runBatchChunk(idArray, offset, successTotal, failedTotal) {
            const chunkSize = 25;
            const slice = idArray.slice(offset, offset + chunkSize);

            $.post('backendFilesFolders/recoveryBackend', {
                action: 'batch_generate_notices',
                org_ids: slice
            }, function(res) {
                if (res.status) {
                    const batchProcessed = res.batch_processed || 0;
                    successTotal += (res.success_count || 0);
                    failedTotal += (res.failed_count || 0);
                    const processedSoFar = offset + batchProcessed;
                    const totalTarget = idArray.length > 0 ? idArray.length : processedSoFar;
                    const pct = Math.min(100, Math.round((processedSoFar / (totalTarget || 1)) * 100));

                    $('#bulkProgressBar').css('width', pct + '%').text(pct + '%');
                    $('#bulkProcessedCount').text('Processed: ' + processedSoFar);
                    $('#bulkSuccessCount').text('Success: ' + successTotal);
                    $('#bulkFailedCount').text('Failed: ' + failedTotal);

                    if (res.errors && res.errors.length > 0) {
                        res.errors.forEach(function(err) {
                            $('#bulkErrorContainer').append('<div>' + err + '</div>');
                        });
                    }

                    if (offset + chunkSize < idArray.length && !res.completed) {
                        runBatchChunk(idArray, offset + chunkSize, successTotal, failedTotal);
                    } else {
                        $('#bulkStatusText').text('Batch Completed Successfully!');
                        $('#bulkProgressBar').removeClass('progress-bar-animated').addClass('bg-success');
                        $('#btnCloseBulkModal').prop('disabled', false);
                        loadDashboardMetrics();
                        clientsTable.ajax.reload();
                    }
                } else {
                    $('#bulkStatusText').text('Error: ' + res.message);
                    $('#btnCloseBulkModal').prop('disabled', false);
                }
            }, 'json').fail(function() {
                $('#bulkStatusText').text('Network/Batch Interruption occurred. Resumable.');
                $('#btnCloseBulkModal').prop('disabled', false);
            });
        }
    </script>
</body>
</html>
<?php
}
?>

