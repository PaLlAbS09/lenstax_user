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

		$hotLinkId = $_POST['hotLinkId'];
		$instructionDetails = mysqli_real_escape_string($conn,str_replace("~","&",$_POST['instructionDetails']));

		$insert = mysqli_query($conn,"update organization_hot_link_details set closed_remarks='".$instructionDetails."',closed_date='".date("Y-m-d")."',status='2' where id='".$hotLinkId."'");
		echo "update organization_hot_link_details set closed_remarks='".$instructionDetails."',closed_date='".date("Y-m-d")."',status='2' where id='".$hotLinkId."'";
		if($insert)
		{
			// echo "Status Updated Successfully.";
		}
		else
		{
			// echo "Error In Hot List Details Table.";
		}
	}
?> 