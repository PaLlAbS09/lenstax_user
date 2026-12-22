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
    	if(in_array(32, $user_roles))
		{
			$orderId = $function->dataDecryption($_POST['value']); 
			$document_name = $_POST['document_name'];
			$filepath =  "../uploads/";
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
						$newFileName = $orderId.$stamp.$counter.".".$ext;;
						
						$upload = move_uploaded_file($uploadDocumentTmpName,$filepath.$newFileName);
						if($upload)
						{
							$insertServiceFile = mysqli_query($conn,"insert into service_files set log_id='".$orderId."',file_type='".$ext."',upl_file_name='".$newFileName."',upl_file_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upl_file_created_on='".$whenadded."',upl_file_created_for='For Customer',remarks='".$doc_name."'");
							$counter++;
						}
					}
				}
			}
			if($insertServiceFile)
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Service Document Upload";
				$logDetails = "Document Name: ".$newFileName."(For the Service Id: ".$orderId.") - is uploaded by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "<script>alert('Successfully Submitted !!!');location.href='../editService?value=".$_POST['value']."'</script>";
			}
			else
			{
				echo "<script>alert('Error In Files !!!');location.href='../editService?value=".$_POST['value']."'</script>";
			}
		}
	}
?> 