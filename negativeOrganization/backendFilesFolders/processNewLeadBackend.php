<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else 
	{
		include '../base/databaseConnection.php';
		if(in_array(82, $user_roles) || in_array(86, $user_roles)) 
		{
	
			$rowId = $function->dataDecryption($_POST['valueId']);
			$remarksAsignee = mysqli_real_escape_string($conn,str_replace("~","&",$_POST['remarksAsignee']));
			$aggignTo = $_POST['aggignTo'];
			$statusSelect = $_POST['statusSelect'];
			
			$update = mysqli_query($conn,"update new_lead set remarks_asignee='".$remarksAsignee."',assign_to='".$aggignTo."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',modify_on='".date("Y-m-d")."',status='".$statusSelect."' where id='".$rowId."'");
			$acitvityDetails = "Update status - ".$statusSelect." and Provide Remarks - ".$remarksAsignee.". Updated By - ".$_SESSION['userDataLenstaxCrm']['user_id'];
			$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set lead_id='".$rowId."',user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',acitvity_details='".$acitvityDetails."'");
			if($update)
			{
				if($statusSelect=="Proceed To Customer")
				{
					$select = mysqli_query($conn,"select * from new_lead where id='".$rowId."'");
					$row = mysqli_fetch_array($select);
					
					$insert = mysqli_query($conn,"insert into customer_master set first_name='".$row['first_name']."',middle_name='".$row['middle_name']."',last_name='".$row['last_name']."',address='".$row['address']."',email='".$row['email_id']."',mobile='".$row['contact']."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',create_on='".date("Y-m-d H:i:s")."'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New Customer From Lead";
						$logDetails = $row['first_name']." ".$row['middle_name']." ".$row['last_name']."(Customer Id: ".$id.") -is added by: ".$userId."From Lead";
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "Lead Converted To Customer Successfully...";
					}
					else
					{
						echo "Error In Customer Table...";
					}
				}
				else
				{
					echo "Updated Successfully...";
				}
			}
			else
			{
				echo "Error In Database...";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?> 