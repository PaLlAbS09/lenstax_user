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
		$role = $_POST['role'];
		if($role=="getDistrict")
		{
			$state = mysqli_query($conn,"select * from district_details where state_id='".$_POST['selectState']."'");
			if(mysqli_num_rows($state)>0)
			{
				echo "<option value=''> Select District </option>";
				while($rowState = mysqli_fetch_array($state))
				{
					echo "<option value='".$rowState['district_id']."'>".$rowState['district_name']."</option>";
				}
			}
			else
			{
				echo "<option value=''>No District Available</option>";
			}
		}
		else if($role=="addNewSubLocation")
		{
			$selectState = $_POST['selectState'];
			$selectDistrict = $_POST['selectDistrict'];
			$subLocationName = $_POST['subLocationName'];
			$subLocationName = str_replace("~","&",$subLocationName);

			$subLocationName = mysqli_real_escape_string($conn,strtoupper($subLocationName));

			$chkDetails = mysqli_query($conn,"select * from sub_location_details where state_id='".$selectState."' and district_id='".$selectDistrict."' and sub_location_name='".$subLocationName."'");
			if(mysqli_num_rows($chkDetails)==0)
			{
				$insert = mysqli_query($conn,"insert into sub_location_details set state_id='".$selectState."',district_id='".$selectDistrict."',sub_location_name='".$subLocationName."'");
				$id = mysqli_insert_id($conn);
				if($insert)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Add New Sub Location";
					$logDetails = "Sub Location id: ".$id." Sub Location Name: ".$subLocationName." under the State Id: ".$selectState." and District Id: ".$selectDistrict." -is added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo 1;
				}
				else
				{
					echo 0;
				}
			}
			else
			{
				echo 2;
			}
		}
		else if($role=="editSubLocation")
		{
			$valueIdSubLocation = $function->dataDecryption($_POST['subLocationId']);
			$selectState = $_POST['selectState'];
			$selectDistrict = $_POST['selectDistrict'];
			$subLocationName = $_POST['subLocationName'];
			$subLocationName = str_replace("~","&",$subLocationName);

			$subLocationName = mysqli_real_escape_string($conn,strtoupper($subLocationName));
			$chkDetails = mysqli_query($conn,"select * from sub_location_details where state_id='".$selectState."' and district_id='".$selectDistrict."' and sub_location_name='".$subLocationName."' and sub_location_id not in ('".$valueIdSubLocation."')");
			if(mysqli_num_rows($chkDetails)==0)
			{
				$update = mysqli_query($conn,"update sub_location_details set state_id='".$selectState."',district_id='".$selectDistrict."',sub_location_name='".$subLocationName."' where sub_location_id='".$valueIdSubLocation."'");
				if($update)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Update Sub Location";
					$logDetails = "Sub Location id: ".$valueIdSubLocation." Sub Location Name: ".$subLocationName." under the State Id: ".$selectState." and District Id: ".$selectDistrict." -is updated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo 1;
				}
				else
				{
					echo 0;
				}
			}
			else
			{
				echo 2;
			}
		}
		else
		{
			echo 3;
		}
	}
?>