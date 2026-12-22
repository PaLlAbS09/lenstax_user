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
		$statusRole = $_POST['statusRole'];
		
		if($statusRole=="approveDatabyDM")
		{
			$lead_id = $function->dataDecryption($_POST['valueId']); 
			$approveData = mysqli_query($conn,"update marketing_details_data set dm_approval='1' WHERE id='".$lead_id."'");
			if($approveData)
			{
				$selectData = mysqli_query($conn,"select * from marketing_details_data where id='".$lead_id."'");
				$rowData = mysqli_fetch_array($selectData);
				// $approveIncentive = mysqli_query($conn,"update marketing_incentive_table set dm_approval='1' WHERE lead_id ='$lead_id'");
				$insertIncentive = mysqli_query($conn,"insert into marketing_incentive_table set employee_id='".$rowData['added_by']."',lead_id='".$lead_id."',amount='20',dm_approval='1',added_date_time='".$rowData['added_date_time']."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");		
				if($insertIncentive)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Incentive Generate for Marketing Staff";
					$logDetails = "Incentive Generate for Lead Id: ".$lead_id." by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails); 
				}

				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Approved Marketing Data By DM";
				$logDetails = "Lead Id: ".$lead_id." -is Approved For the New Lead by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails); 

				echo "Approved Successfully.";
			}
			else
			{
				echo "Error in update";
			}
		}
		else if($statusRole=="declineDatabyDM")
		{
			$lead_id = $function->dataDecryption($_POST['valueId']);
			$approveData = mysqli_query($conn,"update marketing_details_data set dm_approval='2' WHERE id ='$lead_id'");
			if($approveData)
			{
				$approveIncentive = mysqli_query($conn,"update marketing_incentive_table set dm_approval='2' WHERE lead_id ='$lead_id'");

				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Declined Marketing Data By DM";
				$logDetails = "Lead Id: ".$lead_id." -is added for the Lenstax Lead by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "Declined Successfully.";
			}
			else
			{
				echo "Error in update";
			}
		}
	}
?>