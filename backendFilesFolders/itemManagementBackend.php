<?php
	ob_start();
	session_start();
	include '../base/databaseConnection.php';
    if(isset($_SESSION[$counterSessionName]['user_id']) && $_SESSION[$counterSessionName]['user_id']!="")  
    {
    	if(in_array(21, $user_roles) || in_array(22, $user_roles))
		{
			$role = $_POST['role'];
			
			if($role=="itemAdd")
			{ 
				$itemName = strtoupper($_POST['itemName']);
				$itemName = str_replace("~","&",$itemName);
				$itemName = mysqli_real_escape_string($conn,$itemName);

				$numRows = mysqli_query($conn,"select * from ".$masterExpenseItemDetailsTbl." where item_name='".$itemName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into ".$masterExpenseItemDetailsTbl." set item_name='".$itemName."'");
					if($insert)
					{
						/*$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Add Item";
						$logDetails = "Item Name: ".$itemName." - is added by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);*/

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

				$numRows = mysqli_query($conn,"select * from ".$masterExpenseItemDetailsTbl." where item_name='".$itemName."' and serial_no not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update ".$masterExpenseItemDetailsTbl." set item_name='".$itemName."' where serial_no='".$valueId."'");
					if($update)
					{
						/*$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Update Item";
						$logDetails = "Item Name: ".$itemName."(Serial No.: ".$valueId.") - is updated by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);*/ 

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