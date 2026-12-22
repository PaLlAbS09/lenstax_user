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
		if(in_array(78, $user_roles))
		{
	
			$assignTo = $_POST['assignToCondition'];
			$districtCondition = $_POST['districtCondition'];
			$natureOfBusiness = $_POST['natureOfBusiness'];
			$reassignToCondition = $_POST['reassignToCondition'];
			$numberLimit = $_POST['numberLimit'];
			$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
			$createdDate = date("Y-m-d")." ".date("H:i:s"); 
			
			if($assignTo!="" && $districtCondition!="" && $natureOfBusiness!="")
			{
				$query = mysqli_query($conn,"select * from new_lead where district_id='".$districtCondition."' and occupation_details='".$natureOfBusiness."' and assign_to='".$assignTo."' and status in ('Pending','Process')");
				if($numberLimit!="")
				{
					$numRows = mysqli_num_rows($query); 
					if($numRows>$numberLimit)
					{
						$query = mysqli_query($conn,"select * from new_lead where district_id='".$districtCondition."' and occupation_details='".$natureOfBusiness."' and assign_to='".$assignTo."' and status in ('Pending','Process') order by id asc limit 0,".$numberLimit);
					}
				}
				
				while($row = mysqli_fetch_array($query))
				{	
					$update = mysqli_query($conn,"update new_lead set assign_to='".$reassignToCondition."' where lead_id='".$row['lead_id']."'");
					$acitvityDetails = "Lead ID ".$row['lead_id']." is Reassigned From ".$assignTo." To ".$reassignToCondition." By ".$assignBy;
					$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$row['lead_id']."',acitvity_details='".$acitvityDetails."'");
				}
				if($update)
				{
					echo '<script>alert("Lead Assigned Successfully.");location.href="../reassignedLeadList";</script>';
				}
				else
				{
					echo '<script>alert("Error In Lead Assign.");location.href="../reassignedLeadList";</script>';
				}
			}
			else
			{
				echo '<script>alert("Provide Assignee, District, Occupation befor submit.");location.href="../reassignedLeadList";</script>';
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?>