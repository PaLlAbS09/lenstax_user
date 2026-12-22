<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") 
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{ 
		include 'databaseConnection.php';
	
		$organisationId = $function->dataDecryption($_POST['organisationId']);
		$descriptionHistory = $_POST['descriptionHistory'];
		
		$insert = mysqli_query($conn,"insert into organization_history_details set organization_id='".$organisationId."',history_details='".$descriptionHistory."',submit_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		if($insert)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Add New History";
			$logDetails = "Organization Id: ".$organisationId." History Details: ".$descriptionHistory." -added by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			echo '<script>alert("History Added Successfully.");location.href="../manageOrganization?activeTab=history&value='.$_POST['organisationId'].'";</script>';
		}
		else 
		{
			echo '<script>alert("Error In History Upload. Please Try Again.");location.href="../manageOrganization?activeTab=history&value='.$_POST['organisationId'].'";</script>';
		}
	}
?>