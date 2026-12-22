<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>"; 
	}
	else
	{
		include '../databaseConnection.php';
	
		$roleId = $function->dataDecryption($_POST['role_id']);
		$moduleIds = $_POST['module_ids'];
		
		$select = mysqli_query($conn,"select * from user_roles where role_id='".$roleId."'"); 
		if(mysqli_num_rows($select)>0)
		{
			$query = mysqli_query($conn,"DELETE FROM `user_roles` WHERE `role_id`='".$roleId."'");
		}
		foreach($moduleIds as $moduleId)
		{
			$query = mysqli_query($conn,"insert into user_roles set module_id='".$moduleId."',role_id='".$roleId."'");
		}
		
		if($query)
		{
			echo "<meta http-equiv='refresh' content='0;url=../../userRoleManagement?errMsg=Update Successfully&role=".$_POST['role_id']."'>";
		}
		else
		{
			echo "<meta http-equiv='refresh' content='0;url=../../userRoleManagement?errMsg=Database Error&role=".$_POST['role_id']."'>";
		} 
	}
?> 