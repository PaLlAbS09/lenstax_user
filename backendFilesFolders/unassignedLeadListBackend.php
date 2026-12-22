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
		if(in_array(76, $user_roles) || in_array(81, $user_roles) || in_array(83, $user_roles)) 
		{
			$assignTo = $_POST['assignToBulk'];
			$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
			$createdDate = date("Y-m-d")." ".date("H:i:s");
			
			$counter = count($_POST['leadIdDetails']);
			if($counter>1)
			{
				foreach($_POST['leadIdDetails'] as $leadIdDetails)
				{
					$acitvityDetails = "Lead ID ".$rowLead['lead_id']." is Assigned To ".$assignTo." By ".$assignBy;
					$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$leadIdDetails."',acitvity_details='".$acitvityDetails."'");
					$update = mysqli_query($conn,"update new_lead set status='Pending' where lead_id='".$leadIdDetails."'");
				}
				echo "<script>alert('Lead Assign to executive successfully.');location.href='../unassignedLeadList';</script>";
			}
			else
			{
				echo "<script>alert('This operation is for more then one lead.');location.href='../unassignedLeadList';</script>";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?> 