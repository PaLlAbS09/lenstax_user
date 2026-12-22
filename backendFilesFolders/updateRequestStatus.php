<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") 
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
	}
	else
	{
		/* CRM DATABASE CONNECTION STARTS */ 
		include '../base/databaseConnection.php';
    	$requestStatus = $_POST['status'];
			
		if($requestStatus=="acceptRequest")
		{
			$requestId = $function->dataDecryption($_POST['requestId']);
			$updateStatus1 = mysqli_query($conn,"update partner_requisition_notification_details set status='1' WHERE id='".$requestId."'");
			// if($updateStatus1)
			// {
			// 	$insertCustomer = mysqli_query($conn,"insert into customer_master");
			// }
		}
		else if($requestStatus=="declinedRequest")
		{
			$requestId = $function->dataDecryption($_POST['requestId']);
			$updateStatus2 = mysqli_query($conn,"update partner_requisition_notification_details set status='2' WHERE id='".$requestId."'");
		}
		mysqli_close($conn);
		/* CRM DATABASE CONNECTION END */

		/* PARTNER DATABASE CONNECTION STARTS */
		include '../base/databaseConnectionPartnerCRM.php';

		if($requestStatus=="acceptRequest")
		{
			$updateStatus1 = mysqli_query($conn2,"update partner_requisition_notification_details set status='1' WHERE id='".$requestId."'");
			if($updateStatus1)
			{
				echo "Request Accept Successfully";
			}
			else
			{
				echo "Error in update";
			}
		}
		else if($requestStatus=="declinedRequest")
		{
			$updateStatus2 = mysqli_query($conn2,"update partner_requisition_notification_details set status='2' WHERE id='".$requestId."'");
			if($updateStatus2)
			{
				echo "Request Declined Successfully";
			}
			else
			{
				echo "Error in update";
			}
		}
		mysqli_close($conn2);
		/* PARTNER DATABASE CONNECTION END */
	}
?> 