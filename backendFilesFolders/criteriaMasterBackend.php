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
		if(in_array(101, $user_roles) || in_array(102, $user_roles))
		{
			$role = $_POST['role'];
			
			if($role=="criteriaGroupAdd")
			{
				$criteriaGroupName = strtoupper($_POST['criteriaGroupName']);
				$criteriaGroupName = str_replace("~","&",$criteriaGroupName);
				$criteriaGroupName = mysqli_real_escape_string($conn,$criteriaGroupName);
				$numRows = mysqli_query($conn,"select * from criteria_group_master where criteria_group_name='".$criteriaGroupName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into criteria_group_master set criteria_group_name='".$criteriaGroupName."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New Criteria Group";
						$logDetails = "Criteria Group id: ".$id." Criteria Group Name: ".$criteriaGroupName." -is added by: ".$userId;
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
			else if($role=="criteriaGroupUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$criteriaGroupName = strtoupper($_POST['criteriaGroupName']); 
				$criteriaGroupName = str_replace("~","&",$criteriaGroupName);
				$criteriaGroupName = mysqli_real_escape_string($conn,$criteriaGroupName);
				$numRows = mysqli_query($conn,"select * from criteria_group_master where criteria_group_name='".$criteriaGroupName."' and id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update criteria_group_master set criteria_group_name='".$criteriaGroupName."' where id='".$valueId."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Update Criteria Group";
						$logDetails = "Criteria Group id: ".$valueId." Criteria Group Name: ".$criteriaGroupName." -is updated by: ".$userId;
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
			else if($role=="criteriaAdd")
			{
				$selectCriteriaGroup = $_POST['selectCriteriaGroup'];
				$criteriaName = strtoupper($_POST['criteriaName']);
				$criteriaName = str_replace("~","&",$criteriaName);
				$criteriaName = mysqli_real_escape_string($conn,$criteriaName);
				
				$numRows = mysqli_query($conn,"select * from criteria_master where criteria_group='".$selectCriteriaGroup."' and criteria_name='".$criteriaName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into criteria_master set criteria_group='".$selectCriteriaGroup."',criteria_name='".$criteriaName."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New Criteria";
						$logDetails = "Criteria id: ".$id." Criteria Name: ".$criteriaName." in the Criteria Group Name: ".$selectCriteriaGroup." -is added by: ".$userId;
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
			else if($role=="criteriaUpdate")
			{ 
				$valueIdCriteria = $function->dataDecryption($_POST['valueIdCriteria']); 
				$selectCriteriaGroup = $_POST['selectCriteriaGroup'];
				$criteriaName = strtoupper($_POST['criteriaName']);
				$criteriaName = str_replace("~","&",$criteriaName);
				$criteriaName = mysqli_real_escape_string($conn,$criteriaName);
				
				$numRows = mysqli_query($conn,"select * from criteria_master where criteria_group='".$selectCriteriaGroup."' and criteria_name='".$criteriaName."' and id not in ('".$valueIdCriteria."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update criteria_master set criteria_group='".$selectCriteriaGroup."',criteria_name='".$criteriaName."' where id='".$valueIdCriteria."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Update Criteria";
						$logDetails = "Criteria id: ".$valueIdCriteria." Criteria Name: ".$criteriaName." in the Criteria Group Name: ".$selectCriteriaGroup." -is updated by: ".$userId;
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