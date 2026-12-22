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

		$organizationIdForfeit = $function->dataDecryption($_POST['organizationIdForfeit']);
		$amountForfeit = $_POST['amountForfeit'];
		$amountForfeitPerticuler = mysqli_real_escape_string($conn,str_replace("~","&",$_POST['amountForfeitPerticuler']));

		$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationIdForfeit."'");
		$rowOrganization = mysqli_fetch_array($selectOrganization);

		$selectStatement = mysqli_query($conn,"select * from organization_ledger_statement where organization_id='".$organizationIdForfeit."' order by id asc");
		while($rowStatement = mysqli_fetch_array($selectStatement))
		{
			$totalDebitAmount = $totalDebitAmount+$rowStatement['debit_amount'];
			$totalCreditAmount = $totalCreditAmount+$rowStatement['credit_amount'];
		}

		$beforForFeit = 0;
		$afterForFeit = 0;

		$beforForFeit = $totalDebitAmount-$totalCreditAmount;
		$afterForFeit = $beforForFeit-$amountForfeit;

		$insertForFeit = mysqli_query($conn,"insert into organization_forfeit_details set organization_id='".$rowOrganization['organization_id']."',befor_forfeit='".$beforForFeit."',forfeit_amount='".$amountForfeit."',after_forfeit='".$afterForFeit."',customer_id='".$rowOrganization['customer_id']."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date_time='".date("Y-m-d H:i:s")."'");
		$insertId = mysqli_insert_id($conn);
		if($insertId>0)
		{	
			$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
			$logType = "Update Forfeit Amount";
			$logDetails = "Forfeit Amount Rs. ".$amountForfeit." for Organization Id: ".$rowOrganization['organization_id']." -is added by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			$particulerDetails = $amountForfeit." amount has been forfeited ";
			$insertOrganizationLedgerStatement = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$rowOrganization['customer_id']."',organization_id='".$organizationIdForfeit."',transaction_date='".date("Y-m-d")."',transaction_type='Foefeit Amount',transaction_id='".$insertId."',particular_details='".$amountForfeitPerticuler."',debit_amount='0.00',credit_amount='".$amountForfeit."'");
			if($insertOrganizationLedgerStatement)
			{
				echo "1";
			}
			else
			{
				echo "0";
			}
		}
		else
		{
			echo "2";
		}
	}
?>