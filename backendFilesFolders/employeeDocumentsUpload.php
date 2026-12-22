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
		if(in_array(12, $user_roles) || in_array(13, $user_roles))
		{
			$userId = $_POST['userDocuments']; 
			$document_name = $_POST['document_name'];
			$filepath =  "../employeeDocument/";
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
							$insertServiceFile = mysqli_query($conn,"insert into employee_file set user_id='".$userId."',file_details='".$doc_name."',file_name='".$newFileName."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date='".date("Y-m-d")."'");
							$counter++;
						}
					}
				}
			}
			if($insertServiceFile)
			{
				$uploadedBy = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Employee Document Upload";
				$logDetails = $doc_name." For the User Id: ".$userId." - is uploaded by: ".$uploadedBy;
				$logInsert = $function->insertLogDetails($uploadedBy, $logType, $logDetails);

				echo "<script>alert('Successfully Submitted !!!');location.href='../listEmployee'</script>";
			}
			else
			{
				echo "<script>alert('Error In Files !!!');location.href='../listEmployee'</script>";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../listEmployee'</script>";
		}
	}
?>