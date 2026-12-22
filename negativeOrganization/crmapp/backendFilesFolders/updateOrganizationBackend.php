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
		if(in_array(18, $user_roles) || in_array(19, $user_roles) || in_array(32, $user_roles))
		{
			$organization_id = $function->dataDecryption($_POST["value"]);
			$aboutOrganization = mysqli_real_escape_string($conn, strip_tags($_POST["aboutOrganization"]));
			$nameOrganization = mysqli_real_escape_string($conn, strip_tags($_POST["organizationName"]));
			$addressOrganization = mysqli_real_escape_string($conn, strip_tags($_POST["organizationAddress"]));
			$panNumber = mysqli_real_escape_string($conn, strip_tags($_POST["organizationPan"]));
			$cinNumber = mysqli_real_escape_string($conn, strip_tags($_POST["organizationCin"]));
			$gstNumber = mysqli_real_escape_string($conn, strip_tags($_POST["organizationGst"]));
			$tanNumber = mysqli_real_escape_string($conn, strip_tags($_POST["organizationTan"]));
			$pfrNumber = mysqli_real_escape_string($conn, strip_tags($_POST["organizationPF"]));
			$esiNumber = mysqli_real_escape_string($conn, strip_tags($_POST["organizationESIC"]));
			$ptaxNumber = mysqli_real_escape_string($conn, strip_tags($_POST["organizationPtax"]));
			$natureOrganizationUpdate = mysqli_real_escape_string($conn, strip_tags($_POST["natureOrganization"]));
			$typeOrganizationUpdate = mysqli_real_escape_string($conn, strip_tags($_POST["typeOrganization"]));
			$groupOrganizationUpdate = mysqli_real_escape_string($conn, strip_tags($_POST["groupOrganization"]));
			$gstTypeOrganizationUpdate = mysqli_real_escape_string($conn, strip_tags($_POST["gstTypeOrganization"]));
			$auditStatusOrganizationUpdate = mysqli_real_escape_string($conn, strip_tags($_POST["auditStatusOrganization"]));
			$villTown = mysqli_real_escape_string($conn, strip_tags($_POST["organization_vill_town"]));
			$selectCustomerUpdate = $_POST["customerName"];
			$stateOrganization = $_POST["stateOrganization"];
			$districtOrganization = $_POST["districtOrganization"];
			$positivityStatusOrganization = $_POST["positivityStatusOrganization"];
			$leadStatusOrganization = $_POST["leadStatusOrganization"];
			$openingBalance = $_POST["openingBalance"];
			if($openingBalance=="")
			{
				$openingBalance=0;
			}
			
			$uploadBillName = $_FILES['uploadBill']['name'];
			$uploadBillTmpName = $_FILES['uploadBill']['tmp_name'];
			
			if($uploadBillName!="")
			{
				$filepath = "../uploads/bill/";
				$kaboom = explode(".",$uploadBillName);
				$ext = end($kaboom);
				$ext = strtolower($ext);
				if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf" || $ext=="docx" || $ext=="csv" || $ext=="xlsx") 
				{
					$stamp = date("ymdhis");
					$newFileName = $organization_id.$stamp.".".$ext;;
					
					$upload = move_uploaded_file($uploadBillTmpName,$filepath.$newFileName);
					if($upload)
					{
						$insertOrgBill = mysqli_query($conn,"insert into upload_bill set organization_id='".$organization_id."',bill_name='".date("Y-m-d")."',file_name='".$newFileName."',upload_date='".date("Y-m-d")."'");
					}
				}
			}
			
			$update_sql = mysqli_query($conn,"update organization_master set customer_id='".$selectCustomerUpdate."',organization_name='".$nameOrganization."',organization_address='".$addressOrganization."',organization_vill_town='".$villTown."',organization_district='".$districtOrganization."',organization_state='".$stateOrganization."',organization_pan='".$panNumber."',organization_cin='".$cinNumber."',organization_gst='".$gstNumber."',organization_tan='".$tanNumber."',organization_pfr='".$pfrNumber."',organization_esicr='".$esiNumber."',organization_ptax='".$ptaxNumber."',organization_nature='".$natureOrganizationUpdate."',organization_type='".$typeOrganizationUpdate."',organization_group='".$groupOrganizationUpdate."',organization_gst_type='".$gstTypeOrganizationUpdate."',is_gst_audited='".$auditStatusOrganizationUpdate."',modify_on='".$whenadded."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',based_on_positivity='".$positivityStatusOrganization."',based_on_lead='".$leadStatusOrganization."',opening_balance='".$openingBalance."',organization_remarks='".$aboutOrganization."' where organization_id='".$organization_id."'");
			// echo "update organization_master set customer_id='".$selectCustomerUpdate."',organization_name='".$nameOrganization."',organization_address='".$addressOrganization."',organization_vill_town='".$villTown."',organization_district='".$districtOrganization."',organization_state='".$stateOrganization."',organization_pan='".$panNumber."',organization_cin='".$cinNumber."',organization_gst='".$gstNumber."',organization_tan='".$tanNumber."',organization_pfr='".$pfrNumber."',organization_esicr='".$esiNumber."',organization_ptax='".$ptaxNumber."',organization_nature='".$natureOrganizationUpdate."',organization_type='".$typeOrganizationUpdate."',organization_group='".$groupOrganizationUpdate."',organization_gst_type='".$gstTypeOrganizationUpdate."',is_gst_audited='".$auditStatusOrganizationUpdate."',modify_on='".$whenadded."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',based_on_positivity='".$positivityStatusOrganization."',based_on_lead='".$leadStatusOrganization."',opening_balance='".$openingBalance."',organization_remarks='".$aboutOrganization."' where organization_id='".$organization_id."'";
			if($update_sql)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Update Organization";
				$logDetails = "Details of Organization id: ".$organization_id." Organization Name: ".$nameOrganization." -is updated by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "<script>alert('Updated Successfully...');location.href='../updateOrganization?value=".$_POST["value"]."';</script>";
			}
			else
			{
				echo "<script>alert('Error In Database...');location.href='../updateOrganization?value=".$_POST["value"]."';</script>";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../updateOrganization?value=".$_POST["value"]."';</script>";
		}
	}
?>