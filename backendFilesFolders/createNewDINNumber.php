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
		
		$roleId = $_POST['roleId'];
		
		if($roleId=="addDIN")
		{
			$directorName = $_POST['directorName'];
			$orgId = $_POST['org_id'];
			$dinNumber = $_POST['dinNumber'];

			$insert = mysqli_query($conn,"insert into organization_din_number_details set organization_id='".$orgId."',director_name='".$directorName."',din_number='".$dinNumber."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date='".date("Y-m-d")."'");
			if($insert)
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
			echo "2";
		}
	}
?> 