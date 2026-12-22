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

		$role = $_POST['role'];
		$counterServiceSubscribeId = $function->dataDecryption($_POST['counterServiceSubscribeId']);

		if($role=="withdrawService")
		{
			$update = mysqli_query($conn,"update service_subscribe set status='0' where service_subscribe_id='".$counterServiceSubscribeId."'");
		}
		else
		{
			$update = mysqli_query($conn,"update service_subscribe set status='1' where service_subscribe_id='".$counterServiceSubscribeId."'");
		}

		if($update)
		{
			echo "Status Updated Successfully.";
		}
		else
		{
			echo "Error In Service Subscribe Table.";
		}
	}
?> 