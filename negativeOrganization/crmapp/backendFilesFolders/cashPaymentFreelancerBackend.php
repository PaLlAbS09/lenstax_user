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
	
		$organizationId = $function->dataDecryption($_POST['org_id']);
		$rowVal = $_POST['rowVal'];
		$totalProfessionalFees = $_POST['totalProfessionalFees'];
		$payFrom = $_POST['payFrom'];
		$remarks = str_replace("~","&",$_POST['remarks']);
		$totalAmount = $_POST['totalAmount'];
		$valueCounter = $_POST['valueCounter'];

		$userIdWallet = $_SESSION['userDataLenstaxCrm']['user_id'];

		$explodeRow = explode("|",$rowVal);
		$limitRow = count($explodeRow);
		$i = 0;
		$totalRow = 0;
		$totalPaymentAmount = 0;
		$totalPaymentDueAmount = 0;
		while($i<$limitRow)
		{
			$explodeRow2 = explode("~",$explodeRow[$i]);
			$logId = $explodeRow2[0];
			$professionalFees = $explodeRow2[1];

			$dueAmount = 0;
			$selectFreelancerChargeDetails = mysqli_query($conn,"select * from freelancer_charge_details where id='".$logId."'");
			$rowFreelancerChargeDetails = mysqli_fetch_array($selectFreelancerChargeDetails);
			$freelancerId = $rowFreelancerChargeDetails['freelancer_id'];

			$dueAmount = $rowFreelancerChargeDetails['transaction_fees']-$rowFreelancerChargeDetails['paid_transaction_fees'];
			if($dueAmount>$professionalFees)
			{
				$update = mysqli_query($conn,"update freelancer_charge_details set paid_transaction_fees='".$professionalFees."',payment_receive_date='".date("Y-m-d H:i:s")."' where id='".$logId."'");
				$totalPaymentAmount = $totalPaymentAmount+$professionalFees;
				$totalPaymentDueAmount = $totalPaymentDueAmount+$dueAmount;
			}
			else if($dueAmount==$professionalFees)
			{
				$update = mysqli_query($conn,"update freelancer_charge_details set paid_transaction_fees='".$professionalFees."',payment_receive_date='".date("Y-m-d H:i:s")."',payment_status='1',status='3' where id='".$logId."'");
				$totalPaymentAmount = $totalPaymentAmount+$professionalFees;
				$totalPaymentDueAmount = $totalPaymentDueAmount+$dueAmount;
			}
			$i++;
		}

		$insertFreelancerCashPaymentDetails = mysqli_query($conn,"insert into freelancer_cash_payment_details set freelancer_id='".$freelancerId."',payment_date='".date("Y-m-d")."',paid_amount='".$totalPaymentAmount."',due_amount='".$totalPaymentDueAmount."',payment_remarks='".$remarks."',payment_received_by='".$userIdWallet."',payment_received_date_time='".date("Y-m-d H:i:s")."'");
		if($insertFreelancerCashPaymentDetails)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Cash Payment Toward Freelancer";
			$logDetails = "Cash Paid To Freelancer : ".$freelancerId." for: Services and Orders and Amount: ".$totalPaymentAmount;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
			echo "1";
		}
		else
		{
			echo "0"; 
		}
	}
?> 