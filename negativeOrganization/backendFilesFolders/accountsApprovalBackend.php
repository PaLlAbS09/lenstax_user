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
		    
		    if($rowWallet['transaction_type']=='Make Payment')
		    {
				if($rowWallet['transaction_done_through']=='1')
				{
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
			    $updateExpense = mysqli_query($conn,"update expense_details set accounts_approved_amount='".$receivedAmount."',accounts_approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',accounts_approved_date='".date("Y-m-d")."',status='1' where id='".$expenseId."'");
			}
			$update = mysqli_query($conn,"update wallet_details set accounts_approve_amount='".$receivedAmount."',accounts_approve_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',accounts_approve_date='".date("Y-m-d")."',status='1' where id='".$rowWalletId."'");
			if($update)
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