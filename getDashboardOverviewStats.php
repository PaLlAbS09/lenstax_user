<?php
session_start();
include '../base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$data = [];

// 1. Active Orgs
$data['activeOrgs'] = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from organization_master where status='1' and based_on_lead not in ('Upcoming New')"))['cnt'];

// 2. Upcoming Orgs
$data['upcomingOrgs'] = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from organization_master where status='1' and based_on_lead in ('Upcoming New')"))['cnt'];

// 3. No Service Orgs
$data['noServiceOrgs'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(organization_id) as cnt FROM organization_master WHERE status='1' AND organization_id NOT IN (SELECT DISTINCT organization_id FROM service_subscribe)"))['cnt'];

// 4. Active Customers
$data['activeCust'] = mysqli_fetch_assoc(mysqli_query($conn, "select count(distinct(customer_id)) as cnt from organization_master where status='1'"))['cnt'];

// 5. GST Regular
$countTotalGstFile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('1') AND om.organization_gst != '' AND om.organization_gst != 'NA'"))['cnt'];
$data['gstRegular'] = intval($countTotalGstFile / 2);

// 6. GST Composition
$data['gstComp'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('2')"))['cnt'];

// 7. Company File
$data['companyFile'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('6')"))['cnt'];

// 8. IT File
$data['itFile'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('3')"))['cnt'];

// 9. Others File
$data['othersFile'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(ss.service_id) as cnt FROM service_subscribe ss JOIN organization_master om ON ss.organization_id = om.organization_id JOIN service_master sm ON ss.service_id = sm.id JOIN service_group_master sg ON sm.service_group = sg.id WHERE om.status='1' AND sg.id IN('4','5','7','8','9','10','11')"))['cnt'];

// 10. Total Service
$data['totalService'] = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from service_subscribe_log"))['cnt'];

// 11. Pending Service
$data['pendingSrv'] = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from service_subscribe_log where status not in ('6')"))['cnt'];

// 12. Done Service
$data['doneSrv'] = mysqli_fetch_assoc(mysqli_query($conn, "select count(*) as cnt from service_subscribe_log where status='6'"))['cnt'];

// 13. Target Admin
$selectMonthlyTarget = mysqli_query($conn, "select * from set_monthly_target where target_year='" . date('Y') . "' and target_month='" . date('m') . "' and user_id in (select user_id from user_table where status='ACTIVE')");
$totalTargetByAdmin = 0;
while ($rowMonthlyTarget = mysqli_fetch_array($selectMonthlyTarget)) {
    $totalTargetByAdmin = $totalTargetByAdmin + $rowMonthlyTarget['target_amount_by_admin_org'] + $rowMonthlyTarget['target_amount_by_admin_upcoming_org'] + $rowMonthlyTarget['target_amount_by_admin_agent'];
}
$data['targetAdmin'] = number_format($totalTargetByAdmin, 0, ".", "");

// 14. Recv Employee
$totalAchivementAmountUser = 0;
$currentMonthPrefix = date("Y-m") . "-%";
$cutoffDateOrg = date("Y-m") . "-06 00:00:00";
$cutoffDateUpcoming = date("Y-m") . "-05 23:59:59";

$q1 = "SELECT SUM(ipd.total_professional_fees) as total FROM invoice_payment_details ipd JOIN organization_master om ON ipd.organization_id = om.organization_id JOIN user_table u ON ipd.received_by = u.user_id WHERE u.status = 'ACTIVE' AND u.user_id != '1000001' AND ipd.payment_date LIKE '$currentMonthPrefix' AND om.create_on < '$cutoffDateOrg'";
$res1 = mysqli_query($conn, $q1);
if($row1 = mysqli_fetch_assoc($res1)) $totalAchivementAmountUser += $row1['total'];

$q2 = "SELECT SUM(ipd.total_professional_fees) as total FROM invoice_payment_details ipd JOIN organization_master om ON ipd.organization_id = om.organization_id JOIN user_table u ON ipd.received_by = u.user_id WHERE u.status = 'ACTIVE' AND u.user_id != '1000001' AND ipd.payment_date LIKE '$currentMonthPrefix' AND om.create_on > '$cutoffDateUpcoming'";
$res2 = mysqli_query($conn, $q2);
if($row2 = mysqli_fetch_assoc($res2)) $totalAchivementAmountUser += $row2['total'];

$q3 = "SELECT SUM(adt.income_amount) as total FROM agent_data_table adt JOIN user_table u ON adt.user_id = u.user_id WHERE u.status = 'ACTIVE' AND u.user_id != '1000001' AND adt.invoice_date LIKE '$currentMonthPrefix'";
$res3 = mysqli_query($conn, $q3);
if($row3 = mysqli_fetch_assoc($res3)) $totalAchivementAmountUser += $row3['total'];

$data['recvEmp'] = number_format($totalAchivementAmountUser, 0, ".", "");

header('Content-Type: application/json');
echo json_encode($data);
?>
