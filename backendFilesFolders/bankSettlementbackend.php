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
		if(in_array(72, $user_roles))
		{
			$role = $_POST['role'];
			if($role=="approveSettlement")
        	{
				$newWalletbalance = 0;
        		$walletId = $function->dataDecryption($_POST['walletId']);
        		
        		$selectWalletDetails = mysqli_query($conn,"select * from wallet_details where id='".$walletId."' and status='0'");
        		$rowWalletDetails = mysqli_fetch_array($selectWalletDetails);

				$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWalletDetails['user_id']."'");
				$rowUser = mysqli_fetch_array($selectUser);

				$walletBalance = $rowUser["wallet"];
        		
        		if($rowWalletDetails['transaction_type'] == 'Bank Settlement')
        		{
					$ledgerType = "Bank Settlement";
					$newWalletbalance = $walletBalance - $rowWalletDetails['collection_amount'];
					$creditAmount = '0.00';
					$debitAmount = $rowWalletDetails['collection_amount'];

					$transactionId = $rowWalletDetails['transaction_id'];
					
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletbalance."' where user_id='".$rowWalletDetails['user_id']."'"); 

					$selectMoneyTransferMapping = mysqli_query($conn,"select * from money_transfer_invoice_mappring where money_transfer_id='".$transactionId."' and transfer_by='".$rowWalletDetails['user_id']."' and admin_approval='0'");
					while($rowMoneyTransferMapping = mysqli_fetch_array($selectMoneyTransferMapping))
					{
						$invoiceId = $rowMoneyTransferMapping["invoice_id"];
						$userId = $rowMoneyTransferMapping["transfer_by"];
						$totalAmount = $rowMoneyTransferMapping["total_amount"];

						// Approve in Wallet Details
						$updateWalletInvoice = mysqli_query($conn,"update wallet_details set admin_approve_status='1', approve_amount='".$totalAmount."',approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approved_date='".date("Y-m-d")."',status='2' where transaction_id='".$invoiceId."' and admin_approve_status='0' and status='0' and transaction_done_through='1'");
						
						// Approve in Incentive Details
						$updateIncentiveDetails = mysqli_query($conn,"update user_incentive_table set admin_approve='1' where invoice_id='".$invoiceId."'");
						
						// Transaction Settled in Employee Cash Ledger
						$updateEmployeeCashLedger = mysqli_query($conn,"update employee_cash_ledger set transaction_settled='1' where transaction_id='".$invoiceId."' and transaction_settled='0'");
						
						// Approve in Money Transfer Invoice Mapping
						if($updateIncentiveDetails)
						{
							$updateMoneyTransfermapping = mysqli_query($conn,"update money_transfer_invoice_mappring set admin_approval='1',admin_approval_date_time='".$whenadded."' where money_transfer_id='".$transactionId."' and admin_approval='0'");
						}
					}
				}
        		else if($rowWalletDetails['transaction_type'] == 'Expense')
        		{
					$transactionId = $rowWalletDetails['expense_id'];
					if($walletBalance >= 0)
					{
						$ledgerType = "Expense";
						$newWalletbalance = $walletBalance;
					}
					else
					{
						$ledgerType = "Expense Disbursement";
						$newWalletbalance = $walletBalance + $rowWalletDetails['collection_amount'];

						$debitAmount = '0.00';
						$creditAmount = $rowWalletDetails['collection_amount'];

					}
        			$selectMoneyTransferDetails2 = mysqli_query($conn,"select * from expense_details where id ='".$rowWalletDetails['expense_id']."' and status='0'");
        			$rowMoneyTransferDetails2 = mysqli_fetch_array($selectMoneyTransferDetails2);

        			$fromAccount = $rowMoneyTransferDetails2['deduct_from'];

        			$updateExpenseDetails = mysqli_query($conn,"update expense_details set admin_approve_amount = '".$rowMoneyTransferDetails2['expense_amount']."',admin_approve_date = '".date("Y-m-d")."',approved_by = '".$_SESSION['userDataLenstaxCrm']['user_id']."', status='1' where id ='".$rowWalletDetails['expense_id']."' and status='0'");
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletbalance."' where user_id='".$rowWalletDetails['user_id']."'"); 
				}
        		$updateWalletDetails = mysqli_query($conn,"update wallet_details set admin_approve_status='1',approve_amount='".$rowWalletDetails['collection_amount']."',approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approved_date='".date("Y-m-d")."',status='2' where id='".$walletId."'");
        		if($updateWalletDetails)
        		{
	        		$insertEmployeeLedger = mysqli_query($conn, "insert into employee_cash_ledger set transaction_of='".$rowWalletDetails['user_id']."',transaction_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',transaction_type='".$ledgerType."',transaction_id='".$transactionId."',credit_amount='".$creditAmount."',debit_amount='".$debitAmount."',transaction_settled='1',transaction_date_time='".$whenadded."'");
        			
					echo "1";
				}
				else
				{
					echo "3";
				}
        	}
			else if($role=="rejectSettlement")
        	{
        		$walletId = $function->dataDecryption($_POST['walletId']);
        		
        		$selectWalletDetails = mysqli_query($conn,"select * from wallet_details where id='".$walletId."' and status='0'");
        		$rowWalletDetails = mysqli_fetch_array($selectWalletDetails);

				$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWalletDetails['user_id']."'");
				$rowUser = mysqli_fetch_array($selectUser);

				$walletBalance = $rowUser["wallet"];
        		
        		$selectMoneyTransferDetails = mysqli_query($conn,"select * from money_transfer_details where  transaction_id='".$walletId."' and status='1'");
        		$rowMoneyTransferDetails = mysqli_fetch_array($selectMoneyTransferDetails);

        		if($rowWalletDetails['transaction_type'] == 'Bank Settlement')
        		{
					$ledgerType = "Bank Settlement";
					$newWalletbalance = $walletBalance;
					$creditAmount = '0.00';
					$debitAmount = '0.00';

					$transactionId = $rowWalletDetails['transaction_id'];

					$selectMoneyTransferMapping = mysqli_query($conn,"select * from money_transfer_invoice_mappring where money_transfer_id='".$transactionId."' and transfer_by='".$rowWalletDetails['user_id']."' and admin_approval='0'");
					while($rowMoneyTransferMapping = mysqli_fetch_array($selectMoneyTransferMapping))
					{
						$invoiceId = $rowMoneyTransferMapping["invoice_id"];
						$userId = $rowMoneyTransferMapping["transfer_by"];
						$totalAmount = $rowMoneyTransferMapping["total_amount"];

						// Approve in Wallet Details
						$updateWalletInvoice = mysqli_query($conn,"update wallet_details set admin_approve_status='2', approve_amount='0.00',approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approved_date='".date("Y-m-d")."',status='2' where transaction_id='".$invoiceId."' and admin_approve_status='0' and status='0' and transaction_done_through='1'");
						
						// Approve in Incentive Details
						$updateIncentiveDetails = mysqli_query($conn,"update user_incentive_table set admin_approve='2' where invoice_id='".$invoiceId."'");
						
						// Transaction Settled in Employee Cash Ledger
						$updateEmployeeCashLedger = mysqli_query($conn,"update employee_cash_ledger set transaction_settled='2' where transaction_id='".$invoiceId."' and transaction_settled='0'");
						
						// Delete from Money Transfer Invoice Mapping
						if($updateIncentiveDetails)
						{
							$deleteMoneyTransfermapping = mysqli_query($conn,"delete from money_transfer_invoice_mappring where money_transfer_id='".$transactionId."' and admin_approval='0'");
						}
					}
					$deleteMoneyTransfer = mysqli_query($conn,"delete from money_transfer_details where transaction_id='".$rowWalletDetails['transaction_id']."' and status='1'");
        		}
        		else if($rowWalletDetails['transaction_type'] == 'Expense')
        		{
					if($walletBalance > 0)
					{
						$newWalletbalance = $walletBalance;
					}
					else
					{
						$newWalletbalance = $walletBalance - $rowWalletDetails['collection_amount'];
					}

        			$selectMoneyTransferDetails2 = mysqli_query($conn,"select * from expense_details where id ='".$rowWalletDetails['expense_id']."' and status='0'");
        			$rowMoneyTransferDetails2 = mysqli_fetch_array($selectMoneyTransferDetails2);

        			$fromAccount = $rowMoneyTransferDetails2['deduct_from'];

        			$updateExpenseDetails = mysqli_query($conn,"update expense_details set admin_approve_amount = '0',admin_approve_date = '".date("Y-m-d")."',approved_by = '".$_SESSION['userDataLenstaxCrm']['user_id']."',status='2' where id ='".$rowWalletDetails['expense_id']."' and status='0'");
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletbalance."' where user_id='".$rowWalletDetails['user_id']."'"); 
				}
        		$updateWalletDetails = mysqli_query($conn,"update wallet_details set admin_approve_status='2',approve_amount='0',approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approved_date='".date("Y-m-d")."',status='2' where id='".$walletId."'");
        		if($updateWalletDetails)
        		{
					echo "1";
				}
				else
				{
					echo "3";
				}
        	}
		}
	}
?>