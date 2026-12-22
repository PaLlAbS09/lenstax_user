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
		$function = new commonFunctionAnkush; 

		if(in_array(98, $user_roles) || in_array(99, $user_roles))
		{

			$uploadFileName = $_FILES['image']['name'];
			$uploadFileTmpName = $_FILES['image']['tmp_name']; 
			if($uploadFileName!="")
			{
				$kaboom = explode(".",$uploadFileName);
				$ext = end($kaboom);
				$ext = strtolower($ext);
				if($ext=="jpeg" || $ext=="jpg" || $ext=="png")
				{
					$path = "../Advertisement/";
					$newFileName = rand(1000,9999).".".$ext; 
					
					$upload = move_uploaded_file($uploadFileTmpName,$path.$newFileName);
					$target = $path.$newFileName;
					$newcopy = $target;
					$h = 600;
					$w = 1000;
					$resize = $function->img_resize($target, $newcopy, $w, $h, $ext);
					$insert = mysqli_query($conn,"insert into advertisement_master set image_name='".$newFileName."',path='".$path."'");
					$imageId = mysqli_insert_id($conn);

					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
						$logType = "Add New Advertisement";
						$logDetails = "New Advertisement Id: ".$imageId." - is added by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
					}
				}
				echo '<script>alert("Image Uploaded Successfully..");location.href="../advertisementManagement";</script>';
			}
			else
			{
				echo '<script>alert("Image Cannot Upload..");location.href="../advertisementManagement";</script>';
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		} 
	}
?>