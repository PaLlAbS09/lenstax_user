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
		if(in_array(8, $user_roles) || in_array(10, $user_roles)) 
		{
			$role = $_POST['role'];
			
			if($role=="designationAdd")
			{
				$designationName = strtoupper($_POST['designationName']);
				$designationName = str_replace("~","&",$designationName);
				$designationName = mysqli_real_escape_string($conn,$designationName);
				$numRows = mysqli_query($conn,"select * from role_master where role='".$designationName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into role_master set role='".$designationName."',status='1'");
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Add Designation";
						$logDetails = "Designation Name: ".$designationName." - is added by: ".$userId;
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
			else if($role=="designationUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$designationName = strtoupper($_POST['designationName']);
				$designationName = str_replace("~","&",$designationName);
				$designationName = mysqli_real_escape_string($conn,$designationName);

				$numRows = mysqli_query($conn,"select * from role_master where role='".$designationName."' and id not in ('".$valueId."')"); 
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update role_master set role='".$designationName."' where id='".$valueId."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Update Designation";
						$logDetails = "Designation Name: ".$designationName." - is updated by: ".$userId;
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