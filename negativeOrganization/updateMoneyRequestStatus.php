<?php
	ob_start();
	session_start();
	echo $_SESSION['userDataLenstaxCrm']['user_id'];
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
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

			$update = mysqli_query($conn,"update agent_wallet_add_money set status='1' where transaction_id='".$rowVal."'");
			if($update)
			{
				$newWalletBalance = 0;
				$newWalletBalance = $row1['wallet_balance']+$row['transaction_amount'];
				$update = mysqli_query($conn,"update agent_details set wallet_balance='".$newWalletBalance."' where agent_id='".$row['agent_id']."'");
				
				$newWalletBalance1 = 0;
				$newWalletBalance1 = $row2['wallet_balance']-$row['transaction_amount'];
				$update = mysqli_query($conn,"update agent_details set wallet_balance='".$newWalletBalance1."' where agent_id='".$row1['parent_id']."'");
				echo "1";
			}
			else
			{
				echo "0";
			}
		}
		else if($role=="declineMoneyRequest")
		{
			echo "update agent_wallet_add_money set status='2' where transaction_id='".$rowVal."'";
			$update = mysqli_query($conn,"update agent_wallet_add_money set status='2' where transaction_id='".$rowVal."'");
			if($update)
			{
				echo "1";
			}
			else
			{
				echo "0";
			}
		}
	}
?> 