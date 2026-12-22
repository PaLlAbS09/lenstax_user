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

		$selectEmployee = $_POST['selectEmployee'];
		$selectOrganization = $_POST['selectOrganization'];
		$hotLinkDate = $_POST['hotLinkDate'];
		$instructionDetails = mysqli_real_escape_string($conn,str_replace("~","&",$_POST['instructionDetails']));

		$insert = mysqli_query($conn,"insert into organization_hot_link_details set assign_to='".$selectEmployee."',organization_id='".$selectOrganization."',instruction_details='".$instructionDetails."',dead_line_date='".$hotLinkDate."',assign_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',assign_date='".date("Y-m-d")."'");
		if($insert)
		{
			echo "Instruction Added Successfully.";
		}
		else
		{
			echo "Error In Hot List Table.";
		}
	}
?>  