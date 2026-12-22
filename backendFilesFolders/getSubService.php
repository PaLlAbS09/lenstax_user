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
	
		echo '<option value="">Select Service</option>';
		$select_sub = mysqli_query($conn, "SELECT * FROM service_master WHERE service_group = '".$_POST['service_id']."' AND status='1' and id not in (select service_id from service_subscribe_log where organization_id='".$_POST['org']."' and status not in ('6'))");
		while($sub_row = mysqli_fetch_assoc($select_sub))
		{
			echo '<option value="'.$sub_row['id'].'">'.$sub_row['service_name'].'</option>';
		}
	}
?> 