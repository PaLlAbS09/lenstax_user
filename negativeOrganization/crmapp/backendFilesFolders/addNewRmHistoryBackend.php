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
		$descriptionRmHistory = $_POST['descriptionRmHistory'];
		
		$insert = mysqli_query($conn,"insert into relationship_manager_followup_details set organization_id='".$organisationId."',followup_remarks='".$descriptionRmHistory."',user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',created_date_time='".date("Y-m-d H:i:s")."'");
		$rmId = mysql_insert_id($conn);
		if($insert)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Add New RM";
			$logDetails = "New RM id:".$rmId." id added for Organization Id: ".$organisationId." -added by: ".$userId; 
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			echo '<script>alert("RM History Added Successfully.");location.href="../manageOrganization?activeTab=rmHistory&value='.$_POST['organisationId'].'";</script>';
		}
		else
		{
			echo '<script>alert("Error In History Upload. Please Try Again.");location.href="../manageOrganization?activeTab=rmHistory&value='.$_POST['organisationId'].'";</script>';
		}
	}
?> 