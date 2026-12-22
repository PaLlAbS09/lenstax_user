<?php
ob_start();
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
	echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
} else {
	include '../base/databaseConnection.php';

	$managerId = $_POST['managerId'];
	$org_id = $_POST['org_id'];

	$select = mysqli_query($conn, "select * from organization_master WHERE organization_id='" . $org_id . "'");
	$row = mysqli_fetch_array($select);

	$oldDedicatedManager = $row['dedicated_manager'];

	$insert = mysqli_query($conn, "insert into organization_dedicated_manager_change_history set organization_id='" . $org_id . "',old_dedicated_manager='" . $oldDedicatedManager . "',new_dedicated_manager='" . $managerId . "',modify_date_time='" . date("Y-m-d H:i:s") . "',modify_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");

	$updateRelationshipManager = "";
	$rmChanged = false;
	if ($row['relationship_manager'] == $managerId) {
		mysqli_query($conn, "insert into organization_relationship_manager_change_history set organization_id='" . $org_id . "',old_relationship_manager='" . $row['relationship_manager'] . "',new_relationship_manager='100001',modify_date_time='" . date("Y-m-d H:i:s") . "',modify_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'");
		$updateRelationshipManager = ",relationship_manager='1000001'";
		$rmChanged = true;
	}

	if ($row['status'] != 2 && $row['based_on_lead'] != 'Upcoming New') {
		$cate = mysqli_query($conn, "update organization_master set based_on_lead='Lenstax',dedicated_manager='" . $managerId . "'" . $updateRelationshipManager . " WHERE organization_id='" . $org_id . "'");
	} else {
		$cate = mysqli_query($conn, "update organization_master set dedicated_manager='" . $managerId . "'" . $updateRelationshipManager . " WHERE organization_id='" . $org_id . "'");
	}
	echo json_encode([
		'status' => $cate ? 1 : 0,
		'rm_changed' => $rmChanged,
		'relationship_manager' => $rmChanged ? '1000001' : $row['relationship_manager']
	]);
}
?>