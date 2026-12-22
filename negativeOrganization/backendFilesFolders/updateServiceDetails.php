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
	
		$subscribeId = $function->dataDecryption($_POST['counter']);
		$serviceCharge = $_POST['serviceCharge'];
		$serviceChargeCycle = $_POST['serviceCycle'];
		$serviceRemarks = mysqli_real_escape_string($conn, strip_tags($_POST['serviceRemarks']));
		
		if($serviceChargeCycle=="Monthly")
		{
			$serviceCostPerMonthWithTax = $serviceCharge/12;
			$serviceCostPerMonthWithTax = round($serviceCostPerMonthWithTax,2);
		}
		else if($serviceChargeCycle=="Quaterly")
		{
			$serviceCostPerMonthWithTax = $serviceCharge/4;
			$serviceCostPerMonthWithTax = round($serviceCostPerMonthWithTax,2); 
		}
		else 
		{
			$serviceCostPerMonthWithTax = $serviceCharge;
		}
		
		$update = mysqli_query($conn,"update service_subscribe set service_charge='".$serviceCharge."',service_charge_cycle='".$serviceChargeCycle."',service_cost='".$serviceCostPerMonthWithTax."',remarks='".$serviceRemarks."' where service_subscribe_id='".$subscribeId."'");
		if($update)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
			$logType = "Update Service Subscribe";
			$logDetails = "Service Subscribe id: ".$subscribeId." -is updated by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			echo "1";
		}
		else
		{
			echo "0";
		}
	}
?> 