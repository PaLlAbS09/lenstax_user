<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

include '../base/databaseConnection.php';

$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
$action = $_POST['action'] ?? '';

/* -------------------------------------------------------
   AUTO-CREATE TABLE IF NOT EXISTS
------------------------------------------------------- */
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `cash_bank_book` (
  `id`               INT AUTO_INCREMENT PRIMARY KEY,
  `entry_date`       DATE NOT NULL,
  `entry_type`       ENUM('Cash Received','Bank Received','Money Transfer','Expense') NOT NULL,
  `source`           VARCHAR(50) DEFAULT NULL COMMENT 'cashReceived / moneyTransfer / manual',
  `transaction_ref`  VARCHAR(100) DEFAULT NULL,
  `particular`       VARCHAR(500) NOT NULL,
  `credit_amount`    DECIMAL(12,2) DEFAULT 0.00,
  `debit_amount`     DECIMAL(12,2) DEFAULT 0.00,
  `remarks`          TEXT DEFAULT NULL,
  `added_by`         VARCHAR(20) NOT NULL,
  `added_on`         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status`           TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

/* -------------------------------------------------------
   ADD CASH RECEIVED (manual)
------------------------------------------------------- */
if ($action === 'add_cash_received') {
    $entry_date  = mysqli_real_escape_string($conn, $_POST['entry_date'] ?? date('Y-m-d'));
    $particular  = mysqli_real_escape_string($conn, $_POST['particular'] ?? '');
    $amount      = floatval($_POST['amount'] ?? 0);
    $entry_type  = 'Cash Received';
    $remarks     = mysqli_real_escape_string($conn, $_POST['remarks'] ?? '');
    $ref         = mysqli_real_escape_string($conn, $_POST['ref'] ?? '');

    if ($particular == '' || $amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Particular and amount are required.']);
        exit;
    }

    $ins = mysqli_query($conn, "INSERT INTO cash_bank_book 
        SET entry_date='$entry_date', entry_type='$entry_type', source='manual',
            transaction_ref='$ref', particular='$particular',
            credit_amount='$amount', debit_amount='0',
            remarks='$remarks', added_by='$userId'");

    if ($ins) {
        echo json_encode(['success' => true, 'message' => 'Cash received entry added successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB Error: ' . mysqli_error($conn)]);
    }
    exit;
}

/* -------------------------------------------------------
   ADD EXPENSE (manual)
------------------------------------------------------- */
if ($action === 'add_expense') {
    $entry_date  = mysqli_real_escape_string($conn, $_POST['entry_date'] ?? date('Y-m-d'));
    $particular  = mysqli_real_escape_string($conn, $_POST['particular'] ?? '');
    $amount      = floatval($_POST['amount'] ?? 0);
    $entry_type  = 'Expense';
    $remarks     = mysqli_real_escape_string($conn, $_POST['remarks'] ?? '');
    $ref         = mysqli_real_escape_string($conn, $_POST['ref'] ?? '');

    if ($particular == '' || $amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Particular and amount are required.']);
        exit;
    }

    $ins = mysqli_query($conn, "INSERT INTO cash_bank_book 
        SET entry_date='$entry_date', entry_type='$entry_type', source='manual',
            transaction_ref='$ref', particular='$particular',
            credit_amount='0', debit_amount='$amount',
            remarks='$remarks', added_by='$userId'");

    if ($ins) {
        echo json_encode(['success' => true, 'message' => 'Expense entry added successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'DB Error: ' . mysqli_error($conn)]);
    }
    exit;
}

/* -------------------------------------------------------
   DELETE ENTRY (soft delete)
------------------------------------------------------- */
if ($action === 'delete_entry') {
    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
        exit;
    }

    $del = mysqli_query($conn, "UPDATE cash_bank_book SET status='0' WHERE id='$id' AND source='manual'");

    if ($del && mysqli_affected_rows($conn) > 0) {
        echo json_encode(['success' => true, 'message' => 'Entry deleted.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Could not delete – entry not found.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Unknown action.']);
?>
