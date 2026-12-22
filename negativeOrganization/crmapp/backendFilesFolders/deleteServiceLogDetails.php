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
	
		$id = $function->dataDecryption($_POST['counter']);
		$selectServiceSubscribeLog = mysqli_query($conn,"select * from service_subscribe_log where log_id ='".$id."'");
		$rowServiceSubscribeLog = mysqli_fetch_array($selectServiceSubscribeLog);
		$serviceSubscribeId = $rowServiceSubscribeLog['service_subscribe_id'];

		$delete = mysqli_query($conn,"delete from service_subscribe_log where log_id ='".$id."'");
		if($delete)
		{
			$delete1 = mysqli_query($conn,"delete from payment_details where transaction_type='Service' and transaction_id='".$id."'");
			$delete2 = mysqli_query($conn,"delete from organization_ledger_statement where transaction_type='Service' and transaction_id='".$id."'");

			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Delete Service";
			$logDetails = "Service Log Id: ".$id."(Service Subscribe Id: ".$serviceSubscribeId." ) - is deleted by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
		}
		if($delete)
		{
			echo "1";
		}
		else
		{
			echo "0";
		}
	}
?>