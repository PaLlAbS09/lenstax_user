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
	
		$uploadVoiceName = $_FILES['uploadVoiceRecord']['name'];
		$uploadVoiceTmpName = $_FILES['uploadVoiceRecord']['tmp_name'];
		
		$uploadDocumentName1 = $_FILES['uploadDocument1']['name'];
		$uploadDocumentTmpName1 = $_FILES['uploadDocument1']['tmp_name'];
		$uploadDocumentName2 = $_FILES['uploadDocument2']['name'];
		$uploadDocumentTmpName2 = $_FILES['uploadDocument2']['tmp_name'];
		
		$statusSelect = $_POST['statusSelect'];
		$assignToExpert = $_POST['assignToExpert'];
		$id = $function->dataDecryption($_POST['leadId']);
		
		$uploadDetailsDocument1 =  "";
		$uploadDetailsDocument2 =  "";
		$uploadDetailsDocument1 =  mysqli_real_escape_string($conn, strip_tags($_POST['uploadDetailsDocument1']));
		$uploadDetailsDocument2 =  mysqli_real_escape_string($conn, strip_tags($_POST['uploadDetailsDocument2']));
		$leadRemarks =  mysqli_real_escape_string($conn, strip_tags($_POST['leadRemarks']));
		$newFileName = "";
		$newFileName1 = "";
		$newFileName2 = "";
		$acitvityDetails = "";
		
		$path = "./uploadRecord/";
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
		
		if($assignToExpert!="")
		{
			$update = mysqli_query($conn,"update new_lead set assign_expart='".$assignToExpert."',modify_on='".date('Y-m-d H:i:s')."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' where lead_id='".$id."'");
			$acitvityDetails = $acitvityDetails."Assign to Expert - ".$assignToExpert.".";
		}
		if($statusSelect!="")
		{
			$update = mysqli_query($conn,"update new_lead set status='".$statusSelect."',modify_on='".date('Y-m-d H:i:s')."',modify_by='".$_SESSION['userDataLenstaxCrm']['user_id']."' where lead_id='".$id."'");
			if($statusSelect=="Proceed To Customer")
			{
				$select = mysqli_query($conn,"select * from new_lead where lead_id='".$id."'");
				$row = mysqli_fetch_array($select);
				
				$insert = mysqli_query($conn,"insert into customer_master set first_name='".$row['first_name']."',middle_name='".$row['middle_name']."',last_name='".$row['last_name']."',address='".$row['address']."',email='".$row['email_id']."',mobile='".$row['contact']."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',create_on='".date("Y-m-d H:i:s")."'"); 
			}
			$acitvityDetails = $acitvityDetails."New status is - ".$statusSelect.".";
		}
		$insertServiceFile = mysqli_query($conn,"insert into new_lead_call_record set lead_id='".$id."',remarks='".$leadRemarks."',voice_record='".$newFileName."',file_details_1='".$uploadDetailsDocument1."',file_name_1='".$newFileName1."',file_details_2='".$uploadDetailsDocument2."',file_name_2='".$newFileName2."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date='".date("Y-m-d")."'");	
		
		if($insertServiceFile)
		{
			$acitvityDetails = $acitvityDetails."Updated By - ".$_SESSION['userDataLenstaxCrm']['user_id'];
			$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',lead_id='".$id."',acitvity_details='".$acitvityDetails."'");	
			if($insertAcivity)
			{
				echo "<script>alert('Follow-up Details Uploaded !!!');location.href='leadDetailsView?value=".$_POST['leadId']."'</script>";
			}
			else
			{
				echo "<script>alert('Error in activity table !!!');location.href='leadDetailsView?value=".$_POST['leadId']."'</script>";
			}
		}
		else
		{
			echo "<script>alert('Error in Call Record Table !!!');location.href='leadDetailsView?value=".$_POST['leadId']."'</script>";
		}
	}
?>