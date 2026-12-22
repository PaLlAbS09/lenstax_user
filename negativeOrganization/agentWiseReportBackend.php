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
		$select = mysqli_query($conn,"select agent_details.full_name,agent_details.agent_id,agent_commission_details.invoice_id,agent_commission_details.customer_id,agent_commission_details.organization_id,agent_commission_details.invoice_amount,agent_commission_details.commission_percent,agent_commission_details.commission_amount,agent_commission_details.added_date from agent_commission_details join agent_details on agent_details.agent_id=agent_commission_details.agent_id where agent_details.parent_id like '100%'");
		while($row = mysqli_fetch_array($select))
		{
			$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$row['customer_id']."'");
			$rowCustomer = mysqli_fetch_array($selectCustomer);

			$selectOrganization = mysqli_query($conn,"select * from organization_master where organization_id='".$row['organization_id']."'");
			$rowOrganization = mysqli_fetch_array($selectOrganization);

			$data['enc_agent_id'] = $function->dataEncryption($row['agent_id']);
			$data['agent_id'] = $row['agent_id'];
			$data['agent_name'] = $row['full_name'];
			$data['customer_name'] = $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];
			$data['organization_name'] = $rowOrganization['organization_name'];
			$data['invoice_amount'] = $row['invoice_amount'];
			$data['commission_percent'] = $row['commission_percent'];
			$data['commission_amount'] = $row['commission_amount'];
			$data['added_date'] = $row['added_date'];

			$returnJson[] = $data;
		}
		echo json_encode($returnJson);
	}
?>
