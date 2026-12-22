<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")  
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";  
	}
	else
	{ 
		include 'databaseConnection.php';
		if(in_array(98, $user_roles) || in_array(99, $user_roles))
		{
	    	$role = $_POST['role'];
			if($role=="inactiveImage")
			{
				$image_id = $_POST['image_id'];
				$updateStatus1 = mysqli_query($conn,"update advertisement_master set status='0' where image_id='".$image_id."'");
				if($updateStatus1)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Inactivation of Advertisement";
					$logDetails = "New Advertisement Id: ".$image_id." - is Inactivated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			}
			else if($role=="activeImage")
			{
				$image_id = $_POST['image_id'];
				$updateStatus2 = mysqli_query($conn,"update advertisement_master set status='1' where image_id='".$image_id."'");
				if($updateStatus2)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Activation of Advertisement";
					$logDetails = "New Advertisement Id: ".$image_id." - is Activated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		} 	
	}
?>