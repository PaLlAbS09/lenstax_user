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

		$userId = $_POST['organizationDocuments']; 
		$documentRemarks = mysqli_real_escape_string($conn,$_POST['documentRemarks']);
		$filepath =  "../followupVoice/";
		
		$uploadDocumentName = $_FILES['documentFile']['name'];
		$uploadDocumentTmpName = $_FILES['documentFile']['tmp_name'];
		
		if($uploadDocumentName!="")
		{
			$kaboom = explode(".",$uploadDocumentName);
			$ext = end($kaboom);
			$ext = strtolower($ext);
			if($ext=="amr" || $ext=="wav" || $ext=="aac" || $ext=="mp3" || $ext=="mpeg" || $ext=="mp4")
			{
				$stamp = date("ymdhis");
				$newFileName = $userId.$stamp.$counter.".".$ext;
				
				$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);
				if($upload)
				{
					$insertServiceFile = mysqli_query($conn,"insert into organization_followup_file set organization_id='".$userId."',file_details='".$documentRemarks."',file_name='".$newFileName."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date='".date("Y-m-d H:i:saddFollowupDetails")."'");
					$counter++;
				}
			}
		}

		if($insertServiceFile)
		{
			$crmuserId = $_SESSION['userDataLenstaxCrm']['user_id'];
			$logType = "Insert Followup File";
			$logDetails = "Organization Id: ".$userId." File name: ".$newFileName." -added by: ".$crmuserId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
			
			echo "<script>alert('Successfully Submitted !!!');location.href='../addFollowupDetails'</script>";
		}
		else
		{
			echo "<script>alert('Error In Files !!!');location.href='../addFollowupDetails'</script>";
		}
	}
?> 