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
	
		$userId = $_POST['userDocuments']; 
		$document_name = $_POST['document_name'];
		$filepath =  "../customerDocument/";
		$counter = 1; 
		foreach ($document_name as $key => $doc_name)
		{
			$uploadDocumentName = $_FILES['document']['name'][$key];
			$uploadDocumentTmpName = $_FILES['document']['tmp_name'][$key];
			
			if($uploadDocumentName!="")
			{
				$kaboom = explode(".",$uploadDocumentName);
				$ext = end($kaboom);
				$ext = strtolower($ext);
				if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf" || $ext=="docx" || $ext=="csv" || $ext=="xlsx" || $ext=="xls")
				{
					$stamp = date("ymdhis");
					$newFileName = $userId.$stamp.$counter.".".$ext;
					
					$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);
					if($upload)
					{
						$insertServiceFile = mysqli_query($conn,"insert into user_file set user_id='".$userId."',file_details='".$doc_name."',file_name='".$newFileName."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date='".date("Y-m-d")."'");
						$id = mysqli_insert_id($conn);
						$counter++;
					}
				}
			}
		}
		if($insertServiceFile)
		{
			$uploadById = $_SESSION['userDataLenstaxCrm']['user_id']; 
			$logType = "Deactivation of Agent";
			$logDetails = "New File Name: ".$newFileName."(Id: ".$id.") for the User Id: ".$userId." -is uploaded by: ".$uploadById;
			$logInsert = $function->insertLogDetails($uploadById, $logType, $logDetails);

			echo "<script>alert('Successfully Submitted !!!');location.href='../userList'</script>";
		}
		else
		{
			echo "<script>alert('Error In Files !!!');location.href='../userList'</script>";
		}
	}
?> 