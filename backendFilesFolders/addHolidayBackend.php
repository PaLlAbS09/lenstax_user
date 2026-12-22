<?php
	ob_start();
	session_start();
	include '../base/databaseConnection.php';
    if(isset($_SESSION['userDataLenstaxCrm']['user_id']) && $_SESSION['userDataLenstaxCrm']['user_id']!="")  
    {
    	if(in_array(129, $user_roles))
		{
			$role = $_POST['role'];
			
			if($role=="itemAdd")
			{ 
				$itemName = strtoupper($_POST['itemName']);
				$itemName = str_replace("~","&",$itemName);
				$itemName = mysqli_real_escape_string($conn,$itemName);
				$itemDateTime = $_POST['itemDateTime'];

				$year = date("Y", strtotime($itemDateTime));

				$numRows = mysqli_query($conn,"select * from master_holiday_list where holiday_name='".$itemName."' and  YEAR(holiday_date)='".$year."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into master_holiday_list set holiday_name='".$itemName."',holiday_date='".$itemDateTime."'");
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
			else if($role=="itemUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$itemName = strtoupper($_POST['itemName']);
				$itemName = str_replace("~","&",$itemName);
				$itemName = mysqli_real_escape_string($conn,$itemName);
				$itemDateTime = $_POST['itemDateTime'];

				$numRows = mysqli_query($conn,"select * from master_holiday_list where holiday_name='".$itemName."' and holiday_date='".$itemDateTime."' and id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update master_holiday_list set holiday_name='".$itemName."',holiday_date='".$itemDateTime."' where id='".$valueId."'");
					if($update)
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
	}
?>