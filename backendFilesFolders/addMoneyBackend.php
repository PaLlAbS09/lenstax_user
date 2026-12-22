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
		if(in_array(68, $user_roles))
		{
			$transactionDate= date('Y-m-d');
			//$transactionDate= $_POST['transactionDate'];
			$transactionType = $_POST['transactionType'];
			$amount = $_POST['amount'];
			$selectAccount = $_POST['selectAccount'];
			$bill = $_POST['bill'];
			$transactionReason=$_POST['transactionReason'];
			$remarks = $_POST['remarks'];
			if($transactionType==1)
			{
				$transaction_id = "AM".date("ymdhis").rand(1000,9999);
			}
			else
			{
				$transaction_id = "WM".date("ymdhis").rand(1000,9999);
			}
			$uploadDocumentName = $_FILES['billFile']['name'];
			$uploadDocumentTmpName = $_FILES['billFile']['tmp_name'];

			
			$insert = mysqli_query($conn,"insert into add_money_details set transaction_date='".$transactionDate."',transaction_type='".$transactionType."',transaction_id='".$transaction_id."',perticuler_details='".$transactionReason."',amount='".$amount."',account='".$selectAccount."',bill_image='NA',remarks='".$remarks."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			
			if($insert)
			{
				if($transactionType==1)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Add Money";
					$logDetails = "Transaction Id: ".$transaction_id." Transaction Date: ".$transactionDate." Transaction Type: ".$transactionType." -added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					$selectAccountDetails = mysqli_query($conn,"select * from received_in_out where id='".$selectAccount."'");
					$rowAccountDetails = mysqli_fetch_array($selectAccountDetails);
					$newAmount = 0;
					$newAmount = $amount+$rowAccountDetails['account_balance'];

					$updateAccountDetails = mysqli_query($conn,"update received_in_out set account_balance='".$newAmount."' where id='".$selectAccount."'");

					if($updateAccountDetails)
					{
						$selectUserBranchDetails = mysqli_query($conn,"select branch_id from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
						$rowUserBranchDetails = mysqli_fetch_array($selectUserBranchDetails);
						$insertIncomeAccountDetails = mysqli_query($conn,"insert into income_expense_details set transaction_date='".$transactionDate."',transaction_type='Income',transaction_id='".$transaction_id."',particular_details='".$transactionReason."',credit_amount='".$amount."',remarks='".$remarks."',branch_id='".$rowUserBranchDetails['branch_id']."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
						
						if($bill=="1")
						{
							if($uploadDocumentName!="")
							{
								$filepath = "../AddMoneyBillImage/";
								$kaboom = explode(".",$uploadDocumentName);
								$ext = end($kaboom);
								$ext = strtolower($ext);
								if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf")
								{
									$newFileName = $transaction_id.".".$ext;
									
									$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);
									$update = mysqli_query($conn,"update add_money_details set bill_image='".$newFileName."' where transaction_id='".$transaction_id."'");
								}
							}
							if($update)
							{
								echo "<script>alert('Successfully Money Added.');location.href='../listMoneyTransaction';</script>";
							}
							else
							{
								echo "<script>alert('Error in Bill Uploading.');location.href='../addMoney';</script>";
							}
						}
						else
						{
							echo "<script>alert('Successfully Money Added without Bill.');location.href='../listMoneyTransaction';</script>";
						}
					}
				}
				else
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Withdraw Money";
					$logDetails = "Transaction Id: ".$transaction_id." Transaction Date: ".$transactionDate." Transaction Type: ".$transactionType." -added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					$selectAccountDetails = mysqli_query($conn,"select * from received_in_out where id='".$selectAccount."'");
					$rowAccountDetails = mysqli_fetch_array($selectAccountDetails);
					$newAmount = 0;
					$newAmount = $rowAccountDetails['account_balance']-$amount;

					$updateAccountDetails = mysqli_query($conn,"update received_in_out set account_balance='".$newAmount."' where id='".$selectAccount."'");

					if($updateAccountDetails)
					{
						$selectUserBranchDetails = mysqli_query($conn,"select branch_id from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
						$rowUserBranchDetails = mysqli_fetch_array($selectUserBranchDetails);
						$insertIncomeAccountDetails = mysqli_query($conn,"insert into income_expense_details set transaction_date='".date("Y-m-d")."',transaction_type='Expense',transaction_id='".$transaction_id."',particular_details='".$transactionReason."',debit_amount='".$amount."',remarks='".$remarks."',branch_id='".$rowUserBranchDetails['branch_id']."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
						
						if($bill=="1")
						{
							if($uploadDocumentName!="")
							{
								$filepath = "../AddMoneyBillImage/";
								$kaboom = explode(".",$uploadDocumentName);
								$ext = end($kaboom);
								$ext = strtolower($ext);
								if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf")
								{
									$newFileName = $transaction_id.".".$ext;
									
									$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);
									$update = mysqli_query($conn,"update add_money_details set bill_image='".$newFileName."' where transaction_id='".$transaction_id."'");
								}
							}
							if($update)
							{
								echo "<script>alert('Successfully Money Withdrawled.');location.href='../addMoney';</script>";
							}
							else
							{
								echo "<script>alert('Error in Bill Uploading.');location.href='../addMoney';</script>";
							}
						}
						else
						{
							echo "<script>alert('Successfully Money Withdrawled without Bill.');location.href='../addMoney';</script>";	
						}
					}
				}
			}
			else
			{
				echo "<script>alert('Error in Add Money Details Table.');location.href='../addMoney';</script>";
			}
		}	
	}
?> 