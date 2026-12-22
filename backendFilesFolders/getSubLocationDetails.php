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
		$state = mysqli_query($conn,"select * from sub_location_details where district_id='".$_POST['leadDistrict']."'");
		if(mysqli_num_rows($state)>0)
		{
			echo "<option value=''>Select Sub Location </option>";
			while($rowState = mysqli_fetch_array($state))
			{
				echo "<option value='".$rowState['sub_location_id']."'>".$rowState['sub_location_name']."</option>";
			}
		}
		else
		{
			echo "<option value=''>No Sub Location Available</option>";
		}
	}
?> 