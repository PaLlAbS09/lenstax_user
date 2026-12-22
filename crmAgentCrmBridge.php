<?php 
	ob_start();
    session_start();
    include 'base/databaseConnection.php';
	
    $username=$function->dataDecryption($_GET['username']);
    $link = mysqli_query($conn, "SELECT * FROM `user_table` WHERE `user_id` = '$username'"); 
	if(mysqli_num_rows($link)>0)
	{
		$row = mysqli_fetch_array($link);
		if($row['status']=="ACTIVE")
		{
			$_SESSION['userDataLenstaxCrm'] = array();
			$_SESSION['userDataLenstaxCrm']['user_id'] = $row['user_id'];
			$_SESSION['userDataLenstaxCrm']['user_full_name'] = $row['first_name']." ".$row['last_name'];
			$_SESSION['userDataLenstaxCrm']['user_role'] = $row['user_roll'];
			
			echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=index'>"; 
		}
		else
		{
			echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login?errMsg=Your User ID Is Inactive. Please Contact With Your Admin.'>";
		}
	}
	else
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login?errMsg=Incorrect User Id And Password.'>";
	}
?> 