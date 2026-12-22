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
		if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001")
		{
			$select = mysqli_query($conn,"select * from organization_master where status=1 order by organization_name asc");
		}
		else
		{
			$select = mysqli_query($conn,"select * from organization_master where status='1' and (dedicated_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."' or relationship_manager='".$_SESSION['userDataLenstaxCrm']['user_id']."') order by organization_name asc");
		}
		while($row = mysqli_fetch_array($select))
		{
			$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$row['customer_id']."'");
			$rowCustomer = mysqli_fetch_array($selectCustomer);
			
			$selectUserDM = mysqli_query($conn,"select * from user_table where user_id='".$row['dedicated_manager']."' and status='ACTIVE'");
			$rowUserDM = mysqli_fetch_array($selectUserDM);

			$selectUserRM = mysqli_query($conn,"select * from user_table where user_id='".$row['relationship_manager']."' and status='ACTIVE'");
			$rowUserRM = mysqli_fetch_array($selectUserRM);
			
			$selectDistrict = mysqli_query($conn,"select * from district_details where district_id='".$row['organization_district']."'");
			$rowDistrict = mysqli_fetch_array($selectDistrict);

			$selectBranch = mysqli_query($conn,"select * from branch_details where status='Active' and branch_id='".$row['branch_id']."'");
			$rowBranch = mysqli_fetch_array($selectBranch);
			
			if($row['organization_state']=="19")
			{
				$data['organization_state'] = "West Bengal";
			}
			else if($row['organization_state']=="21")
			{
				$data['organization_state'] = "Odisha";
			}
			else
			{
				$data['organization_state'] = "";
			}
			
			if($row['is_gst_audited']=="")
			{
				$data['is_gst_audited'] = "NA";
			}
			else
			{
				$data['is_gst_audited'] = $row['is_gst_audited'];
			}

			if($row['status']=="1")
			{
				$status = "Active";
			}
			else
			{
				$status = "Inactive";
			} 

			$rowId = $function->dataEncryption($row['organization_id']);
			
			$data['manageLink'] = $rowId; 
			$data['organization_id'] = $row['organization_id'];
			$data['customer_name'] = $rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name'];
			$data['dedicated_manager'] = $rowUserDM['first_name']." ".$rowUserDM['middle_name']." ".$rowUserDM['last_name'];
			$data['relationship_manager'] = $rowUserRM['first_name']." ".$rowUserRM['middle_name']." ".$rowUserRM['last_name'];
			$data['organization_name'] = $row['organization_name'];
			$data['organization_address'] = $row['organization_address'];
			$data['organization_vill_town'] = $row['organization_vill_town'];
			$data['organization_district'] = $rowDistrict['district_name'];
			$data['organization_branch'] = $rowBranch['branch_name'];
			$data['organization_mobile_number'] = $rowCustomer['mobile'];
			$data['organization_whatsapp_number'] = $rowCustomer['whatsapp'];
			
			$data['organization_cin'] = $row['organization_cin'];
			$data['organization_pan'] = $row['organization_pan'];
			$data['organization_gst'] = $row['organization_gst'];
			$data['organization_tan'] = $row['organization_tan'];
			$data['organization_pfr'] = $row['organization_pfr'];
			$data['organization_esicr'] = $row['organization_esicr'];
			$data['organization_ptax'] = $row['organization_ptax'];
			$data['organization_type'] = $row['organization_type'];
			$data['organization_nature'] = $row['organization_nature'];
			$data['organization_group'] = $row['organization_group'];
			$data['organization_gst_type'] = $row['organization_gst_type'];
			
			$data['based_on_positivity'] = $row['based_on_positivity'];
			$data['based_on_lead'] = $row['based_on_lead'];
			$data['status'] = $status;
			$returnJson[] = $data;
		}
		echo json_encode($returnJson);
	}
?> 