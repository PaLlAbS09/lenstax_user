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
		if(in_array(56, $user_roles))
		{
			$organizationRequisition = $_POST['organizationRequisition'];
			$selectType = $_POST['selectType'];
			$requisitionId = $function->dataDecryption($_POST['counter']);
			$actionRequisition = $_POST['actionRequisition'];
			$selectServiceOrderGroup = $_POST['selectServiceOrderGroup'];
			$selectServiceOrder = $_POST['selectServiceOrder'];
			$selectDedicatedManager = $_POST['selectDedicatedManager'];
			$remarksRequisition = $_POST['remarksRequisition'];

			$selectRequisition = mysqli_query($conn,"select * from customer_requisition_details where requisition_id='".$requisitionId."'");
			$rowRequisition = mysqli_fetch_array($selectRequisition);

			$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$rowRequisition['customer_id']."'");
			$rowCustomer = mysqli_fetch_array($selectCustomer);

			if($actionRequisition=="1")
			{
				if($selectType=="Service")
				{
					$update = mysqli_query($conn,"update customer_requisition_details set organization_id='".$organizationRequisition."',requisition_type='".$selectType."',service_order_group_id='".$selectServiceOrderGroup."',service_id='".$selectServiceOrder."',dedicated_manager='".$selectDedicatedManager."',approval_remarks='".$remarksRequisition."',status='".$actionRequisition."',approve_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approve_date='".date("Y-m-d")."' where requisition_id='".$requisitionId."'");
					
					$insertServiceSubscribe = mysqli_query($conn,"insert into service_subscribe set organization_id='".$organizationRequisition."',customer_id='".$rowRequisition['customer_id']."',service_id='".$selectServiceOrder."',service_charge='00',service_charge_cycle='NA',remarks='".$remarksRequisition."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',created_on='".$whenadded."',status='1'");
					$insertServiceSubscribeId = mysqli_insert_id($conn);

					$insertServiceSubscribeLog = mysqli_query($conn,"insert into service_subscribe_log set service_subscribe_id='".$insertServiceSubscribeId."',organization_id='".$organizationRequisition."',customer_id='".$rowRequisition['customer_id']."',service_id='".$selectServiceOrder."'");
					$logID = mysqli_insert_id($conn);

					$selectService = mysqli_query($conn,"select * from service_master where id='".$selectServiceOrder."'");
					$rowService = mysqli_fetch_array($selectService);
					$serviceName = $rowService['service_name'];

					$insertPayment = mysqli_query($conn,"insert into payment_details set transaction_type='Service',transaction_id='".$logID."',customer_id='".$rowCustomer['customer_id']."',organization_id='".$organizationRequisition."',professional_fees='0',tax_percent='18',tax_amount='0',total_professional_fees='0'");
					if($insertPayment)
					{
						$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationRequisition."'");
						$rowOrganization = mysqli_fetch_array($selectOrganization);
						$organizationName = $rowService['organization_name'];

						$particulerDetails = "";
						$particularDetails = "Service ID : ".$logID."<br>Organization Name : ".$organizationName."<br>Service Name : ".$serviceName;
						$insertStatement = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$rowRequisition['customer_id']."',organization_id='".$organizationRequisition."',transaction_date='".date("Y-m-d")."',transaction_type='Service',transaction_id='".$logID."',particular_details='".$particularDetails."',debit_amount='0'");
					}
				}
				else
				{
					$update = mysqli_query($conn,"update customer_requisition_details set requisition_type='".$selectType."',service_order_group_id='".$selectServiceOrderGroup."',order_id='".$selectServiceOrder."',dedicated_manager='".$selectDedicatedManager."',approval_remarks='".$remarksRequisition."',status='".$actionRequisition."',approve_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approve_date='".date("Y-m-d")."' where requisition_id='".$requisitionId."'");
					
					$insert = mysqli_query($conn,"insert into order_master set customer_id='".$rowRequisition['customer_id']."',organization_id='".$organizationRequisition."',product_id='".$selectServiceOrder."',orders_department='Incorporation',order_remarks='".$remarksRequisition."',create_on='".$whenadded."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',payment_status='1',orders_status='1'");
					$OrderID = mysqli_insert_id($conn);

					$selectProductName = mysqli_query($conn,"select * from product_master where product_id='".$selectServiceOrder."'");
					$rowProductName = mysqli_fetch_array($selectProductName);
					$productName = $rowProductName['product_name'];

					$paymentTransactionId = "";
					$insertProductDetails = mysqli_query($conn,"insert into order_product_details set order_id='".$selectServiceOrder."',customer_id='".$rowRequisition['customer_id']."',organization_id='".$organizationRequisition."',product_id='".$selectServiceOrder."',professional_fees='0',government_fees='0',others_fees='0'");
					$paymentTransactionId = mysqli_insert_id($conn);
					$insertPayment = mysqli_query($conn,"insert into payment_details set transaction_type='Order',transaction_id='".$paymentTransactionId."',customer_id='".$rowRequisition['customer_id']."',organization_id='".$organizationRequisition."',professional_fees='0',tax_percent='18',tax_amount='0',total_professional_fees='0'");

					if($insertPayment)
					{
						$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$organizationRequisition."'");
						$rowOrganization = mysqli_fetch_array($selectOrganization);
						$organizationName = $rowService['organization_name'];

						$particulerDetails = "";
						$particularDetails = "Order ID : ".$OrderID."<br>Organization Name : ".$organizationName."<br>Product Name : ".$productName;

						$insertStatement = mysqli_query($conn,"insert into organization_ledger_statement set customer_id='".$rowRequisition['customer_id']."',organization_id='".$organizationRequisition."',transaction_date='".date("Y-m-d")."',transaction_type='Order',transaction_id='".$paymentTransactionId."',particular_details='".$particularDetails."',debit_amount='0'");
					}
				}
				if($update)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Approve Requisition";
					$logDetails = "Requisition id: ".$requisitionId." -is Approved by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					$selectRequisitionDetails = mysqli_query($conn,"select * from customer_requisition_details where requisition_id='".$requisitionId."'");
					$rowRequisitionDetails = mysqli_fetch_array($selectRequisitionDetails);
					
					$updateOrganizationMaster = mysqli_query($conn, "update organization_master set dedicated_manager='".$selectDedicatedManager."' where organization_id='".$rowRequisitionDetails['organization_id']."'");
				}
			}
			else
			{
				$update = mysqli_query($conn,"update customer_requisition_details set approval_remarks='".$remarksRequisition."',status='".$actionRequisition."',approve_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',approve_date='".date("Y-m-d")."' where requisition_id='".$requisitionId."'");
			}
			if($update)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Decline Requisition";
				$logDetails = "Requisition id: ".$requisitionId." -is Declined by: ".$userId;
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
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>