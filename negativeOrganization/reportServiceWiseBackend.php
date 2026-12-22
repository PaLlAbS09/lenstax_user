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
		$counter = 1;
		if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001" || $_SESSION['userDataLenstaxCrm']['user_id']=="1000027")
		{
			$select = mysqli_query($conn,"select * from organization_master where status='1' order by organization_name asc");
		}
		else
		{
			$select = mysqli_query($conn,"select * from organization_master where status='1' and dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by organization_name asc");
		}
		while($row = mysqli_fetch_array($select))
		{
			$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$row['customer_id']."'");
			$rowCustomer = mysqli_fetch_array($selectCustomer);
			
			$selectUserDM = mysqli_query($conn,"select * from user_table where user_id='".$row['dedicated_manager']."'");
			$rowUserDM = mysqli_fetch_array($selectUserDM);
			
			$selectService = mysqli_query($conn,"select * from service_subscribe where organization_id='".$row['organization_id']."'");
			while($rowService = mysqli_fetch_array($selectService))
			{
				$selectServiceLog = mysqli_query($conn,"select * from service_subscribe_log where service_subscribe_id='".$rowService['service_subscribe_id']."'");
				while($rowServiceLog = mysqli_fetch_array($selectServiceLog))
				{
					$selectServiceName = mysqli_query($conn,"select * from service_master where id='".$rowServiceLog['service_id']."'");
					$rowServiceName = mysqli_fetch_array($selectServiceName);
					
					$selectServiceGroupName = mysqli_query($conn,"select * from service_group_master where id='".$rowServiceName['service_group']."'");
					$rowServiceGroupName = mysqli_fetch_array($selectServiceGroupName);
					
					$selectUserAssigned = mysqli_query($conn,"select * from user_table where user_id='".$rowServiceLog['assign_to']."'");
					$rowUserAssigned = mysqli_fetch_array($selectUserAssigned);
					
					if($rowServiceLog['audit_type']=="1")
					{
						$data['audited'] = "Audited";
					}
					else if($rowServiceLog['audit_type']=="2")
					{
						$data['audited'] = "Not Audited";
					}
					else
					{
						$data['audited'] = "NA";
					}
					
					if($rowServiceLog['status']==1)
					{
						$data['serviceStatus'] = "Processing";
					}
					else if($rowServiceLog['status']==2)
					{
						$data['serviceStatus'] = "Pending";
					} 
					else if($rowServiceLog['status']==3)
					{
						$data['serviceStatus'] = "Client Side Pending";
					} 
					else if($rowServiceLog['status']==4)
					{
						$data['serviceStatus'] = "Match/Mismatch";
					}
					else if($rowServiceLog['status']==5)
					{
						$data['serviceStatus'] = "Bill Uploading";
					} 
					else if($rowServiceLog['status']==6)
					{
						$data['serviceStatus'] = "Complete";
					}
					
					$data['id'] = $counter;
					$data['organization'] = $row['organization_name'];
					$data['customerName'] = $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];
					$data['dedicatedManager'] = $rowUserDM['first_name']." ".$rowUserDM['middle_name']." ".$rowUserDM['last_name'];
					$data['serviceGroupName'] = $rowServiceGroupName['service_group_name'];
					$data['serviceName'] = $rowServiceName['service_name'];
					$data['serviceCycle'] = $rowService['service_charge_cycle'];
					$data['period'] = $rowServiceLog['for_period'];
					$data['assigned'] = $rowUserAssigned['first_name']." ".$rowUserAssigned['middle_name']." ".$rowUserAssigned['last_name'];
					$data['filing'] = $rowServiceLog['filing_date'];
					$data['modify'] = $rowServiceLog['modify_on'];
					$data['due'] = $rowServiceLog['service_due_date'];
					
					$returnJson[] = $data;
					$counter++;
				}
			}
		}
	
		echo json_encode($returnJson); 
	}
?>