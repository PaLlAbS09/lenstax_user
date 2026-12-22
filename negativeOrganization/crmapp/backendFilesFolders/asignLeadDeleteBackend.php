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
		if(in_array(75, $user_roles) || in_array(76, $user_roles) || in_array(77, $user_roles) || in_array(81, $user_roles) || in_array(83, $user_roles))
		{
			$user = $_SESSION['userDataLenstaxCrm']['user_id']; 
			$id = $_POST['valueId'];
			$delete = mysqli_query($conn,"delete from lead where id='".$id."'"); 
			if($delete)
			{
				echo "Deleted Successfully...";
			}
			else
			{
				echo "Error In Database...";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?>