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

			$uploadDocumentName = $_FILES['billFile']['name'];
			$uploadDocumentTmpName = $_FILES['billFile']['tmp_name'];

			
			$insert = mysqli_query($conn,"insert into money_transfer_details set transaction_id='".$transaction_id."',from_account='".$selectFromAccount."',to_account='".$selectToAccount."',transfer_amount='".$amount."',transfer_bill_image='NA',transfer_remarks='".$remarks."',transfered_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			
			if($insert)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Money Transfer";
				$logDetails = "Rs.: ".$amount." Against the Transaction Id: ".$transaction_id." - is Transferred from account: ".$selectFromAccount." to account ".$selectToAccount." by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				$selectAccountDetails1 = mysqli_query($conn,"select * from received_in_out where id='".$selectFromAccount."'");
				$rowAccountDetails1 = mysqli_fetch_array($selectAccountDetails1);
				$newAmount1 = 0;
				$newAmount1 = $rowAccountDetails1['account_balance']-$amount;
				$updateAccountDetails1 = mysqli_query($conn,"update received_in_out set account_balance='".$newAmount1."' where id='".$selectFromAccount."'");

				$selectUserBranchDetails = mysqli_query($conn,"select branch_id from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
				$rowUserBranchDetails = mysqli_fetch_array($selectUserBranchDetails);
				$insertExpenseAccountDetails = mysqli_query($conn,"insert into income_expense_details set transaction_date='".date("Y-m-d")."',transaction_type='Expense',transaction_id='".$transaction_id."',particular_details='Due To Money Tranferred By ".$_SESSION['userDataLenstaxCrm']['user_id']."',debit_amount='".$amount."',remarks='".$remarks."',branch_id='".$rowUserBranchDetails['branch_id']."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
				
				$selectAccountDetails2 = mysqli_query($conn,"select * from received_in_out where id='".$selectToAccount."'");
				$rowAccountDetails2 = mysqli_fetch_array($selectAccountDetails2);
				$newAmount2 = 0;
				$newAmount2 = $amount+$rowAccountDetails2['account_balance'];
				$updateAccountDetails2 = mysqli_query($conn,"update received_in_out set account_balance='".$newAmount2."' where id='".$selectToAccount."'");

				$insertIncomeAccountDetails = mysqli_query($conn,"insert into income_expense_details set transaction_date='".date("Y-m-d")."',transaction_type='Income',transaction_id='".$transaction_id."',particular_details='Due To Money Tranferred By ".$_SESSION['userDataLenstaxCrm']['user_id']."',debit_amount='".$amount."',remarks='".$remarks."',branch_id='".$rowUserBranchDetails['branch_id']."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");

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