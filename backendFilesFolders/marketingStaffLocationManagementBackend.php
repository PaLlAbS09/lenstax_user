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
    	if(in_array(121, $user_roles) || in_array(122, $user_roles))
		{
			$role = $_POST['role'];
			
			if($role=="itemAdd")
			{ 
				$itemName = strtoupper($_POST['itemName']);
				$itemName = str_replace("~","&",$itemName);
				$itemName = mysqli_real_escape_string($conn,$itemName);
				$numRows = mysqli_query($conn,"select * from marketing_staff_location_details where location_name='".$itemName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into marketing_staff_location_details set location_name='".$itemName."'");
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Add Marketing Staff Location";
						$logDetails = "Marketing Staff Location Name: ".$itemName." - is added by: ".$userId;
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
			else if($role=="itemUpdate") 
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$itemName = strtoupper($_POST['itemName']);
				$itemName = str_replace("~","&",$itemName);
				$itemName = mysqli_real_escape_string($conn,$itemName);
				$update = mysqli_query($conn,"update marketing_staff_location_details set location_name='".$itemName."' where location_id='".$valueId."'");

				if($update)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Update Marketing Staff Location";
					$logDetails = "Marketing Staff Location Name: ".$itemName."(Location ID: ".$valueId.") - is updated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			}
		}
	}
?>