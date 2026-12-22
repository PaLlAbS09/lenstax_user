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
		
		if($roleId=="updateDIN")
		{
			$directorName = $_POST['directorName'];
			$hotListId = $_POST['hotListId'];
			$dinNumber = $_POST['dinNumber'];

			$insert = mysqli_query($conn,"update organization_din_number_details set director_name='".$directorName."',din_number='".$dinNumber."' where id='".$hotListId."'");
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