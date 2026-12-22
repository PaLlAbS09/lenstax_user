<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{
		include '../base/databaseConnection.php';
		$state = mysqli_query($conn,"select * from organization_master where dedicated_manager='".$_POST['selectEmployee']."' and status='1'");  
		if(mysqli_num_rows($state)>0)
		{
			echo "<option value=''>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Organization </option>";
			while($rowState = mysqli_fetch_array($state))
			{
				$selectCustomer = mysqli_query($conn,"select * from customer_master where customer_id='".$rowState['customer_id']."'");
				$rowCustomer = mysqli_fetch_array($selectCustomer);
				echo "<option value='".$rowState['organization_id']."'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$rowState['organization_id']." - ".$rowState['organization_name']." ( ".$rowCustomer['first_name']." ".$rowCustomer['middle_name']." ".$rowCustomer['last_name']." )</option>";
			}
		}
		else
		{
			echo "<option value=''>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No Organization Available</option>"; 
		}
	}
?>