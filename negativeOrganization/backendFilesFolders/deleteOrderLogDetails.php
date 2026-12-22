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
		$selectOrderId = mysqli_query($conn,"select order_id from order_product_details where id='".$id."'");
		$rowOrderId = mysqli_fetch_array("$selectOrderId");
		$OrderId = $rowOrderId['order_id'];

		$delete = mysqli_query($conn,"delete from order_product_details where id ='".$id."'");
		if($delete)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Delete Order";
			$logDetails = "Order Product Details Id: ".$id."(order id: ".$OrderId. ") - is deleted by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			$delete1 = mysqli_query($conn,"delete from payment_details where transaction_type='Order' and transaction_id='".$id."'");
			$delete2 = mysqli_query($conn,"delete from organization_ledger_statement where transaction_type='Order' and transaction_id='".$id."'");
		}
		if($delete2)
		{
			echo "1";
		}
		else
		{
			echo "0";
		}
	}
?> 