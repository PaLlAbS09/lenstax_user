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
				$numRows = mysqli_query($conn,"select * from lead_source_details where lead_source='".$productGroupName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into lead_source_details set lead_source='".$productGroupName."',status='1'");
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Add Lead Source Details";
						$logDetails = $productGroupName." - is added by: ".$userId;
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
				$numRows = mysqli_query($conn,"select * from lead_source_details where lead_source='".$productGroupName."' and id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update lead_source_details set lead_source='".$productGroupName."' where id='".$valueId."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Update Lead Source Details";
						$logDetails = $productGroupName." (Lead Id: ".$valueId.") - is updated by: ".$userId;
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