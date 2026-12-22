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
	
		$organizationId = $function->dataDecryption($_POST['org_id']);
		$rowVal = $_POST['rowVal'];
		$totalProfessionalFees = $_POST['totalProfessionalFees'];
		$totalGovernmentFees = $_POST['totalGovernmentFees'];
		$totalOthersFees = $_POST['totalOthersFees'];
		$totalAmount = $_POST['totalAmount'];
		$valueCounter = $_POST['valueCounter'];

		$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."' and status!='0'");
		$rowOrganization = mysqli_fetch_array($selectOrganization);

		$userIdWallet = $_SESSION['userDataLenstaxCrm']['user_id'];
		
		$selectWallet = mysqli_query($conn,"select * from user_table where user_id='".$userIdWallet."'");
		$rowWallet = mysqli_fetch_array($selectWallet);
		$balanceAmount = $rowWallet['credit_limit']-$rowWallet['wallet'];

		$selectReceivedInOut = mysqli_query($conn,"select * from received_in_out where id='".$receivedThrough."'");
		$rowReceivedInOut = mysqli_fetch_array($selectReceivedInOut);
		$accountBalance = $rowReceivedInOut['account_balance'];
		
		$selectCounter = mysqli_query($conn,"select * from counter where id='1'");
		$rowCounter = mysqli_fetch_array($selectCounter);
		
		$invoiceID = $rowCounter['invoice_id'];
		$invoiceID++;
		
		$zero="";
		if($invoiceID<10){$zero="000000";}
		else if($invoiceID<100 && $invoiceID>9){$zero="00000";}
		else if($invoiceID<1000 && $invoiceID>99){$zero="0000";}
		else if($invoiceID<10000 && $invoiceID>999){$zero="000";}
		else if($invoiceID<100000 && $invoiceID>9999){$zero="00";}
		else if($invoiceID<1000000 && $invoiceID>99999){$zero="0";}
		else if($invoiceID<10000000 && $invoiceID>999999){$zero="";} 
		
		$invoiceId = "LT".$zero.$invoiceID;
		$explodeRow = explode("|",$rowVal);
		$limitRow = count($explodeRow);
		$i = 0;
		$totalRow = 0;
		
		while($i<$limitRow)
		{
			$explodeRow2 = explode("~",$explodeRow[$i]); 
			$logId = $explodeRow2[0];
			$professionalFees = $explodeRow2[1];
			$govtFees = $explodeRow2[2];
			$otherFees = $explodeRow2[3]; 
			
			$newPaidProfessionalFees = 0;
			$newPaidGovtFees = 0;
			$newPaidOtherFees = 0;
			
			$selectPayment = mysqli_query($conn,"select * from payment_details where id='".$logId."'");
			$rowPayment = mysqli_fetch_array($selectPayment);
			
			$newPaidProfessionalFees = $rowPayment['paid_professional_fees']+$professionalFees;
			$newPaidGovtFees = $rowPayment['paid_govt_fees']+$govtFees;
			$newPaidOtherFees = $rowPayment['paid_other_fees']+$otherFees;
			
			
			if($professionalFees>0)
			{
				$update = mysqli_query($conn,"update payment_details set paid_professional_fees='".$newPaidProfessionalFees."' where id='".$logId."'");
			}
			if($govtFees>0)
			{
				$update = mysqli_query($conn,"update payment_details set paid_govt_fees='".$newPaidGovtFees."' where id='".$logId."'");
			}
			if($otherFees>0)
			{
				$update = mysqli_query($conn,"update payment_details set paid_other_fees='".$newPaidOtherFees."' where id='".$logId."'");
			}
			
			$paymentStatus = 0; 
			if($rowPayment['total_professional_fees']==$newPaidProfessionalFees && $rowPayment['govt_fees']==$newPaidGovtFees && $rowPayment['other_fees']==$newPaidOtherFees)
			{
				$paymentStatus = 4;
			}
			else if($rowPayment['total_professional_fees']!=$newPaidProfessionalFees && $rowPayment['govt_fees']==$newPaidGovtFees && $rowPayment['other_fees']==$newPaidOtherFees)
			{
				$paymentStatus = 2; 
			}
			else if($rowPayment['total_professional_fees']==$newPaidProfessionalFees && $rowPayment['govt_fees']!=$newPaidGovtFees && $rowPayment['other_fees']!=$newPaidOtherFees)
			{
				$paymentStatus = 3;
			}
			else
			{
				$paymentStatus = 1;
			}
			if($rowPayment['transaction_type']=="Service") 
			{
				$update = mysqli_query($conn,"update service_subscribe_log set payment_status='".$paymentStatus."' where log_id='".$rowPayment['transaction_id']."'");
			}
			else
			{
				$update = mysqli_query($conn,"update order_product_details set payment_status='".$paymentStatus."' where id='".$rowPayment['transaction_id']."'");
			}
			$totalRow = $totalRow+$professionalFees+$govtFees+$otherFees;
			$invoiceAmount = $professionalFees+$govtFees+$otherFees; 
			$customerId = $rowPayment['customer_id'];
			$organizationId = $rowPayment['organization_id'];
			
			$selectStatement = mysqli_query($conn,"select * from organization_ledger_statement where transaction_type='".$rowPayment['transaction_type']."' and transaction_id='".$rowPayment['transaction_id']."'");
			$rowStatement = mysqli_fetch_array($selectStatement);
			if($professionalFees>0 || $govtFees>0 || $otherFees>0)
			{
				$insert = mysqli_query($conn,"insert into invoice_details set customer_id='".$customerId."',organization_id='".$organizationId."',transaction_type='".$rowPayment['transaction_type']."',payment_id='".$logId."',order_id='".$rowPayment['transaction_id']."',invoice_id='".$invoiceId."',invoice_date='".date("Y-m-d")."',particuler_details='".$rowStatement['particular_details']."',professional_fees='".$professionalFees."',govt_fees='".$govtFees."',other_fees='".$otherFees."',invoice_amount='".$invoiceAmount."',create_on='".date("Y-m-d")."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
			$i++;
		}
		$insertInvoicePaymentDetails = mysqli_query($conn,"insert into invoice_payment_details set customer_id='".$customerId."',organization_id='".$organizationId."',invoice_id='".$invoiceId."',payment_date='".date("Y-m-d")."',total_professional_fees='".$totalProfessionalFees."',total_government_fees='".$totalGovernmentFees."',total_other_fees='".$totalOthersFees."',total_fees='".$totalAmount."',received_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='0'");
		if($insertInvoicePaymentDetails)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
			$logType = "Make Invoice";
			$logDetails = "Invoice Id: ".$invoiceId." for Rs. ".$totalAmount." - is created by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			$update = mysqli_query($conn,"update counter set invoice_id='".$invoiceID."' where id='1'");
			echo "1";
		}
		else
		{
			echo "0"; 
		}
	}
?>  