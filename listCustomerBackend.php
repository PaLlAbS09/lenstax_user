<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

// Return empty DataTables response for unauthorized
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

$where = "1=1";
if($userId !== "1000001"){
    $where = "create_by='".mysqli_real_escape_string($conn, $userId)."'";
}

// total records (without search)
$totalQuery = mysqli_query($conn, "SELECT COUNT(customer_id) as cnt FROM customer_master WHERE $where");
$totalRecords = $totalQuery ? intval(mysqli_fetch_assoc($totalQuery)['cnt']) : 0;

// apply search
if(!empty($searchValue)){
    $s = "%$searchValue%";
    $where .= " AND (customer_id LIKE '".mysqli_real_escape_string($conn,$s)."' OR first_name LIKE '".mysqli_real_escape_string($conn,$s)."' OR last_name LIKE '".mysqli_real_escape_string($conn,$s)."' OR mobile LIKE '".mysqli_real_escape_string($conn,$s)."' OR address LIKE '".mysqli_real_escape_string($conn,$s)."')";
}

// filtered count
$filteredQuery = mysqli_query($conn, "SELECT COUNT(customer_id) as cnt FROM customer_master WHERE $where");
$filteredRecords = $filteredQuery ? intval(mysqli_fetch_assoc($filteredQuery)['cnt']) : 0;

// ordering
$columns = [0=>'customer_id',1=>'first_name',2=>'mobile',3=>'address',4=>'wallet',5=>'status',6=>'customer_id'];
$orderColumnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc';
$orderBy = $columns[$orderColumnIndex] ?? 'customer_id';

$queryStr = "SELECT customer_id, first_name, middle_name, last_name, mobile, address, wallet, status FROM customer_master WHERE $where ORDER BY $orderBy $orderDir LIMIT $start, $length";
$res = mysqli_query($conn, $queryStr);

$data = [];
$counter = $start + 1;

if($res){
    while($order = mysqli_fetch_assoc($res)){
        $row = [];
        $fullName = trim(($order['first_name'] ?? '') . ' ' . ($order['middle_name'] ?? '') . ' ' . ($order['last_name'] ?? ''));
        $encId = isset($function) ? $function->dataEncryption($order['customer_id']) : $order['customer_id'];

        $row[] = $order['customer_id'];
        $row[] = htmlspecialchars($fullName);
        $row[] = htmlspecialchars($order['mobile']);
        $row[] = htmlspecialchars($order['address']);

        if($userId == "1000001"){
            $row[] = '<input type="number" value="'.htmlspecialchars($order['wallet']).'" class="form-control" placeholder="LEDGER BALANCE" id="customerWalletBalance'.htmlspecialchars($order['customer_id']).'" onchange="updateWalletAmount('.htmlspecialchars($order['customer_id']).');">';
        } else {
            $row[] = htmlspecialchars($order['wallet']);
        }

        if($order['status']=='INACTIVE'){
            $row[] = '<input type="button" onclick="activeCustomer(\''.$encId.'\')" class="btn btn-success" value="Active">';
        } else {
            $row[] = 'Active';
        }

        // actions
        $actionHtml = '<div class="btn-group"><div class="dropdown"><button class="btn bg-gradient-primary dropdown-toggle mr-1 mb-1 waves-effect waves-light" type="button" data-toggle="dropdown">Action</button><div class="dropdown-menu">';
        $actionHtml .= '<a class="dropdown-item" href="#" onclick="documentModal('.$order['customer_id'].')">Upload Document</a>';
        $actionHtml .= '<a class="dropdown-item" href="#" onClick="window.open(\'./customerDocument.php?customer_id='.$encId.'\',\'Document Upload\',\'width=600,height=400\')">View Document</a>';
        if(isset($user_roles) && is_array($user_roles) && in_array(16, $user_roles)){
            $actionHtml .= '<a class="dropdown-item" href="editCustomer?value='.$encId.'">Edit</a>';
            if($userId=="1000001"){
                $actionHtml .= '<a class="dropdown-item" href="#" onclick="deleteCustomer(\''.$encId.'\')">Delete</a>';
            }
        }
        $actionHtml .= '</div></div></div>';

        $row[] = '<div class="product-action">'.$actionHtml.'</div>';
        $row['DT_RowClass'] = 'dark-Text';

        $data[] = $row;
        $counter++;
    }
}

$response = [
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $filteredRecords,
    "data" => $data
];
ob_clean();
header('Content-Type: application/json');
echo json_encode($response);
exit;
    
