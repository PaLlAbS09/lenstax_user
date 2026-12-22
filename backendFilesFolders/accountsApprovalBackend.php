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
    	if(in_array(64, $user_roles))
		{
			$receivedAmount = $_POST['receivedAmount'];
			$rowWalletId = $function->dataDecryption($_POST['rowWalletId']);
			
			$selectWallet = mysqli_query($conn,"select * from wallet_details where id='".$rowWalletId."'"); 
			$rowWallet = mysqli_fetch_array($selectWallet);
			$expenseId = $rowWallet['expense_id'];

			if($receivedAmount == 0)
			{
				$accountApproveStatus = '2';
			}
			else if ($receivedAmount > 0)
			{
				$accountApproveStatus = '1';
			}
		    
		    if($rowWallet['transaction_type']=='Make Payment')
		    {
				if($rowWallet['transaction_done_through']=='1')
				{
					$selectAccountDetails1 = mysqli_query($conn,"select * from received_in_out where id='".$rowWallet['transaction_done_through']."'");
					$rowAccountDetails1 = mysqli_fetch_array($selectAccountDetails1);
					$newAmount1 = 0;
					$newAmount1 = $rowAccountDetails1['account_balance']+$rowWallet['collection_amount'];
					$updateAccountDetails1 = mysqli_query($conn,"update received_in_out set account_balance='".$newAmount1."' where id='".$rowWallet['transaction_done_through']."'");

					$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['user_id']."'");
					$rowUser = mysqli_fetch_array($selectUser);

					$newWalletBalance1 = 0;
					$newWalletBalance1 = $rowUser['wallet']-$rowWallet['collection_amount'];
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance1."' where user_id='".$rowWallet['user_id']."'");

					$selectAccounts = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
					$rowAccounts = mysqli_fetch_array($selectAccounts);

					$newWalletBalance2 = 0;
					$newWalletBalance2 = $rowAccounts['wallet']+$rowWallet['collection_amount'];
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance2."' where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");  
				}
				$updatePaymetWallet = mysqli_query($conn,"update wallet_details set account_approval_status='".$accountApproveStatus."', accounts_approve_amount='".$receivedAmount."',accounts_approve_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',accounts_approve_date='".date("Y-m-d")."',status='2' where id='".$rowWalletId."' and transaction_done_through='1'");
		    	if($updatePaymetWallet)
		    	{
		    		if($receivedAmount!=0)
					{
						$updateIncentiveDetails = mysqli_query($conn,"update user_incentive_table set admin_approve='1' where invoice_id='".$rowWallet['transaction_id']."'");
					}
					else
					{
						$updateIncentiveDetails = mysqli_query($conn,"update user_incentive_table set admin_approve='0' where invoice_id='".$rowWallet['transaction_id']."'");
					}
		    	}
		    }
		    else if($rowWallet['transaction_type']=='Expense')
			{
				if($rowWallet['transaction_done_through']=='1')
				{
					$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$rowWallet['user_id']."'");
					$rowUser = mysqli_fetch_array($selectUser); 

					$newWalletBalance1 = 0;
					$newWalletBalance1 = $rowUser['wallet']+$rowWallet['collection_amount'];
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance1."' where user_id='".$rowWallet['user_id']."'");

					$selectAccounts = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
					$rowAccounts = mysqli_fetch_array($selectAccounts);

					$newWalletBalance3 = 0;
					$newWalletBalance3 = $rowAccounts['wallet']-$rowWallet['collection_amount'];
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance3."' where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
				}
			    $updateExpense = mysqli_query($conn,"update expense_details set accounts_approved_amount='".$receivedAmount."',accounts_approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',accounts_approved_date='".date("Y-m-d")."',status='0' where id='".$expenseId."'");
				$updateExpenseWallet = mysqli_query($conn,"update wallet_details set account_approval_status='".$accountApproveStatus."', accounts_approve_amount='".$receivedAmount."',accounts_approve_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',accounts_approve_date='".date("Y-m-d")."',status='0' where id='".$rowWalletId."'");
			}
			if($updatePaymetWallet || $updateExpenseWallet)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Account Approval";
				$logDetails = "Account Approved Amount is  ".$receivedAmount." For the Wallet ID: ".$rowWalletId.", Transaction ID: ".$rowWallet['transaction_id']." and Transaction Type: ".$rowWallet['transaction_type']." - is Approved by: ".$userId;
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