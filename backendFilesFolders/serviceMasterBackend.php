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
		if(in_array(5, $user_roles) || in_array(6, $user_roles)) 
		{
			$role = $_POST['role'];
			$statusRole = $_POST['statusRole'];
			$org_id = $_POST['org_id'];
			
			if($role=="serviceGroupAdd")
			{
				$serviceGroupName = strtoupper($_POST['serviceGroupName']);
				$serviceGroupName = str_replace("~","&",$serviceGroupName);
				$serviceGroupName = mysqli_real_escape_string($conn,$serviceGroupName);
				$numRows = mysqli_query($conn,"select * from service_group_master where service_group_name='".$serviceGroupName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into service_group_master set service_group_name='".$serviceGroupName."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New Service Group";
						$logDetails = "Service Group id: ".$id." Service Group Name: ".$serviceGroupName." -is added by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else
				{
					echo "2";
				}
			} 
			else if($role=="serviceGroupUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$serviceGroupName = strtoupper($_POST['serviceGroupName']); 
				$serviceGroupName = str_replace("~","&",$serviceGroupName);
				$serviceGroupName = mysqli_real_escape_string($conn,$serviceGroupName);
				$numRows = mysqli_query($conn,"select * from service_group_master where service_group_name='".$serviceGroupName."' and id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update service_group_master set service_group_name='".$serviceGroupName."' where id='".$valueId."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Update Service Group";
						$logDetails = "Service Group id: ".$valueId." Service Group Name: ".$serviceGroupName." -is updated by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else
				{
					echo "2";
				}
			}
			else if($role=="serviceAdd")
			{
				$selectServiceGroup = $_POST['selectServiceGroup'];
				$selectServicePeriod = $_POST['selectServicePeriod'];
				$selectServicePriority = $_POST['selectServicePriority']; 
				$serviceDueDate = $_POST['serviceDueDate']; 
				$serviceName = strtoupper($_POST['serviceName']);
				$serviceName = str_replace("~","&",$serviceName);
				$serviceName = mysqli_real_escape_string($conn,$serviceName);
				
				$numRows = mysqli_query($conn,"select * from service_master where service_group='".$selectServiceGroup."' and service_name='".$serviceName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into service_master set service_group='".$selectServiceGroup."',service_period='".$selectServicePeriod."',service_priority='".$selectServicePriority."',service_due_date='".$serviceDueDate."',service_name='".$serviceName."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New Service";
						$logDetails = "Service id: ".$id." Service Name: ".$serviceName." in the Service Group Name: ".$selectServiceGroup." -is added by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else
				{
					echo "2";
				}
			}
			else if($statusRole=="inactiveServiceDueDate")
			{
				$id = $function->dataDecryption($_POST['valueId']);
				$updateStatus1 = mysqli_query($conn,"update service_master set service_due_date_status='0' WHERE id='$id'");
				if($updateStatus1)
				{
					echo $updateStatus1;
				}
			}
			else if($statusRole=="activeServiceDueDate")
			{
				$id = $function->dataDecryption($_POST['valueId']);
				$updateStatus2 = mysqli_query($conn,"update service_master set service_due_date_status='1' WHERE id='$id'");
				if($updateStatus2)
				{
					echo $updateStatus2;
				}
			}
			else if($role=="serviceUpdate")
			{ 
				$valueIdService = $function->dataDecryption($_POST['valueIdService']);
				$selectServiceGroup = $_POST['selectServiceGroup'];
				$selectServicePeriod = $_POST['selectServicePeriod'];
				$selectServicePriority = $_POST['selectServicePriority']; 
				$serviceDueDate = $_POST['serviceDueDate'];
				$serviceName = strtoupper($_POST['serviceName']);
				$serviceName = str_replace("~","&",$serviceName);
				$serviceName = mysqli_real_escape_string($conn,$serviceName);
				
				$numRows = mysqli_query($conn,"select * from service_master where service_group='".$selectServiceGroup."' and service_name='".$serviceName."' and id not in ('".$valueIdService."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update service_master set service_group='".$selectServiceGroup."',service_period='".$selectServicePeriod."',service_priority='".$selectServicePriority."',service_due_date='".$serviceDueDate."',service_name='".$serviceName."' where id='".$valueIdService."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Update Service";
						$logDetails = "Service id: ".$valueIdService." Service Name: ".$serviceName." in the Service Group Name: ".$selectServiceGroup." -is updated by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0"; 
					}
				}
				else
				{
					echo "2";
				}
			}
		}
	}
?>