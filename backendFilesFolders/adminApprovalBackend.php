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
    	if(in_array(65, $user_roles))
		{
			$newWalletBalance = 0;
			$receivedAmount = $_POST['receivedAmount'];
			$rowWalletId = $function->dataDecryption($_POST['rowWalletId']);
			
			$selectWallet = mysqli_query($conn,"select * from wallet_details where id='".$rowWalletId."'");
			$rowWallet = mysqli_fetch_array($selectWallet);

			$userIdWallet = $rowWallet['user_id'];
			$collectionAmount = $rowWallet['collection_amount'];
			$expenseId = $rowWallet['expense_id'];
			$transactionId = $rowWallet['transaction_id'];
			$accountsUserId = $rowWallet['accounts_approve_by'];
			$receivedThrough = $rowWallet['transaction_done_through']; 
			$transactionType = $rowWallet['transaction_type'];

			if($receivedAmount == 0)
			{
				$adminApproveStatus = '2';
			}
			else if ($receivedAmount > 0)
			{
				$adminApproveStatus = '1';
			}

			if($transactionType=='Make Payment')
		    {
				if($receivedThrough=='1')
				{
					$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$userIdWallet."'"); 
					$rowUser = mysqli_fetch_array($selectUser);

					$newWalletBalance = 0;
					$newWalletBalance = $rowUser['wallet']+$collectionAmount;
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance."' where user_id='".$userIdWallet."'"); 
					if ($receivedAmount > 0)
					{
						$insertEmployeeLedger = mysqli_query($conn, "insert into employee_cash_ledger set transaction_of='".$userIdWallet."',transaction_by='".$userIdWallet."',transaction_type='Cash Receive',transaction_id='".$transactionId."',credit_amount='".$collectionAmount."',debit_amount='0',transaction_settled='1',transaction_date_time='".$whenadded."'");
					}
				}
		    }
		    $update = mysqli_query($conn,"update wallet_details set admin_approve_status='".$adminApproveStatus."', approve_amount='".$receivedAmount."',approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approved_date='".date("Y-m-d")."',status='2' where id='".$rowWalletId."'");
			if($update)
			{
				if($receivedAmount!=0)
				{
					$updateIncentiveDetails = mysqli_query($conn,"update user_incentive_table set admin_approve='".$adminApproveStatus."' where invoice_id='".$rowWallet['transaction_id']."'");
				}
				else
				{
					$updateIncentiveDetails = mysqli_query($conn,"update user_incentive_table set admin_approve='".$adminApproveStatus."' where invoice_id='".$rowWallet['transaction_id']."'");
					$updatePaymentDetails = mysqli_query($conn, "update payment_details set paid_professional_fees='0.00', paid_govt_fees='0.00', paid_other_fees='0.00' where id in (select payment_id from invoice_details where invoice_id='".$transactionId."')");
					$deleteLedgerStatment = mysqli_query($conn, "delete from organization_ledger_statement where transaction_id='".$transactionId."'");
				}
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Admin Approval";
				$logDetails = "Admin Approved Amount is  ".$receivedAmount." For the Wallet ID: ".$rowWalletId.", Transaction ID: ".$rowWallet['transaction_id']." and Transaction Type: ".$rowWallet['transaction_type']." - is Approved by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
				
				echo "1";
			}
			else
			{
				echo "0";
			}
		}
	}
?> 