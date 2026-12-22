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
		if(in_array(77, $user_roles))
		{
	
			$assignTo = $_POST['assignToBulk'];
			$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
			$createdDate = date("Y-m-d")." ".date("H:i:s");
			
			$counter = count($_POST['leadIdDetails']);
			if($counter>1)
			{
				foreach($_POST['leadIdDetails'] as $leadIdDetails)
				{
					$selectLead = mysqli_query($conn,"select * from lead where lead_id='".$leadIdDetails."'");
					$rowLead = mysqli_fetch_array($selectLead);
					
					$firstName = "";
					$middleName = "";
					$lastName = "";
					
					$leadName = $rowLead['lead_name'];
					$leadEmail = $rowLead['lead_email'];
					$leadContact = $rowLead['lead_number'];
					$leadAddress = $rowLead['lead_location'];
					$leadDistrict = $rowLead['lead_district'];
					$leadOccupation = $rowLead['lead_occupation'];
					
					$leadContact = mysqli_real_escape_string($conn,$leadContact);
					$leadEmail = mysqli_real_escape_string($conn,$leadEmail);
					$leadAddress = mysqli_real_escape_string($conn,$leadAddress);
					$leadName = mysqli_real_escape_string($conn,$leadName);
					$leadDistrict = mysqli_real_escape_string($conn,$leadDistrict);
					$leadOccupation = mysqli_real_escape_string($conn,$leadOccupation);
					$explodeName = explode(" ",$leadName);
					$count = count($explodeName);
					
					if($leadDistrict=="")
					{
						$leadDistrict = 19;
					}
					if($leadOccupation=="")
					{
						$leadOccupation = 3;
					}
					
					if($count>=3)
					{
						$firstName =  $explodeName[0];
						$firstName = mysqli_real_escape_string($conn,$firstName);
						$lastName =  $explodeName[2];
						$lastName = mysqli_real_escape_string($conn,$lastName);
						$middleName =  $explodeName[1];
						$middleName = mysqli_real_escape_string($conn,$middleName); 
					}
					else if($count==2)
					{
						$firstName =  $explodeName[0];
						$firstName = mysqli_real_escape_string($conn,$firstName);
						$lastName =  $explodeName[1];
						$lastName = mysqli_real_escape_string($conn,$lastName); 
					}
					else if($count==1)
					{
						$firstName =  $leadName;
						$firstName = mysqli_real_escape_string($conn,$firstName);
					}
					
					$chkContact = mysqli_query($conn,"select * from new_lead where contact='".$leadContact."'"); 
					if(mysqli_num_rows($chkContact)==0)
					{
						// echo "insert into new_lead set lead_id='".$rowLead['lead_id']."',first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',address='".$leadAddress."',contact='".$leadContact."',email_id='".$leadEmail."',district_id='".$leadDistrict."',occupation_details='".$leadOccupation."',assign_to='".$assignTo."',assign_by='".$assignBy."',created_on='".$createdDate."',status='Pending'<br>";
						$insert = mysqli_query($conn,"insert into new_lead set lead_id='".$rowLead['lead_id']."',first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',address='".$leadAddress."',contact='".$leadContact."',email_id='".$leadEmail."',district_id='".$leadDistrict."',occupation_details='".$leadOccupation."',assign_to='".$assignTo."',assign_by='".$assignBy."',created_on='".$createdDate."',status='Pending'");
						$acitvityDetails = "Lead ID ".$rowLead['lead_id']." is Assigned To ".$assignTo." By ".$assignBy;
						$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$rowLead['lead_id']."',acitvity_details='".$acitvityDetails."'");
						$update = mysqli_query($conn,"update lead set lead_status='Process Lead' where lead_id='".$leadIdDetails."'");
					}
				}
				echo "<script>alert('Lead Assign to executive successfully.');location.href='../organicLeadList';</script>";
			}
			else
			{
				echo "<script>alert('This operation is for more then one lead.');location.href='../organicLeadList';</script>";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?> 