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
	
		$serviceId = $function->dataDecryption($_POST['serviceId']);
		$role = $_POST['role'];
		
		if($role=="updateFeesDetails")
		{
			$professionalFees = $_POST['professionalFees'];
			$taxPercent = $_POST['taxPercent'];
			$taxAmount = $_POST['taxAmount'];
			$governmentFees = $_POST['governmentFees'];
			$othersFees = $_POST['othersFees'];
			$professionalFeesCustomer = $_POST['professionalFeesCustomer'];
			$taxPercentCustomer = $_POST['taxPercentCustomer'];
			$taxAmountCustomer = $_POST['taxAmountCustomer'];
			$governmentFeesCustomer = $_POST['governmentFeesCustomer'];
			$othersFeesCustomer = $_POST['othersFeesCustomer'];
			
			$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$serviceId."'"); 
			$rowServiceLog = mysqli_fetch_array($selectServiceLog);
			
			$selectServiceSubscribe = mysqli_query($conn,"select * from service_subscribe where service_subscribe_id='".$rowServiceLog['service_subscribe_id']."'");
			$rowServiceSubscribe = mysqli_fetch_array($selectServiceSubscribe);
			$serviceChargeCycle = $rowServiceSubscribe['service_charge_cycle'];
			
			$selectPaymentDetaails = mysqli_query($conn,"select * from payment_details where transaction_id='".$rowServiceLog['log_id']."' and transaction_type='Service'");
			$rowPaymentDetaails = mysqli_fetch_array($selectPaymentDetaails);
			
			/*$taxAmount = (($professionalFees*$taxPercent)/100);
			$taxAmount = round($taxAmount,2);*/
			$totalProfessionalFees = $professionalFees+$taxAmount;
			$totalFees = $totalProfessionalFees+$governmentFees+$othersFees;
			$totalProfessionalFeesCustomer = $professionalFeesCustomer+$taxAmountCustomer;
			$totalFeesCustomer = $totalProfessionalFeesCustomer+$governmentFeesCustomer+$othersFeesCustomer;
			
			$updatePaymentDetails = mysqli_query($conn,"update payment_details set professional_fees='".$professionalFees."',tax_percent='".$taxPercent."',tax_amount='".$taxAmount."',total_professional_fees='".$totalProfessionalFees."',govt_fees='".$governmentFees."',other_fees='".$othersFees."',customer_professional_fees='".$professionalFeesCustomer."',customer_tax_percent='".$taxPercentCustomer."',customer_tax_amount='".$taxAmountCustomer."',customer_total_professional_fees='".$totalProfessionalFeesCustomer."',customer_govt_fees='".$governmentFeesCustomer."',customer_other_fees='".$othersFeesCustomer."' where transaction_id='".$rowServiceLog['log_id']."' and transaction_type='Service'");
			if($updatePaymentDetails)
			{
				$updateStatement = mysqli_query($conn,"update organization_ledger_statement set debit_amount='".$totalFees."' where transaction_id='".$rowServiceLog['log_id']."' and transaction_type='Service' and organization_id='".$rowServiceLog['organization_id']."'");
				$updateServiceLog = mysqli_query($conn,"update service_subscribe_log set modify_on='".date("Y-m-d")."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'	where log_id='".$serviceId."'");
				if($updateServiceLog)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Update Service Fees Details";
					$logDetails = "Fees Details of Service Log Id: ".$serviceId." - is updated by: ".$userId;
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
		else if($role=="updateServiceDetails")
		{
			$auditType = $_POST['auditType'];
			$forPeriod = $_POST['forPeriod'];
			$filingDate = $_POST['filingDate'];
			$serviceDueDate = $_POST['serviceDueDate'];
			$asignTo = $_POST['asignTo'];
			$serviceStatus = $_POST['serviceStatus'];
			$particulerDetails = str_replace("~","&",$_POST['particulerDetails']); 
			$remarksDetails = str_replace("~","&",$_POST['remarksDetails']);
			$particulerDetails = mysqli_real_escape_string($conn,$particulerDetails);
			$remarksDetails = mysqli_real_escape_string($conn,$remarksDetails); 
			$renewService = $_POST['renewService']; 
			 
			$updateServiceLog = mysqli_query($conn,"update service_subscribe_log set remarks='".$remarksDetails."',perticuler_details='".$particulerDetails."',audit_type='".$auditType."',for_period='".$forPeriod."',filing_date='".$filingDate."',service_due_date='".$serviceDueDate."',assign_to='".$asignTo."',status='".$serviceStatus."',modify_on='".date("Y-m-d")."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' where log_id='".$serviceId."'");
			// echo "update service_subscribe_log set remarks='".$remarksDetails."',perticuler_details='".$particulerDetails."',audit_type='".$auditType."',for_period='".$forPeriod."',filing_date='".$filingDate."',service_due_date='".$serviceDueDate."',assign_to='".$asignTo."',status='".$serviceStatus."',modify_on='".date("Y-m-d")."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' where log_id='".$serviceId."'";
			if($serviceStatus==6)
			{
				if($renewService=="Yes")
				{
					$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$serviceId."'");
					$rowServiceLog = mysqli_fetch_array($selectServiceLog);
					$selectFeesDetails = mysqli_query($conn,"select * from payment_details where transaction_id='".$serviceId."' and transaction_type='Service'");
					$rowFeesDetails = mysqli_fetch_array($selectFeesDetails);
					$professionalFees = $rowFeesDetails['professional_fees'];
					$taxPercent = $rowFeesDetails['tax_percent'];
					$taxAmount = $rowFeesDetails['tax_amount'];
					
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
					$for_period = "";

					$selectPeriod = mysqli_query($conn,"select * from period_details where period_details='".$rowServiceLog['for_period']."'");
					$rowPeriod = mysqli_fetch_array($selectPeriod);
					$newPeriodId = $rowPeriod['period_id']+1;
					$selectPeriodNew = mysqli_query($conn,"select * from period_details where period_id='".$newPeriodId."'");
					$rowPeriodNew = mysqli_fetch_array($selectPeriodNew);
					$for_period = $rowPeriodNew['period_details'];

					$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$rowServiceLog['organization_id']."'");
					$rowOrganization = mysqli_fetch_array($selectOrganization);
					$selectService = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
					$rowService = mysqli_fetch_array($selectService);
					
					$totalProfessionalFees = $professionalFees+$taxAmount;
					$insert = mysqli_query($conn,"insert into service_subscribe_log set service_subscribe_id='".$rowServiceLog['service_subscribe_id']."',organization_id='".$rowServiceLog['organization_id']."',customer_id='".$rowServiceLog['customer_id']."',service_id='".$rowServiceLog['service_id']."',audit_type='".$auditType."',for_period='".$for_period."',filing_date='".$filingDate."',service_due_date='".$serviceDueDate."',assign_to='".$asignTo."',create_on='".date("Y-m-d")."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',financial_year='".$financial_year."',status='1',payment_status='1'");
					$logId = mysqli_insert_id($conn);
					$insertPayment = mysqli_query($conn,"insert into payment_details set transaction_type='Service',transaction_id='".$logId."',organization_id='".$rowServiceLog['organization_id']."',customer_id='".$rowServiceLog['customer_id']."',professional_fees='".$professionalFees."',tax_percent='".$taxPercent."',tax_amount='".$taxAmount."',total_professional_fees='".$totalProfessionalFees."',customer_professional_fees='".$professionalFees."',customer_tax_percent='".$taxPercent."',customer_tax_amount='".$taxAmount."',customer_total_professional_fees='".$totalProfessionalFees."'");
					$perticuler = "Service ID : ".$logId."<br>Organization Name : ".$rowOrganization['organization_name']."<br>Service Name : ".$rowService['service_name'];
					$insertStatement = mysqli_query($conn,"insert into organization_ledger_statement set transaction_type='Service',transaction_id='".$logId."',organization_id='".$rowServiceLog['organization_id']."',customer_id='".$rowServiceLog['customer_id']."',transaction_date='".date("Y-m-d")."',particular_details='".$perticuler."',debit_amount='".$totalProfessionalFees."'");
				}
			}
			if($updateServiceLog)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Update Service Details";
				$logDetails = "Details of Service Log Id: ".$serviceId." - is updated by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "1";
			}
			else
			{
				echo "0";
			}
		}
		else if($role=="submitFreelancerAmount")
		{
			$selectFreelancer = $_POST['selectFreelancer']; 
			$amountFreelancer = $_POST['amountFreelancer'];
			$remarksFreelancer = str_replace("~","&",$_POST['remarksFreelancer']);
			$remarksFreelancer = mysqli_real_escape_string($conn,$remarksFreelancer);

			$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$serviceId."'");
			$rowServiceLog = mysqli_fetch_array($selectServiceLog);
			
			$select = mysqli_query($conn,"select * from freelancer_charge_details where transaction_type='Service' and transaction_id='".$orderId."'");
			if(mysqli_num_rows($select)>0)
			{
				$insert = mysqli_query($conn,"update freelancer_charge_details set freelancer_id='".$selectFreelancer."',transaction_fees='".$amountFreelancer."',remarks='".$remarksFreelancer."',payment_status='0' where transaction_type='Service' and transaction_id='".$orderId."'");
			}
			else
			{
				$insert = mysqli_query($conn,"insert into freelancer_charge_details set freelancer_id='".$selectFreelancer."',transaction_type='Service',transaction_id='".$serviceId."',organization_id='".$rowServiceLog['organization_id']."',customer_id='".$rowServiceLog['customer_id']."',transaction_fees='".$amountFreelancer."',remarks='".$remarksFreelancer."',paid_transaction_fees='0.00',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date='".date("Y-m-d")."',payment_status='0'");
			}
			if($insert)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Submit Freelancer Amount";
				$logDetails = "Rs. ".$amountFreelancer." for the Freelancer Id: ".$selectFreelancer." for the Service Log Id: ".$serviceId." - is submitted by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "1";
			}
			else
			{
				echo "insert into freelancer_charge_details set freelancer_id='".$selectFreelancer."',transaction_type='Service',transaction_id='".$serviceId."',organization_id='".$rowServiceLog['organization_id']."',customer_id='".$rowServiceLog['customer_id']."',transaction_fees='".$amountFreelancer."',remarks='".$remarksFreelancer."',paid_transaction_fees='0.00',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date='".date("Y-m-d")."',payment_status='0'";
			}
		}
		else 
		{
			echo "12";
		}
	}
?> 