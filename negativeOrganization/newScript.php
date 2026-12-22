<?php 
	include 'base/databaseConnection.php';

	/*$select = mysqli_query($conn,"select * from invoice_payment_details order by id asc");
	while($row = mysqli_fetch_array($select))
	{
		$transactionDate = $row['payment_date'];
		$transactionType = "Income";
		$transactionId = $row['invoice_id'];
		$particularDetails = "Payment Received By Tax Invoice No. : ".$row['invoice_id'];
		$creditAmount = $row['total_fees'];
		$branchId = "";
		$remerks = $row['remerks'];
		$addedBy = $row['received_by'];

		$selectEmp = mysqli_query($conn,"select * from user_table where user_id='".$addedBy."'");
		$rowEmp = mysqli_fetch_array($selectEmp);
		$branchId = $rowEmp['branch_id'];

		echo "insert into income_expense_details set transaction_date='".$transactionDate."',transaction_type='".$transactionType."',transaction_id='".$transactionId."',particular_details='".$particularDetails."',credit_amount='".$creditAmount."',remarks='".$remerks."',branch_id='".$branchId."',added_by='".$addedBy."'<br>";
		$update = mysqli_query($conn,"insert into income_expense_details set transaction_date='".$transactionDate."',transaction_type='".$transactionType."',transaction_id='".$transactionId."',particular_details='".$particularDetails."',credit_amount='".$creditAmount."',remarks='".$remerks."',branch_id='".$branchId."',added_by='".$addedBy."'");
	}*/

	/*$select = mysqli_query($conn,"select * from expense_master order by id asc");
	while($row = mysqli_fetch_array($select))
	{
		$transactionDate = $row['expense_date'];
		$transactionType = "Expense";
		$transactionId = $row['item_id'];
		$particularDetails = $row['perticular'];
		$creditAmount = $row['amount'];
		$branchId = "";
		$remerks = $row['remerks'];
		$addedBy = $row['user_id'];

		$selectEmp = mysqli_query($conn,"select * from user_table where user_id='".$addedBy."'");
		$rowEmp = mysqli_fetch_array($selectEmp);
		$branchId = $rowEmp['branch_id'];
		echo "insert into expense_details set expense_for_type='Item',expense_for_id='".$transactionId."',expense_amount='".$creditAmount."',deduct_from='1',bill_submitted='0',bill_file_name='NA',remarks='".$remerks."',user_id='".$addedBy."',expense_date='".$transactionDate."',branch_id='".$branchId."'<br>";
		$update = mysqli_query($conn,"insert into expense_details set expense_for_type='Item',expense_for_id='".$transactionId."',expense_amount='".$creditAmount."',deduct_from='1',bill_submitted='0',bill_file_name='NA',remarks='".$remerks."',user_id='".$addedBy."',expense_date='".$transactionDate."',branch_id='".$branchId."'");
	}*/
?>

