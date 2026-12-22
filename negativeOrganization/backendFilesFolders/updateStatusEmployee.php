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
    	if(in_array(13, $user_roles))
		{
			$userStatus = $_POST['status']; 
			
			if($userStatus=="activeUser")
			{
				$user_id = $function->dataDecryption($_POST['userId']);
				$updateStatus1 = mysqli_query($conn,"update user_table set status='INACTIVE' WHERE user_id='".$user_id."'");
				if($updateStatus1)
				{
					$actionById = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Employee";
					$logDetails = "Employee Id: ".$user_id." -is deactivated by: ".$actionById;
					$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);

					echo "Employee Inactivated Successfully";
				}
				else
				{
					echo "Error in update";
				}
			}
			else if($userStatus=="inactiveUser")
			{
				$user_id = $function->dataDecryption($_POST['userId']);
				$updateStatus2 = mysqli_query($conn,"update user_table set status='ACTIVE' WHERE user_id='".$user_id."'");
				if($updateStatus2)
				{
					$actionById = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Employee";
					$logDetails = "Employee Id: ".$user_id." -is deactivated by: ".$actionById;
					$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);

					echo "Employee Activated Successfully";
				}
				else
				{
					echo "Error in update";
				}
			}
		}
	}
?> 