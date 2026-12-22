<?php 
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else 
	{
		include 'base/databaseConnection.php';

		$returnJson = array();
		$data = array();

		if($_SESSION['userDataLenstaxCrm']['user_role']=="1")
		{
			$select = mysqli_query($conn,"select * from organization_master where status='1' order by organization_id asc");
		}
		else
		{
			$select = mysqli_query($conn,"select * from organization_master where status='1' and dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by organization_id asc");
		}
		while($row = mysqli_fetch_array($select))
		{
			$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$row['customer_id']."'");
			$rowCustomer = mysqli_fetch_array($selectCustomer);
			
			$selectUserDM = mysqli_query($conn,"select * from user_table where user_id='".$row['dedicated_manager']."'");
			$rowUserDM = mysqli_fetch_array($selectUserDM);
			
			$rowProfFeesWOTTotal = 0;
			$rowProfFeesTaxTotal = 0;
			$rowProfFeesTotal = 0;
			$rowGovtFeesTotal = 0;
			$rowOthFeesTotal = 0;
			$rowProfPaidTotal = 0;
			$rowGovtPaidTotal = 0;
			$rowOthPaidTotal = 0;
			$rowTotal = 0;
			$selectPaymentDetails = mysqli_query($conn,"select * from payment_details where organization_id='".$row['organization_id']."'");
			while($rowPaymentDetails = mysqli_fetch_array($selectPaymentDetails))
			{
				$rowProfFeesWOTTotal = $rowProfFeesWOTTotal+$rowPaymentDetails['professional_fees'];
				$rowProfFeesTaxTotal = $rowProfFeesTaxTotal+$rowPaymentDetails['tax_amount'];
				$rowProfFeesTotal = $rowProfFeesTotal+$rowPaymentDetails['total_professional_fees'];
				$rowProfPaidTotal = $rowProfPaidTotal+$rowPaymentDetails['paid_professional_fees'];
				$rowGovtFeesTotal = $rowGovtFeesTotal+$rowPaymentDetails['govt_fees'];
				$rowGovtPaidTotal = $rowGovtPaidTotal+$rowPaymentDetails['paid_govt_fees'];
				$rowOthFeesTotal = $rowOthFeesTotal+$rowPaymentDetails['other_fees'];
				$rowOthPaidTotal = $rowOthPaidTotal+$rowPaymentDetails['paid_other_fees'];
			}
			$closingBalance = 0;
			$openingBalance = ($row['opening_balance']-$row['deducted_amount']);
			$closingBalance = ($row['opening_balance']-$row['deducted_amount'])+($rowProfFeesTotal-$rowProfPaidTotal)+($rowGovtFeesTotal-$rowGovtPaidTotal)+($rowOthFeesTotal-$rowOthPaidTotal);
			$rowId = $function->dataEncryption($row['organization_id']);
			
			$data['manageLink'] = $rowId; 
			$data['organization_id'] = $row['organization_id'];
			$data['customer_name'] = $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];
			$data['dedicated_manager'] = $rowUserDM['first_name']." ".$rowUserDM['middle_name']." ".$rowUserDM['last_name'];
			$data['organization_name'] = $row['organization_name'];
			$data['opening_balane'] = number_format($openingBalance,2);
			$data['prof_fees'] = number_format($rowProfFeesWOTTotal,2);
			$data['tax_amount'] = number_format($rowProfFeesTaxTotal,2);
			$data['total_prof_fees'] = number_format($rowProfFeesTotal,2);
			$data['paid_prof_fees'] = number_format($rowProfPaidTotal,2);
			$data['total_govt_fees'] = number_format($rowGovtFeesTotal,2);
			$data['paid_govt_fees'] = number_format($rowGovtPaidTotal,2);
			$data['total_other_fees'] = number_format($rowOthFeesTotal,2);
			$data['paid_other_fees'] = number_format($rowOthPaidTotal,2);
			$data['closing_balance'] = number_format($closingBalance,2);
			
			$returnJson[] = $data;
		}
		echo json_encode($returnJson);
	}
?>