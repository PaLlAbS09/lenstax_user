<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") 
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{ 
		include 'databaseConnection.php'; 
		
		$financial_year = "";
		if ( date('m') > 3 )
		{
			$year = date('y') + 1;
			$financial_year = date("Y").'-'.$year;
		}
		else
		{
			$year = date('Y')-1;
			$financial_year = $year.'-'.date('y');
		}
		
		$remarks = $_POST['remarks'];
		$serviceGroupId = $_POST['service_id'];
		$serviceId = $_POST['sub_service'];
		$created_by = $_SESSION['userDataLenstaxCrm']['user_id'];
		$organizationId = $_POST['org_id'];
		$customerID = $_POST['customer_id'];
		$serviceCharge = $_POST['service_charge'];
		$serviceChargeCycle = $_POST['service_charge_cycle'];  
		
		$chkStatus =  mysqli_query($conn,"select * from service_subscribe where organization_id='".$organizationId."' and service_id='".$serviceId."'"); 
		if(mysqli_num_rows($chkStatus)==0)
		{
			$insert = mysqli_query($conn,"insert into service_subscribe set organization_id='".$organizationId."',customer_id='".$customerID."',service_id='".$serviceId."',service_charge='".$serviceCharge."',service_charge_cycle='".$serviceChargeCycle."',remarks='".$remarks."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',created_on='".$whenadded."',status='1'");
			if($insert)
			{
				/* INSERT INTO SERVICE LOG */
				$subscribeId = mysqli_insert_id($conn);
				
				$userId = $created_by;
				$logType = "Add New Service Subscribe";
				$logDetails = "Service Subscribe Id: ".$subscribeId." - for the Organization Id: ".$organizationId." ,Customer Id: ".$customerID." and Service Id: ".$serviceId." is Created by: ".$userId." on ".date("Y-m-d H:i:s");
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				$serviceCost = 0;
				$taxAmount = 0;
				if($serviceChargeCycle=="Monthly")
				{
					$serviceCostPerMonthWithTax = $serviceCharge/12;
					$serviceCostPerMonthWithTax = round($serviceCostPerMonthWithTax,2); 
					$serviceCostPerMonthWithOutTax = $serviceCostPerMonthWithTax/1.18;
					$serviceCostPerMonthWithOutTax = round($serviceCostPerMonthWithOutTax,2);
					$taxAmount = $serviceCostPerMonthWithTax-$serviceCostPerMonthWithOutTax;
					$taxAmount = round($taxAmount,2);
				}
				else if($serviceChargeCycle=="Quaterly")
				{
					$serviceCostPerMonthWithTax = $serviceCharge/4;
					$serviceCostPerMonthWithTax = round($serviceCostPerMonthWithTax,2);
					$serviceCostPerMonthWithOutTax = $serviceCostPerMonthWithTax/1.18;
					$serviceCostPerMonthWithOutTax = round($serviceCostPerMonthWithOutTax,2); 
					$taxAmount = $serviceCostPerMonthWithTax-$serviceCostPerMonthWithOutTax;
					$taxAmount = round($taxAmount,2);
				}
				else
				{
					$serviceCostPerMonthWithTax = $serviceCharge;
					$serviceCostPerMonthWithOutTax = $serviceCostPerMonthWithTax/1.18;
					$serviceCostPerMonthWithOutTax = round($serviceCostPerMonthWithOutTax,2);
					$taxAmount = $serviceCostPerMonthWithTax-$serviceCostPerMonthWithOutTax;
					$taxAmount = round($taxAmount,2);
				}
				$update = mysqli_query($conn,"update service_subscribe set service_cost='".$serviceCostPerMonthWithTax."' where service_subscribe_id='".$subscribeId."'");
				$insertLog = mysqli_query($conn,"insert into service_subscribe_log set service_subscribe_id='".$subscribeId."',organization_id='".$organizationId."',customer_id='".$customerID."',service_id='".$serviceId."',audit_type='3',financial_year='".$financial_year."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',create_on='".$whenadded."',payment_status='1',status='1'");
				$logID = mysqli_insert_id($conn);
				$selectService = mysqli_query($conn,"select * from service_master where id='".$serviceId."'");
				$rowService = mysqli_fetch_array($selectService);
				$serviceName = $rowService['service_name'];
				
				$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."'");
				$rowOrganization = mysqli_fetch_array($selectOrganization);
				$organizationName = $rowOrganization['organization_name'];
				$customerID = $rowOrganization['customer_id'];
				
				$insertPayment = mysqli_query($conn,"insert into payment_details set transaction_type='Service',transaction_id='".$logID."',customer_id='".$customerID."',organization_id='".$organizationId."',professional_fees='".$serviceCostPerMonthWithOutTax."',tax_percent='18',tax_amount='".$taxAmount."',total_professional_fees='".$serviceCostPerMonthWithTax."',customer_professional_fees='".$serviceCostPerMonthWithOutTax."',customer_tax_percent='18',customer_tax_amount='".$taxAmount."',customer_total_professional_fees='".$serviceCostPerMonthWithTax."'");
				if($insertPayment)
				{
					$particulerDetails = "";
					$particularDetails = "Service ID : ".$logID."<br>Organization Name : ".$organizationName."<br>Service Name : ".$serviceName;
					$insertStatement = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$customerID."',organization_id='".$organizationId."',transaction_date='".date("Y-m-d")."',transaction_type='Service',transaction_id='".$logID."',particular_details='".$particularDetails."',debit_amount='".$serviceCostPerMonthWithTax."'");
				}
				
				if($insertLog)
				{
					$userId = $created_by;
					$logType = "Add New Service Subscribe Log";
					$logDetails = "Service Subscribe Log Id: ".$logID." - for the Organization Id: ".$organizationId." ,Customer Id: ".$customerID." and Service Id: ".$serviceId." is Created by: ".$userId." on ".date("Y-m-d H:i:s");
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails); 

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
		else
		{
			echo "3";
			echo "select * from service_subscribe where organization_id='".$organizationId."' and service_id='".$serviceId."'";
		}
	}
?>  