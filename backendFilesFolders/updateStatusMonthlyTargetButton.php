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
    	$statusRole = $_POST['statusRole'];
			
		if($statusRole=="activeButton")
		{
			$updateStatus1 = mysqli_query($conn,"update monthly_target_button_status set status='1' WHERE id='1'");
			if($updateStatus1)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Activation of Monthly Target Button";
				$logDetails = "Monthly Target Button is activated by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "1";
			}
			else
			{
				echo "0";
			}
		}
		else if($statusRole=="inactiveButton")
		{
			$updateStatus2 = mysqli_query($conn,"update monthly_target_button_status set status='0' WHERE id='1'");
			if($updateStatus2)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Deactivation of Monthly Target Button";
				$logDetails = "Monthly Target Button is deactivated by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "1";
			}
			else
			{
				echo "0";
			}
		}
		else
		{
			echo "2";
		}
	}
?>