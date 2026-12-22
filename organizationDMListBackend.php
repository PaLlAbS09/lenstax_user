<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

// Protect endpoint
if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']==""){
    header('Content-Type: application/json');
    echo json_encode(["draw"=>0, "recordsTotal"=>0, "recordsFiltered"=>0, "data"=>[]]);
    exit;
}

global $user_roles;
global $function;

$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? mysqli_real_escape_string($conn, $_POST['search']['value']) : '';

$userRole = $_SESSION['userDataLenstaxCrm']['user_role'] ?? '';
$userId = $_SESSION['userDataLenstaxCrm']['user_id'] ?? '';

// Base filter: active organizations
$where = "o.status='1'";

// If not an admin (role 1), limit to organizations assigned to the dedicated manager
// if($userRole !== "1"){
//     $where .= " AND o.dedicated_manager='".mysqli_real_escape_string($conn, $userId)."'";
// }

// total without search
$totalQuery = mysqli_query($conn, "SELECT COUNT(o.organization_id) as cnt FROM organization_master o WHERE $where");
$totalRecords = $totalQuery ? intval(mysqli_fetch_assoc($totalQuery)['cnt']) : 0;

// apply search (also search dedicated manager name)
if(!empty($searchValue)){
    $s = "%$searchValue%";
    $where .= " AND (o.organization_id LIKE '".mysqli_real_escape_string($conn,$s)."' OR o.organization_name LIKE '".mysqli_real_escape_string($conn,$s)."' OR c.first_name LIKE '".mysqli_real_escape_string($conn,$s)."' OR c.last_name LIKE '".mysqli_real_escape_string($conn,$s)."' OR ud.first_name LIKE '".mysqli_real_escape_string($conn,$s)."' OR ud.last_name LIKE '".mysqli_real_escape_string($conn,$s)."')";
}

// filtered count
$filteredQuery = mysqli_query($conn, "SELECT COUNT(o.organization_id) as cnt FROM organization_master o LEFT JOIN customer_master c ON o.customer_id = c.customer_id LEFT JOIN user_table ud ON o.dedicated_manager = ud.user_id WHERE $where");
$filteredRecords = $filteredQuery ? intval(mysqli_fetch_assoc($filteredQuery)['cnt']) : 0;

// prepare lookup for users
$active_users = array();
$selectUsers = mysqli_query($conn, "SELECT user_id, first_name, last_name FROM user_table WHERE status='ACTIVE' ORDER BY first_name");
if($selectUsers){
    while($u = mysqli_fetch_assoc($selectUsers)){
        $active_users[$u['user_id']] = trim($u['first_name'].' '.$u['last_name']);
    }
}

// ordering
$columns = array(0 => 'o.organization_id', 1 => 'o.organization_name', 2 => 'o.based_on_lead', 3 => 'c.first_name', 4 => 'o.dedicated_manager', 5 => 'o.relationship_manager', 6 => 'o.opening_balance', 7 => 'o.status', 8 => 'o.organization_id');
$orderColumnIndex = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc';
$orderBy = $columns[$orderColumnIndex] ?? 'o.organization_id';

$queryStr = "SELECT o.organization_id, o.organization_name, o.based_on_lead, o.dedicated_manager, o.relationship_manager, o.opening_balance, o.status, c.first_name, c.middle_name, c.last_name, ud.first_name AS dedicated_first_name, ud.last_name AS dedicated_last_name FROM organization_master o LEFT JOIN customer_master c ON o.customer_id = c.customer_id LEFT JOIN user_table ud ON o.dedicated_manager = ud.user_id WHERE $where ORDER BY $orderBy $orderDir LIMIT $start, $length";
$query = mysqli_query($conn, $queryStr);

$data = array();
$counter = $start + 1;

if($query){
    while($order = mysqli_fetch_assoc($query)){
        $row = array();
        $customerName = trim(($order['first_name'] ?? '') . ' ' . ($order['middle_name'] ?? '') . ' ' . ($order['last_name'] ?? ''));
        $encId = isset($function) ? $function->dataEncryption($order['organization_id']) : $order['organization_id'];

        $row[] = '<span class="product-name">' . $order['organization_id'] . '<input type="hidden" id="valueId'.$counter.'" value="'.$encId.'"></span>';
        $row[] = $order['organization_name'];
        $row[] = $order['based_on_lead'] . " Lead";
        $row[] = '<span id="payment_amount">' . htmlspecialchars($customerName) . '</span>';

        // dedicated manager / relationship manager display
        $row[] = isset($active_users[$order['dedicated_manager']]) ? $active_users[$order['dedicated_manager']] : '';
        $row[] = isset($active_users[$order['relationship_manager']]) ? $active_users[$order['relationship_manager']] : '';

        $row[] = $order['opening_balance'];

        $row[] = ($order['status'] == "1") ? "Active" : "Inactive";

        $actionHtml = '<a class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light" href="manageOrganization?activeTab=information&value='.$encId.'" target="_blank">View</a>';

        $row[] = '<div class="product-action">' . $actionHtml . '</div>';
        $row['DT_RowClass'] = 'dark-Text';

        $data[] = $row;
        $counter++;
    }
}

$response = array(
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $filteredRecords,
    "data" => $data
);
ob_clean();
header('Content-Type: application/json');
echo json_encode($response);
exit;
