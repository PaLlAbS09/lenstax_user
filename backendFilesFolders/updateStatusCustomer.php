<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{
		include 'base/databaseConnection.php';
    	if(in_array(16, $user_roles))
		{
			$customerStatus = $_POST['status'];
			
			if($customerStatus=="activeCustomer")
			{
				$customer_id = $function->dataDecryption($_POST['customerId']);
				$updateStatus = mysqli_query($conn,"update customer_master set status='ACTIVE' WHERE customer_id='".$customer_id."'");
				if($updateStatus)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Deactivation of Customer";
					$logDetails = "Customer Id: ".$customer_id." -is deactivated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "Customer Deactivated Successfully";
				}
				else
				{
					echo "Error in update";
				}
			}
		}
	}
?> 