<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")   
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else
	{
		include '../base/databaseConnection.php';

		$salaryStatus = $_POST['status']; 
		$userId = $_POST['userId'];  
		$incentive = $_POST['incentive']; 
		
		if($salaryStatus=="lockSalary")
		{
			$insertSalary = mysqli_query($conn,"insert into ems_marketing_incentive_details set user_id='".$userId."',total_incentive='".$incentive."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date_time='".date('Y-m-d H:i:s')."',status='1'");
			if($incentive!=0.00)
			{
				$updateIncentiveStatus = mysqli_query($conn, "update marketing_incentive_table set incentive_taken='1',incentive_lock_date_time='".date('Y-m-d H:i:s')."' where employee_id='".$userId."' and incentive_taken='0'"); 
			}
			if($insertSalary)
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
			echo "3";
		}
	}
?>