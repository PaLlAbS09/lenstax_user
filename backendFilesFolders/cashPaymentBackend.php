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
    	if(in_array(33, $user_roles))
		{
			$expenseDate = date('Y-m-d');
			// $expenseDate = $_POST['expenseDate'];
			$selectFor = $_POST['selectFor'];
			$orgList = $_POST['orgList'];
			$itemList = $_POST['itemList'];
			$amountExpense = $_POST['amountExpense'];
			$deductFrom = $_POST['deductAmount'];
			$billExpense = $_POST['billExpense'];
			$remarksExpense = mysqli_real_escape_string($conn,$_POST['remarksExpense']);

			$uploadDocumentName = $_FILES['billFileExpense']['name'];
			$uploadDocumentTmpName = $_FILES['billFileExpense']['tmp_name'];

			$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			$rowUser = mysqli_fetch_array($selectUser);
			$branchId = $rowUser['branch_id'];
			$previousWalletBalance = $rowUser['wallet'];

			$selectForName = "NA";
			$expenseForId = "0";
			if($selectFor=="1")
			{
				$selectForName = "Organization";
				$expenseForId = $orgList;
				$selectOrganization = mysqli_query($conn,"select organization_name from organization_master where organization_id='".$orgList."'");
				$rowOrganizationName = mysqli_fetch_array($selectOrganization);
				$particularDetails = "This expense is for Organization - ".$rowOrganizationName['organization_name'];
			}
			else
			{
				$selectForName = "Item";
				$selectItem = mysqli_query($conn,"select item_name from item_list where serial_no='".$itemList."'");
				$rowItemName = mysqli_fetch_array($selectItem);
				$particularDetails = "This expense is for Item - ".$rowItemName['item_name'];
			}

			$newFileName = "NA";
			if($billExpense=="1")
			{
				if($uploadDocumentName!="")
				{
					$filepath =  "../cashPaymentReceiptFile/"; 
					$kaboom = explode(".",$uploadDocumentName); 
					$ext = end($kaboom);
					$ext = strtolower($ext);
					if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf") 
					{
						$stamp = date("ymdhis");
						$newFileName = $stamp.".".$ext;
						
						$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);
					}
				}
			} 
			if($selectFor=="1") 
			{
				$insert = mysqli_query($conn,"insert into expense_details set expense_for_type='".$selectForName."',expense_for_id='".$orgList."',expense_amount='".$amountExpense."',deduct_from='".$deductFrom."',bill_submitted='".$billExpense."',bill_file_name='".$newFileName."',remarks='".$remarksExpense."',user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',branch_id='".$branchId."'");
			}
			else
			{
				$insert = mysqli_query($conn,"insert into expense_details set expense_for_type='".$selectForName."',expense_for_id='".$itemList."',expense_amount='".$amountExpense."',deduct_from='".$deductFrom."',bill_submitted='".$billExpense."',bill_file_name='".$newFileName."',remarks='".$remarksExpense."',user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',branch_id='".$branchId."'");
			}
			
			$expenseId = mysqli_insert_id($conn); 
			if($insert)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Add Expense";
				$logDetails = "New Expense Id: ".$expenseId." for: ".$selectForName."(".$particularDetails.") and Amount: ".$amountExpense." is Added by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				$insertIncomeExpenseDetails = mysqli_query($conn,"insert into income_expense_details set transaction_date='".$expenseDate."',transaction_type='Expense',transaction_id='".$expenseId."',particular_details='".$particularDetails."',debit_amount='".$amountExpense."',remarks='".$remarksExpense."',branch_id='".$branchId."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
				if($selectFor=="1")
				{
					$insertWalletDetails = mysqli_query($conn,"insert into wallet_details set user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',expense_id='".$expenseId."',transaction_type='Expense',transaction_done_through='".$deductFrom."',transaction_id='".$orgList."',collection_date='".$expenseDate."',collection_amount='".$amountExpense."',particular_details='".$particularDetails."',status='0'");
				}	
				else
				{
					$insertWalletDetails = mysqli_query($conn,"insert into wallet_details set user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',expense_id='".$expenseId."',transaction_type='Expense',transaction_done_through='".$deductFrom."',transaction_id='".$itemList."',collection_date='".$expenseDate."',collection_amount='".$amountExpense."',particular_details='".$particularDetails."',status='0'");
				}
				if($deductFrom=="1")
				{
					/* WALLET UPDATE */
					$newWalletBalance = 0;
					$newWalletBalance = $rowUser['wallet']-$amountExpense;
					$updateWallet = mysqli_query($conn,"update user_table set wallet='".$newWalletBalance."' where user_id='".$userId."'");
					/* WALLET UPDATE */
					$insertEmployeeLedger = mysqli_query($conn, "insert into employee_cash_ledger set transaction_of='".$userId."',transaction_by='".$userId."',transaction_type='Expense',transaction_id='".$expenseId."',credit_amount='0',debit_amount='".$amountExpense."',transaction_date_time='".$whenadded."'");
				}
				/* UPDATE A/C DETAILS */ 
				/*$selectReceivedInOut = mysqli_query($conn,"select * from received_in_out where id='".$deductFrom."'");
				$rowReceivedInOut = mysqli_fetch_array($selectReceivedInOut);
				$accountBalance = $rowReceivedInOut['account_balance'];

				$accountBalance=$accountBalance-$amountExpense;
				$update = mysqli_query($conn,"update received_in_out set account_balance='".$accountBalance."' where id='".$deductFrom."'");*/
			}

			if($insertWalletDetails)
			{
				echo "<script>alert(Details Inserted Successfully.);location.href='../cashPayment';</script>";
				echo "<META HTTP-EQUIV='Refresh' CONTENT='3;URL=../cashPaymentExpense'>";
			}
			else
			{
				echo "<script>alert(Error In Expense Details.);location.href='../cashPayment';</script>"; 
				echo "<META HTTP-EQUIV='Refresh' CONTENT='2;URL=../cashPaymentExpense'>";
			}
		}
	}
?> 
