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
		
		$delete = mysqli_query($conn,"delete from service_subscribe where service_subscribe_id='".$id."'"); 
		if($delete)
		{
			$selectServiceSubscribe = mysqli_query($conn,"select * from service_subscribe_log where service_subscribe_id='".$id."'");
			while($rowServiceSubscribe = mysqli_fetch_array($selectServiceSubscribe))
			{
				$delete1 = mysqli_query($conn,"delete from payment_details where transaction_type='Service' and transaction_id='".$rowServiceSubscribe['log_id']."'");
				$delete2 = mysqli_query($conn,"delete from organization_ledger_statement where transaction_type='Service' and transaction_id='".$rowServiceSubscribe['log_id']."'");
				
				if($delete2)
				{
					$delete3 = mysqli_query($conn,"delete from service_subscribe_log where service_subscribe_id='".$id."'");

					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Delete Service";
					$logDetails = "Service Log Id: ".$rowServiceSubscribe['log_id']."(Service Subscribe Id: ".$id." ) - is deleted by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);					
				}
			}
			if($delete2)
			{
				echo "1";
			}
			else
			{
				echo "2";
			}
		}
		else
		{
			echo "3";
		}
	}
?>