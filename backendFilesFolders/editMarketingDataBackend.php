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
		$leadId = $function->dataDecryption($_POST['leadId']);
		
	 	$customerName = $_POST['customerName'];
		$businessName = $_POST['businessName'];
		$proprietorName = $_POST['proprietorName'];
		$businessNature = $_POST['businessNature'];
		$location = $_POST['location'];
		$address = $_POST['address'];
		$contact = $_POST['contact'];
		$altcontact = $_POST['altcontact'];
		$whatsapp = $_POST['whatsapp'];
		$itFile = $_POST['itFile'];
		$gst = $_POST['gst'];
		$existingLoan = $_POST['existingLoan'];
		$interestToIncrease = $_POST['interestToIncrease'];
		$howMuchIncrease = $_POST['howMuchIncrease'];
		$interestToTakeLoan = $_POST['interestToTakeLoan'];
		$interestToBuyBigVehicle = $_POST['interestToBuyBigVehicle'];
		$interestToBuyOldVehicle = $_POST['interestToBuyOldVehicle'];
		$knowAboutLenstax = $_POST['knowAboutLenstax'];
		$knowAboutLendingLap = $_POST['knowAboutLendingLap'];
		$knowAboutChakkabazar = $_POST['knowAboutChakkabazar'];
		$interestInProductServices = $_POST['interestInProductServices']; 
		$customerRating = $_POST['customerRating'];
		$statusSelect = $_POST['statusSelect'];
		$remarks = $_POST['remarks'];
		$assignTo = $_POST['assignTo'];
		$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
		$userid = $_SESSION['userDataLenstaxCrm']['user_id'];
		$dayNeedToCall = $_POST['dayNeedToCall'];
		$scheduleForAppointment = $_POST['scheduleForAppointment'];

		$uploadVoiceName = $_FILES['uploadVoiceRecord']['name'];
		$uploadVoiceTmpName = $_FILES['uploadVoiceRecord']['tmp_name'];
		
		$uploadDocumentName1 = $_FILES['uploadDocument1']['name'];
		$uploadDocumentTmpName1 = $_FILES['uploadDocument1']['tmp_name'];  
		$uploadDocumentName2 = $_FILES['uploadDocument2']['name'];
		$uploadDocumentTmpName2 = $_FILES['uploadDocument2']['tmp_name'];

		$uploadDetailsDocument1 =  mysqli_real_escape_string($conn, strip_tags($_POST['uploadDetailsDocument1']));
		$uploadDetailsDocument2 =  mysqli_real_escape_string($conn, strip_tags($_POST['uploadDetailsDocument2']));

	   	$update = mysqli_query($conn,"update marketing_details_data set customer_name='".$customerName."',business_name='".$businessName."',proprietor_name='".$proprietorName."',business_nature='".$businessNature."',main_location_id='".$location."',address='".$address."',mobile='".$contact."',alt_mobile='".$altcontact."',whatsapp='".$whatsapp."',it_file='".$itFile."',gst_file='".$gst."',existing_loan='".$existingLoan."',interest_to_increase='".$interestToIncrease."',how_much_increase='".$howMuchIncrease."',interested_to_take_loan='".$interestToTakeLoan."',interested_in_big_vehicle='".$interestToBuyBigVehicle."',interested_in_old_vehicle='".$interestToBuyOldVehicle."',known_about_lenstax='".$knowAboutLenstax."',known_about_lendinglap='".$knowAboutLendingLap."',known_about_chakkabazar='".$knowAboutChakkabazar."',interested_for_service_product='".$interestInProductServices."',status='".$statusSelect."',updated_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',updated_date_time='".date('Y-m-d H:i:s')."' where id='".$leadId."'");
		
		if($dayNeedToCall!=NULL)
		{
			$updateDaytoCall = mysqli_query($conn,"update marketing_details_data set day_need_to_call='".$dayNeedToCall."' where id='".$leadId."'");
			$acitvityDetails = "On ".$dayNeedToCall." Need to Call Set by - ".$userid."."; 
		}
		if($scheduleForAppointment!=NULL) 
		{
			$updateDaytoCall = mysqli_query($conn,"update marketing_details_data set schedule_for_appointment='".$scheduleForAppointment."' where id='".$leadId."'");
			$acitvityDetails = "On ".$dayNeedToCall." Scheduled for Appointment Set by - ".$userid."."; 
		}

		if($assignTo!=NULL)
		{
			$updateExpert = mysqli_query($conn,"update marketing_details_data set assign_expert='".$assignTo."',assigned_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',assigned_date_time='".date('Y-m-d H:i:s')."' where id='".$leadId."'");
			$insertExpert = mysqli_query($conn,"insert into marketing_expert_log_table set lead_id='".$leadId."',assign_expert='".$assignTo."',assigned_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',assigned_date_time='".date('Y-m-d H:i:s')."'");
			$acitvityDetails = "Expert Assign To ".$assignTo." By ".$userid."."; 
		}

	   	if($statusSelect='2')
	   	{
	   		// $delete = mysqli_query($conn,"delete from marketing_details_data where id='".$leadId."'");
	   		$insertData = mysqli_query($conn,"insert into marketing_details_negative_wrong_data set id='".$leadId."', customer_name='".$customerName."',business_name='".$businessName."',proprietor_name='".$proprietorName."',business_nature='".$businessNature."',main_location_id='".$location."',address='".$address."',mobile='".$contact."',alt_mobile='".$altcontact."',whatsapp='".$whatsapp."',it_file='".$itFile."',gst_file='".$gst."',existing_loan='".$existingLoan."',interest_to_increase='".$interestToIncrease."',how_much_increase='".$howMuchIncrease."',interested_to_take_loan='".$interestToTakeLoan."',interested_in_big_vehicle='".$interestToBuyBigVehicle."',interested_in_old_vehicle='".$interestToBuyOldVehicle."',known_about_lenstax='".$knowAboutLenstax."',known_about_lendinglap='".$knowAboutLendingLap."',known_about_chakkabazar='".$knowAboutChakkabazar."',interested_for_service_product='".$interestInProductServices."',status='".$statusSelect."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date_time='".date('Y-m-d H:i:s')."'");
	   	}
		
		$path = "../uploadMarketingRecord/";
		$stamp = date("ymdhis");
		if($uploadVoiceName!="") 
		{
			$kaboom = explode(".",$uploadVoiceName); 
			$ext = end($kaboom);
			$ext = strtolower($ext);
			if($ext=="amr" || $ext=="wav" || $ext=="aac" || $ext=="mp3" || $ext=="mpeg" || $ext=="mp4")
			{
				$newFileName = $stamp."R.".$ext;			
				$upload = move_uploaded_file($uploadVoiceTmpName,$path.$newFileName);
			}
			$acitvityDetails = "Upload new call record."; 
		} 
		
		if($uploadDocumentName1!="")
		{
			$kaboom1 = explode(".",$uploadDocumentName1);
			$ext1 = end($kaboom1);
			$ext1 = strtolower($ext1);
			if($ext1=="jpg" || $ext1=="jpeg" || $ext1=="png" || $ext1=="pdf" || $ext1=="docx") 
			{
				$newFileName1 = $stamp.$id."D1.".$ext1;			
				$upload1 = move_uploaded_file($uploadDocumentTmpName1,$path.$newFileName1);
			}
			$acitvityDetails = $acitvityDetails."Upload new document - ".$uploadDetailsDocument1."."; 
		}
		
		if($uploadDocumentName2!="")
		{
			$kaboom2 = explode(".",$uploadDocumentName2); 
			$ext2 = end($kaboom2);
			$ext2 = strtolower($ext2);
			if($ext2=="jpg" || $ext2=="jpeg" || $ext2=="png" || $ext2=="pdf" || $ext2=="docx")
			{
				$newFileName2 = $stamp.$id."D2.".$ext2;			
				$upload2 = move_uploaded_file($uploadDocumentTmpName2,$path.$newFileName2);
			}
			$acitvityDetails = $acitvityDetails."Upload another new document - ".$uploadDetailsDocument2."."; 
		}
		$insertServiceFile = mysqli_query($conn,"insert into marketing_lead_followup set lead_id='".$leadId."',remarks='".$remarks."',voice_record='".$newFileName."',file_details_1='".$uploadDetailsDocument1."',file_name_1='".$newFileName1."',file_details_2='".$uploadDetailsDocument2."',file_name_2='".$newFileName2."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date_time='".date("Y-m-d H:i:s")."'");	
		if($insertServiceFile)
		{
			$updatedBy = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Upload Document For Marketing Data";
			$logDetails = $acitvityDetails." - is updated by: ".$updatedBy;
			$logInsert = $function->insertLogDetails($updatedBy, $logType, $logDetails); 
		}				
		
		if($update)
		{
			$updatedBy = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Update Marketing Data";
			$logDetails = "Marketing Lead Id: ".$leadId." - is updated by: ".$updatedBy;
			$logInsert = $function->insertLogDetails($updatedBy, $logType, $logDetails); 

			echo '<script>alert("Data Updated Successfully.");location.href="../viewMarketingData?value='.$_POST['leadId'].'";</script>';			
		}
		else
		{
			echo '<script>alert("Error In Data Update.");location.href="../viewMarketingData?value='.$_POST['leadId'].'";</script>';
		}
	}
?>