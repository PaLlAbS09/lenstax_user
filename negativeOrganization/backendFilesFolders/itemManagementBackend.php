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
    	if(in_array(23, $user_roles) || in_array(24, $user_roles))
		{
			$role = $_POST['role'];
			
			if($role=="itemAdd")
			{ 
				$itemName = strtoupper($_POST['itemName']);
				$itemName = str_replace("~","&",$itemName);
				$itemName = mysqli_real_escape_string($conn,$itemName);
				$numRows = mysqli_query($conn,"select * from item_list where item_name='".$itemName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into item_list set item_name='".$itemName."'");
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Add Item";
						$logDetails = "Item Name: ".$itemName." - is added by: ".$userId;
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
				$update = mysqli_query($conn,"update item_list set item_name='".$itemName."' where serial_no='".$valueId."'");
				if($update)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Update Item";
					$logDetails = "Item Name: ".$itemName."(Serial No.: ".$valueId.") - is updated by: ".$userId;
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