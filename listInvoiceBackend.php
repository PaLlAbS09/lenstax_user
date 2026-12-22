<?php
ob_start();
session_start();

header('Content-Type: application/json');

include 'base/databaseConnection.php';

function blankDataTableResponse($draw = 0) {
    echo json_encode([
        "draw" => intval($draw),
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);
    exit;
}

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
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
    blankDataTableResponse($_POST['draw'] ?? 0);
}

if (!isset($user_roles) || !(in_array(32, $user_roles) || in_array(33, $user_roles) || in_array(34, $user_roles))) {
    blankDataTableResponse($_POST['draw'] ?? 0);
}

$currentUserId = $_SESSION['userDataLenstaxCrm']['user_id'];
$currentUserRole = $_SESSION['userDataLenstaxCrm']['user_role'] ?? '';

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

$orderColumns = [
    0 => 'invoice_id',
    3 => 'total_professional_fees',
    4 => 'total_government_fees',
    5 => 'total_other_fees',
    6 => 'total_fees',
    7 => 'paid_through',
    8 => 'remerks'
];

$orderColumn = $orderColumns[$orderColumnIndex] ?? 'invoice_id';

$baseWhere = " WHERE 1=1 ";
$baseParams = [];
$baseTypes = "";

if ($currentUserRole != 1 && $currentUserRole != "1") {
    $baseWhere .= " AND received_by = ? ";
    $baseParams[] = $currentUserId;
    $baseTypes .= "s";
}

$totalSql = "SELECT COUNT(*) AS total FROM invoice_payment_details $baseWhere";
$totalStmt = mysqli_prepare($conn, $totalSql);
bindParams($totalStmt, $baseTypes, $baseParams);
mysqli_stmt_execute($totalStmt);
$totalResult = mysqli_stmt_get_result($totalStmt);
$totalRow = mysqli_fetch_assoc($totalResult);
$recordsTotal = intval($totalRow['total'] ?? 0);

$data = [];

if ($searchValue == "") {

    $recordsFiltered = $recordsTotal;

    $dataSql = "
        SELECT 
            invoice_id,
            organization_id,
            customer_id,
            total_professional_fees,
            total_government_fees,
            total_other_fees,
            total_fees,
            paid_through,
            remerks
        FROM invoice_payment_details
        $baseWhere
        ORDER BY $orderColumn $orderDir
        LIMIT ?, ?
    ";

    $dataParams = $baseParams;
    $dataTypes = $baseTypes . "ii";
    $dataParams[] = $start;
    $dataParams[] = $length;

    $dataStmt = mysqli_prepare($conn, $dataSql);
    bindParams($dataStmt, $dataTypes, $dataParams);
    mysqli_stmt_execute($dataStmt);
    $dataResult = mysqli_stmt_get_result($dataStmt);

    $rows = [];
    $organizationIds = [];
    $customerIds = [];

    while ($row = mysqli_fetch_assoc($dataResult)) {
        $rows[] = $row;

        if (!empty($row['organization_id'])) {
            $organizationIds[] = $row['organization_id'];
        }

        if (!empty($row['customer_id'])) {
            $customerIds[] = $row['customer_id'];
        }
    }

    $organizationMap = [];
    $customerMap = [];

    if (count($organizationIds) > 0) {
        $organizationIds = array_values(array_unique($organizationIds));
        $placeholders = implode(',', array_fill(0, count($organizationIds), '?'));

        $orgSql = "
            SELECT organization_id, organization_name
            FROM organization_master
            WHERE organization_id IN ($placeholders)
        ";

        $orgStmt = mysqli_prepare($conn, $orgSql);
        bindParams($orgStmt, str_repeat("s", count($organizationIds)), $organizationIds);
        mysqli_stmt_execute($orgStmt);
        $orgResult = mysqli_stmt_get_result($orgStmt);

        while ($orgRow = mysqli_fetch_assoc($orgResult)) {
            $organizationMap[$orgRow['organization_id']] = $orgRow['organization_name'];
        }
    }

    if (count($customerIds) > 0) {
        $customerIds = array_values(array_unique($customerIds));
        $placeholders = implode(',', array_fill(0, count($customerIds), '?'));

        $customerSql = "
            SELECT 
                customer_id,
                TRIM(CONCAT(IFNULL(first_name,''), ' ', IFNULL(middle_name,''), ' ', IFNULL(last_name,''))) AS customer_name
            FROM customer_master
            WHERE customer_id IN ($placeholders)
        ";

        $customerStmt = mysqli_prepare($conn, $customerSql);
        bindParams($customerStmt, str_repeat("s", count($customerIds)), $customerIds);
        mysqli_stmt_execute($customerStmt);
        $customerResult = mysqli_stmt_get_result($customerStmt);

        while ($customerRow = mysqli_fetch_assoc($customerResult)) {
            $customerMap[$customerRow['customer_id']] = $customerRow['customer_name'];
        }
    }

    foreach ($rows as $row) {
        $invoiceId = $row['invoice_id'];
        $encryptedInvoiceId = urlencode($function->dataEncryption($invoiceId));

        $action = '
            <div class="btn-group">
                <div class="dropdown">
                    <button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Action
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="editInvoice?invoiceId=' . $encryptedInvoiceId . '" target="_blank">Update Invoice</a>
                        <a class="dropdown-item" href="taxInvoice?value=' . $encryptedInvoiceId . '" target="_blank">View Invoice</a>
                    </div>
                </div>
            </div>
        ';

        $data[] = [
            h($invoiceId),
            h($organizationMap[$row['organization_id']] ?? ''),
            h($customerMap[$row['customer_id']] ?? ''),
            h($row['total_professional_fees']),
            h($row['total_government_fees']),
            h($row['total_other_fees']),
            h($row['total_fees']),
            h($row['paid_through']),
            h($row['remerks']),
            $action
        ];
    }

} else {

    $searchParam = "%" . $searchValue . "%";

    $searchWhere = $baseWhere . "
        AND (
            ipd.invoice_id LIKE ?
            OR org.organization_name LIKE ?
            OR CONCAT(IFNULL(cus.first_name,''), ' ', IFNULL(cus.middle_name,''), ' ', IFNULL(cus.last_name,'')) LIKE ?
            OR ipd.total_professional_fees LIKE ?
            OR ipd.total_government_fees LIKE ?
            OR ipd.total_other_fees LIKE ?
            OR ipd.total_fees LIKE ?
            OR ipd.paid_through LIKE ?
            OR ipd.remerks LIKE ?
        )
    ";

    $searchParams = $baseParams;
    $searchTypes = $baseTypes;

    for ($i = 0; $i < 9; $i++) {
        $searchParams[] = $searchParam;
        $searchTypes .= "s";
    }

    $joinSql = "
        FROM invoice_payment_details AS ipd
        LEFT JOIN organization_master AS org 
            ON org.organization_id = ipd.organization_id
        LEFT JOIN customer_master AS cus 
            ON cus.customer_id = ipd.customer_id
    ";

    $filteredSql = "
        SELECT COUNT(*) AS total
        $joinSql
        $searchWhere
    ";

    $filteredStmt = mysqli_prepare($conn, $filteredSql);
    bindParams($filteredStmt, $searchTypes, $searchParams);
    mysqli_stmt_execute($filteredStmt);
    $filteredResult = mysqli_stmt_get_result($filteredStmt);
    $filteredRow = mysqli_fetch_assoc($filteredResult);
    $recordsFiltered = intval($filteredRow['total'] ?? 0);

    $dataSql = "
        SELECT
            ipd.invoice_id,
            ipd.total_professional_fees,
            ipd.total_government_fees,
            ipd.total_other_fees,
            ipd.total_fees,
            ipd.paid_through,
            ipd.remerks,
            org.organization_name,
            TRIM(CONCAT(IFNULL(cus.first_name,''), ' ', IFNULL(cus.middle_name,''), ' ', IFNULL(cus.last_name,''))) AS customer_name
        $joinSql
        $searchWhere
        ORDER BY ipd.$orderColumn $orderDir
        LIMIT ?, ?
    ";

    $dataParams = $searchParams;
    $dataTypes = $searchTypes . "ii";
    $dataParams[] = $start;
    $dataParams[] = $length;

    $dataStmt = mysqli_prepare($conn, $dataSql);
    bindParams($dataStmt, $dataTypes, $dataParams);
    mysqli_stmt_execute($dataStmt);
    $dataResult = mysqli_stmt_get_result($dataStmt);

    while ($row = mysqli_fetch_assoc($dataResult)) {
        $invoiceId = $row['invoice_id'];
        $encryptedInvoiceId = urlencode($function->dataEncryption($invoiceId));

        $action = '
            <div class="btn-group">
                <div class="dropdown">
                    <button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Action
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="editInvoice?invoiceId=' . $encryptedInvoiceId . '" target="_blank">Update Invoice</a>
                        <a class="dropdown-item" href="taxInvoice?value=' . $encryptedInvoiceId . '" target="_blank">View Invoice</a>
                    </div>
                </div>
            </div>
        ';

        $data[] = [
            h($invoiceId),
            h($row['organization_name']),
            h($row['customer_name']),
            h($row['total_professional_fees']),
            h($row['total_government_fees']),
            h($row['total_other_fees']),
            h($row['total_fees']),
            h($row['paid_through']),
            h($row['remerks']),
            $action
        ];
    }
}

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $recordsTotal,
    "recordsFiltered" => $recordsFiltered,
    "data" => $data
]);
exit;
?>