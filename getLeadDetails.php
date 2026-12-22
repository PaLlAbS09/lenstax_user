<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else
	{
		include 'base/databaseConnection.php';
		if(in_array(86, $user_roles))
		{
	
			$id = $_POST['id'];
			$selectDetails = mysqli_query($conn,"select * from new_lead where id='".$id."'");
			$rowDetails = mysqli_fetch_array($selectDetails);
			
			if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001" || $_SESSION['userDataLenstaxCrm']['user_id']=="1000027")
			{
				echo $rowDetails['status']."~".$rowDetails['assign_to']."~1~".$function->dataEncryption($id)."~".$rowDetails['remarks_asignee'];
			}
			else
			{
				echo $rowDetails['status']."~".$rowDetails['assign_to']."~0~".$function->dataEncryption($id)."~".$rowDetails['remarks_asignee'];
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>