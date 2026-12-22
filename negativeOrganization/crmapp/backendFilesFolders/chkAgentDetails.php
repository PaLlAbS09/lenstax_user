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
    	if(in_array(52, $user_roles))
		{	
			$role = $_POST['role'];
			if($role=="userContact")
			{
				$chk = mysqli_query($conn,"select * from agent_details where contact='".$_POST['userContact']."'");
				if(mysqli_num_rows($chk)>0)
				{
					echo "1";
				}
				else
				{
					echo "0";
				}
			}
			else if($role=="userAdhaar")
			{
				$chk = mysqli_query($conn,"select * from agent_details where adhaar_number='".$_POST['userAdhaar']."'");
				if(mysqli_num_rows($chk)>0)
				{
					echo "1";
				}
				else
				{
					echo "0";
				}
			}
		}
	}
?>