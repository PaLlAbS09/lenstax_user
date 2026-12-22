<?php
ob_start();
session_start();

header('Content-Type: application/json');

include 'base/databaseConnection.php';

function jsonResponse($draw = 0) {
    echo json_encode([
        "draw" => intval($draw),
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);
    exit;
}

function bindParams($stmt, $types, $params) {
    if ($types != "" && count($params) > 0) {
        $bind = [];
        $bind[] = $types;

        foreach ($params as $key => $value) {
            $bind[] = &$params[$key];
        }

        call_user_func_array([$stmt, 'bind_param'], $bind);
    }
}

if (
    !isset($_SESSION['userDataLenstaxCrm']['user_id']) ||
    $_SESSION['userDataLenstaxCrm']['user_id'] == ""
) {
    jsonResponse($_POST['draw'] ?? 0);
}

if (!isset($user_roles) || !in_array(32, $user_roles)) {
    jsonResponse($_POST['draw'] ?? 0);
}

$user_id = $_SESSION['userDataLenstaxCrm']['user_id'];

$draw = intval($_POST['draw'] ?? 0);
$start = intval($_POST['start'] ?? 0);
$length = intval($_POST['length'] ?? 10);

if ($length <= 0) {
    $length = 10;
}

if ($length > 100) {
    $length = 100;
}

$searchValue = trim($_POST['search']['value'] ?? '');

$orderColumnIndex = intval($_POST['order'][0]['column'] ?? 0);
$orderDir = ($_POST['order'][0]['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';

$columns = [
    0 => 'transaction_date',
    1 => 'transaction_id',
    3 => 'particular_details',
    4 => 'credit_amount'
];

$orderColumn = $columns[$orderColumnIndex] ?? 'transaction_date';

$where = "
    WHERE 
        transaction_type = 'INCOME'
        AND transaction_id LIKE 'LT%'
";

$params = [];
$types = "";

if ($user_id != "1000001") {
    $where .= " AND added_by = ? ";
    $params[] = $user_id;
    $types .= "s";
}

if ($searchValue != "") {
    $where .= "
        AND (
            transaction_date LIKE ?
            OR transaction_id LIKE ?
            OR particular_details LIKE ?
            OR credit_amount LIKE ?
        )
    ";

    $searchParam = "%" . $searchValue . "%";

    for ($i = 0; $i < 4; $i++) {
        $params[] = $searchParam;
        $types .= "s";
    }
}

/* Total without search */
$totalWhere = "
    WHERE 
        transaction_type = 'INCOME'
        AND transaction_id LIKE 'LT%'
";

$totalParams = [];
$totalTypes = "";

if ($user_id != "1000001") {
    $totalWhere .= " AND added_by = ? ";
    $totalParams[] = $user_id;
    $totalTypes .= "s";
}

$totalSql = "
    SELECT COUNT(*) AS total 
    FROM income_expense_details 
    $totalWhere
";

$totalStmt = mysqli_prepare($conn, $totalSql);
bindParams($totalStmt, $totalTypes, $totalParams);
mysqli_stmt_execute($totalStmt);
$totalResult = mysqli_stmt_get_result($totalStmt);
$totalRow = mysqli_fetch_assoc($totalResult);
$recordsTotal = intval($totalRow['total'] ?? 0);

/* Total with search */
$filteredSql = "
    SELECT COUNT(*) AS total 
    FROM income_expense_details 
    $where
";

$filteredStmt = mysqli_prepare($conn, $filteredSql);
bindParams($filteredStmt, $types, $params);
mysqli_stmt_execute($filteredStmt);
$filteredResult = mysqli_stmt_get_result($filteredStmt);
$filteredRow = mysqli_fetch_assoc($filteredResult);
$recordsFiltered = intval($filteredRow['total'] ?? 0);

/* Main data only from income_expense_details */
$dataSql = "
    SELECT 
        transaction_date,
        transaction_id,
        particular_details,
        credit_amount,
        added_by
    FROM income_expense_details
    $where
    ORDER BY $orderColumn $orderDir
    LIMIT ?, ?
";

$dataParams = $params;
$dataTypes = $types . "ii";
$dataParams[] = $start;
$dataParams[] = $length;

$dataStmt = mysqli_prepare($conn, $dataSql);
bindParams($dataStmt, $dataTypes, $dataParams);
mysqli_stmt_execute($dataStmt);
$dataResult = mysqli_stmt_get_result($dataStmt);

$rows = [];
$transactionIds = [];
$userIds = [];

while ($row = mysqli_fetch_assoc($dataResult)) {
    $rows[] = $row;
    $transactionIds[] = $row['transaction_id'];
    $userIds[] = $row['added_by'];
}

$organizationMap = [];
$userMap = [];

/* Fetch organization only for current 10 rows */
if (count($transactionIds) > 0) {
    $transactionIds = array_values(array_unique($transactionIds));
    $placeholders = implode(',', array_fill(0, count($transactionIds), '?'));

    $orgSql = "
        SELECT 
            inv.invoice_id,
            MAX(org.organization_name) AS organization_name
        FROM invoice_details AS inv
        LEFT JOIN organization_master AS org 
            ON org.organization_id = inv.organization_id
        WHERE inv.invoice_id IN ($placeholders)
        GROUP BY inv.invoice_id
    ";

    $orgStmt = mysqli_prepare($conn, $orgSql);
    bindParams($orgStmt, str_repeat("s", count($transactionIds)), $transactionIds);
    mysqli_stmt_execute($orgStmt);
    $orgResult = mysqli_stmt_get_result($orgStmt);

    while ($orgRow = mysqli_fetch_assoc($orgResult)) {
        $organizationMap[$orgRow['invoice_id']] = $orgRow['organization_name'];
    }
}

/* Fetch received by only for current 10 rows */
if (count($userIds) > 0) {
    $userIds = array_values(array_unique($userIds));
    $placeholders = implode(',', array_fill(0, count($userIds), '?'));

    $userSql = "
        SELECT 
            user_id,
            CONCAT(first_name, ' ', last_name) AS user_name
        FROM user_table
        WHERE user_id IN ($placeholders)
    ";

    $userStmt = mysqli_prepare($conn, $userSql);
    bindParams($userStmt, str_repeat("s", count($userIds)), $userIds);
    mysqli_stmt_execute($userStmt);
    $userResult = mysqli_stmt_get_result($userStmt);

    while ($userRow = mysqli_fetch_assoc($userResult)) {
        $userMap[$userRow['user_id']] = $userRow['user_name'];
    }
}

$data = [];

foreach ($rows as $row) {
    $transaction_id = htmlspecialchars($row['transaction_id']);
    $encrypted_id = urlencode($function->dataEncryption($row['transaction_id']));

    $transactionLink = '
        <a href="taxInvoice?value=' . $encrypted_id . '" target="_blank">
            ' . $transaction_id . '
        </a>
    ';

    $organizationName = $organizationMap[$row['transaction_id']] ?? 'N/A';
    $receivedBy = $userMap[$row['added_by']] ?? '';

    $data[] = [
        htmlspecialchars($row['transaction_date'] ?? ''),
        $transactionLink,
        htmlspecialchars($organizationName),
        htmlspecialchars($row['particular_details'] ?? ''),
        htmlspecialchars($row['credit_amount'] ?? '0'),
        htmlspecialchars($receivedBy)
    ];
}

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $recordsTotal,
    "recordsFiltered" => $recordsFiltered,
    "data" => $data
]);
exit;
?>