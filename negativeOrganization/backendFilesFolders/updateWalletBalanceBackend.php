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
    	if(in_array(58, $user_roles))
		{
			$selectAgent = $_POST['selectAgent'];
			$amount = $_POST['amount'];
			$receivedThrough = $_POST['receivedThrough'];
			$bill = $_POST['bill'];
			$remarks = $_POST['remarks'];
			$transaction_id = date("ymdhis").rand(1000,9999);

			$uploadDocumentName = $_FILES['billFile']['name'];
			$uploadDocumentTmpName = $_FILES['billFile']['tmp_name'];

			$insert = mysqli_query($conn,"insert into agent_wallet_add_money set transaction_id='".$transaction_id."',agent_id='".$selectAgent."',transaction_amount='".$amount."',received_through='".$receivedThrough."',bill_image='NA',transaction_remarks='".$remarks."',added_date='".date("Y-m-d")."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");

			if($insert)
			{
				$selectAgentDetails = mysqli_query($conn,"select * from agent_details where agent_id='".$selectAgent."'");
				$rowAgentDetails = mysqli_fetch_array($selectAgentDetails);
				$newAmount = 0;
				$newAmount = $amount+$rowAgentDetails['wallet_balance'];

				$updateAgentDetails = mysqli_query($conn,"update agent_details set wallet_balance='".$newAmount."' where agent_id='".$selectAgent."'");

				if($updateAgentDetails)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Update Wallet Balance of Agent";
					$logDetails = "Wallet Balance Rs. ".$newAmount." for Agent Id: ".$selectAgent." -is updated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					$insertAgentWalletTransaction = mysqli_query($conn,"insert agent_wallet_transaction set agent_id='".$selectAgent."',transaction_date='".date("Y-m-d")."',particuler_details='Your Transaction ID is: ".$transaction_id."',remarks='".$remarks."',debit_amount='".$amount."'");

					if($insertAgentWalletTransaction)
					{
						if($bill=="1")
						{
							if($uploadDocumentName!="")
							{
								$filepath =  "../AgentCashTransaction/";
								$kaboom = explode(".",$uploadDocumentName);
								$ext = end($kaboom);
								$ext = strtolower($ext);
								if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf")
								{
									$newFileName = $transaction_id.".".$ext;
									
									$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);
									$update = mysqli_query($conn,"update agent_wallet_add_money set bill_image='".$newFileName."' where transaction_id='".$transaction_id."'");
								}
							}
							if($update)
							{
								echo "<script>alert('Wallet Updated Successfully.');location.href='../updateWalletBalance';</script>";
							}
							else
							{
								echo "<script>alert('Error in Bill Uploading.');location.href='../updateWalletBalance';</script>";
							}
						}
						else
						{
							echo "<script>alert('Wallet Updated Successfully Without Bill.');location.href='../updateWalletBalance';</script>";
						}
					}
					else
					{
						echo "<script>alert('Error In Agent Wallet Transaction Table.');location.href='../updateWalletBalance';</script>";
					}
				}
				else
				{
					echo "<script>alert('Error In Agent Details Table.');location.href='../updateWalletBalance';</script>";
				}
			}
			else
			{
				echo "<script>alert('Error In Wallet Add Money Table.');location.href='../updateWalletBalance';</script>";
			}
		}
	}
?>