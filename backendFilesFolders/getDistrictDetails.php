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
		$state = mysqli_query($conn,"select * from district_details where state_id='".$_POST['stateCustomer']."'");  
		if(mysqli_num_rows($state)>0)
		{
			echo "<option value=''>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select District </option>";
			while($rowState = mysqli_fetch_array($state))
			{
				echo "<option value='".$rowState['district_id']."'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$rowState['district_name']."</option>"; 
			}
		}
		else
		{
			echo "<option value=''>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;No District Available</option>"; 
		}
	}
?> 