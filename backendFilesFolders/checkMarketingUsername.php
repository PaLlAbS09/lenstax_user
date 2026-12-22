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
		$username = $function->dataEncryption($_POST["username"]);
		if(mysqli_num_rows(mysqli_query($conn,"select * from user_maketing_table where username='".$username."'"))>0) 
		{
			echo "1";
		}
		else
		{
			echo "0";
		}
	}
?> 