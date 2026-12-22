<?php
session_start();

// Include your database and functions so $function->dataEncryption() works
include 'base/databaseConnection.php';
include 'config/database.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
$userRole = $_SESSION['userDataLenstaxCrm']['user_role'];

// Read DataTables POST variables
$draw = isset($_POST['draw']) ? $_POST['draw'] : 1;
$row = isset($_POST['start']) ? $_POST['start'] : 0;
$rowperpage = isset($_POST['length']) ? $_POST['length'] : 10; // Rows display per page
$columnIndex = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0; // Column index
$columnName = isset($_POST['columns'][$columnIndex]['data']) ? $_POST['columns'][$columnIndex]['data'] : 'organization_id'; // Column name
$columnSortOrder = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc'; // asc or desc
$searchValue = isset($_POST['search']['value']) ? mysqli_real_escape_string($conn, $_POST['search']['value']) : ''; // Search value

// Setup Search Query Filter
$searchQuery = " ";
$searchCondition = " ";
if ($searchValue != '') {
    $searchCondition = " AND (o.organization_id LIKE '%" . $searchValue . "%' OR 
        o.organization_name LIKE '%" . $searchValue . "%' OR 
        o.based_on_lead LIKE '%" . $searchValue . "%' OR 
        c.first_name LIKE '%" . $searchValue . "%' OR 
        c.last_name LIKE '%" . $searchValue . "%' OR 
        dm.first_name LIKE '%" . $searchValue . "%' OR 
        rm.first_name LIKE '%" . $searchValue . "%' ) ";
}

// Setup Role-based Query
$roleQuery = " ";
if ($userRole != "1") {
    $roleQuery = " AND o.dedicated_manager='" . $userId . "' ";
}

// Base join structure
$baseQuery = " FROM organization_master o
    LEFT JOIN customer_master c ON o.customer_id = c.customer_id
    LEFT JOIN user_table dm ON o.dedicated_manager = dm.user_id AND dm.status = 'ACTIVE'
    LEFT JOIN user_table rm ON o.relationship_manager = rm.user_id AND rm.status = 'ACTIVE'
    WHERE o.status = '1' " . $roleQuery;

// Total number of records WITHOUT filtering
$sel = mysqli_query($conn, "SELECT count(*) as allcount FROM organization_master o WHERE o.status = '1' " . $roleQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];

// Total number of records WITH filtering
$sel = mysqli_query($conn, "SELECT count(*) as allcount " . $baseQuery . $searchCondition);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];

// Map JSON columns to Database columns for proper sorting
$orderColumnMap = array(
    "organization_id" => "o.organization_id",
    "organization_name" => "o.organization_name",
    "based_on_lead" => "o.based_on_lead",
    "customer_name" => "c.first_name",
    "dedicated_manager" => "dm.first_name",
    "relationship_manager" => "rm.first_name"
);
$orderBy = isset($orderColumnMap[$columnName]) ? $orderColumnMap[$columnName] : "o.organization_id";

// Fetch paginated records
$empQuery = "SELECT o.organization_id, o.customer_id, o.organization_name, o.based_on_lead, o.dedicated_manager, o.relationship_manager, o.status,
    c.first_name AS c_first, c.middle_name AS c_middle, c.last_name AS c_last,
    dm.first_name AS dm_first, dm.last_name AS dm_last,
    rm.first_name AS rm_first, rm.last_name AS rm_last "
    . $baseQuery . $searchCondition . " ORDER BY " . $orderBy . " " . $columnSortOrder . " LIMIT " . $row . "," . $rowperpage;

$empRecords = mysqli_query($conn, $empQuery);
$data = array();

while ($rowDB = mysqli_fetch_assoc($empRecords)) {
    $enc_id = $function->dataEncryption($rowDB['organization_id']);

    if ($userRole == '1' || $rowDB['based_on_lead'] != 'Upcoming New') {
        $actionHtml = '<div class="btn-group">
            <div class="dropdown">
                <button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);">
                    <a class="dropdown-item" href="manageOrganization?activeTab=information&value=' . $enc_id . '" target="_blank">Manage Organization</a>
                    <a class="dropdown-item" href="organizationLedger?value=' . $enc_id . '" target="_blank">View Ledger</a>
                    <a class="dropdown-item" href="makePayment?value=' . $enc_id . '" target="_blank">Make Invoice</a>
                    <a class="dropdown-item" href="makeDueBill?value=' . $enc_id . '" target="_blank">Make Due Bill</a>
                </div>
            </div>
        </div>';
    } else {
        $actionHtml = "<span class='text-danger font-weight-bold'>At first convert organization</span>";
    }

    $data[] = array(
        "organization_id" => '<span onclick="organizationFetch(\'' . $rowDB['organization_id'] . '\');" style="cursor: pointer" class="dark-Text">' . $rowDB['organization_id'] . '</span>',
        "organization_name" => $rowDB['organization_name'],
        "based_on_lead" => $rowDB['based_on_lead'],
        "customer_name" => trim($rowDB['c_first'] . ' ' . $rowDB['c_middle'] . ' ' . $rowDB['c_last']),
        "dedicated_manager" => trim($rowDB['dm_first'] . " " . $rowDB['dm_last']),
        "relationship_manager" => trim($rowDB['rm_first'] . " " . $rowDB['rm_last']),
        "action" => $actionHtml
    );
}

echo json_encode(array(
    "draw" => intval($draw),
    "recordsTotal" => intval($totalRecords),
    "recordsFiltered" => intval($totalRecordwithFilter),
    "data" => $data
));