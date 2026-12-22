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

		$transactionId = $function->dataDecryption($_POST['transactionId']);
		$amount = $_POST['amount'];
		$transactionDetails = $_POST['transactionDetails'];
		$bill = $_POST['bill'];
		$remarks = mysqli_real_escape_string($conn,$_POST['remarks']);

		$uploadDocumentName = $_FILES['billFile']['name'];
		$uploadDocumentTmpName = $_FILES['billFile']['tmp_name'];

		if(is_numeric($amount))
		{
			$update = mysqli_query($conn,"update agent_wallet_add_money set transaction_amount='".$amount."',transaction_details='".$transactionDetails."',transaction_remarks='".$remarks."' where transaction_id='".$transactionId."'");
			if($update)
			{
				if($uploadDocumentName!="")
				{
					$filepath = "https://agent.lenstax.com/AgentCashTransaction/"; //check The Path
					$kaboom = explode(".",$uploadDocumentName);
					$ext = end($kaboom);
					$ext = strtolower($ext);
					if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf")
					{
						$newFileName = $transactionId.".".$ext;
						
						$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName); 
						$update = mysqli_query($conn,"update agent_wallet_add_money set bill_image='".$newFileName."' where transaction_id='".$transactionId."'");
					}
				}
				echo "<script>alert('Request Money Updated Successfully.');location.href='../listMoneyRequest';</script>";	
			}
			else
			{
				echo "<script>alert('Error In Main Requisition Table.');location.href='../listMoneyRequest';</script>";
			}
		}
		else
		{
			echo "<script>alert('Your Requisition Is Not Submitted Due to Amount.');location.href='../listMoneyRequest';</script>";
		}
	}
?>