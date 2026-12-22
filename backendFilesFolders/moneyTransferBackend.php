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
		if(in_array(71, $user_roles))
		{
			$selectFromAccount = $_POST['selectFromAccount']; 
			$selectToAccount = $_POST['selectToAccount'];
			$amount = $_POST['amount'];
			$bill = $_POST['bill'];
			$remarks = $_POST['remarks'];
			$transaction_id = date("ymdhis").rand(1000,9999);
			$selectedInvoice = $_POST['selectedInvoiceIdsCsv'];

			$uploadDocumentName = $_FILES['billFile']['name'];
			$uploadDocumentTmpName = $_FILES['billFile']['tmp_name'];

			$selectAccountDetails1 = mysqli_query($conn,"select * from received_in_out where id='".$selectFromAccount."'");
			$rowAccountDetails1 = mysqli_fetch_array($selectAccountDetails1);

			// split, trim, drop empties, dedupe
			$invoiceIds = array_unique(array_filter(array_map('trim', explode(',', $selectedInvoice))));

			// now $invoiceIds = ['LT0002982','LT0002956','LT0002986']
			foreach ($invoiceIds as $id) 
			{
				$selectInvoicePaymentDetails = mysqli_query($conn,"select * from invoice_payment_details where invoice_id='".$id."'");
				$rowInvoicePaymentDetails = mysqli_fetch_array($selectInvoicePaymentDetails);

				$insertMoneyTransfermappring = mysqli_query($conn, "insert into money_transfer_invoice_mappring set money_transfer_id='".$transaction_id."',invoice_id='".$id."',total_amount='".$rowInvoicePaymentDetails['paid_amount']."',transfer_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',transfer_date='".$whenadded."'");
			}
			
			$insert = mysqli_query($conn,"insert into money_transfer_details set transaction_id='".$transaction_id."',from_account='".$selectFromAccount."',to_account='".$selectToAccount."',transfer_amount='".$amount."',opening_balance_debit_account='".$rowAccountDetails1['account_balance']."',transfer_bill_image='NA',transfer_remarks='".$remarks."',transfered_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			
			if($insert)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Money Transfer";
				$logDetails = "Rs.: ".$amount." Against the Transaction Id: ".$transaction_id." - is Transferred from account: ".$selectFromAccount." to account ".$selectToAccount." by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				$selectUserBranchDetails = mysqli_query($conn,"select branch_id from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
				$rowUserBranchDetails = mysqli_fetch_array($selectUserBranchDetails);

				$insertIncomeAccountDetails = mysqli_query($conn,"insert into income_expense_details set transaction_date='".date("Y-m-d")."',transaction_type='Bank Settlement',transaction_id='".$transaction_id."',particular_details='Money Deposited to Bank By ".$_SESSION['userDataLenstaxCrm']['user_id']."',debit_amount='".$amount."',remarks='".$remarks."',branch_id='".$rowUserBranchDetails['branch_id']."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
				if($remarks == "")
				{
					$particularDetails = "Money Deposited to Bank By ".$_SESSION['userDataLenstaxCrm']['user_id']."'";
				}
				else
				{
					$particularDetails = $remarks;
				}
				$insertWalletDetails = mysqli_query($conn,"insert into wallet_details set user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',transaction_type='Bank Settlement',transaction_done_through='".$selectToAccount."',transaction_id='".$transaction_id."',collection_date='".date("Y-m-d")."',collected_from='0',collection_amount='".$amount."',particular_details= '".$particularDetails."', status='0'");

				if($bill=="1")
				{
					if($uploadDocumentName!="")
					{
						$filepath = "../TransferMoneyBillImage/";
						$kaboom = explode(".",$uploadDocumentName);
						$ext = end($kaboom);
						$ext = strtolower($ext);
						if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf")
						{
							$newFileName = $transaction_id.".".$ext;
							
							$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);
							$update = mysqli_query($conn,"update money_transfer_details set transfer_bill_image='".$newFileName."' where transaction_id='".$transaction_id."'");
						}
					}
					if($update)
					{
						echo "<script>alert('Successfully Money Transferred.');location.href='../listMoneyTransfer';</script>";
					}
					else
					{
						echo "<script>alert('Error in Bill Uploading.');location.href='../moneyTransfer';</script>";
					}
				}
				else
				{
					echo "<script>alert('Successfully Money Transferred without Bill.');location.href='../listMoneyTransfer';</script>";	
				}
				
			}
			else
			{
				echo "<script>alert('Error in add_money_details Table.');location.href='../moneyTransfer';</script>";
			}
		}	
	}
?>