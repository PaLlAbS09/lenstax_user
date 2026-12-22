<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{
		include '../base/databaseConnection.php';
	
		$returnJson = array();
		$data = array();
		$counter = 1;
		$select = mysqli_query($conn,"select * from pincode_location_page_details order by id asc");
		while($row = mysqli_fetch_array($select))
		{		
			$data['pincode'] = $row['pincode_number'];
			$data['location'] = $row['location_name'];
			$data['category'] = $row['page_name'];
			$data['slug'] = $row['slug'];
			$data['status'] = $row['status'];
			$data['actionButton'] = $function->dataEncryption($row['id']);
			$returnJson[] = $data;
		}
		echo json_encode($returnJson); 
	}
?>