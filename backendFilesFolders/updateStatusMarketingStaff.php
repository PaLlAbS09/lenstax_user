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
		$userStatus = $_POST['status']; 
		$user_id = $function->dataDecryption($_POST['userId']);

    	if(in_array(112, $user_roles))
		{
			if($userStatus=="activeUser")
			{
				$updateStatus1 = mysqli_query($conn,"update user_maketing_table set status='0' WHERE user_id='".$user_id."'"); 
				$updateLoginStatus1 = mysqli_query($conn,"update marketing_staff_login_details set login_status='0',status='0' WHERE user_id='".$user_id."'"); 
				if($updateStatus1)
				{
					$actionById = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Marketing Staff";
					$logDetails = "Marketing Staff Id: ".$user_id." -is deactivated by: ".$actionById;
					$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			}
			else if($userStatus=="inactiveUser")
			{
				$updateStatus2 = mysqli_query($conn,"update user_maketing_table set status='1' WHERE user_id='".$user_id."'");
				$updateLoginStatus2 = mysqli_query($conn,"update marketing_staff_login_details set login_status='1',status='1' WHERE user_id='".$user_id."'");
				if($updateStatus2)
				{
					$actionById = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Marketing Staff";
					$logDetails = "Marketing Staff Id: ".$user_id." -is deactivated by: ".$actionById;
					$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			}
		}
	}
?> 