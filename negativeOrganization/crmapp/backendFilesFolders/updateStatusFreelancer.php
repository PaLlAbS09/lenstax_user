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
			
			if($statusRole=="inactiveFreelancer")
			{
				$org_id = $function->dataDecryption($_POST['valueId']);
				$updateStatus1 = mysqli_query($conn,"update freelancer_details set status='0' WHERE freelancer_id='$org_id'");
				if($updateStatus1)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Freelancer";
					$logDetails = "Freelancer Id: ".$org_id." -is deactivated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
				
					echo $updateStatus1;
				}
			}
			else if($statusRole=="activeFreelancer")
			{
				$org_id = $function->dataDecryption($_POST['valueId']);
				$updateStatus2 = mysqli_query($conn,"update freelancer_details set status='1' WHERE freelancer_id='$org_id'");
				if($updateStatus2)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Activation of Freelancer";
					$logDetails = "Freelancer Id: ".$org_id." -is activated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
				
					echo $updateStatus2;
				}
			}
		}	
	}
?> 