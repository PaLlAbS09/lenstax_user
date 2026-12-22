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
		if(in_array(29, $user_roles) || in_array(30, $user_roles))
		{
			$role = $_POST['role'];
			
			if($role=="stateAdd")
			{
				$stateName = strtoupper($_POST['stateName']);
				$stateName = str_replace("~","&",$stateName);
				$stateName = mysqli_real_escape_string($conn,$stateName);
				$numRows = mysqli_query($conn,"select * from state_master where state_name='".$stateName."'"); 
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into state_master set state_name='".$stateName."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New State";
						$logDetails = "State id: ".$id." State Name: ".$stateName." -is added by: ".$userId;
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
			else if($role=="stateUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$stateName = strtoupper($_POST['stateName']);
				$stateName = str_replace("~","&",$stateName);
				$stateName = mysqli_real_escape_string($conn,$stateName);

				$numRows = mysqli_query($conn,"select * from state_master where state_name='".$stateName."' and state_id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update state_master set state_name='".$stateName."' where state_id='".$valueId."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Update State";
						$logDetails = "State id: ".$valueId." State Name: ".$stateName." -is updated by: ".$userId;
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
			else if($role=="districtAdd")
			{
				$selectState = $_POST['selectState'];
				$districtName = strtoupper($_POST['districtName']);
				$districtName = str_replace("~","&",$districtName);
				$districtName = mysqli_real_escape_string($conn,$districtName);
				
				$numRows = mysqli_query($conn,"select * from district_details where state_id='".$selectState."' and district_name='".$districtName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into district_details set state_id='".$selectState."',district_name='".$districtName."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New District";
						$logDetails = "District id: ".$id." District Name: ".$districtName." in the State Id: ".$selectState." -is added by: ".$userId;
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
			else if($role=="districtUpdate")
			{ 
				$valueIdDistrict = $function->dataDecryption($_POST['valueIdDistrict']); 
				$selectState = $_POST['selectState'];
				$districtName = strtoupper($_POST['districtName']);
				$districtName = str_replace("~","&",$districtName);
				$districtName = mysqli_real_escape_string($conn,$districtName);
				
				$numRows = mysqli_query($conn,"select * from district_details where state_id='".$selectState."' and district_name='".$districtName."' and district_id not in ('".$valueIdDistrict."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update district_details set state_id='".$selectState."',district_name='".$districtName."' where district_id='".$valueIdDistrict."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Update District";
						$logDetails = "District id: ".$valueIdDistrict." District Name: ".$districtName." in the State Id: ".$selectState." -is updated by: ".$userId;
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