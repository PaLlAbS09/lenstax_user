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
		if(in_array(19, $user_roles))
		{
			$statusRole = $_POST['statusRole'];
			$org_id = $_POST['org_id'];
			
			if($statusRole=="inactiveOrganization")
			{
				$org_id = $function->dataDecryption($_POST['valueId']);
				$updateStatus1 = mysqli_query($conn,"update organization_master set status='0' WHERE organization_id='$org_id'"); 
				if($updateStatus1)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Organization";
					$logDetails = "Organization Id: ".$org_id." -is deactivated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo $updateStatus1;
				}
			}
			else if($statusRole=="activeOrganization")
			{
				$org_id = $function->dataDecryption($_POST['valueId']);
				$updateStatus2 = mysqli_query($conn,"update organization_master set status='1',based_on_lead='Lenstax' WHERE organization_id='$org_id'");
				if($updateStatus2)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Activation of Organization";
					$logDetails = "Organization Id: ".$org_id." -is activated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo $updateStatus2;
				}
			}
			else if($statusRole=="updateManager") 
			{
				$managerId= $_POST['managerId'];
				$selectmanagerQuery = mysqli_query($conn,"select * from organization_dedicated_manager_change_history where organization_id='$org_id'");
				$rowSelectManagerQuery = mysqli_fetch_array($selectmanagerQuery);

				if($selectmanagerQuery)
				{
					$updateManager = mysqli_query($conn,"update organization_dedicated_manager_change_history set old_dedicated_manager='".$rowSelectManagerQuery['new_dedicated_manager']."',new_dedicated_manager='".$managerId."' WHERE organization_id='$org_id'");
					if($updateManager)
					{
						echo "Manager Updated Successfully";
					}
					else
					{
						echo "Error in update";
					}
				}
			}
			else if($statusRole=="deleteOrganization")
			{
				$deleteOrganization = mysqli_query($conn,"update organization_master set status='2' WHERE organization_id='$org_id'");
				if($deleteOrganization)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deletion of Organization";
					$logDetails = "Organization Id: ".$org_id." -is deleted by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "Organization Deleted Successfully";
				}
				else
				{
					echo "Error in update";
				}
			}
		}	
	}
?>