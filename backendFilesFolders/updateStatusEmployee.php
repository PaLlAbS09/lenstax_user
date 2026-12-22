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

    	if(in_array(13, $user_roles))
		{
			if($userStatus=="activeUser")
			{
				$updateStatus1 = mysqli_query($conn,"update user_table set status='INACTIVE' WHERE user_id='".$user_id."'");
				if($updateStatus1)
				{
					$actionById = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Employee";
					$logDetails = "Employee Id: ".$user_id." -is deactivated by: ".$actionById;
					$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);
				}
			}
			else if($userStatus=="inactiveUser")
			{
				$updateStatus2 = mysqli_query($conn,"update user_table set status='ACTIVE' WHERE user_id='".$user_id."'");
				if($updateStatus2)
				{
					$actionById = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Employee";
					$logDetails = "Employee Id: ".$user_id." -is deactivated by: ".$actionById;
					$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);
				}
			}
		}
		mysqli_close($conn);
		/* CRM DATABASE CONNECTION END */

		/* AGENT DATABASE CONNECTION STARTS */
		include '../base/databaseConnectionAgentCRM.php';
		if($userStatus=="activeUser")
		{
			$updateStatus1 = mysqli_query($conn1,"update user_table set status='INACTIVE' WHERE user_id='".$user_id."'"); 
		}
		else if($userStatus=="inactiveUser")
		{
			$updateStatus2 = mysqli_query($conn1,"update user_table set status='ACTIVE' WHERE user_id='".$user_id."'");
		}
		mysqli_close($conn1);
		/* AGENT DATABASE CONNECTION END */

		/* Lead CRM DATABASE CONNECTION STARTS */
		include '../base/databaseConnectionLeadCRM.php'; 
		if($userStatus=="activeUser")
		{
			$updateStatus1 = mysqli_query($conn3,"update user_table set status='INACTIVE' WHERE user_id='".$user_id."'");
			if($updateStatus1)
			{
				echo "Employee Inactivated Successfully";
			}
			else
			{
				echo "Error in update";
			}
		}
		else if($userStatus=="inactiveUser")
		{
			$updateStatus2 = mysqli_query($conn3,"update user_table set status='ACTIVE' WHERE user_id='".$user_id."'");
			if($updateStatus2)
			{
				echo "Employee Activated Successfully";
			}
			else
			{
				echo "Error in update";
			}
		}		
		mysqli_close($conn3);
		/* Lead CRM DATABASE CONNECTION END */

		/* EXTERNAL SYSTEM API CALLS STARTS */
		$apiStatus = "";
		if($userStatus=="activeUser")
		{
			$apiStatus = "INACTIVE";
		}
		else if($userStatus=="inactiveUser")
		{
			$apiStatus = "ACTIVE";
		}

		if($apiStatus != "")
		{
			$externalUrls = [
				"https://system.lenspedia.co.in/updateUserStatusFromLenstaxAPI",
				"https://system.gaaoo.com/updateUserStatusFromLenstaxAPI",
				"https://system.purifylooks.com/updateUserStatusFromLenstaxAPI",
				"https://newsystem.tictoinfra.com/updateUserStatusFromLenstaxAPI",
				"https://system.eveningdesk.in/updateUserStatusFromLenstaxAPI",
				/* Bengal Venture – syncs status to all 5 domains (ticto, floorsathi, chakraplus, revobin, solardharti) by lenstaxuser_id */
				"https://wheelslap.com/maincrm/updateUserStatusFromLenstaxAPI"
			];

			foreach($externalUrls as $url)
			{
				$data = array(
					'userId' => $user_id,
					'status' => $apiStatus
				);

				$ch = curl_init($url);
				curl_setopt($ch, CURLOPT_POST, 1);
				curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
				curl_setopt($ch, CURLOPT_TIMEOUT, 5); 
				$response = curl_exec($ch);
				if ($response === false) 
				{
					echo " | API Error (" . $url . "): " . curl_error($ch);
				}
				curl_close($ch);
			}
		}
		/* EXTERNAL SYSTEM API CALLS END */
	}
?> 