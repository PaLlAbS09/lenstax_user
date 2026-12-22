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
		
		$organizationId = $_POST['organizationId'];
		$selectService = $_POST['selectService'];
		$serviceCharge = $_POST['serviceCharge'];
		$serviceCycle = $_POST['serviceCycle'];
		$remarks = mysqli_real_escape_string($conn, strip_tags($_POST['remarks']));
		
		$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationId."'");
		$rowOrganization = mysqli_fetch_array($selectOrganization);
		$organizationName = $rowOrganization['organization_name'];
		$customerID = $rowOrganization['customer_id']; 
		
		$selectCustomer = mysqli_query($conn,"select * from customer_master where id='".$customerID."'");
		$rowCustomer = mysqli_fetch_array($selectCustomer);
		$customerName = $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];
		$service_subscribe_id = 0;
		
		foreach ($selectService as $key => $selectServiceKey)
		{
			$serviceChargeValue =  $serviceCharge[$key];
			$serviceCycleValue =  $serviceCycle[$key];
			
			$numrows = mysqli_query($conn,"select * from service_subscribe where organization_id='".$organizationId."' and customer_id='".$customerID."' and service_id='".$selectServiceKey."'");
			$chkValue = mysqli_num_rows($numrows);
			if($chkValue=="0")
			{
				$selectService = mysqli_query($conn,"select * from service_master where id='".$selectServiceKey."'");
				$rowService = mysqli_fetch_array($selectService);
				$serviceName = $rowService['service_name'];
				
				$serviceCost = 0;
				$taxAmount = 0; 
				if($serviceCycleValue=="Monthly") 
				{
					$serviceCostPerMonthWithTax = $serviceChargeValue/12;
					$serviceCostPerMonthWithTax = round($serviceCostPerMonthWithTax,2);
					$serviceCostPerMonthWithOutTax = $serviceCostPerMonthWithTax/1.18;
					$serviceCostPerMonthWithOutTax = round($serviceCostPerMonthWithOutTax,2);
					$taxAmount = $serviceCostPerMonthWithTax-$serviceCostPerMonthWithOutTax;
					$taxAmount = round($taxAmount,2);
				}
				else if($serviceCycleValue=="Quaterly")
				{
					$serviceCostPerMonthWithTax = $serviceChargeValue/4;
					$serviceCostPerMonthWithTax = round($serviceCostPerMonthWithTax,2);
					$serviceCostPerMonthWithOutTax = $serviceCostPerMonthWithTax/1.18;
					$serviceCostPerMonthWithOutTax = round($serviceCostPerMonthWithOutTax,2);
					$taxAmount = $serviceCostPerMonthWithTax-$serviceCostPerMonthWithOutTax;
					$taxAmount = round($taxAmount,2);
				}
				else
				{
					$serviceCostPerMonthWithTax = $serviceChargeValue;
					$serviceCostPerMonthWithOutTax = $serviceCostPerMonthWithTax/1.18;
					$serviceCostPerMonthWithOutTax = round($serviceCostPerMonthWithOutTax,2);
					$taxAmount = $serviceCostPerMonthWithTax-$serviceCostPerMonthWithOutTax;
					$taxAmount = round($taxAmount,2);
				}
				$insert = mysqli_query($conn,"insert into service_subscribe set organization_id='".$organizationId."',customer_id='".$customerID."',service_id='".$selectServiceKey."',service_charge='".$serviceChargeValue."',service_charge_cycle='".$serviceCycleValue."',service_cost='".$serviceCostPerMonthWithTax."',remarks='".$remarks."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',created_on='".$whenadded."',status='1'");
				$service_subscribe_id = mysqli_insert_id($conn);
				if($service_subscribe_id!=0)
				{
					$insertLog = mysqli_query($conn,"insert into service_subscribe_log set service_subscribe_id='".$service_subscribe_id."',organization_id='".$organizationId."',customer_id='".$customerID."',service_id='".$selectServiceKey."',audit_type='3',financial_year='".$financial_year."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',create_on='".$whenadded."',payment_status='1',status='1'");
					$service_subscribe_log_id = mysqli_insert_id($conn);
					if($insertLog)
					{
						$insertPayment = mysqli_query($conn,"insert into payment_details set transaction_type='Service',transaction_id='".$service_subscribe_log_id."',customer_id='".$customerID."',organization_id='".$organizationId."',professional_fees='".$serviceCostPerMonthWithOutTax."',tax_percent='18',tax_amount='".$taxAmount."',total_professional_fees='".$serviceCostPerMonthWithTax."'");
						if($insertPayment)
						{
							$particulerDetails = "";
							$particularDetails = "Service ID : ".$service_subscribe_log_id."<br>Organization Name : ".$organizationName."<br>Service Name : ".$serviceName;
							$insertStatement = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$customerID."',organization_id='".$organizationId."',transaction_date='".date("Y-m-d")."',transaction_type='Service',transaction_id='".$service_subscribe_log_id."',particular_details='".$particularDetails."',debit_amount='".$serviceCostPerMonthWithTax."'");
						}
					}
				}
			}
		}
		if($insertStatement)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Add New Service";
			$logDetails = "New Service ID: ".$service_subscribe_id." and Service LogID: ".$service_subscribe_log_id." is created for the Organization Id: ".$organizationId." Organization Name: ".$organizationName." -added by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			echo "<script>alert('Service Added Successfully...');location.href='../addNewService';</script>";
		}
		else
		{
			echo "<script>alert('Error In Service Add...');location.href='../addNewService';</script>";
		}
	}
?> 