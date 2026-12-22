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
		
		$openingBalance = $_POST['openingBalance'];
		$org_id = $_POST['org_id'];

		$sql = "update organization_master set opening_balance='$openingBalance' WHERE organization_id='$org_id'";
		$cate = mysqli_query($conn, $sql);
		if($cate)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
			$logType = "Update Previous Dues";
			$logDetails = "Opening Balance Rs. ".$openingBalance." for the Organization Id: ".$org_id." -is updated by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);	
		}
		echo $cate;
	}
?>