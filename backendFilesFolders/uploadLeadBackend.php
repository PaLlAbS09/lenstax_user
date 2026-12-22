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
		if(in_array(75, $user_roles))
		{
	
			$assignTo = $_POST['assignTo'];
			$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
			$createdDate = date("Y-m-d")." ".date("H:i:s");
			
			if(isset($_FILES['leadCsvFile']['name']) && $_FILES['leadCsvFile']['name']!="") 
			{
				$uploadFileName = $_FILES['leadCsvFile']['name'];
				$uploadFileTmpName = $_FILES['leadCsvFile']['tmp_name'];
				
				$kaboom = explode(".",$uploadFileName);
				$ext = end($kaboom);
				$ext = strtolower($ext);
				if($ext=="csv")
				{
					$selectQuery = mysqli_query($conn,"select * from counter where id='1'");
					$fetchValue = mysqli_fetch_array($selectQuery);
					$ordersId = $fetchValue['lead_id'];
					
					$file = fopen($uploadFileTmpName, "r");
					while (($column = fgetcsv($file, 10000, ","))!==FALSE) 
					{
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
						
						$firstName = "";
						$middleName = "";
						$lastName = ""; 
						
						$leadName = $column[0];
						$leadEmail = $column[1];
						$leadContact = $column[2];
						$leadAddress = $column[3];
						$leadSubLocation = $column[4];
						$leadDistrict = $column[5];
						$leadOccupation = $column[6];
						$leadSource = $column[7];
						
						$leadContact = mysqli_real_escape_string($conn,$leadContact);
						$leadEmail = mysqli_real_escape_string($conn,$leadEmail);
						$leadAddress = mysqli_real_escape_string($conn,$leadAddress);
						$leadName = mysqli_real_escape_string($conn,$leadName);
						$leadDistrict = mysqli_real_escape_string($conn,$leadDistrict);
						$leadOccupation = mysqli_real_escape_string($conn,$leadOccupation);
						$explodeName = explode(" ",$leadName);
						$count = count($explodeName);
			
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

						if($leadSubLocation=="")
						{
							$leadSubLocation = 0;
						} 
						
						$chkContact = mysqli_query($conn,"select * from new_lead where contact='".$leadContact."'");
						if(mysqli_num_rows($chkContact)==0)
						{
							if($assignTo!="")
							{
								$insert = mysqli_query($conn,"insert into new_lead set lead_id='".$leadID."',first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',contact='".$leadContact."',email_id='".$leadEmail."',address='".$leadAddress."',district_id='".$leadDistrict."',sub_location_id='".$leadSubLocation."',lead_source_id='".$leadSource."',occupation_details='".$leadOccupation."',assign_to='".$assignTo."',assign_by='".$assignBy."',created_on='".$createdDate."',status='Pending'");
								$acitvityDetails = "Lead ID ".$leadID." is Assigned To ".$assignTo." By ".$assignBy;
								$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$leadID."',acitvity_details='".$acitvityDetails."'");
							}
							else
							{
								$insert = mysqli_query($conn,"insert into new_lead set lead_id='".$leadID."',first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',contact='".$leadContact."',email_id='".$leadEmail."',address='".$leadAddress."',district_id='".$leadDistrict."',sub_location_id='".$leadSubLocation."',lead_source_id='".$leadSource."',occupation_details='".$leadOccupation."',assign_to='',assign_by='".$assignBy."',created_on='".$createdDate."',status='Unassigned'");
							}
						}
					}
					fclose($file);
					$updateQuery = mysqli_query($conn,"update counter set lead_id='".$ordersId."' where id='1'");
					echo '<script>alert("Uploaded Successfully.");location.href="../unassignedLeadList";</script>';
				}
				else
				{
					echo '<script>alert("Please select a CSV file befor submit.");location.href="../unassignedLeadList";</script>';
				}
			}
			else
			{
				echo '<script>alert("Please select a file befor submit.");location.href="../unassignedLeadList";</script>';
			}
		}
		else
		{
			"<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?>