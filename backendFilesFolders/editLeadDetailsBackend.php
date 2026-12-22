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
	 
		$leadId = $function->dataDecryption($_POST["leadId"]);
		$leadFirstName = mysqli_real_escape_string($conn, strip_tags($_POST["leadFirstName"]));
		$leadMiddleName = mysqli_real_escape_string($conn, strip_tags($_POST["leadMiddleName"]));
		$leadLastName = mysqli_real_escape_string($conn, strip_tags($_POST["leadLastName"]));
		$leadAddress = mysqli_real_escape_string($conn, strip_tags($_POST["leadAddress"]));
		$leadDistrict = mysqli_real_escape_string($conn, strip_tags($_POST["leadDistrict"]));
		$leadContact = mysqli_real_escape_string($conn, strip_tags($_POST["leadContact"]));
		$leadEmail = mysqli_real_escape_string($conn, strip_tags($_POST["leadEmail"]));
		$leadOccupation = mysqli_real_escape_string($conn, strip_tags($_POST["leadOccupation"]));
		$leadBusinessNature = mysqli_real_escape_string($conn, strip_tags($_POST["leadBusinessNature"]));
		$leadOrganisationType = mysqli_real_escape_string($conn, strip_tags($_POST["leadOrganisationType"]));
		$leadProductServiceQuery = mysqli_real_escape_string($conn, strip_tags($_POST["leadProductServiceQuery"]));
		$leadSubLocation = mysqli_real_escape_string($conn, strip_tags($_POST["leadSubLocation"]));
		$leadSource = mysqli_real_escape_string($conn, strip_tags($_POST["leadSource"]));
		
		$update = mysqli_query($conn,"update new_lead set first_name='".$leadFirstName."',middle_name='".$leadMiddleName."',last_name='".$leadLastName."',address='".$leadAddress."',district_id='".$leadDistrict."',contact='".$leadContact."',email_id='".$leadEmail."',occupation_details='".$leadOccupation."',sub_location_id='".$leadSubLocation."',lead_source_id='".$leadSource."',product_service_queries='".$leadProductServiceQuery."',nature_of_business='".$leadBusinessNature."',organisation_type='".$leadOrganisationType."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',modify_on='".$whenadded."' where lead_id='".$leadId."'");
		$acitvityDetails = "Lead ID ".$leadId." is Updated By ".$_SESSION['userDataLenstaxCrm']['user_id'];
		$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',acitvity_details='".$acitvityDetails."'");
		if($update)
		{
			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Update Lead";
			$logDetails = "Lead Id: ".$leadId." (".$leadFirstName." ".$leadMiddleName." ".$leadLastName.") - is updated by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			echo "<script>alert('Updated Successfully...');location.href='../leadDetailsView?value=".$_POST["leadId"]."';</script>";
		}
		else
		{
			echo "<script>alert('Error In Database...');location.href='../leadDetailsView?value=".$_POST["leadId"]."';</script>";
		}
	}
?>
