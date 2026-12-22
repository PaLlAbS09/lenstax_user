<?php 
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else
	{
		include 'base/databaseConnection.php';
	
		$returnJson = array();
		$data = array();
		$counter = 1;
		$select = mysqli_query($conn,"select * from new_lead order by id asc");
		while($row = mysqli_fetch_array($select))
		{
			$selectUserAssigned = mysqli_query($conn,"select * from user_table where user_id='".$row['assign_to']."'");
			$rowUserAssigned = mysqli_fetch_array($selectUserAssigned);
			
			$selectUserAssignee = mysqli_query($conn,"select * from user_table where user_id='".$row['assign_by']."'");
			$rowUserAssignee = mysqli_fetch_array($selectUserAssignee);
			$selectUserExpert = mysqli_query($conn,"select * from user_table where user_id='".$row['assign_expart']."'");
			$rowUserExpert = mysqli_fetch_array($selectUserExpert);
			
			$data['id'] = $row['lead_id'];
			$data['name'] = $row['first_name']." ".$row['middle_name']." ".$row['last_name'];
			$data['address'] = $row['address'];
			$data['contact'] = $row['contact'];
			$data['email_id'] = $row['email_id'];
			$data['remarks'] = $row['remarks'];
			$data['remarks_asignee'] = $row['remarks_asignee'];
			$data['asign_to'] = $rowUserAssigned['first_name']." ".$rowUserAssigned['middle_name']." ".$rowUserAssigned['last_name'];
			$data['assign_by'] = $rowUserAssignee['first_name']." ".$rowUserAssignee['middle_name']." ".$rowUserAssignee['last_name'];
			$data['assign_expert'] = $rowUserExpert['first_name']." ".$rowUserExpert['middle_name']." ".$rowUserExpert['last_name'];
			$data['modify'] = $row['modify_on'];
			$data['status'] = $row['status'];
			$data['actionButton'] = $function->dataEncryption($row['lead_id']);
			$returnJson[] = $data;
		}
		echo json_encode($returnJson);
	}
?>