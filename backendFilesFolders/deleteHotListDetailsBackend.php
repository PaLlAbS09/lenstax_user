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

		$role = $_POST['status'];
		$requestId = $_POST['requestId'];
		if($role=="deleteHotListDetails")
		{
			$update = mysqli_query($conn,"update organization_hot_link_details set status='0' where id='".$requestId."'");
			if($update)
			{
				echo "Deleted Successfully.";
			}
			else
			{
				echo "Error In List Details.";
			}
		}
		else
		{
			echo "Status Is Not In The List.";
		}
	}
?>