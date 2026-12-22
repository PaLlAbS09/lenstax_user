<?php
	session_start();
	include 'base/databaseConnection.php';

	$dateVal = date("Y-m-d");
	$your_date = strtotime("+1 day", strtotime($dateVal));
	$dateValNew = date("Y-m-d", $your_date);
	$selectBank = mysqli_query($conn,"select id,account_balance,account_balance from received_in_out order by id asc");
	while($rowBank = mysqli_fetch_array($selectBank))
	{
		$selectReceivedInOutDetails = mysqli_query($conn,"select SUM(opening_balance) as sum_opening_balance_cash from opening_closing_balance where entry_date='".$dateVal."' and received_in_out_id='".$rowBank['id']."'");
		$rowReceivedInOutDetails = mysqli_fetch_array($selectReceivedInOutDetails);
		$openingBal = $rowReceivedInOutDetails['sum_opening_balance_cash'];
		$openingBalOriginal = $openingBal;

		$selectWallet = mysqli_query($conn,"SELECT * FROM income_expense_details WHERE transaction_date = '".$dateVal."' order by id asc");
		while($rowWallet = mysqli_fetch_assoc($selectWallet))
		{
			$getReceivedInOutId = 0;
			if($rowWallet['transaction_type']=="Expense")
			{
				$startStr = substr($rowWallet['transaction_id'],0,2);
				if($startStr=="WM")
				{
					$selectOrganization = mysqli_query($conn,"select * from add_money_details where transaction_id='".$rowWallet['transaction_id']."' and account='".$rowBank['id']."'");
					if(mysqli_num_rows($selectOrganization)>0)
					{
						$getReceivedInOutId = 1;
					}					
				}
				else
				{
					$selectExpenseDetails = mysqli_query($conn,"select * from expense_details where id='".$rowWallet['transaction_id']."' and deduct_from='".$rowBank['id']."'");
					if(mysqli_num_rows($selectExpenseDetails)>0)
					{
						$getReceivedInOutId = 1;
					}
				}
				if($getReceivedInOutId==1)
				{
					$openingBalOriginal = $openingBalOriginal-$rowWallet['debit_amount'];
				}
			}
			else
			{
				$startStr = substr($rowWallet['transaction_id'],0,2);
				if($startStr=="LT")
				{
					$selectOrganization = mysqli_query($conn,"select organization_master.organization_name,invoice_payment_details.received_in from invoice_payment_details join organization_master on invoice_payment_details.organization_id=organization_master.organization_id where invoice_payment_details.invoice_id='".$rowWallet['transaction_id']."' and invoice_payment_details.received_in='".$rowBank['id']."'");
					if(mysqli_num_rows($selectOrganization)>0)
					{
						$getReceivedInOutId = 1;
					}
				}
				else
				{
					$selectOrganization = mysqli_query($conn,"select * from add_money_details where transaction_id='".$rowWallet['transaction_id']."' and account='".$rowBank['id']."'");
					if(mysqli_num_rows($selectOrganization)>0)
					{
						$getReceivedInOutId = 1;
					}
				}
				if($getReceivedInOutId==1)
				{
					$openingBalOriginal = $openingBalOriginal+$rowWallet['credit_amount'];
				}
			}
			if($getReceivedInOutId==1)
			{
				echo "<br>transaction_type : ".$rowWallet['transaction_type']." transaction_id : ".$rowWallet['transaction_id']." debit_amount : ".$rowWallet['debit_amount']." credit_amount : ".$rowWallet['credit_amount']." rowBank : ".$rowBank['id'];
			}
		}
		/*$update = mysqli_query($conn,"update opening_closing_balance set closing_balance='".$openingBalOriginal."',updated_by='1000001',update_date_time='".date("Y-m-d H:i:s")."' where entry_date='".$dateVal."' and received_in_out_id='".$rowBank['id']."'");
		if($update)
		{
			$insert = mysqli_query($conn,"insert into opening_closing_balance set entry_date='".$dateValNew."',branch_id='1',received_in_out_id='".$rowBank['id']."',opening_balance='".$openingBalOriginal."',inserted_by='1000001',insert_date_time='".date("Y-m-d H:i:s")."'");
		}*/
		echo "<br> Bal : ".$openingBalOriginal;
	}
?>