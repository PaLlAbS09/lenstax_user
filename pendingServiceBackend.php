<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

// Protect endpoint
if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']==''){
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

// Base filter: exclude status 6 (applies to total count)
$baseWhere = "s.status NOT IN ('6')";
if($userRole !== '1'){
    $baseWhere .= " AND s.assign_to='".mysqli_real_escape_string($conn, $userId)."'";
}

// total (without search) - only count logs that have a matching organization (old page skips rows without organization)
$totalQuery = mysqli_query($conn, "SELECT COUNT(s.log_id) as cnt FROM service_subscribe_log s INNER JOIN organization_master o ON s.organization_id=o.organization_id WHERE $baseWhere");
$totalRecords = $totalQuery ? intval(mysqli_fetch_assoc($totalQuery)['cnt']) : 0;

// build filtered where (includes search conditions that reference joined tables)
$filterWhere = $baseWhere;
if(!empty($searchValue)){
    $s = "%$searchValue%";
    $filterWhere .= " AND (s.log_id LIKE '".mysqli_real_escape_string($conn,$s)."' OR s.organization_id LIKE '".mysqli_real_escape_string($conn,$s)."' OR o.organization_name LIKE '".mysqli_real_escape_string($conn,$s)."' OR c.first_name LIKE '".mysqli_real_escape_string($conn,$s)."' OR srv.service_name LIKE '".mysqli_real_escape_string($conn,$s)."')";
    // filtered count (uses joins because search may reference joined tables)
    // when searching, count distinct log_id but only where organization exists
    $filteredQuery = mysqli_query($conn, "SELECT COUNT(DISTINCT s.log_id) as cnt FROM service_subscribe_log s INNER JOIN organization_master o ON s.organization_id=o.organization_id LEFT JOIN customer_master c ON o.customer_id=c.customer_id LEFT JOIN service_master srv ON s.service_id=srv.id WHERE $filterWhere");
    $filteredRecords = $filteredQuery ? intval(mysqli_fetch_assoc($filteredQuery)['cnt']) : 0;
} else {
    // when there's no search, counts and rows should mirror the simple select used in the old page
    $filteredRecords = $totalRecords;
}

// ordering
$columns = [0=>'s.log_id',1=>'s.organization_id',2=>'o.organization_name',3=>'c.first_name',4=>'o.dedicated_manager',5=>'srv.service_name',6=>'s.assign_to',7=>'s.log_id'];
$orderColumnIndex = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
$orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc';
$orderBy = $columns[$orderColumnIndex] ?? 's.log_id';

$res = false;
if(!empty($searchValue)){
    $queryStr = "SELECT s.log_id, s.organization_id, o.organization_name, o.dedicated_manager, c.first_name, c.middle_name, c.last_name, srv.service_name, s.assign_to FROM service_subscribe_log s INNER JOIN organization_master o ON s.organization_id=o.organization_id LEFT JOIN customer_master c ON o.customer_id=c.customer_id LEFT JOIN service_master srv ON s.service_id=srv.id WHERE $filterWhere GROUP BY s.log_id ORDER BY $orderBy $orderDir LIMIT $start, $length";
    $res = mysqli_query($conn, $queryStr);
} else {
    // simple select joined with organization to exactly mirror old page's displayed rows and allow ordering by organization columns
    $queryStr = "SELECT s.*, o.organization_name, o.dedicated_manager, o.customer_id FROM service_subscribe_log s INNER JOIN organization_master o ON s.organization_id=o.organization_id WHERE $filterWhere ORDER BY $orderBy $orderDir LIMIT $start, $length";
    $res = mysqli_query($conn, $queryStr);
}

$data = [];
$counter = $start + 1;

if($res){
    while($row = mysqli_fetch_assoc($res)){
        $r = [];
        $encId = isset($function) ? $function->dataEncryption($row['log_id']) : $row['log_id'];

        // default placeholders
        $orgId = $row['organization_id'] ?? '';
        $orgName = $row['organization_name'] ?? '';
        $customerName = '';
        $dedicatedManagerId = $row['dedicated_manager'] ?? '';
        $serviceName = $row['service_name'] ?? '';

        // If organization/customer/service info wasn't returned by the query (simple select), fetch them per-row to match old behaviour
        if(empty($orgName) && !empty($orgId)){
            $selOrg = mysqli_query($conn, "SELECT * FROM organization_master WHERE organization_id='".mysqli_real_escape_string($conn,$orgId)."'");
            if($selOrg && $rowOrg = mysqli_fetch_assoc($selOrg)){
                $orgName = $rowOrg['organization_name'] ?? '';
                $dedicatedManagerId = $rowOrg['dedicated_manager'] ?? $dedicatedManagerId;
                $custId = $rowOrg['customer_id'] ?? '';
                if(!empty($custId)){
                    $selCust = mysqli_query($conn, "SELECT first_name,middle_name,last_name FROM customer_master WHERE customer_id='".mysqli_real_escape_string($conn,$custId)."'");
                    if($selCust && $rowCust = mysqli_fetch_assoc($selCust)){
                        $customerName = trim(($rowCust['first_name'] ?? '') . ' ' . ($rowCust['last_name'] ?? '') . ' ' . ($rowCust['middle_name'] ?? ''));
                    }
                }
            }
        } else {
            // if organization name present from join, build customer name from joined fields
            $customerName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '') . ' ' . ($row['middle_name'] ?? ''));
        }

        // service name: if not present (simple select), fetch
        if(empty($serviceName) && !empty($row['service_id'])){
            $sQ = mysqli_query($conn, "SELECT service_name FROM service_master WHERE id='".mysqli_real_escape_string($conn,$row['service_id'])."'");
            if($sQ && $sR = mysqli_fetch_assoc($sQ)) $serviceName = $sR['service_name'];
        }

        $r[] = $row['log_id'];
        $r[] = $orgId;
        $r[] = $orgName;
        $r[] = htmlspecialchars($customerName);

        // dedicated manager name
        $dmName = '';
        if(!empty($dedicatedManagerId)){
            $dmQ = mysqli_query($conn, "SELECT first_name,last_name FROM user_table WHERE user_id='".mysqli_real_escape_string($conn,$dedicatedManagerId)."' AND status='ACTIVE'");
            if($dmQ && $dmR = mysqli_fetch_assoc($dmQ)) $dmName = trim($dmR['first_name'].' '.$dmR['last_name']);
        }
        $r[] = $dmName;

        $r[] = htmlspecialchars($serviceName);

        // assigned to name
        $assignName = '';
        if(!empty($row['assign_to'])){
            $aQ = mysqli_query($conn, "SELECT first_name,last_name FROM user_table WHERE user_id='".mysqli_real_escape_string($conn,$row['assign_to'])."' AND status='ACTIVE'");
            if($aQ && $aR = mysqli_fetch_assoc($aQ)) $assignName = trim($aR['first_name'].' '.$aR['last_name']);
        }
        $r[] = $assignName;

        $r[] = '<a href="editService?value='.$encId.'" target="_blank" class="btn bg-gradient-success mr-1 mb-1 waves-effect waves-light">Manage Service</a>';

        $r['DT_RowClass'] = 'dark-Text';
        $data[] = $r;
        $counter++;
    }
}

$response = [
    'draw' => $draw,
    'recordsTotal' => $totalRecords,
    'recordsFiltered' => $filteredRecords,
    'data' => $data
];
ob_clean();
header('Content-Type: application/json');
echo json_encode($response);
exit;
