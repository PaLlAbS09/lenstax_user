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
		if(in_array(103, $user_roles)) 
		{
			$role = $_POST['role'];
			
			if($role=="serviceAdd")
			{
				$selectService = $_POST['selectService'];
				$selectCriteria = $_POST['selectCriteria']; // VALUE NOT CAME
				$temp = 0;
				$arrayCount = count($selectCriteria);
				while($temp<$arrayCount)
				{
					$numRows = mysqli_query($conn,"select * from criteria_service_mapping where service_id='".$selectService."' and criteria_id='".$selectCriteria."'");
					if(mysqli_num_rows($numRows)==0)
					{
						$insert = mysqli_query($conn,"insert into criteria_service_mapping set service_id='".$selectService."',criteria_id='".$selectCriteria[$temp]."',status='1'");
						
						$temp++;

						if($insert)
						{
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
			else if($role=="serviceGroupUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueIdService']); 
				$selectService = $_POST['selectService'];
				$selectCriteria = $_POST['selectCriteria']; // VALUE NOT CAME
				$temp = 0;

				$arrayCount = count($selectCriteria);
				while($temp<$arrayCount)
				{					
					$numRows = mysqli_query($conn,"select * from criteria_service_mapping where service_id='".$selectService."' and criteria_id='".$selectCriteria."' and id not in ('".$valueId."')");
					if(mysqli_num_rows($numRows)==0)
					{
						$update = mysqli_query($conn,"update criteria_service_mapping set service_id='".$selectService."',criteria_id='".$selectCriteria."' where id='".$valueId."'");
						if($update)
						{
							$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
							$logType = "Update Service Criteria Mapping";
							$logDetails = "Mapping id: ".$valueId." Service ID: ".$selectService." Criteria ID: ".$selectCriteria." -is updated by: ".$userId;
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
	}
?>