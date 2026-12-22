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
	
		$orderId = $function->dataDecryption($_POST['orderId']); 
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
			
			$selectOrderLog = mysqli_query($conn,"select * from order_product_details where id='".$orderId."'");
			$rowOrderLog = mysqli_fetch_array($selectOrderLog);
			
			$selectPaymentDetaails = mysqli_query($conn,"select * from payment_details where transaction_id='".$rowOrderLog['id']."' and transaction_type='Order'");
			$rowPaymentDetaails = mysqli_fetch_array($selectPaymentDetaails);

			$totalProfessionalFees = $professionalFees+$taxAmount;
			$totalFees = $totalProfessionalFees+$governmentFees+$othersFees;
			$totalProfessionalFeesCustomer = $professionalFeesCustomer+$taxAmountCustomer;
			$totalFeesCustomer = $totalProfessionalFeesCustomer+$governmentFeesCustomer+$othersFeesCustomer;
			
			$updatePaymentDetails = mysqli_query($conn,"update payment_details set professional_fees='".$professionalFees."',tax_percent='".$taxPercent."',tax_amount='".$taxAmount."',total_professional_fees='".$totalProfessionalFees."',govt_fees='".$governmentFees."',other_fees='".$othersFees."',customer_professional_fees='".$professionalFeesCustomer."',customer_tax_percent='".$taxPercentCustomer."',customer_tax_amount='".$taxAmountCustomer."',customer_total_professional_fees='".$totalProfessionalFeesCustomer."',customer_govt_fees='".$governmentFeesCustomer."',customer_other_fees='".$othersFeesCustomer."' where transaction_id='".$rowOrderLog['id']."' and transaction_type='Order'");
			if($updatePaymentDetails)
			{
				$updateStatement = mysqli_query($conn,"update organization_ledger_statement set debit_amount='".$totalFees."' where transaction_id='".$rowOrderLog['id']."' and transaction_type='Order' and organization_id='".$rowOrderLog['organization_id']."'");
				$updateOrderLog = mysqli_query($conn,"update order_product_details set professional_fees='".$totalProfessionalFeesCustomer."', government_fees='".$governmentFees."', others_fees='".$othersFees."', modify_date='".date("Y-m-d")."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'	where id='".$orderId."'");
				if($updateOrderLog)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Update Order Fees Details";
					$logDetails = "Fees Details of Order Id: ".$orderId." - is updated by: ".$userId;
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
		else if($role=="updateOrderDetails")
		{
			$asignTo = $_POST['asignTo'];
			$serviceStatus = $_POST['serviceStatus'];
			$particulerDetails = str_replace("~","&",$_POST['particulerDetails']);
			$remarksDetails = str_replace("~","&",$_POST['remarksDetails']);
			$particulerDetails = mysqli_real_escape_string($conn,$particulerDetails);
			$remarksDetails = mysqli_real_escape_string($conn,$remarksDetails);
			
			$updateServiceLog = mysqli_query($conn,"update order_product_details set remarks='".$remarksDetails."',perticuler_details='".$particulerDetails."',assign_to='".$asignTo."',status='".$serviceStatus."',modify_date='".date("Y-m-d")."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' where id='".$orderId."'");
			if($updateServiceLog)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Update Order Details";
				$logDetails = "Details of Order Id: ".$orderId." - is updated by: ".$userId;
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

			$selectOrderLog = mysqli_query($conn,"select * from order_product_details where id='".$orderId."'");
			$rowOrderLog = mysqli_fetch_array($selectOrderLog);
			
			$select = mysqli_query($conn,"select * from freelancer_charge_details where transaction_type='Order' and transaction_id='".$orderId."'");
			if(mysqli_num_rows($select)>0)
			{
				$insert = mysqli_query($conn,"update freelancer_charge_details set freelancer_id='".$selectFreelancer."',transaction_fees='".$amountFreelancer."',remarks='".$remarksFreelancer."',payment_status='0' where transaction_type='Order' and transaction_id='".$orderId."'");
			}
			else
			{
				$insert = mysqli_query($conn,"insert into freelancer_charge_details set freelancer_id='".$selectFreelancer."',transaction_type='Order',transaction_id='".$orderId."',organization_id='".$rowOrderLog['organization_id']."',customer_id='".$rowOrderLog['customer_id']."',transaction_fees='".$amountFreelancer."',remarks='".$remarksFreelancer."',paid_transaction_fees='0.00',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date='".date("Y-m-d")."',payment_status='0'"); 
			}
			
			if($insert)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Submit Freelancer Amount";
				$logDetails = "Rs. ".$amountFreelancer." for the Freelancer Id: ".$selectFreelancer." for the Order Id: ".$orderId." - is submitted by: ".$userId;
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
			echo "12";
		}
	}
?> 