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
				$updateStatus2 = mysqli_query($conn,"update organization_master set status='1' WHERE organization_id='$org_id'");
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
				$deleteOrganization = mysqli_query($conn,"update organization_master set status='3' WHERE organization_id='$org_id'"); 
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
			else if($statusRole=="approveOrganizationbyAdmin")
			{
				$org_id = $function->dataDecryption($_POST['valueId']);
				$selectOrganization = mysqli_query($conn,"select * from organization_master WHERE organization_id='".$org_id."'");
				$rowOrganization = mysqli_fetch_array($selectOrganization);
			    $approveOrganization = mysqli_query($conn,"update organization_master set based_on_lead='".$rowOrganization['based_on_lead']."',status='1' WHERE organization_id='$org_id'");
				//echo "update organization_master set based_on_lead='".$rowOrganization['based_on_lead']."',status='1' WHERE organization_id='".$org_id."'";
				if($approveOrganization)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Approved Organization By Admin";
					$logDetails = "Organization Id: ".$org_id." -is Approved For the New Lead by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails); 

					echo "Organization is Added Based on New Lead.";
				}
				else
				{
					echo "Error in update";
				}
			}
			else if($statusRole=="declineOrganizationbyAdmin")
			{
				$org_id = $function->dataDecryption($_POST['valueId']);
				$approveOrganization = mysqli_query($conn,"update organization_master set based_on_lead='Lenstax',status='1' WHERE organization_id='$org_id'");
				if($approveOrganization)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Declined Organization By Admin";
					$logDetails = "Organization Id: ".$org_id." -is added for the Lenstax Lead by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "Organization is Added Based on Lenstax Lead.";
				}
				else
				{
					echo "Error in update";
				}
			}
			else if($statusRole=="convertToNewLead")
			{
				$org_id = $_POST['org_id'];
				$updateStatus = mysqli_query($conn,"update organization_master set based_on_lead='New' WHERE organization_id='$org_id'");
				if($updateStatus)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Organization Converted to New Lead";
					$logDetails = "Organization Id: ".$org_id." -is converted by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "Error in update";
				}
			}
			else if($statusRole=="changeDMRM")
			{
				$org_id = $_POST['org_id'];
				$field = $_POST['field']; 
				$managerId = $_POST['managerId'];

				if($field == 'dedicated_manager' || $field == 'relationship_manager') {
					$updateStatus = mysqli_query($conn,"update organization_master set `$field`='$managerId' WHERE organization_id='$org_id'");
					if($updateStatus)
					{
						echo "1";
					}
					else
					{
						echo "Error in update";
					}
				}
			}
		}	
	}
?>