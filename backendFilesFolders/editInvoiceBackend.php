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
	
		$invoiceId = $function->dataDecryption($_POST['invoiceId']);
		$organizationId = $function->dataDecryption($_POST['org_id']);
		$rowVal = $_POST['rowVal'];
		$totalProfessionalFees = $_POST['totalProfessionalFees'];
		$totalGovernmentFees = $_POST['totalGovernmentFees'];
		$totalOthersFees = $_POST['totalOthersFees'];
		$totalAmount = $_POST['totalAmount'];
		$valueCounter = $_POST['valueCounter'];
		$payThrough = $_POST['payThrough'];
		$receivedThrough = $_POST['receivedThrough'];
		$remarks = $_POST['remarks'];
		$remarks = str_replace("~","&",$remarks);
		$userIdWallet = $_SESSION['userDataLenstaxCrm']['user_id'];
		
		$selectInvoicePaymentDetails = mysqli_query($conn,"select * from invoice_payment_details where invoice_id='".$invoiceId."'"); 
		$rowInvoicePaymentDetails = mysqli_fetch_array($selectInvoicePaymentDetails);
		$previousTotalAmount = $rowInvoicePaymentDetails['total_fees'];
		$previousTotalProfessionalAmount = $rowInvoicePaymentDetails['total_professional_fees'];
		$previousTotalGovernmentAmount = $rowInvoicePaymentDetails['total_government_fees'];
		$previousTotalOtherAmount = $rowInvoicePaymentDetails['total_other_fees'];

		$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."' and status!='0'");
		$rowOrganization = mysqli_fetch_array($selectOrganization);

		$selectIncentivePercent = mysqli_query($conn,"select * from master_incentive_percent");
		$rowIncentivePercent = mysqli_fetch_array($selectIncentivePercent);

		/* USER WALLET BALANCE UPDATE */
		$selectWallet = mysqli_query($conn,"select * from user_table where user_id='".$userIdWallet."'");
		$rowWallet = mysqli_fetch_array($selectWallet);

		$newWalletBalance = 0;
		$previousWalletBalance = 0;
		$previousWalletBalance = $rowWallet['wallet']-$previousTotalAmount;
		$newWalletBalance = $previousWalletBalance+$totalAmount;

		$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance."' where user_id='".$userIdWallet."'");
		/* USER WALLET BALANCE UPDATE */

		/* ACCOUNT BALANCE UPDATE */
		$selectReceivedInOut = mysqli_query($conn,"select * from received_in_out where id='".$receivedThrough."'");
		$rowReceivedInOut = mysqli_fetch_array($selectReceivedInOut);
		$accountBalance = $rowReceivedInOut['account_balance']; 

		$previousAccountBalance = 0;
		$previousAccountBalance = $accountBalance-$previousTotalAmount; 
		$accountBalance = $previousAccountBalance+$totalAmount;
		// $update = mysqli_query($conn,"update received_in_out set account_balance='".$accountBalance."' where id='".$receivedThrough."'");
		/* ACCOUNT BALANCE UPDATE */

		/* UPDATE ORGANIZATION LEDGER STATEMENT, USER LEDGER STATEMENT, WALLET DETAILS */
		$updateLedgerStatement = mysqli_query($conn,"update organization_ledger_statement set credit_amount='".$totalAmount."' where transaction_type='Payment' and transaction_id='".$invoiceId."'");
		// $updateUserLedger = mysqli_query($conn,"update user_ledger_statement set credit='".$totalAmount."' where transaction_type='Make Payment' and transaction_for='".$invoiceId."'");
		$updateWallet = mysqli_query($conn,"update wallet_details set transaction_done_through='".$receivedThrough."' where transaction_type='Make Payment' and transaction_id='".$invoiceId."'");
		/* UPDATE ORGANIZATION LEDGER STATEMENT, USER LEDGER STATEMENT, WALLET DETAILS */

		/* UPDATE INVOICE PAYMENT DETAILS */
		$insertInvoicePaymentDetails = mysqli_query($conn,"update invoice_payment_details set total_professional_fees='".$totalProfessionalFees."',total_government_fees='".$totalGovernmentFees."',total_other_fees='".$totalOthersFees."',total_fees='".$totalAmount."',paid_through='".$payThrough."',remerks='".$remarks."',received_in='".$receivedThrough."' where invoice_id='".$invoiceId."'");
		/* UPDATE INVOICE PAYMENT DETAILS */
		if($insertInvoicePaymentDetails)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Update Invoice";
			$logDetails = "Invoice Id: ".$invoiceId." (For the Organization Id: ".$organizationId.") - is updated by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			$updateIncomeExpense = mysqli_query($conn,"update income_expense_details set credit_amount='".$totalAmount."', remarks='".$remarks."' where transaction_type='Income' and transaction_id='".$invoiceId."'");

			/* INCENTIVE UPDATE */
			$professionalFees = ((100*$totalProfessionalFees)/118);
			$professionalFees = number_format($professionalFees,2,".","");

			$dmIncentivePercent = ($rowOrganization['based_on_lead'] == 'New' || $rowOrganization['based_on_lead'] == 'Agent New') ? $rowIncentivePercent['new_organization_incentive'] : $rowIncentivePercent['lenstax_organization_incentive'];
			$dmIncentiveAmount = number_format((($professionalFees * $dmIncentivePercent) / 100), 2, ".", "");
			$updateDmIncentive = mysqli_query($conn, "UPDATE user_incentive_table SET invoice_amount='" . $totalAmount . "', professional_fees='" . $totalProfessionalFees . "', incentive_amount='" . $dmIncentiveAmount . "' WHERE invoice_id='" . $invoiceId . "' AND user_id='" . $rowOrganization['dedicated_manager'] . "'");

			if ($rowOrganization['relationship_manager'] != 1000001 && $rowOrganization['based_on_lead'] != 'Lenstax' && $rowOrganization['based_on_lead'] != 'Bengal Legal' && $rowOrganization['relationship_manager'] != $rowOrganization['dedicated_manager']) {
				$rmIncentiveAmount = number_format((($professionalFees * $rowIncentivePercent['rm_incentive']) / 100), 2, ".", "");
				$updateRmIncentive = mysqli_query($conn, "UPDATE user_incentive_table SET invoice_amount='" . $totalAmount . "', professional_fees='" . $totalProfessionalFees . "', incentive_amount='" . $rmIncentiveAmount . "' WHERE invoice_id='" . $invoiceId . "' AND user_id='" . $rowOrganization['relationship_manager'] . "'");
			}
			/* INCENTIVE UPDATE */
		}

		/* UPDATE LOOP */ 
		$explodeRow = explode("|",$rowVal);
		$limitRow = count($explodeRow);
		$i = 0;
		$totalRow = 0;
		while($i<$limitRow)
		{
			$explodeRow2 = explode("~",$explodeRow[$i]);
			$logId = $explodeRow2[0];
			$actualProfessionalFees = $explodeRow2[1];
			$paidProfessionalFees = $explodeRow2[2];
			$invoiceProfessionalFees = $explodeRow2[3]; 
			$actualGovtFees = $explodeRow2[4]; 
			$paidGovtFees = $explodeRow2[5]; 
			$invoiceGovtFees = $explodeRow2[6]; 
			$actualOtherFees = $explodeRow2[7]; 
			$paidOtherFees = $explodeRow2[8]; 
			$invoiceOtherFees = $explodeRow2[9]; 

			if($invoiceProfessionalFees==0 && $invoiceGovtFees==0 && $invoiceOtherFees==0)
			{
				/* WHEN USER NEED TO REMOVE A ROW WHICH IS WRONGLY ENTERED */
				$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_details where invoice_id='".$invoiceId."' and payment_id='".$logId."'");
				if(mysqli_num_rows($selectInvoiceDetails)>0)
				{
					$deleteInvoiceDetails = mysqli_query($conn,"delete from invoice_details where invoice_id='".$invoiceId."' and payment_id='".$logId."'");
				}
			}
			else
			{
				$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_details where invoice_id='".$invoiceId."' and payment_id='".$logId."'");
				if(mysqli_num_rows($selectInvoiceDetails)>0)
				{			
					$rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails);

					if($rowInvoiceDetails['professional_fees']==$invoiceProfessionalFees && $rowInvoiceDetails['govt_fees']==$invoiceGovtFees && $rowInvoiceDetails['other_fees']==$invoiceOtherFees)
					{
						;
					}
					else
					{
						$selectPayment = mysqli_query($conn,"select * from payment_details where id='".$logId."'");
						$rowPayment = mysqli_fetch_array($selectPayment);
						
						$newPaidProfessionalFees = ($rowPayment['paid_professional_fees']-$rowInvoiceDetails['professional_fees'])+$invoiceProfessionalFees;
						$newPaidGovtFees = ($rowPayment['paid_govt_fees']-$rowInvoiceDetails['govt_fees'])+$invoiceGovtFees;
						$newPaidOtherFees = ($rowPayment['paid_other_fees']-$rowInvoiceDetails['other_fees'])+$invoiceOtherFees;

						$updatePaymentDetails = mysqli_query($conn,"update payment_details set paid_professional_fees='".$newPaidProfessionalFees."',paid_govt_fees='".$newPaidGovtFees."',paid_other_fees='".$newPaidOtherFees."' where id='".$logId."'");
						$updateInvoiceDetails = mysqli_query($conn,"update invoice_details set professional_fees='".$invoiceProfessionalFees."',govt_fees='".$invoiceGovtFees."',other_fees='".$invoiceOtherFees."' where invoice_id='".$invoiceId."' and payment_id='".$logId."'");
					}
				}
				else
				{
					$selectPayment = mysqli_query($conn,"select * from payment_details where id='".$logId."'");
					$rowPayment = mysqli_fetch_array($selectPayment);
					
					$newPaidProfessionalFees = $rowPayment['paid_professional_fees']+$invoiceProfessionalFees;
					$newPaidGovtFees = $rowPayment['paid_govt_fees']+$invoiceGovtFees;
					$newPaidOtherFees = $rowPayment['paid_other_fees']+$invoiceOtherFees;
					
					if($invoiceProfessionalFees>0)
					{
						$update = mysqli_query($conn,"update payment_details set paid_professional_fees='".$newPaidProfessionalFees."' where id='".$logId."'");
					}
					if($invoiceGovtFees>0)
					{
						$update = mysqli_query($conn,"update payment_details set paid_govt_fees='".$newPaidGovtFees."' where id='".$logId."'");
					}
					if($invoiceOtherFees>0)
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
					$totalRow = $totalRow+$invoiceProfessionalFees+$invoiceGovtFees+$invoiceOtherFees;
					$invoiceAmount = $invoiceProfessionalFees+$invoiceGovtFees+$invoiceOtherFees;
					$customerId = $rowPayment['customer_id'];
					$organizationId = $rowPayment['organization_id'];
					
					$selectStatement = mysqli_query($conn,"select * from organization_ledger_statement where transaction_type='".$rowPayment['transaction_type']."' and transaction_id='".$rowPayment['transaction_id']."'");
					$rowStatement = mysqli_fetch_array($selectStatement);
					if($invoiceProfessionalFees>0 || $invoiceGovtFees>0 || $invoiceOtherFees>0)
					{
						$insert = mysqli_query($conn,"insert into invoice_details set customer_id='".$customerId."',organization_id='".$organizationId."',transaction_type='".$rowPayment['transaction_type']."',payment_id='".$logId."',order_id='".$rowPayment['transaction_id']."',invoice_id='".$invoiceId."',invoice_date='".date("Y-m-d")."',particuler_details='".$rowStatement['particular_details']."',professional_fees='".$invoiceProfessionalFees."',govt_fees='".$invoiceGovtFees."',other_fees='".$invoiceOtherFees."',invoice_amount='".$invoiceAmount."',create_on='".date("Y-m-d")."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
					}
				}
			}
			$i++;
		}
		/* UPDATE LOOP */ 
	}
?> 