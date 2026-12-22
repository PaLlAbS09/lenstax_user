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

		$organizationId = $function->dataDecryption($_POST['organizationId']);  
		$directorNames = $_POST['directorName']; 
		$dinNumbers = $_POST['dinNumber'];

		$insert = mysqli_query($conn,"insert into organization_din_number_details set organization_id='".$organizationId."',director_name='".$directorNames."',din_number='".$dinNumbers."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date='".date("Y-m-d")."'");
		if($insert)
		{
			echo "1";
		}
		else
		{
			echo "0";
		}

		// foreach ($directorNames as $key=>$directorName)
		// {
		// 	$insert = mysqli_query($conn,"insert into organization_din_number_details organization_id='".$organizationId."',director_name='".$directorNames."',din_number='".$dinNumbers."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date='".date("Y-m-d")."'");
		// 	if($insert)
		// 	{
		// 		echo "<script>alert('Successfully Submitted !!!');location.href='../manageOrganization?activeTab=information&value=".$_POST['organizationId']."'</script>";
		// 	}
		// 	else
		// 	{
		// 		echo "<script>alert('Error In Files !!!');location.href='../manageOrganization?activeTab=information&value=".$_POST['organizationId']."'</script>";
		// 	}
		// }
	}
?> 