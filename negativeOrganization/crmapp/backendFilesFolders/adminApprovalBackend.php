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
			$userId = $rowWallet['user_id'];
			$collectionAmount = $rowWallet['collection_amount'];
			$expenseId = $rowWallet['expense_id'];
			$accountsUserId = $rowWallet['accounts_approve_by'];
			$receivedThrough = $rowWallet['transaction_done_through'];
			$transactionType = $rowWallet['transaction_type'];

			if($transactionType=='Make Payment')
		    {
				if($receivedThrough=='1')
				{
					$selectAccounts = mysqli_query($conn,"select * from user_table where user_id='".$accountsUserId."'");
					$rowAccounts = mysqli_fetch_array($selectAccounts);

					$newWalletBalance = 0;
					$newWalletBalance = $rowAccounts['wallet']-$collectionAmount;
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance."' where user_id='".$accountsUserId."'");

					$selectReceivedInOut = mysqli_query($conn,"select * from received_in_out where id='".$receivedThrough."'");
					$rowReceivedInOut = mysqli_fetch_array($selectReceivedInOut);
					$accountBalance = $rowReceivedInOut['account_balance'];

					$accountBalance=$accountBalance+$totalAmount;
					$update = mysqli_query($conn,"update received_in_out set account_balance='".$accountBalance."' where id='".$receivedThrough."'");
				}
		    }
		    else if($transactionType=='Expense') 
		    {
		    	$updateExpense = mysqli_query($conn,"update expense_details set admin_approve_amount='".$receivedAmount."',approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',admin_approve_date='".date("Y-m-d")."',status='2' where id='".$expenseId."'");
		    	$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$accountsUserId."'");
				$rowUser = mysqli_fetch_array($selectUser);

				$newWalletBalance = 0;
				$newWalletBalance = $rowUser['wallet']+$collectionAmount;
				$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance."' where user_id='".$accountsUserId."'");

				$selectReceivedInOut = mysqli_query($conn,"select * from received_in_out where id='".$receivedThrough."'");
				$rowReceivedInOut = mysqli_fetch_array($selectReceivedInOut); 
				$accountBalance = $rowReceivedInOut['account_balance'];

				$accountBalance=$accountBalance-$totalAmount;
				$update = mysqli_query($conn,"update received_in_out set account_balance='".$accountBalance."' where id='".$receivedThrough."'");
		    }
		    $update = mysqli_query($conn,"update wallet_details set approve_amount='".$receivedAmount."',approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approved_date='".date("Y-m-d")."',status='2' where id='".$rowWalletId."'");
			if($update)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Admin Approval";
				$logDetails = "Admin Approved Amount is  ".$receivedAmount." For the Wallet ID: ".$rowWalletId.", Transaction ID: ".$rowWallet['transaction_id']." and Transaction Type: ".$rowWallet['transaction_type']." - is Approved by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				if($rowWallet['transaction_type']=='Expense')
				{
					$insertUserLedger = mysqli_query($conn,"insert into user_ledger_statement set user_id='".$userId."',transaction_date='".date("Y-m-d")."',transaction_type='Amount Received From Accounts For ".$rowWallet['transaction_type']."',transaction_for='".$rowWalletId."',transaction_details='Amount Received After The Approval By The Admin For Invoice -".$rowWallet['transaction_id']."',credit='".$receivedAmount."'");
				}
				else
				{
					$insertUserLedger = mysqli_query($conn,"insert into user_ledger_statement set user_id='".$userId."',transaction_date='".date("Y-m-d")."',transaction_type='Amount Received From Accounts For ".$rowWallet['transaction_type']."',transaction_for='".$rowWalletId."',transaction_details='Amount Received By User After The Approval By The Admin For Expense',debit='".$receivedAmount."'");
				}
				echo "1";
			}
			else
			{
				echo "0";
			}
		}
	}
?> 