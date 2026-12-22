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
		$role = $_POST['role'];
			
		if($role=="approveFreelancer")
		{
			$valueId = $function->dataDecryption($_POST['counter']);
			$update = mysqli_query($conn,"update freelancer_charge_details set status='2' where id='".$valueId."'");
			if($update)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Update Freelancer Assigned Work Status";
				$logDetails = "ID: ".$valueId." - is updated by: ".$userId;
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
			echo "3";
		}
	} 
?> 