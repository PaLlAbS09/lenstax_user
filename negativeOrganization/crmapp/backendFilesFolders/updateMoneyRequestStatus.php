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

		$rowVal = $function->dataDecryption($_POST['rowVal']);
		$role = $_POST['role'];

		if($role=="approveMoneyRequest")
		{
			$select = mysqli_query($conn,"select * from agent_wallet_add_money where transaction_id='".$rowVal."'");
			$row = mysqli_fetch_array($select);

			$select1 = mysqli_query($conn,"select * from agent_details where agent_id='".$row['agent_id']."'");
			$row1 = mysqli_fetch_array($select1);

			$select2 = mysqli_query($conn,"select * from agent_details where agent_id='".$row1['parent_id']."'");
			$row2 = mysqli_fetch_array($select2);

			$update = mysqli_query($conn,"update agent_wallet_add_money set status='1', approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."', approved_date='".date("Y-m-d")."' where transaction_id='".$rowVal."'");
			if($update)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Approve Money Request";
				$logDetails = "Transaction id: ".$rowVal." -is approved by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				$select = mysqli_query($conn,"select * from agent_wallet_add_money where transaction_id='".$rowVal."'");
				$row = mysqli_fetch_array($select);

				$select1 = mysqli_query($conn,"select * from agent_details where agent_id='".$row['agent_id']."'");
				$row1 = mysqli_fetch_array($select1);

				$select2 = mysqli_query($conn,"select * from agent_details where agent_id='".$row1['parent_id']."'");
				$row2 = mysqli_fetch_array($select2);
			
				$newWalletBalance = 0;
				$newWalletBalance = $row1['wallet_balance']+$row['transaction_amount'];
				$update = mysqli_query($conn,"update agent_details set wallet_balance='".$newWalletBalance."' where agent_id='".$row['agent_id']."'");
				
				$newWalletBalance1 = 0;
				$newWalletBalance1 = $row2['wallet_balance']-$row['transaction_amount'];
				$update = mysqli_query($conn,"update agent_details set wallet_balance='".$newWalletBalance1."' where agent_id='".$row1['parent_id']."'");

				echo "insert into agent_wallet_transaction set agent_id='".$row['agent_id']."',transaction_date='".$row['approved_date']."',particuler_details='Amount -".$row['transaction_amount']." Has Been Addded to Wallet Against this transaction- ".$row['transaction_id']."',remarks='".$row['transaction_remarks']."',credit_amount='".$row['transaction_amount']."'";
				$insert = mysqli_query($conn,"insert into agent_wallet_transaction set agent_id='".$row['agent_id']."',transaction_date='".$row['approved_date']."',particuler_details='Amount -".$row['transaction_amount']." Has Been Addded to Wallet Against this transaction- ".$row['transaction_id']."',remarks='".$row['transaction_remarks']."',credit_amount='".$row['transaction_amount']."'");
				echo "1";
			}
			else
			{
				echo "0";
			}
		}
		else if($role=="declineMoneyRequest")
		{
			$update = mysqli_query($conn,"update agent_wallet_add_money set status='2', approved_by='".$_SESSION['userDataLenstaxCrm']['user_id']."', approved_date='".date("Y-m-d")."' where transaction_id='".$rowVal."'");
			if($update)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Deline Money Request";
				$logDetails = "Transaction id: ".$rowVal." -is declined by: ".$userId;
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