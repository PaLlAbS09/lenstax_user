<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

// Prevent unauthorized access
if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") {
    header('Content-Type: application/json');
    echo json_encode(["data" => []]);
    exit;
}

// DataTables parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? mysqli_real_escape_string($conn, $_POST['search']['value']) : '';

$userRole = $_SESSION['userDataLenstaxCrm']['user_role'] ?? '';
$userId = $_SESSION['userDataLenstaxCrm']['user_id'] ?? '';

$where = "o.status='1'";
if ($userRole != "1") {
    $where .= " AND o.dedicated_manager='$userId'";
}

// Get total records
$totalQuery = mysqli_query($conn, "SELECT COUNT(o.organization_id) as count FROM organization_master o WHERE $where");
$totalRecords = $totalQuery ? mysqli_fetch_assoc($totalQuery)['count'] : 0;

// Apply Search Filter
if (!empty($searchValue)) {
    $where .= " AND (o.organization_name LIKE '%$searchValue%' OR c.first_name LIKE '%$searchValue%' OR c.last_name LIKE '%$searchValue%' OR o.organization_id LIKE '%$searchValue%')";
}

// Get Filtered records
$filteredQuery = mysqli_query($conn, "SELECT COUNT(o.organization_id) as count FROM organization_master o LEFT JOIN customer_master c ON o.customer_id = c.customer_id WHERE $where");
$filteredRecords = $filteredQuery ? mysqli_fetch_assoc($filteredQuery)['count'] : 0;

// Prepare dropdown options
$active_users = array();
$baseManagerOptions = '<option value="">-- Select Dedicated Manager --</option>';
$baseRMOptions = '<option value="">-- Select Relationship Manager --</option>';

$selectUsers = mysqli_query($conn, "SELECT user_id, first_name, last_name FROM user_table WHERE status='ACTIVE' ORDER BY first_name");
if($selectUsers){
    while($u = mysqli_fetch_assoc($selectUsers)){
        $active_users[$u['user_id']] = trim($u['first_name'] . ' ' . $u['last_name']);
        $baseManagerOptions .= '<option value="'.$u['user_id'].'">'.htmlspecialchars($u['first_name'].' '.$u['last_name']).'</option>';
        $baseRMOptions .= '<option value="'.$u['user_id'].'">'.htmlspecialchars($u['first_name'].' '.$u['last_name']).'</option>';
    }
}

// Query configuration
$columns = array(
    0 => 'o.organization_id', 1 => 'o.organization_name', 2 => 'o.based_on_lead',
    3 => 'c.first_name', 4 => 'o.dedicated_manager', 5 => 'o.relationship_manager',
    6 => 'o.opening_balance', 7 => 'o.status', 8 => 'o.organization_id'
);
$orderColumnIndex = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc';
$orderBy = $columns[$orderColumnIndex] ?? 'o.organization_id';

$queryStr = "SELECT o.organization_id, o.organization_name, o.based_on_lead, o.dedicated_manager, o.relationship_manager, o.opening_balance, o.status, c.first_name, c.middle_name, c.last_name FROM organization_master o LEFT JOIN customer_master c ON o.customer_id = c.customer_id WHERE $where ORDER BY $orderBy $orderDir LIMIT $start, $length";
$query = mysqli_query($conn, $queryStr);

$data = array();
$counter = $start + 1;
global $user_roles;
global $function;

if($query) {
    while($order = mysqli_fetch_assoc($query)) {
        $row = array();
        $customerName = trim(($order['first_name'] ?? '') . ' ' . ($order['middle_name'] ?? '') . ' ' . ($order['last_name'] ?? ''));
        $encId = isset($function) ? $function->dataEncryption($order['organization_id']) : $order['organization_id'];

        $row[] = '<span class="product-name">' . $order['organization_id'] . '<input type="hidden" id="valueId'.$counter.'" value="'.$encId.'"></span>';
        $row[] = $order['organization_name'];
        $row[] = $order['based_on_lead'] . " Lead";
        $row[] = '<span id="payment_amount">' . htmlspecialchars($customerName) . '</span>';

        if ($userRole == "1" || $userRole == "7") {
            $dmSelect = '<select name="selectManager'.$order['organization_id'].'" id="selectManager'.$order['organization_id'].'" class="select2 form-control" onchange="updateManager(\''.$order['organization_id'].'\');">';
            $dmSelect .= str_replace('<option value="'.$order['dedicated_manager'].'">', '<option value="'.$order['dedicated_manager'].'" selected>', $baseManagerOptions);
            $dmSelect .= '</select>'; $row[] = $dmSelect;

            $rmSelect = '<select name="selectRelationshipManager'.$order['organization_id'].'" id="selectRelationshipManager'.$order['organization_id'].'" class="select2 form-control" onchange="updateRelationshipManager(\''.$order['organization_id'].'\');">';
            $rmSelect .= str_replace('<option value="'.$order['relationship_manager'].'">', '<option value="'.$order['relationship_manager'].'" selected>', $baseRMOptions);
            $rmSelect .= '</select>'; $row[] = $rmSelect;
        } else {
            $row[] = isset($active_users[$order['dedicated_manager']]) ? $active_users[$order['dedicated_manager']] : ''; 
            $row[] = isset($active_users[$order['relationship_manager']]) ? $active_users[$order['relationship_manager']] : '';
        }

        $row[] = $order['opening_balance'];

        if ($userRole == "1" || $userRole == "7") {
            $checked = ($order['status'] == 1) ? "checked" : "";
            $row[] = '<div class="custom-control custom-switch switch-lg custom-switch-success mr-2 mb-1"><input type="checkbox" class="custom-control-input" onchange="updateStatus('.$counter.');" id="customSwitch'.$counter.'" '.$checked.'><label class="custom-control-label" for="customSwitch'.$counter.'"><span class="switch-text-left">Active</span><span class="switch-text-right">Inactive</span></label></div>';
        } else {
            $row[] = ($order['status'] == "1") ? "Active" : "Inactive";
        }

        $actionHtml = '<div class="btn-group"><div class="dropdown"><button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" id="dropdownMenuButton'.$order['organization_id'].'" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button><div class="dropdown-menu" aria-labelledby="dropdownMenuButton'.$order['organization_id'].'" x-placement="bottom-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 38px, 0px);"><a class="dropdown-item" href="manageOrganization?activeTab=information&value='.$encId.'" target="_blank">Manage Organization</a>';
        if(isset($user_roles) && is_array($user_roles) && in_array(19, $user_roles)) { $actionHtml .= '<a class="dropdown-item" href="updateOrganization?value='.$encId.'" target="_blank">Update</a>'; }
        if($userRole == "1") { $actionHtml .= '<a class="dropdown-item" href="#" onclick="deleteOrganization('.$order['organization_id'].');">Delete</a>'; }
        $actionHtml .= '</div></div></div>';
        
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
ob_clean(); // This wipes any hidden PHP warnings/errors to ensure the JSON is perfect
header('Content-Type: application/json');
echo json_encode($response);
exit;