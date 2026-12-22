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
		if(in_array(80, $user_roles))
		{
			$user = $_SESSION['userDataLenstaxCrm']['user_id']; 
			
			$firstName =  mysqli_real_escape_string($conn, strip_tags($_POST['firstName']));
			$lastName =  mysqli_real_escape_string($conn, strip_tags($_POST['lastName']));
			$middleName =  mysqli_real_escape_string($conn, strip_tags($_POST['middleName']));
			$address =  mysqli_real_escape_string($conn, strip_tags($_POST['address']));
			$remarks =  mysqli_real_escape_string($conn, strip_tags($_POST['remarks']));
			
			$assignTo = $_POST['assignTo'];
			$mobile = $_POST['mobile'];
			$emailId = $_POST['emailId'];
			$leadDistrict = $_POST['leadDistrict'];
			$leadSubLocation = $_POST['leadSubLocation'];
			$leadOccupation = $_POST['leadOccupation'];
			$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
			
			$chkContact = mysqli_query($conn,"select * from lead where lead_number='".$mobile."'"); 
			if(mysqli_num_rows($chkContact)==0)
			{
				$selectQuery = mysqli_query($conn,"select * from counter where id='1'");
				$fetchValue = mysqli_fetch_array($selectQuery);
				$ordersId = $fetchValue['lead_id'];
				$ordersId++;
				
				$zero="";
				if($ordersId<10){$zero="000000";}
				else if($ordersId<100 && $ordersId>9){$zero="00000";}
				else if($ordersId<1000 && $ordersId>99){$zero="0000";}
				else if($ordersId<10000 && $ordersId>999){$zero="000";}
				else if($ordersId<100000 && $ordersId>9999){$zero="00";}
				else if($ordersId<1000000 && $ordersId>99999){$zero="0";}
				else if($ordersId<10000000 && $ordersId>999999){$zero="";}
				$leadID = date("YmdHis").$zero.$ordersId;
				
				$leadName = "";
				$leadName = $firstName." ".$middleName." ".$lastName;
				
				$insert = mysqli_query($conn,"insert into lead set lead_id='".$leadID."',lead_name='".$leadName."',lead_number='".$mobile."',lead_email='".$emailId."',lead_location='".$address."',lead_district='".$leadDistrict."',lead_occupation='".$leadOccupation."',whenadded='".$whenadded."',lead_status='Pending'");
				$acitvityDetails = "Lead ID ".$leadID." is Assigned To ".$assignTo." By ".$assignBy;
				$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$leadID."',acitvity_details='".$acitvityDetails."'");
				$insert = mysqli_query($conn,"insert into new_lead set lead_id='".$leadID."',first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',address='".$address."',contact='".$mobile."',email_id='".$emailId."',district_id='".$leadDistrict."',sub_location_id='".$leadSubLocation."',lead_source_id='4',occupation_details='".$leadOccupation."',assign_to='".$assignTo."',assign_by='".$user."',created_on='".date("Y-m-d")."',status='Pending'");
				$updateQuery = mysqli_query($conn,"update counter set lead_id='$ordersId' where id='1'");
				if($insert)
				{
					echo "<script>alert('Details Inserted Successfully...');location.href='../generateNewLead';</script>";
				}
				else
				{
					echo "<script>alert('Error In Database');location.href='../generateNewLead';</script>";
				}
			}
			else
			{
				echo "<script>alert('Contact Details Already Exist.');location.href='../generateNewLead';</script>";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?> 