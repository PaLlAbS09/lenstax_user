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
	
		$pinCodeNumber = mysqli_real_escape_string($conn,$_POST['pinCodeNumber']);
		$locationName = mysqli_real_escape_string($conn,$_POST['locationName']);

		$slug = "";
		$slug = str_replace(" ","-",$locationName);
		$slug = strtolower($slug);
		$pageUrl = mysqli_real_escape_string($conn,$_POST['pageUrl']);
		$pageName = mysqli_real_escape_string($conn,$_POST['pageName']);
		$pageTitle = mysqli_real_escape_string($conn,$_POST['pageTitle']);
		$pageKeyword = mysqli_real_escape_string($conn,$_POST['pageKeyword']);
		$pageDescription = mysqli_real_escape_string($conn,$_POST['pageDescription']);
		$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
		$createdDate = date("Y-m-d");
		
		$insert = mysqli_query($conn,"insert into pincode_location_page_details set pincode_number='".$pinCodeNumber."',location_name='".$locationName."',slug='".$slug."',page_name='".$pageName."',page_url='".$pageUrl."',page_title='".$pageTitle."',page_keywords='".$pageKeyword."',page_description='".$pageDescription."',created_on='".$createdDate."'");
		if($insert)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Insert Pincode Location";
			$logDetails = "Pincode Number: ".$pinCodeNumber." Location name: ".$locationName." -added by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			echo '<script>alert("Page Added Successfully.");location.href="../addLocationPincodePage";</script>';
		}
		else
		{
			echo '<script>alert("Error In Page Add.");location.href="../addLocationPincodePage";</script>';
		}
	}
?>