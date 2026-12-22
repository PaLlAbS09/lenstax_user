<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    exit;
}

include 'base/databaseConnection.php';

/* ---- AUTO-CREATE TABLE ---- */
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `cash_bank_book` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `entry_date`       DATE NOT NULL,
  `entry_type`       ENUM('Cash Received','Bank Received','Money Transfer','Expense') NOT NULL,
  `source`           VARCHAR(50) DEFAULT NULL,
  `transaction_ref`  VARCHAR(100) DEFAULT NULL,
  `particular`       VARCHAR(500) NOT NULL,
  `credit_amount`    DECIMAL(12,2) DEFAULT 0.00,
  `debit_amount`     DECIMAL(12,2) DEFAULT 0.00,
  `remarks`          TEXT DEFAULT NULL,
  `added_by`         VARCHAR(20) NOT NULL,
  `added_on`         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status`           TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

/* ---- DATE FILTER ---- */
$dateFrom = $_GET['date_from'] ?? date('Y-m-01');
$dateTo   = $_GET['date_to']   ?? date('Y-m-d');
$dateFrom = mysqli_real_escape_string($conn, $dateFrom);
$dateTo   = mysqli_real_escape_string($conn, $dateTo);

/* ---- FETCH ALL ENTRIES combined ---- */
$allEntries = [];

/* 1. Bank-mode cash received from wallet_details */
$sqlWalletBank = "SELECT 
    collection_date AS entry_date,
    'Bank Received' AS entry_type,
    'cashReceived' AS source,
    transaction_id AS transaction_ref,
    IF(particular_details IS NOT NULL AND particular_details != '', particular_details, CONCAT('Bank Payment – Invoice: ', transaction_id)) AS particular,
    collection_amount AS credit_amount,
    0 AS debit_amount,
    '' AS remarks,
    user_id AS added_by,
    collection_date AS added_on,
    0 AS id
    FROM wallet_details
    WHERE transaction_type = 'Make Payment'
      AND (transaction_done_through = '3' OR transaction_done_through = 3)
      AND collection_date BETWEEN '$dateFrom' AND '$dateTo'";

$resBank = @mysqli_query($conn, $sqlWalletBank);
if ($resBank && mysqli_num_rows($resBank) > 0) {
    while ($row = mysqli_fetch_assoc($resBank)) {
        $allEntries[] = $row;
    }
} else {
    /* Fallback to invoice_payment_details if wallet_details returns empty or fails */
    $resBank2 = @mysqli_query($conn, "SELECT 
        DATE(added_on) AS entry_date,
        'Bank Received' AS entry_type,
        'cashReceived' AS source,
        invoice_id AS transaction_ref,
        CONCAT('Bank Payment – Invoice: ', invoice_id) AS particular,
        paid_amount AS credit_amount,
        0 AS debit_amount,
        remerks AS remarks,
        '' AS added_by,
        added_on,
        0 AS id
        FROM invoice_payment_details
        WHERE status='1' AND (received_in='3' OR received_in='Bank' OR paid_through='Bank')
          AND DATE(added_on) BETWEEN '$dateFrom' AND '$dateTo'");
    if ($resBank2) {
        while ($row = mysqli_fetch_assoc($resBank2)) {
            $allEntries[] = $row;
        }
    }
}

/* 2. Money Transfer entries from money_transfer_details using transfer_date */
$sqlMT = "SELECT 
    DATE(transfer_date) AS entry_date,
    'Money Transfer' AS entry_type,
    'moneyTransfer' AS source,
    transaction_id AS transaction_ref,
    IF(transfer_remarks IS NOT NULL AND transfer_remarks != '', transfer_remarks, CONCAT('Cash Deposited to Bank – Txn: ', transaction_id)) AS particular,
    transfer_amount AS credit_amount,
    0 AS debit_amount,
    transfer_remarks AS remarks,
    transfered_by AS added_by,
    transfer_date AS added_on,
    0 AS id
    FROM money_transfer_details
    WHERE DATE(transfer_date) BETWEEN '$dateFrom' AND '$dateTo'";

$resMT = @mysqli_query($conn, $sqlMT);
if ($resMT && mysqli_num_rows($resMT) > 0) {
    while ($row = mysqli_fetch_assoc($resMT)) {
        $allEntries[] = $row;
    }
} else {
    /* Fallback: try created_at or fallback query if transfer_date fails */
    $resMT2 = @mysqli_query($conn, "SELECT 
        DATE(created_at) AS entry_date,
        'Money Transfer' AS entry_type,
        'moneyTransfer' AS source,
        transaction_id AS transaction_ref,
        CONCAT('Cash Deposited to Bank – Txn: ', transaction_id) AS particular,
        transfer_amount AS credit_amount,
        0 AS debit_amount,
        transfer_remarks AS remarks,
        transfered_by AS added_by,
        created_at AS added_on,
        0 AS id
        FROM money_transfer_details
        WHERE DATE(created_at) BETWEEN '$dateFrom' AND '$dateTo'");
    if ($resMT2) {
        while ($row = mysqli_fetch_assoc($resMT2)) {
            $allEntries[] = $row;
        }
    }
}

/* 3. Manual entries from cash_bank_book */
$resManual = mysqli_query($conn, "SELECT 
    id, entry_date, entry_type, source, transaction_ref,
    particular, credit_amount, debit_amount, remarks,
    added_by, added_on
    FROM cash_bank_book
    WHERE status='1'
      AND entry_date BETWEEN '$dateFrom' AND '$dateTo'
    ORDER BY entry_date ASC, added_on ASC");
if ($resManual) {
    while ($row = mysqli_fetch_assoc($resManual)) {
        $allEntries[] = $row;
    }
}

/* ---- Sort all by entry_date ASC, then added_on ---- */
usort($allEntries, function($a, $b) {
    $dateCmp = strcmp($a['entry_date'], $b['entry_date']);
    if ($dateCmp !== 0) return $dateCmp;
    $aAdd = isset($a['added_on']) ? $a['added_on'] : '';
    $bAdd = isset($b['added_on']) ? $b['added_on'] : '';
    return strcmp($aAdd, $bAdd);
});

/* ---- Fetch User Map for Added By names ---- */
$userMap = [];
$resUserMap = @mysqli_query($conn, "SELECT user_id, first_name, middle_name, last_name FROM user_table");
if ($resUserMap) {
    while ($u = mysqli_fetch_assoc($resUserMap)) {
        $fullName = trim(implode(' ', array_filter([
            isset($u['first_name']) ? $u['first_name'] : '',
            isset($u['middle_name']) ? $u['middle_name'] : '',
            isset($u['last_name']) ? $u['last_name'] : ''
        ])));
        $userMap[$u['user_id']] = !empty($fullName) ? $fullName : $u['user_id'];
    }
}

/* ---- Summary Totals ---- */
$totalCashReceived  = 0;
$totalBankReceived  = 0;
$totalMoneyTransfer = 0;
$totalExpense       = 0;
$totalCashSir       = 0;
$totalCashMondip    = 0;

foreach ($allEntries as $key => $e) {
    $type = $e['entry_type'];
    $cr   = floatval($e['credit_amount']);
    $dr   = floatval($e['debit_amount']);
    if ($type === 'Cash Received')   $totalCashReceived  += $cr;
    if ($type === 'Bank Received')   $totalBankReceived  += $cr;
    if ($type === 'Money Transfer')  $totalMoneyTransfer += $cr;
    if ($type === 'Expense')         $totalExpense       += $dr;

    $searchText = ($e['particular'] ?? '') . ' ' . ($e['remarks'] ?? '');
    
    $isMondip = (bool)preg_match('/mondip|mandip|mandeep|mondeep/i', $searchText);
    $isSir    = (bool)preg_match('/\bsir\b/i', $searchText);
    
    $allEntries[$key]['is_mondip'] = $isMondip;
    $allEntries[$key]['is_sir']    = $isSir;

    if ($cr > 0) {
        if ($isMondip) {
            $totalCashMondip += $cr;
        }
        if ($isSir) {
            $totalCashSir += $cr;
        }
    }
}
$totalCredit = $totalCashReceived + $totalBankReceived + $totalMoneyTransfer;
$netBalance  = $totalCredit - $totalExpense;

$mainPageName = "Dashboard";
$subPageName  = "Cash Bank Book";
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Cash Bank Book | Lenstax</title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <style>
        :root {
            --cbb-bg:       #0b1120;
            --cbb-card:     #111827;
            --cbb-border:   #1e2d45;
            --cbb-green:    #10b981;
            --cbb-blue:     #3b82f6;
            --cbb-purple:   #8b5cf6;
            --cbb-red:      #ef4444;
            --cbb-orange:   #f59e0b;
            --cbb-text:     #e2e8f0;
            --cbb-muted:    #94a3b8;
            --cbb-surface:  #1a2537;
        }

        /* Strictly scope styles to .cbb- container */

        /* ===== SUMMARY CARDS ===== */
        .cbb-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .cbb-stat-card {
            background: linear-gradient(135deg, #1a2537 0%, #111827 100%);
            border: 1px solid var(--cbb-border);
            border-radius: 16px;
            padding: 20px 18px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .cbb-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
        }

        .cbb-stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
            border-radius: 16px 0 0 16px;
        }

        .cbb-stat-card.green::before  { background: var(--cbb-green); }
        .cbb-stat-card.blue::before   { background: var(--cbb-blue); }
        .cbb-stat-card.purple::before { background: var(--cbb-purple); }
        .cbb-stat-card.gold::before   { background: #f59e0b; }
        .cbb-stat-card.teal::before   { background: #14b8a6; }
        .cbb-stat-card.red::before    { background: var(--cbb-red); }
        .cbb-stat-card.orange::before { background: var(--cbb-orange); }

        .cbb-stat-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 14px;
        }

        .cbb-stat-card.green  .cbb-stat-icon { background: rgba(16,185,129,0.15); color: var(--cbb-green); }
        .cbb-stat-card.blue   .cbb-stat-icon { background: rgba(59,130,246,0.15); color: var(--cbb-blue); }
        .cbb-stat-card.purple .cbb-stat-icon { background: rgba(139,92,246,0.15); color: var(--cbb-purple); }
        .cbb-stat-card.gold   .cbb-stat-icon { background: rgba(245,158,11,0.15); color: #f59e0b; }
        .cbb-stat-card.teal   .cbb-stat-icon { background: rgba(20,184,166,0.15); color: #14b8a6; }
        .cbb-stat-card.red    .cbb-stat-icon { background: rgba(239,68,68,0.15);  color: var(--cbb-red); }
        .cbb-stat-card.orange .cbb-stat-icon { background: rgba(245,158,11,0.15); color: var(--cbb-orange); }

        .cbb-stat-label {
            font-size: 11px; font-weight: 600; letter-spacing: 0.8px;
            text-transform: uppercase; color: var(--cbb-muted);
            margin-bottom: 6px;
        }

        .cbb-stat-value {
            font-size: 22px; font-weight: 800; color: var(--cbb-text);
            line-height: 1.1;
        }

        /* ===== CONTROLS BAR ===== */
        .cbb-controls {
            background: #111827;
            border: 1px solid var(--cbb-border);
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .cbb-controls .date-group {
            display: flex; align-items: center; gap: 8px;
        }

        .cbb-controls input[type="date"] {
            background: #1a2537;
            border: 1px solid var(--cbb-border);
            border-radius: 8px;
            color: var(--cbb-text);
            padding: 7px 12px;
            font-size: 13px;
            font-family: 'Inter', sans-serif;
        }

        .cbb-controls input[type="date"]:focus {
            outline: none;
            border-color: var(--cbb-blue);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        }

        .cbb-btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 8px 16px;
            border-radius: 9px;
            font-size: 13px; font-weight: 600;
            cursor: pointer; border: none;
            transition: all 0.18s ease;
            text-decoration: none;
        }

        .cbb-btn-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff;
        }
        .cbb-btn-primary:hover { background: linear-gradient(135deg, #60a5fa, #3b82f6); color: #fff; transform: translateY(-1px); }

        .cbb-btn-green {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
        }
        .cbb-btn-green:hover { background: linear-gradient(135deg, #34d399, #10b981); color: #fff; transform: translateY(-1px); }

        .cbb-btn-red {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
        }
        .cbb-btn-red:hover { background: linear-gradient(135deg, #f87171, #ef4444); color: #fff; transform: translateY(-1px); }

        .cbb-btn-ghost {
            background: #1a2537;
            border: 1px solid var(--cbb-border);
            color: var(--cbb-muted);
        }
        .cbb-btn-ghost:hover { border-color: var(--cbb-blue); color: var(--cbb-text); }

        .cbb-btn-sm { padding: 5px 11px; font-size: 12px; }

        /* ===== LEDGER TABLE ===== */
        .cbb-table-wrapper {
            background: #111827;
            border: 1px solid var(--cbb-border);
            border-radius: 16px;
            overflow: hidden;
        }

        .cbb-table-header {
            padding: 18px 22px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--cbb-border);
        }

        .cbb-table-header h5 {
            color: var(--cbb-text);
            font-weight: 700; font-size: 15px; margin: 0;
        }

        .cbb-table {
            width: 100%; border-collapse: collapse;
        }

        .cbb-table thead th {
            background: #0d1626;
            color: var(--cbb-muted);
            font-size: 11px; font-weight: 700;
            letter-spacing: 0.7px; text-transform: uppercase;
            padding: 12px 16px;
            border-bottom: 1px solid var(--cbb-border);
            white-space: nowrap;
        }

        .cbb-table tbody tr {
            border-bottom: 1px solid rgba(30,45,69,0.5);
            transition: background 0.15s;
        }

        .cbb-table tbody tr:hover {
            background: rgba(59,130,246,0.05);
        }

        .cbb-table tbody tr:last-child { border-bottom: none; }

        .cbb-table tbody td {
            padding: 11px 16px;
            color: var(--cbb-text);
            font-size: 13px; vertical-align: middle;
        }

        .cbb-table tfoot td {
            padding: 13px 16px;
            font-weight: 700; font-size: 13px;
            background: #0d1626;
            border-top: 2px solid var(--cbb-border);
            color: var(--cbb-text);
        }

        /* Type badges */
        .type-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600; white-space: nowrap;
        }

        .badge-bank    { background: rgba(59,130,246,0.15); color: #93c5fd; border: 1px solid rgba(59,130,246,0.3); }
        .badge-cash    { background: rgba(16,185,129,0.15); color: #6ee7b7; border: 1px solid rgba(16,185,129,0.3); }
        .badge-transfer{ background: rgba(139,92,246,0.15); color: #c4b5fd; border: 1px solid rgba(139,92,246,0.3); }
        .badge-expense { background: rgba(239,68,68,0.15);  color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); }
        .badge-sir     { background: rgba(245,158,11,0.18); color: #fbbf24; border: 1px solid rgba(245,158,11,0.35); }
        .badge-mondip  { background: rgba(20,184,166,0.18); color: #2dd4bf; border: 1px solid rgba(20,184,166,0.35); }

        /* Amount colors */
        .amt-credit { color: #10b981; font-weight: 700; }
        .amt-debit  { color: #ef4444; font-weight: 700; }
        .amt-balance { color: #3b82f6; font-weight: 700; }
        .amt-neg    { color: #ef4444; }

        .source-chip {
            background: rgba(255,255,255,0.06);
            border-radius: 6px;
            padding: 2px 7px;
            font-size: 11px; color: var(--cbb-muted);
        }

        /* ===== MODAL ===== */
        .cbb-modal-overlay {
            position: fixed; inset: 0;
            background: rgba(5,10,20,0.85);
            backdrop-filter: blur(6px);
            z-index: 9999;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .cbb-modal-overlay.open {
            opacity: 1; visibility: visible;
        }

        .cbb-modal {
            background: linear-gradient(145deg, #1a2537, #111827);
            border: 1px solid var(--cbb-border);
            border-radius: 20px;
            padding: 32px;
            width: 100%; max-width: 500px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
            transform: translateY(20px) scale(0.97);
            transition: transform 0.3s cubic-bezier(0.175,0.885,0.32,1.275);
        }

        .cbb-modal-overlay.open .cbb-modal {
            transform: translateY(0) scale(1);
        }

        .cbb-modal h4 {
            color: var(--cbb-text); font-weight: 800; font-size: 18px;
            margin: 0 0 6px 0;
        }

        .cbb-modal p.sub { color: var(--cbb-muted); font-size: 13px; margin: 0 0 24px 0; }

        .cbb-form-group { margin-bottom: 16px; }

        .cbb-form-group label {
            display: block; color: var(--cbb-muted);
            font-size: 12px; font-weight: 600; letter-spacing: 0.5px;
            text-transform: uppercase; margin-bottom: 7px;
        }

        .cbb-form-control {
            width: 100%; background: #0b1120;
            border: 1px solid var(--cbb-border);
            border-radius: 10px; color: var(--cbb-text);
            padding: 10px 14px; font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s, box-shadow 0.2s;
            box-sizing: border-box;
        }

        .cbb-form-control:focus {
            outline: none;
            border-color: var(--cbb-blue);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        }

        .cbb-form-row {
            display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
        }

        .cbb-modal-footer {
            display: flex; gap: 10px; justify-content: flex-end;
            margin-top: 24px;
        }

        .cbb-icon-header {
            width: 48px; height: 48px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 16px;
        }

        .cbb-icon-header.green { background: rgba(16,185,129,0.15); color: var(--cbb-green); }
        .cbb-icon-header.red   { background: rgba(239,68,68,0.15);  color: var(--cbb-red); }

        /* Toast notification */
        .cbb-toast {
            position: fixed; top: 22px; right: 22px; z-index: 99999;
            background: #1a2537; border: 1px solid var(--cbb-border);
            border-radius: 12px; padding: 14px 20px;
            display: flex; align-items: center; gap: 12px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            transform: translateX(120%);
            transition: transform 0.3s ease;
            min-width: 280px;
        }
        .cbb-toast.show { transform: translateX(0); }
        .cbb-toast .toast-icon { font-size: 20px; }
        .cbb-toast .toast-msg  { color: var(--cbb-text); font-size: 14px; font-weight: 500; }

        /* Page title area */
        .cbb-page-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
        }

        .cbb-page-title {
            display: flex; align-items: center; gap: 14px;
        }

        .cbb-title-icon {
            width: 52px; height: 52px; border-radius: 16px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: #fff;
            box-shadow: 0 8px 24px rgba(59,130,246,0.3);
        }

        .cbb-page-title h2 {
            font-size: 22px; font-weight: 800; color: #1e293b; margin: 0;
        }

        .cbb-page-title p {
            font-size: 13px; color: #64748b; margin: 2px 0 0 0;
        }

        /* Quick filter tabs */
        .quick-filters {
            display: flex; gap: 8px; flex-wrap: wrap;
        }

        .quick-filter-btn {
            padding: 6px 14px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
            cursor: pointer; border: 1px solid var(--cbb-border);
            background: #1a2537; color: var(--cbb-muted);
            transition: all 0.15s;
        }

        .quick-filter-btn:hover, .quick-filter-btn.active {
            background: var(--cbb-blue); color: #fff; border-color: var(--cbb-blue);
        }

        /* Ref link */
        .ref-link {
            font-size: 11px; color: var(--cbb-blue); text-decoration: none;
        }
        .ref-link:hover { text-decoration: underline; }

        /* Auto-entry row style */
        .auto-row td { opacity: 0.92; }

        /* Scrollable table container */
        .table-scroll { overflow-x: auto; }

        @media (max-width: 768px) {
            .cbb-summary-grid { grid-template-columns: repeat(2, 1fr); }
            .cbb-form-row { grid-template-columns: 1fr; }
            .cbb-controls { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body class="vertical-layout vertical-menu-modern 2-columns navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

<?php include 'base/header.php'; ?>
<?php include 'base/menubar.php'; ?>

<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
    <div class="content-wrapper">
        <?php include 'base/breadcrumb.php'; ?>

        <div class="content-body">
            <!-- PAGE HEADER -->
            <div class="cbb-page-header">
                <div class="cbb-page-title">
                    <div class="cbb-title-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <div>
                        <h2>Cash Bank Book</h2>
                        <p>Complete ledger of all cash received, bank deposits & expenses</p>
                    </div>
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <button class="cbb-btn cbb-btn-green" onclick="openModal('modalCashReceived')">
                        <i class="fa-solid fa-plus"></i> Add Cash Received
                    </button>
                    <button class="cbb-btn cbb-btn-red" onclick="openModal('modalExpense')">
                        <i class="fa-solid fa-minus"></i> Add Expense
                    </button>
                </div>
            </div>

            <!-- SUMMARY CARDS -->
            <div class="cbb-summary-grid">
                <div class="cbb-stat-card green">
                    <div class="cbb-stat-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                    <div class="cbb-stat-label">Cash Received</div>
                    <div class="cbb-stat-value">₹<?php echo number_format($totalCashReceived, 2); ?></div>
                </div>
                <div class="cbb-stat-card blue">
                    <div class="cbb-stat-icon"><i class="fa-solid fa-building-columns"></i></div>
                    <div class="cbb-stat-label">Bank Received</div>
                    <div class="cbb-stat-value">₹<?php echo number_format($totalBankReceived, 2); ?></div>
                </div>
                <div class="cbb-stat-card purple">
                    <div class="cbb-stat-icon"><i class="fa-solid fa-right-left"></i></div>
                    <div class="cbb-stat-label">Money Transfer</div>
                    <div class="cbb-stat-value">₹<?php echo number_format($totalMoneyTransfer, 2); ?></div>
                </div>
                <div class="cbb-stat-card gold">
                    <div class="cbb-stat-icon"><i class="fa-solid fa-user-tie"></i></div>
                    <div class="cbb-stat-label">Cash in Sir Hand</div>
                    <div class="cbb-stat-value">₹<?php echo number_format($totalCashSir, 2); ?></div>
                </div>
                <div class="cbb-stat-card teal">
                    <div class="cbb-stat-icon"><i class="fa-solid fa-user"></i></div>
                    <div class="cbb-stat-label">Cash in Mondip Hand</div>
                    <div class="cbb-stat-value">₹<?php echo number_format($totalCashMondip, 2); ?></div>
                </div>
                <div class="cbb-stat-card red">
                    <div class="cbb-stat-icon"><i class="fa-solid fa-receipt"></i></div>
                    <div class="cbb-stat-label">Total Expense</div>
                    <div class="cbb-stat-value">₹<?php echo number_format($totalExpense, 2); ?></div>
                </div>
                <div class="cbb-stat-card <?php echo $netBalance >= 0 ? 'green' : 'red'; ?>">
                    <div class="cbb-stat-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                    <div class="cbb-stat-label">Net Balance</div>
                    <div class="cbb-stat-value <?php echo $netBalance < 0 ? 'amt-neg' : ''; ?>">
                        <?php echo ($netBalance < 0 ? '- ' : '') . '₹' . number_format(abs($netBalance), 2); ?>
                    </div>
                </div>
            </div>

            <!-- FILTER CONTROLS -->
            <div class="cbb-controls">
                <form method="GET" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; flex:1;">
                    <div class="date-group">
                        <label style="color:#94a3b8; font-size:12px; font-weight:600; white-space:nowrap;">From:</label>
                        <input type="date" name="date_from" value="<?php echo htmlspecialchars($dateFrom); ?>" style="min-width:140px;">
                    </div>
                    <div class="date-group">
                        <label style="color:#94a3b8; font-size:12px; font-weight:600; white-space:nowrap;">To:</label>
                        <input type="date" name="date_to" value="<?php echo htmlspecialchars($dateTo); ?>" style="min-width:140px;">
                    </div>
                    <button type="submit" class="cbb-btn cbb-btn-primary">
                        <i class="fa-solid fa-filter"></i> Filter
                    </button>
                </form>
                <div class="quick-filters" style="margin-top: 10px; width: 100%;">
                    <span style="color:#94a3b8; font-size:12px; font-weight:600; align-self:center; margin-right:4px;">Date:</span>
                    <?php
                    $today     = date('Y-m-d');
                    $monthFrom = date('Y-m-01');
                    $lastMonthFrom = date('Y-m-01', strtotime('-1 month'));
                    $lastMonthTo   = date('Y-m-t', strtotime('-1 month'));
                    $yearFrom  = date('Y-01-01');
                    ?>
                    <a href="?date_from=<?php echo $today; ?>&date_to=<?php echo $today; ?>" class="quick-filter-btn <?php echo ($dateFrom==$today&&$dateTo==$today)?'active':''; ?>">Today</a>
                    <a href="?date_from=<?php echo $monthFrom; ?>&date_to=<?php echo $today; ?>" class="quick-filter-btn <?php echo ($dateFrom==$monthFrom&&$dateTo==$today)?'active':''; ?>">This Month</a>
                    <a href="?date_from=<?php echo $lastMonthFrom; ?>&date_to=<?php echo $lastMonthTo; ?>" class="quick-filter-btn">Last Month</a>
                    <a href="?date_from=<?php echo $yearFrom; ?>&date_to=<?php echo $today; ?>" class="quick-filter-btn <?php echo ($dateFrom==$yearFrom&&$dateTo==$today)?'active':''; ?>">This Year</a>
                </div>
                <div class="quick-filters" style="width: 100%; padding-top: 8px; border-top: 1px dashed rgba(255,255,255,0.08);">
                    <span style="color:#94a3b8; font-size:12px; font-weight:600; align-self:center; margin-right:4px;">Filter Rows:</span>
                    <button type="button" class="quick-filter-btn active cat-filter-btn" data-cat="all" onclick="filterCategory('all', this)">All</button>
                    <button type="button" class="quick-filter-btn cat-filter-btn" data-cat="sir" onclick="filterCategory('sir', this)"><i class="fa-solid fa-user-tie" style="color:#f59e0b;"></i> Sir Hand</button>
                    <button type="button" class="quick-filter-btn cat-filter-btn" data-cat="mondip" onclick="filterCategory('mondip', this)"><i class="fa-solid fa-user" style="color:#14b8a6;"></i> Mondip Hand</button>
                    <button type="button" class="quick-filter-btn cat-filter-btn" data-cat="Cash Received" onclick="filterCategory('Cash Received', this)">Cash Received</button>
                    <button type="button" class="quick-filter-btn cat-filter-btn" data-cat="Bank Received" onclick="filterCategory('Bank Received', this)">Bank Received</button>
                    <button type="button" class="quick-filter-btn cat-filter-btn" data-cat="Money Transfer" onclick="filterCategory('Money Transfer', this)">Money Transfer</button>
                    <button type="button" class="quick-filter-btn cat-filter-btn" data-cat="Expense" onclick="filterCategory('Expense', this)">Expense</button>
                </div>
            </div>

            <!-- LEDGER TABLE -->
            <div class="cbb-table-wrapper">
                <div class="cbb-table-header">
                    <h5><i class="fa-solid fa-list-ul" style="color:#3b82f6; margin-right:8px;"></i>Ledger Entries
                        <span style="background:#1a2537; border:1px solid #1e2d45; border-radius:20px; padding:2px 12px; font-size:12px; margin-left:10px; color:#94a3b8; font-weight:500;">
                            <?php echo count($allEntries); ?> records
                        </span>
                    </h5>
                    <span style="font-size:12px; color:#94a3b8;">
                        <?php echo date('d M Y', strtotime($dateFrom)); ?> – <?php echo date('d M Y', strtotime($dateTo)); ?>
                    </span>
                </div>
                <div class="table-scroll">
                    <table class="cbb-table" id="cashBankTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Particular</th>
                                <th>Ref No.</th>
                                <th style="text-align:right;">Credit (₹)</th>
                                <th style="text-align:right;">Debit (₹)</th>
                                <th style="text-align:right;">Balance (₹)</th>
                                <th>Remarks</th>
                                <th>Added By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $counter = 1;
                            $runningBalance = 0;

                            if (empty($allEntries)):
                            ?>
                            <tr>
                                <td colspan="11" style="text-align:center; padding:40px; color:#94a3b8;">
                                    <i class="fa-solid fa-inbox" style="font-size:40px; margin-bottom:12px; display:block; color:#1e2d45;"></i>
                                    No entries found for the selected date range.
                                </td>
                            </tr>
                            <?php
                            else:
                            foreach ($allEntries as $entry):
                                $credit  = floatval($entry['credit_amount']);
                                $debit   = floatval($entry['debit_amount']);
                                $runningBalance += $credit - $debit;
                                $isManual = ($entry['source'] === 'manual');
                                $type     = $entry['entry_type'];

                                if ($type === 'Bank Received')       { $badgeClass = 'badge-bank'; }
                                elseif ($type === 'Cash Received')   { $badgeClass = 'badge-cash'; }
                                elseif ($type === 'Money Transfer')  { $badgeClass = 'badge-transfer'; }
                                elseif ($type === 'Expense')         { $badgeClass = 'badge-expense'; }
                                else                                 { $badgeClass = 'badge-cash'; }

                                if ($type === 'Bank Received')       { $typeIcon = 'fa-building-columns'; }
                                elseif ($type === 'Cash Received')   { $typeIcon = 'fa-money-bill-wave'; }
                                elseif ($type === 'Money Transfer')  { $typeIcon = 'fa-right-left'; }
                                elseif ($type === 'Expense')         { $typeIcon = 'fa-receipt'; }
                                else                                 { $typeIcon = 'fa-circle'; }
                            ?>
                            <tr class="ledger-row <?php echo !$isManual ? 'auto-row' : ''; ?>" data-sir="<?php echo $entry['is_sir'] ? '1' : '0'; ?>" data-mondip="<?php echo $entry['is_mondip'] ? '1' : '0'; ?>" data-type="<?php echo htmlspecialchars($type); ?>">
                                <td style="color:#64748b; font-size:12px;"><?php echo $counter++; ?></td>
                                <td style="white-space:nowrap;">
                                    <span style="font-weight:600; color:#e2e8f0; font-size:13px;"><?php echo date('d M Y', strtotime($entry['entry_date'])); ?></span>
                                </td>
                                <td>
                                    <span class="type-badge <?php echo $badgeClass; ?>">
                                        <i class="fa-solid <?php echo $typeIcon; ?>" style="font-size:10px;"></i>
                                        <?php echo htmlspecialchars($type); ?>
                                    </span>
                                    <?php if (!$isManual): ?>
                                    <span class="source-chip" title="Auto-fetched"><?php echo htmlspecialchars($entry['source'] ?? ''); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td style="max-width:220px; word-break:break-word;">
                                    <?php echo htmlspecialchars($entry['particular'] ?? '—'); ?>
                                    <?php if (!empty($entry['is_sir'])): ?>
                                        <span class="type-badge badge-sir" style="margin-left:4px; font-size:10px; padding:1px 6px;"><i class="fa-solid fa-user-tie"></i> Sir</span>
                                    <?php endif; ?>
                                    <?php if (!empty($entry['is_mondip'])): ?>
                                        <span class="type-badge badge-mondip" style="margin-left:4px; font-size:10px; padding:1px 6px;"><i class="fa-solid fa-user"></i> Mondip</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($entry['transaction_ref'])): ?>
                                        <span style="font-size:12px; color:#93c5fd; font-family:monospace;"><?php echo htmlspecialchars($entry['transaction_ref']); ?></span>
                                    <?php else: ?>
                                        <span style="color:#374151;">—</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:right;">
                                    <?php if ($credit > 0): ?>
                                        <span class="amt-credit">+₹<?php echo number_format($credit, 2); ?></span>
                                    <?php else: ?>
                                        <span style="color:#374151;">—</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:right;">
                                    <?php if ($debit > 0): ?>
                                        <span class="amt-debit">-₹<?php echo number_format($debit, 2); ?></span>
                                    <?php else: ?>
                                        <span style="color:#374151;">—</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:right;">
                                    <span class="<?php echo $runningBalance < 0 ? 'amt-neg' : 'amt-balance'; ?>">
                                        <?php echo ($runningBalance < 0 ? '-' : '') . '₹' . number_format(abs($runningBalance), 2); ?>
                                    </span>
                                </td>
                                <td style="max-width:160px; word-break:break-word; color:#94a3b8; font-size:12px;">
                                    <?php echo htmlspecialchars($entry['remarks'] ?? '—'); ?>
                                </td>
                                <td style="font-size:12px; color:#94a3b8; white-space:nowrap;">
                                    <?php 
                                    $addedById = isset($entry['added_by']) ? $entry['added_by'] : '';
                                    $addedByName = isset($userMap[$addedById]) ? $userMap[$addedById] : $addedById;
                                    echo htmlspecialchars(!empty($addedByName) ? $addedByName : '—'); 
                                    ?>
                                </td>
                                <td>
                                    <?php if ($isManual): ?>
                                        <button class="cbb-btn cbb-btn-red cbb-btn-sm"
                                            onclick="deleteEntry(<?php echo intval($entry['id']); ?>)"
                                            title="Delete entry">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    <?php else: ?>
                                        <span title="Auto-fetched – cannot delete" style="color:#374151; font-size:12px;">
                                            <i class="fa-solid fa-lock"></i>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php
                            endforeach;
                            endif;
                            ?>
                        </tbody>
                        <?php if (!empty($allEntries)): ?>
                        <tfoot>
                            <tr>
                                <td colspan="5" style="text-align:right; color:#94a3b8; font-size:12px; font-weight:700; letter-spacing:0.6px;">TOTAL</td>
                                <td style="text-align:right;" class="amt-credit">+₹<?php echo number_format($totalCredit, 2); ?></td>
                                <td style="text-align:right;" class="amt-debit">-₹<?php echo number_format($totalExpense, 2); ?></td>
                                <td style="text-align:right;" class="<?php echo $netBalance < 0 ? 'amt-neg' : 'amt-balance'; ?>">
                                    <?php echo ($netBalance < 0 ? '-' : '') . '₹' . number_format(abs($netBalance), 2); ?>
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div><!-- /content-body -->
    </div><!-- /content-wrapper -->
</div><!-- /app-content -->


<!-- ========== MODAL: ADD CASH RECEIVED ========== -->
<div class="cbb-modal-overlay" id="modalCashReceived">
    <div class="cbb-modal">
        <div class="cbb-icon-header green">
            <i class="fa-solid fa-money-bill-wave"></i>
        </div>
        <h4>Add Cash Received</h4>
        <p class="sub">Manually record a cash receipt not from an invoice</p>

        <div class="cbb-form-row">
            <div class="cbb-form-group">
                <label>Date</label>
                <input type="date" class="cbb-form-control" id="cr_date" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="cbb-form-group">
                <label>Amount (₹)</label>
                <input type="number" class="cbb-form-control" id="cr_amount" placeholder="0.00" min="0" step="0.01">
            </div>
        </div>

        <div class="cbb-form-group">
            <label>Particular / Description <span style="color:#ef4444;">*</span></label>
            <input type="text" class="cbb-form-control" id="cr_particular" placeholder="e.g. Client advance payment received">
        </div>

        <div class="cbb-form-group">
            <label>Reference No. (optional)</label>
            <input type="text" class="cbb-form-control" id="cr_ref" placeholder="e.g. Invoice no., cheque no.">
        </div>

        <div class="cbb-form-group">
            <label>Remarks</label>
            <textarea class="cbb-form-control" id="cr_remarks" rows="2" placeholder="Any additional notes..."></textarea>
        </div>

        <div class="cbb-modal-footer">
            <button class="cbb-btn cbb-btn-ghost" onclick="closeModal('modalCashReceived')">Cancel</button>
            <button class="cbb-btn cbb-btn-green" id="crSubmitBtn" onclick="submitCashReceived()">
                <i class="fa-solid fa-check"></i> Save Entry
            </button>
        </div>
    </div>
</div>


<!-- ========== MODAL: ADD EXPENSE ========== -->
<div class="cbb-modal-overlay" id="modalExpense">
    <div class="cbb-modal">
        <div class="cbb-icon-header red">
            <i class="fa-solid fa-receipt"></i>
        </div>
        <h4>Add Expense</h4>
        <p class="sub">Record a manual expense / debit entry</p>

        <div class="cbb-form-row">
            <div class="cbb-form-group">
                <label>Date</label>
                <input type="date" class="cbb-form-control" id="exp_date" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="cbb-form-group">
                <label>Amount (₹)</label>
                <input type="number" class="cbb-form-control" id="exp_amount" placeholder="0.00" min="0" step="0.01">
            </div>
        </div>

        <div class="cbb-form-group">
            <label>Particular / Description <span style="color:#ef4444;">*</span></label>
            <input type="text" class="cbb-form-control" id="exp_particular" placeholder="e.g. Office rent, Utility bill">
        </div>

        <div class="cbb-form-group">
            <label>Reference No. (optional)</label>
            <input type="text" class="cbb-form-control" id="exp_ref" placeholder="e.g. Bill no., voucher no.">
        </div>

        <div class="cbb-form-group">
            <label>Remarks</label>
            <textarea class="cbb-form-control" id="exp_remarks" rows="2" placeholder="Any additional notes..."></textarea>
        </div>

        <div class="cbb-modal-footer">
            <button class="cbb-btn cbb-btn-ghost" onclick="closeModal('modalExpense')">Cancel</button>
            <button class="cbb-btn cbb-btn-red" id="expSubmitBtn" onclick="submitExpense()">
                <i class="fa-solid fa-check"></i> Save Entry
            </button>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="cbb-toast" id="cbbToast">
    <span class="toast-icon" id="toastIcon"></span>
    <span class="toast-msg"  id="toastMsg"></span>
</div>

<div class="sidenav-overlay"></div>
<div class="drag-target"></div>
<?php include 'base/footer.php'; ?>

<script src="app-assets/vendors/js/vendors.min.js"></script>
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

<script>
/* ---- Modal helpers ---- */
function openModal(id) {
    document.getElementById(id).classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
    document.body.style.overflow = '';
}

/* Close on overlay click */
document.querySelectorAll('.cbb-modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeModal(overlay.id);
    });
});

/* ---- Toast ---- */
function showToast(msg, success) {
    var t = document.getElementById('cbbToast');
    document.getElementById('toastIcon').textContent = success ? '✅' : '❌';
    document.getElementById('toastMsg').textContent  = msg;
    t.classList.add('show');
    setTimeout(function() { t.classList.remove('show'); }, 3500);
}

/* ---- Submit Cash Received ---- */
function submitCashReceived() {
    var date       = document.getElementById('cr_date').value;
    var particular = document.getElementById('cr_particular').value.trim();
    var amount     = parseFloat(document.getElementById('cr_amount').value);
    var ref        = document.getElementById('cr_ref').value.trim();
    var remarks    = document.getElementById('cr_remarks').value.trim();

    if (!particular) { showToast('Please enter a particular / description.', false); return; }
    if (!amount || amount <= 0) { showToast('Please enter a valid amount.', false); return; }

    var btn = document.getElementById('crSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';

    var fd = new FormData();
    fd.append('action',     'add_cash_received');
    fd.append('entry_date', date);
    fd.append('particular', particular);
    fd.append('amount',     amount);
    fd.append('ref',        ref);
    fd.append('remarks',    remarks);

    fetch('backendFilesFolders/cashBankBookBackend', {method:'POST', body: fd})
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Save Entry';
            if (data.success) {
                showToast(data.message, true);
                closeModal('modalCashReceived');
                setTimeout(() => location.reload(), 1200);
            } else {
                showToast(data.message || 'Error saving entry.', false);
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Save Entry';
            showToast('Network error. Please try again.', false);
        });
}

/* ---- Submit Expense ---- */
function submitExpense() {
    var date       = document.getElementById('exp_date').value;
    var particular = document.getElementById('exp_particular').value.trim();
    var amount     = parseFloat(document.getElementById('exp_amount').value);
    var ref        = document.getElementById('exp_ref').value.trim();
    var remarks    = document.getElementById('exp_remarks').value.trim();

    if (!particular) { showToast('Please enter a particular / description.', false); return; }
    if (!amount || amount <= 0) { showToast('Please enter a valid amount.', false); return; }

    var btn = document.getElementById('expSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';

    var fd = new FormData();
    fd.append('action',     'add_expense');
    fd.append('entry_date', date);
    fd.append('particular', particular);
    fd.append('amount',     amount);
    fd.append('ref',        ref);
    fd.append('remarks',    remarks);

    fetch('backendFilesFolders/cashBankBookBackend', {method:'POST', body: fd})
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Save Entry';
            if (data.success) {
                showToast(data.message, true);
                closeModal('modalExpense');
                setTimeout(() => location.reload(), 1200);
            } else {
                showToast(data.message || 'Error saving entry.', false);
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Save Entry';
            showToast('Network error. Please try again.', false);
        });
}

/* ---- Delete Entry ---- */
function deleteEntry(id) {
    if (!confirm('Are you sure you want to delete this entry?')) return;

    var fd = new FormData();
    fd.append('action', 'delete_entry');
    fd.append('id',     id);

    fetch('backendFilesFolders/cashBankBookBackend', {method:'POST', body: fd})
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, true);
                setTimeout(() => location.reload(), 900);
            } else {
                showToast(data.message || 'Could not delete entry.', false);
            }
        })
        .catch(() => showToast('Network error.', false));
}

/* ---- Filter Category JS ---- */
function filterCategory(cat, btn) {
    document.querySelectorAll('.cat-filter-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    var rows = document.querySelectorAll('.ledger-row');
    rows.forEach(function(row) {
        if (cat === 'all') {
            row.style.display = '';
        } else if (cat === 'sir') {
            row.style.display = row.getAttribute('data-sir') === '1' ? '' : 'none';
        } else if (cat === 'mondip') {
            row.style.display = row.getAttribute('data-mondip') === '1' ? '' : 'none';
        } else {
            row.style.display = row.getAttribute('data-type') === cat ? '' : 'none';
        }
    });
}
</script>

</body>
</html>
