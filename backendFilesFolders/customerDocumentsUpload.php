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
		if(in_array(15, $user_roles) || in_array(16, $user_roles))
		{
			$userId = $_POST['customerDocuments']; 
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
							$insertServiceFile = mysqli_query($conn,"insert into customer_file set customer_id='".$userId."',file_details='".$doc_name."',file_name='".$newFileName."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date='".date("Y-m-d")."'");
							$id = mysql_insert_id($conn);
							$counter++;

							if($insertServiceFile)
							{
								$upload_by = $_SESSION['userDataLenstaxCrm']['user_id'];
								$logType = "Customer Document Upload";
								$logDetails = "New Document: ".$newFileName."(".$id.") - is uploaded for Customer Id: ".$userId." by: ".$upload_by;
								$logInsert = $function->insertLogDetails($upload_by, $logType, $logDetails);
							}
						}
					}
				}
			}
			if($insertServiceFile)
			{
				echo "<script>alert('Successfully Submitted !!!');location.href='../listCustomer'</script>";
			}
			else
			{
				echo "<script>alert('Error In Files !!!');location.href='../listCustomer'</script>";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../listCustomer'</script>";
		}
	}
?>