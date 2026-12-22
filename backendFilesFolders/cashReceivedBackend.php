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
	
		$invoiceId = $function->dataDecryption($_POST['counterVal']); 
		$payThrough = $_POST['payThrough'];
		$receivedThrough = $_POST['receivedThrough'];
		$amountForfeit = $_POST['amountForfeit'];
		$remarks = mysqli_real_escape_string($conn,$_POST['remarks']);
		$amountForfeitPerticuler = mysqli_real_escape_string($conn,$_POST['amountForfeitPerticuler']); 
		$userIdWallet = $_SESSION['userDataLenstaxCrm']['user_id'];

		$uploadDocumentName = $_FILES['billFileExpense']['name'];
		$uploadDocumentTmpName = $_FILES['billFileExpense']['tmp_name']; 

		$selectIncentivePercent = mysqli_query($conn,"select * from master_incentive_percent");
		$rowIncentivePercent = mysqli_fetch_array($selectIncentivePercent);
		
		$selectInvoiceDetails = mysqli_query($conn,"select * from invoice_payment_details where invoice_id='".$invoiceId."'");
		if(mysqli_num_rows($selectInvoiceDetails)>0)
		{
			$rowInvoiceDetails = mysqli_fetch_array($selectInvoiceDetails);
			$customerId = $rowInvoiceDetails['customer_id'];
			$organizationId = $rowInvoiceDetails['organization_id'];

			$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."' and status!='0'");
			$rowOrganization = mysqli_fetch_array($selectOrganization);

			$selectWallet = mysqli_query($conn,"select * from user_table where user_id='".$userIdWallet."'"); 
			$rowWallet = mysqli_fetch_array($selectWallet);
			$branchId = $rowWallet['branch_id'];

			if($uploadDocumentName!="")
			{
				$filepath =  "../cashReceivedReceiptFile/";
				$kaboom = explode(".",$uploadDocumentName);
				$ext = end($kaboom);
				$ext = strtolower($ext);
				if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf") 
				{
					$stamp = date("ymdhis");
					$newFileName = $stamp.".".$ext;
					
					$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);  
				}
			}
			if($amountForfeit>0)
			{ 
				$totalAmount = $rowInvoiceDetails['total_fees']-$amountForfeit; 
				$updateInvoiceDetails = mysqli_query($conn,"update invoice_payment_details set status='1',paid_through='".$payThrough."',remerks='".$remarks."',received_in='".$receivedThrough."',received_image_file='".$newFileName."',forfeit_amount='".$amountForfeit."',forfeit_remarks='".$amountForfeitPerticuler."',paid_amount='".$totalAmount."' where invoice_id='".$invoiceId."'");
				$insertForFeit = mysqli_query($conn,"insert into organization_forfeit_details set organization_id='".$organizationId."',befor_forfeit='".$rowInvoiceDetails['total_fees']."',forfeit_amount='".$amountForfeit."',after_forfeit='".$totalAmount."',customer_id='".$customerId."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date_time='".date("Y-m-d H:i:s")."'");
			}
			else
			{
				$totalAmount = $rowInvoiceDetails['total_fees'];
				$updateInvoiceDetails = mysqli_query($conn,"update invoice_payment_details set status='1',paid_through='".$payThrough."',remerks='".$remarks."',received_in='".$receivedThrough."',received_image_file='".$newFileName."',paid_amount='".$totalAmount."' where invoice_id='".$invoiceId."'");
			}
			if($updateInvoiceDetails)
			{
				if($totalAmount!=0) 
				{
					//Employee Wallet Balance Update
					if ($payThrough == 'Cash')
					{
						$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$userIdWallet."'"); 
						$rowUser = mysqli_fetch_array($selectUser);

						$newWalletBalance = 0;
						$newWalletBalance = $rowUser['wallet']+$totalAmount;
						$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance."' where user_id='".$userIdWallet."'"); 

						$insertEmployeeLedger = mysqli_query($conn, "insert into employee_cash_ledger set transaction_of='".$userIdWallet."',transaction_by='".$userIdWallet."',transaction_type='Cash Receive',transaction_id='".$invoiceId."',credit_amount='".$totalAmount."',debit_amount='0',transaction_date_time='".$whenadded."'");
					}
					//Employee Wallet Balance Update

					$selectServiceOrderId = mysqli_query($conn,"select * from invoice_details where invoice_id='".$rowInvoiceDetails['invoice_id']."'");
					$rowServiceOrderId = mysqli_fetch_array($selectServiceOrderId);

					$selectServiceSubscribeLog = mysqli_query($conn,"select * from service_subscribe_log where log_id ='".$rowServiceOrderId['order_id']."'");
					$rowServiceSubscribeLog = mysqli_fetch_array($selectServiceSubscribeLog);

					$selectService = mysqli_query($conn,"select * from service_master where id ='".$rowServiceSubscribeLog['service_id']."'"); 
					$rowService = mysqli_fetch_array($selectService);

					$serviceId = $rowServiceSubscribeLog['service_id'];
					$financialYear = $rowServiceSubscribeLog['financial_year'];  
					$serviceGroupId = $rowService['service_group'];
						
					if($amountForfeit>0)
					{ 
						$totalProfessionalFees = $rowInvoiceDetails['total_professional_fees']-$amountForfeit;
					}
					else
					{
						$totalProfessionalFees = $rowInvoiceDetails['total_professional_fees'];
					}

					$professionalFees = ((100*$totalProfessionalFees)/118);
					$professionalFees = number_format($professionalFees,2,".",""); 

					if($rowOrganization['based_on_lead']=='New' || $rowOrganization['based_on_lead']=='Agent New') 
					{
						if($rowOrganization['based_on_lead']=='New')
						{
							$baseOnLead = 'New';
						}
						else if($rowOrganization['based_on_lead']=='Agent New')
						{
							$baseOnLead = 'Agent New';
						}
						$incentiveAmount = 0;
						$incentiveAmount = (($professionalFees*$rowIncentivePercent['new_organization_incentive'])/100);
						$incentiveAmount = number_format($incentiveAmount,2,".","");  
						
						$insertIncentive = mysqli_query($conn,"insert into user_incentive_table set user_id='".$rowOrganization['dedicated_manager']."',organization_id='".$organizationId."',invoice_id='".$invoiceId."',invoice_amount='".$totalAmount."',professional_fees='".$totalProfessionalFees."',incentive_amount='".$incentiveAmount."',invoice_from='".$baseOnLead."',admin_approve='0',created_on='".date('Y-m-d H:i:s')."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='0'");
					}
					else
					{
						$incentiveAmount = 0;
						$incentiveAmount = (($professionalFees*$rowIncentivePercent['lenstax_organization_incentive'])/100); 
						$incentiveAmount = number_format($incentiveAmount,2,".","");
						
						$insertIncentive = mysqli_query($conn,"insert into user_incentive_table set user_id='".$rowOrganization['dedicated_manager']."',organization_id='".$organizationId."',invoice_id='".$invoiceId."',invoice_amount='".$totalAmount."',professional_fees='".$totalProfessionalFees."',incentive_amount='".$incentiveAmount."',invoice_from='".$rowOrganization['based_on_lead']."',admin_approve='0',created_on='".date('Y-m-d H:i:s')."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='0'");
					}

					if($insertIncentive)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Incentive Generated";
						$logDetails = "Incentive Amount Rs. ".$incentiveAmount." is generated for Dedicated Manager: ".$rowOrganization['dedicated_manager']." for the Invoice Id: ".$invoiceId." and the Organization Id: ".$organizationId." by: ".$userId; 
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
					}

					if($rowOrganization['relationship_manager']!=1000001 && $rowOrganization['based_on_lead']!='Lenstax'&& $rowOrganization['based_on_lead']!='Bengal Legal' && $rowOrganization['relationship_manager']!=$rowOrganization['dedicated_manager'])
					{
						$rmincentiveAmount = 0;
						$rmincentiveAmount = (($professionalFees*$rowIncentivePercent['rm_incentive'])/100);
						$rmincentiveAmount = number_format($rmincentiveAmount,2,".","");

						$rminsertIncentive = mysqli_query($conn,"insert into user_incentive_table set user_id='".$rowOrganization['relationship_manager']."',organization_id='".$organizationId."',invoice_id='".$invoiceId."',invoice_amount='".$totalAmount."',professional_fees='".$totalProfessionalFees."',incentive_amount='".$rmincentiveAmount."',invoice_from='".$rowOrganization['based_on_lead']."',admin_approve='0',created_on='".date('Y-m-d H:i:s')."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='0'");
						if($rminsertIncentive)
						{
							$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
							$logType = "Incentive Generated";
							$logDetails = "Incentive Amount Rs. ".$rmincentiveAmount." is generated for Relationship Manager: ".$rowOrganization['relationship_manager']." for the Invoice Id: ".$invoiceId." and the Organization Id: ".$organizationId." by: ".$userId; 
							$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);							
						}
					}
				}
				else
				{
					echo "<script>alert('Incentive not Generated for 0 Total Amount.');location.href='../cashReceived';</script>"; 
				}
				$particularDetails = "Payment Received By Tax Invoice No. : ".$invoiceId; 
				$insertIncomeExpenseDetails = mysqli_query($conn,"insert into income_expense_details set transaction_date='".date("Y-m-d")."',transaction_type='Income',transaction_id='".$invoiceId."',particular_details='".$particularDetails."',credit_amount='".$totalAmount."',remarks='".$remarks."',branch_id='".$branchId."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
				if($insertIncomeExpenseDetails)
				{
					$insertStatement = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$customerId."',organization_id='".$organizationId."',transaction_date='".date("Y-m-d")."',transaction_type='Payment',transaction_id='".$invoiceId."',particular_details='".$particularDetails."',credit_amount='".$totalAmount."'");
					if($amountForfeit>0) 
					{
						$insertStatementForfeit = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$customerId."',organization_id='".$organizationId."',transaction_date='".date("Y-m-d")."',transaction_type='Forfeit Amount',transaction_id='".$invoiceId."',particular_details='".$amountForfeitPerticuler."',credit_amount='".$amountForfeit."'");
					}
					if($insertStatement)
					{
						$insertWallet = mysqli_query($conn,"insert into wallet_details set user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',transaction_type='Make Payment',transaction_id='".$invoiceId."',transaction_done_through='".$receivedThrough."',collection_date='".date("Y-m-d")."',collected_from='".$organizationId."',collection_amount='".$totalAmount."',particular_details='".$particularDetails."'");
						if($insertWallet)
						{
							$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
							$logType = "New Cash Receive";
							$logDetails = "Rs. ".$totalAmount." is received for the Invoice Id: ".$invoiceId." by: ".$userId;  
							$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
						}
						// if($receivedThrough=="1")
						// {
						// 	/* WALLET UPDATE */
						// 	$newWalletBalance = 0;
						// 	$newWalletBalance = $rowWallet['wallet']+$totalAmount;
						// 	$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance."' where user_id='".$userIdWallet."'");
						// 	/* WALLET UPDATE */
		
						// 	$insertUserLedger = mysqli_query($conn,"insert into user_ledger_statement set user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',transaction_date='".date("Y-m-d")."',transaction_type='Make Payment',transaction_for='".$invoiceId."',transaction_details='".$particularDetails."',credit='".$totalAmount."'");
						// }
						// else
						// {
							/* UPDATE A/C DETAILS */
							// $selectReceivedInOut = mysqli_query($conn,"select * from received_in_out where id='".$receivedThrough."'");
							// $rowReceivedInOut = mysqli_fetch_array($selectReceivedInOut);
							// $accountBalance = $rowReceivedInOut['account_balance'];

							// $accountBalance=$accountBalance+$totalAmount;
							// $update = mysqli_query($conn,"update received_in_out set account_balance='".$accountBalance."' where id='".$receivedThrough."'");
							/* UPDATE A/C DETAILS */
						// }
						echo "<script>alert('Operation Done Successfully.');location.href='../cashReceived';</script>";
					}
					else
					{
						echo "<script>alert('Error In Organization Ledger Statement Table.');location.href='../cashReceived';</script>";
					}
				}
				else
				{
					echo "<script>alert('Error In Income Expense Table.');location.href='../cashReceived';</script>";
				}
			}
			else
			{
				echo "<script>alert('Error In Invoice Details Table.');location.href='../cashReceived';</script>";
			}
		}
		else
		{
			echo "<script>alert('Error In Invoice Number.');location.href='../cashReceived';</script>";
		}
	}
?>