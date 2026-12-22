<?php
ob_start();
session_start();

header('Content-Type: application/json');

include 'base/databaseConnection.php';

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function amountFormat($value) {
    return number_format((float)$value, 2, ".", "");
}

function blankResponse($draw = 0) {
    echo json_encode([
        "draw" => intval($draw),
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "footerProfessionalFees" => "0.00",
        "footerGovernmentFees" => "0.00",
        "footerOthersFees" => "0.00",
        "footerTotalFees" => "0.00"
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
    blankResponse($_POST['draw'] ?? 0);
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
$orderDir = ($_POST['order'][0]['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

$orderColumns = [
    0 => 'organization_id',
    1 => 'organization_name',
    2 => 'customer_name',
    3 => 'pending_professional_fees',
    4 => 'pending_government_fees',
    5 => 'pending_other_fees',
    6 => 'pending_total_fees'
];

$orderColumn = $orderColumns[$orderColumnIndex] ?? 'organization_id';

$baseWhere = " WHERE om.status = '1' ";
$baseParams = [];
$baseTypes = "";

if ($currentUserRole != 1 && $currentUserRole != "1") {
    $baseWhere .= " AND om.dedicated_manager = ? ";
    $baseParams[] = $currentUserId;
    $baseTypes .= "s";
}

$searchWhere = "";
$searchParams = $baseParams;
$searchTypes = $baseTypes;

if ($searchValue != "") {
    $searchWhere = "
        AND (
            om.organization_id LIKE ?
            OR om.organization_name LIKE ?
            OR CONCAT(IFNULL(cm.first_name,''), ' ', IFNULL(cm.middle_name,''), ' ', IFNULL(cm.last_name,'')) LIKE ?
        )
    ";

    $searchParam = "%" . $searchValue . "%";

    for ($i = 0; $i < 3; $i++) {
        $searchParams[] = $searchParam;
        $searchTypes .= "s";
    }
}

/*
    Original slow process:
    organization loop er vitore payment_details query chhilo.

    New fast process:
    payment_details ke organization_id diye GROUP BY kore pending amount calculate korche.
*/

$aggregateBaseSql = "
    SELECT
        om.organization_id,
        om.organization_name,
        TRIM(CONCAT(IFNULL(cm.first_name,''), ' ', IFNULL(cm.middle_name,''), ' ', IFNULL(cm.last_name,''))) AS customer_name,

        SUM(IFNULL(pd.total_professional_fees,0)) AS total_professional_fees,
        SUM(IFNULL(pd.paid_professional_fees,0)) AS paid_professional_fees,

        SUM(IFNULL(pd.govt_fees,0)) AS total_government_fees,
        SUM(IFNULL(pd.paid_govt_fees,0)) AS paid_government_fees,

        SUM(IFNULL(pd.other_fees,0)) AS total_other_fees,
        SUM(IFNULL(pd.paid_other_fees,0)) AS paid_other_fees,

        (
            SUM(IFNULL(pd.total_professional_fees,0)) - SUM(IFNULL(pd.paid_professional_fees,0))
        ) AS pending_professional_fees,

        (
            SUM(IFNULL(pd.govt_fees,0)) - SUM(IFNULL(pd.paid_govt_fees,0))
        ) AS pending_government_fees,

        (
            SUM(IFNULL(pd.other_fees,0)) - SUM(IFNULL(pd.paid_other_fees,0))
        ) AS pending_other_fees,

        (
            (SUM(IFNULL(pd.total_professional_fees,0)) - SUM(IFNULL(pd.paid_professional_fees,0))) +
            (SUM(IFNULL(pd.govt_fees,0)) - SUM(IFNULL(pd.paid_govt_fees,0))) +
            (SUM(IFNULL(pd.other_fees,0)) - SUM(IFNULL(pd.paid_other_fees,0)))
        ) AS pending_total_fees

    FROM organization_master AS om

    JOIN customer_master AS cm
        ON cm.customer_id = om.customer_id

    JOIN payment_details AS pd
        ON pd.organization_id = om.organization_id

    $baseWhere

    GROUP BY 
        om.organization_id,
        om.organization_name,
        cm.first_name,
        cm.middle_name,
        cm.last_name

    HAVING pending_total_fees <> 0
";

$aggregateSearchSql = "
    SELECT
        om.organization_id,
        om.organization_name,
        TRIM(CONCAT(IFNULL(cm.first_name,''), ' ', IFNULL(cm.middle_name,''), ' ', IFNULL(cm.last_name,''))) AS customer_name,

        SUM(IFNULL(pd.total_professional_fees,0)) AS total_professional_fees,
        SUM(IFNULL(pd.paid_professional_fees,0)) AS paid_professional_fees,

        SUM(IFNULL(pd.govt_fees,0)) AS total_government_fees,
        SUM(IFNULL(pd.paid_govt_fees,0)) AS paid_government_fees,

        SUM(IFNULL(pd.other_fees,0)) AS total_other_fees,
        SUM(IFNULL(pd.paid_other_fees,0)) AS paid_other_fees,

        (
            SUM(IFNULL(pd.total_professional_fees,0)) - SUM(IFNULL(pd.paid_professional_fees,0))
        ) AS pending_professional_fees,

        (
            SUM(IFNULL(pd.govt_fees,0)) - SUM(IFNULL(pd.paid_govt_fees,0))
        ) AS pending_government_fees,

        (
            SUM(IFNULL(pd.other_fees,0)) - SUM(IFNULL(pd.paid_other_fees,0))
        ) AS pending_other_fees,

        (
            (SUM(IFNULL(pd.total_professional_fees,0)) - SUM(IFNULL(pd.paid_professional_fees,0))) +
            (SUM(IFNULL(pd.govt_fees,0)) - SUM(IFNULL(pd.paid_govt_fees,0))) +
            (SUM(IFNULL(pd.other_fees,0)) - SUM(IFNULL(pd.paid_other_fees,0)))
        ) AS pending_total_fees

    FROM organization_master AS om

    JOIN customer_master AS cm
        ON cm.customer_id = om.customer_id

    JOIN payment_details AS pd
        ON pd.organization_id = om.organization_id

    $baseWhere
    $searchWhere

    GROUP BY 
        om.organization_id,
        om.organization_name,
        cm.first_name,
        cm.middle_name,
        cm.last_name

    HAVING pending_total_fees <> 0
";

/* Total without search */
$totalSql = "SELECT COUNT(*) AS total FROM ($aggregateBaseSql) AS total_report";
$totalStmt = mysqli_prepare($conn, $totalSql);
bindParams($totalStmt, $baseTypes, $baseParams);
mysqli_stmt_execute($totalStmt);
$totalResult = mysqli_stmt_get_result($totalStmt);
$totalRow = mysqli_fetch_assoc($totalResult);
$recordsTotal = intval($totalRow['total'] ?? 0);

/* Total with search */
$filteredSql = "SELECT COUNT(*) AS total FROM ($aggregateSearchSql) AS filtered_report";
$filteredStmt = mysqli_prepare($conn, $filteredSql);
bindParams($filteredStmt, $searchTypes, $searchParams);
mysqli_stmt_execute($filteredStmt);
$filteredResult = mysqli_stmt_get_result($filteredStmt);
$filteredRow = mysqli_fetch_assoc($filteredResult);
$recordsFiltered = intval($filteredRow['total'] ?? 0);

/* Footer totals with search */
$footerSql = "
    SELECT
        SUM(pending_professional_fees) AS footer_professional,
        SUM(pending_government_fees) AS footer_government,
        SUM(pending_other_fees) AS footer_other,
        SUM(pending_total_fees) AS footer_total
    FROM ($aggregateSearchSql) AS footer_report
";

$footerStmt = mysqli_prepare($conn, $footerSql);
bindParams($footerStmt, $searchTypes, $searchParams);
mysqli_stmt_execute($footerStmt);
$footerResult = mysqli_stmt_get_result($footerStmt);
$footerRow = mysqli_fetch_assoc($footerResult);

$footerProfessionalFees = amountFormat($footerRow['footer_professional'] ?? 0);
$footerGovernmentFees = amountFormat($footerRow['footer_government'] ?? 0);
$footerOthersFees = amountFormat($footerRow['footer_other'] ?? 0);
$footerTotalFees = amountFormat($footerRow['footer_total'] ?? 0);

/* Data query */
$dataSql = "
    SELECT *
    FROM ($aggregateSearchSql) AS final_report
    ORDER BY $orderColumn $orderDir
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

$data = [];

while ($row = mysqli_fetch_assoc($dataResult)) {

    $organizationId = $row['organization_id'];
    $encryptedOrganizationId = urlencode($function->dataEncryption($organizationId));
    $reportLink = "reportPendingFeesOrganizationWise?value=" . $encryptedOrganizationId;

    $data[] = [
        '<a href="' . $reportLink . '" target="_blank">' . h($organizationId) . '</a>',
        '<a href="' . $reportLink . '" target="_blank">' . h($row['organization_name']) . '</a>',
        '<a href="' . $reportLink . '" target="_blank">' . h($row['customer_name']) . '</a>',
        amountFormat($row['pending_professional_fees']),
        amountFormat($row['pending_government_fees']),
        amountFormat($row['pending_other_fees']),
        amountFormat($row['pending_total_fees'])
    ];
}

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $recordsTotal,
    "recordsFiltered" => $recordsFiltered,
    "data" => $data,
    "footerProfessionalFees" => $footerProfessionalFees,
    "footerGovernmentFees" => $footerGovernmentFees,
    "footerOthersFees" => $footerOthersFees,
    "footerTotalFees" => $footerTotalFees
]);
exit;
?>