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

		$orderStatus = $_POST['orderStatus'];
		$valueId = $function->dataDecryption($_POST['valueId']);

		if($orderStatus=="Active")
		{
			$update = mysqli_query($conn,"update push_notification_details set status='1' where notification_id='".$valueId."'");
			if($update)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Activation of Notification";
				$logDetails = "Notification id: ".$valueId." -is Activated by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
			}
		}
		else
		{
			$update = mysqli_query($conn,"update push_notification_details set status='0' where notification_id='".$valueId."'");
			if($update)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Deactivation of Notification";
				$logDetails = "Notification id: ".$valueId." -is Deactivated by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
			}
		}
		echo $update;
	}
?> 