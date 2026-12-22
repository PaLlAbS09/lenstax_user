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
		if(in_array(78, $user_roles))
		{
	
			$assignToCondition = $_POST['assignToCondition'];
			$districtCondition = $_POST['districtCondition'];
			$natureOfBusiness = $_POST['natureOfBusiness'];
			
			if($districtCondition!="" && $natureOfBusiness!="")
			{
				$result = mysqli_query($conn,"select * from new_lead where assign_to='".$assignToCondition."' and district_id='".$districtCondition."' and occupation_details='".$natureOfBusiness."' and status in ('Pending','Process')");
				echo mysqli_num_rows($result);
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>  