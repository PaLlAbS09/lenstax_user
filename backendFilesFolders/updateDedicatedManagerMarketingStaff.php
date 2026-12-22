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
		
		$managerId = $_POST['managerId'];
		$staff_id = $_POST['staff_id'];
		
		// $select = mysqli_query($conn,"SELECT * FROM user_maketing_table where user_id='".$staff_id."'");
		// $row = mysqli_fetch_array($select);
		
		// $oldDedicatedManager = $row['parent_id'];
		
		// $insert = mysqli_query($conn,"insert into organization_dedicated_manager_change_history set organization_id='".$org_id."',old_dedicated_manager='".$oldDedicatedManager."',new_dedicated_manager='".$managerId."',modify_date_time='".date("Y-m-d H:i:s")."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		$cate = mysqli_query($conn,"update user_maketing_table set parent_id='".$managerId."' WHERE user_id='".$staff_id."'");
		echo $cate;
	}
?> 