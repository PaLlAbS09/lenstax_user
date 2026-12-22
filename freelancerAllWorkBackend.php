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
			$select = mysqli_query($conn,"select * from freelancer_charge_details order by id desc");
		}
		else
		{
			$select = mysqli_query($conn,"select * from freelancer_charge_details where organization_id in (select organization_id from organization_master where dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."') order by id desc");
		} 
		while($row = mysqli_fetch_array($select))
		{
			$selectFreelancerDetails = mysqli_query($conn,"select * from freelancer_details where freelancer_id='".$row['freelancer_id']."'");
			$rowFreelancerDetails = mysqli_fetch_array($selectFreelancerDetails);

			$selectOrganizationDetails = mysqli_query($conn,"select * from organization_master where organization_id='".$row['organization_id']."'");
			$rowOrganizationDetails = mysqli_fetch_array($selectOrganizationDetails);

			$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$row['customer_id']."'");
			$rowCustomer = mysqli_fetch_array($selectCustomer);
			
			$selectUserDM = mysqli_query($conn,"select * from user_table where user_id='".$rowOrganizationDetails['dedicated_manager']."'");
			$rowUserDM = mysqli_fetch_array($selectUserDM);
			
			if($row['transaction_type']=='Order')
			{
				$selectOrderProduct = mysqli_query($conn,"select * from order_product_details where id='".$row['transaction_id']."'");
				$rowOrderProduct = mysqli_fetch_array($selectOrderProduct);
				$selectProduct = mysqli_query($conn,"select * from product_master where product_id='".$rowOrderProduct['product_id']."'");
				$rowProduct = mysqli_fetch_array($selectProduct);
				$orderServiceName = $rowProduct['product_name'];
			}
			else
			{
				$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where log_id='".$row['transaction_id']."'");
				$rowServiceLog = mysqli_fetch_array($selectServiceLog);
				$selectService = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
				$rowService = mysqli_fetch_array($selectService);
				$orderServiceName = $rowService['service_name'];
			}
			$selectFreelancer = mysqli_query($conn,"select * from freelancer_details where freelancer_id='".$row['freelancer_id']."'");
			$rowFreelancer = mysqli_fetch_array($selectFreelancer);

			if($row['payment_status']=="1")
			{
				$paymentStatus = "Paid";
			}
			else
			{
				$paymentStatus = "Due";
			}

			if($row['status']=="0")
			{
				$status = "Pending";
			}
			else if($row['status']=="1")
			{
				$status = "Done By Freelancer";
			}
			else if($row['status']=="2")
			{
				$status = "Approved";
			}

			$data['organization_id'] = $rowOrganizationDetails['organization_id'];
			$data['organization_name'] = $rowOrganizationDetails['organization_name'];
			$data['customer_name'] = $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];
			$data['dedicated_manager'] = $rowUserDM['first_name']." ".$rowUserDM['middle_name']." ".$rowUserDM['last_name'];
			$data['order_service_name'] = $orderServiceName;
			$data['assign_to'] = $rowFreelancer['freelancer_full_name'];
			$data['fees'] = $row['transaction_fees'];
			$data['paid_fees'] = $row['paid_transaction_fees'];
			$data['due_fees'] = number_format(($row['transaction_fees']-$row['paid_transaction_fees']),2,".","");
			$data['payment_status'] = $paymentStatus;
			$data['work_status'] = $status;
			$returnJson[] = $data;
		}
		echo json_encode($returnJson);
	}
?>