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
		if(in_array(2, $user_roles) || in_array(3, $user_roles))
		{
			$role = $_POST['role']; 
			
			if($role=="productGroupAdd")
			{ 
				$productGroupName = strtoupper($_POST['productGroupName']);
				$productGroupName = str_replace("~","&",$productGroupName);
				$productGroupName = mysqli_real_escape_string($conn,$productGroupName);
				$numRows = mysqli_query($conn,"select * from occupation_details where occupation_name='".$productGroupName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into occupation_details set occupation_name='".$productGroupName."',status='1'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Add Ocupation";
						$logDetails = "Occupation Name: ".$productGroupName."(Id: ".$id.") - is added by: ".$userId;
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
			else if($role=="productGroupUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$productGroupName = strtoupper($_POST['productGroupName']);
				$productGroupName = str_replace("~","&",$productGroupName);
				$productGroupName = mysqli_real_escape_string($conn,$productGroupName);
				$numRows = mysqli_query($conn,"select * from occupation_details where occupation_name='".$productGroupName."' and id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update occupation_details set occupation_name='".$productGroupName."' where id='".$valueId."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Update Ocupation";
						$logDetails = "Occupation Name: ".$productGroupName."(Id: ".$valueId.") - is updated by: ".$userId;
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
			else
			{
				echo "3";
			} 
		}
	}
?>