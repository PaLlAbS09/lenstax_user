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
    	if(in_array(16, $user_roles))
		{
			$id = $function->dataDecryption($_POST['selectCustomer']);

			$cate = mysqli_query($conn,"update customer_master set status='INACTIVE' WHERE customer_id='".$id."'");
			if($cate=="1")
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Delete Customer";
				$logDetails = "Customer Id: ".$id." - is deleted by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "Deleted Successfully.";
			}
			else
			{
				echo "Database Error.";
			}	
		}
	}		
?> 