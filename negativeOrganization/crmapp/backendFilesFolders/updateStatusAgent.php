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
    	if(in_array(53, $user_roles))
		{
			$agentStatus = $_POST['status'];
			
			if($agentStatus=="activeAgent")
			{
				$agent_id = $function->dataDecryption($_POST['agentId']);
				$updateStatus1 = mysqli_query($conn,"update agent_details set status='0' WHERE agent_id='".$agent_id."'");
				if($updateStatus1)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Agent";
					$logDetails = "Agent Id: ".$agent_id." -is deactivated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "Agent Deactivated Successfully";
				}
				else
				{
					echo "Error in update";
				}
			}
			else if($agentStatus=="inactiveAgent")
			{
				$agent_id = $function->dataDecryption($_POST['agentId']);
				$updateStatus2 = mysqli_query($conn,"update agent_details set status='1' WHERE agent_id='".$agent_id."'");
				if($updateStatus2)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Activation of Agent";
					$logDetails = "Agent Id: ".$agent_id." -is activated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "Agent Activated Successfully";
				}
				else
				{
					echo "Error in update";
				}
			}
			if($agentStatus=="loginActiveAgent")
			{
				$agent_id = $function->dataDecryption($_POST['agentId']);
				$updateStatus34 = mysqli_query($conn,"update agent_login_details set status='0' WHERE agent_id='".$agent_id."'");
				if($updateStatus34)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Login deactivation of Agent";
					$logDetails = "Login of Agent Id: ".$agent_id." -is deactivated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "Agent Login Deactivated Successfully";
				}
				else
				{
					echo "Error in update";
				}
			}
			if($agentStatus=="loginInactiveAgent")
			{
				$agent_id = $function->dataDecryption($_POST['agentId']);
				$updateStatus4 = mysqli_query($conn,"update agent_login_details set status='1' WHERE agent_id='".$agent_id."'");
				if($updateStatus4)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Login activation of Agent";
					$logDetails = "Login of Agent Id: ".$agent_id." -is activated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "Agent Login Activated Successfully";
				}
				else
				{
					echo "Error in update";
				}
			}
		}
	}
?> 