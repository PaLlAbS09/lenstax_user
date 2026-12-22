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
			$selectBranchUpdate = $_POST["branchId"];
			$stateOrganization = $_POST["stateOrganization"];
			$districtOrganization = $_POST["districtOrganization"];
			$positivityStatusOrganization = $_POST["positivityStatusOrganization"];
			$leadStatusOrganization = $_POST["leadStatusOrganization"];
			$registrationDate = $_POST["registrationDate"];
			$approxTurnover = $_POST["approxTurnover"];
			$openingBalance = $_POST["openingBalance"];
			if($openingBalance=="")
			{
				$openingBalance=0;
			}
			
			$documentNames = $_POST['documentName'];

		    $uploadBillNames = $_FILES['uploadBill']['name'];
		    $uploadBillTmpNames = $_FILES['uploadBill']['tmp_name'];

		    foreach ($documentNames as $index => $documentName) 
	        {
	        	$uploadBillName = $uploadBillNames[$index];
	        	$uploadBillTmpName = $uploadBillTmpNames[$index];

	        	$filepath = "../uploads/bill/";
				$kaboom = explode(".",$uploadBillName);
				$ext = end($kaboom);
				$ext = strtolower($ext);
				if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf" || $ext=="docx" || $ext=="csv" || $ext=="xlsx") 
				{
					$stamp = date("ymdhis");
					$newFileName = rand(0,999).$organization_id.$stamp.".".$ext;;
					
					$upload = move_uploaded_file($uploadBillTmpName,$filepath.$newFileName);
					if($upload)
					{
						$insertOrgBill = mysqli_query($conn,"insert into upload_bill set organization_id='".$organization_id."',bill_name='".$documentName."',file_name='".$newFileName."',upload_date='".date("Y-m-d")."'");
					}
				}
	        }
			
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
			$selectorganiztion = mysqli_query($conn,"select * from organization_master where organization_id='".$organization_id."'"); 
			$roworganization = mysqli_fetch_array($selectorganiztion);

			$oldOrganizationGst = $roworganization['organization_gst']; 
			$oldOrganizationPan = $roworganization['organization_pan'];
			$oldOrganizationRemarks = $roworganization['organization_remarks'];
			$oldOrganizationRegistrationDate = $roworganization['organization_registration_date'];
			$leadStatus = $roworganization['based_on_lead'];

			// if($registrationDate!="")
			// {
				$selectorganiztionOrder = mysqli_query($conn,"select * from order_product_details where organization_id='".$organization_id."' and product_id in (select product_id from product_master where group_id='1')"); 
				if($oldOrganizationRegistrationDate=="")
				{
					if(mysqli_num_rows($selectorganiztionOrder)>0)
					{
						$selectOrganizationSpclProduct = mysqli_query($conn,"select * from special_product_organization_due_date where organization_id='".$organization_id."'");
						if(mysqli_num_rows($selectOrganizationSpclProduct)==0)
						{
							$dueDate1 = date("Y-m-d", strtotime("+90 days", $registrationDate)); 
							$insert1 = mysqli_query($conn,"insert into special_product_organization_due_date set organization_id='".$organization_id."',spcl_product_id='1',due_date='".$dueDate1."'");

							$dueDate2 = date("Y-m-d", strtotime("+30 days", $registrationDate));
							$insert2 = mysqli_query($conn,"insert into special_product_organization_due_date set organization_id='".$organization_id."',spcl_product_id='2',due_date='".$dueDate2."'");

							$dueDate3 = date("Y-m-d", strtotime("+30 days", $registrationDate)); 
							$insert3 = mysqli_query($conn,"insert into special_product_organization_due_date set organization_id='".$organization_id."',spcl_product_id='3',due_date='".$dueDate3."'");

							$dueDate4 = date("Y-m-d", strtotime("+30 days", $registrationDate));
							$insert4 = mysqli_query($conn,"insert into special_product_organization_due_date set organization_id='".$organization_id."',spcl_product_id='4',due_date='".$dueDate4."'");
						} 
					}
				} 
				else 
				{
					$dueDate1 = date("Y-m-d", strtotime("+90 days", $registrationDate));
					$insert1 = mysqli_query($conn,"update special_product_organization_due_date set due_date='".$dueDate1."' where organization_id='".$organization_id."' and spcl_product_id='1'");

					$dueDate2 = date("Y-m-d", strtotime("+30 days", $registrationDate));
					$insert2 = mysqli_query($conn,"update special_product_organization_due_date set due_date='".$dueDate2."' where organization_id='".$organization_id."' and spcl_product_id='2'");

					$dueDate3 = date("Y-m-d", strtotime("+30 days", $registrationDate));
					$insert3 = mysqli_query($conn,"update special_product_organization_due_date set due_date='".$dueDate3."' where organization_id='".$organization_id."' and spcl_product_id='3'");

					$dueDate4 = date("Y-m-d", strtotime("+30 days", $registrationDate));
					$insert4 = mysqli_query($conn,"update special_product_organization_due_date set due_date='".$dueDate4."' where organization_id='".$organization_id."' and spcl_product_id='4'");
				}
			// }
			if($leadStatusOrganization!="")
			{
				$update_sql = mysqli_query($conn,"update organization_master set customer_id='".$selectCustomerUpdate."',organization_name='".$nameOrganization."',organization_address='".$addressOrganization."',organization_vill_town='".$villTown."',organization_district='".$districtOrganization."',organization_state='".$stateOrganization."',organization_pan='".$panNumber."',organization_cin='".$cinNumber."',organization_gst='".$gstNumber."',organization_tan='".$tanNumber."',organization_pfr='".$pfrNumber."',organization_esicr='".$esiNumber."',organization_ptax='".$ptaxNumber."',organization_nature='".$natureOrganizationUpdate."',organization_type='".$typeOrganizationUpdate."',organization_group='".$groupOrganizationUpdate."',organization_gst_type='".$gstTypeOrganizationUpdate."',organization_registration_date='".$registrationDate."',organization_turn_over='".$approxTurnover."',is_gst_audited='".$auditStatusOrganizationUpdate."',modify_on='".$whenadded."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',based_on_positivity='".$positivityStatusOrganization."',based_on_lead='".$leadStatusOrganization."',opening_balance='".$openingBalance."',organization_remarks='".$aboutOrganization."' where organization_id='".$organization_id."'");
			}
			else
			{
				$update_sql = mysqli_query($conn,"update organization_master set customer_id='".$selectCustomerUpdate."',organization_name='".$nameOrganization."',organization_address='".$addressOrganization."',organization_vill_town='".$villTown."',organization_district='".$districtOrganization."',organization_state='".$stateOrganization."',organization_pan='".$panNumber."',organization_cin='".$cinNumber."',organization_gst='".$gstNumber."',organization_tan='".$tanNumber."',organization_pfr='".$pfrNumber."',organization_esicr='".$esiNumber."',organization_ptax='".$ptaxNumber."',organization_nature='".$natureOrganizationUpdate."',organization_type='".$typeOrganizationUpdate."',organization_group='".$groupOrganizationUpdate."',organization_gst_type='".$gstTypeOrganizationUpdate."',organization_registration_date='".$registrationDate."',organization_turn_over='".$approxTurnover."',is_gst_audited='".$auditStatusOrganizationUpdate."',modify_on='".$whenadded."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',based_on_positivity='".$positivityStatusOrganization."',based_on_lead='".$leadStatus."',opening_balance='".$openingBalance."',organization_remarks='".$aboutOrganization."' where organization_id='".$organization_id."'");
			}
			$update_org_details = mysqli_query($conn,"insert into organization_details_change_history set organization_id='".$organization_id."',old_organization_gst='".$oldOrganizationGst."',new_organization_gst='".$gstNumber."',old_organization_pan='".$oldOrganizationPan."',new_organization_pan='".$panNumber."',old_organization_remarks='".$oldOrganizationRemarks."',new_organization_remarks='".$aboutOrganization."',modify_date_time='".date("Y-m-d H:i:s")."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			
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