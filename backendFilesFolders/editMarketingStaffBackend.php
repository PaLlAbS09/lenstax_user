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
		$userId = $function->dataDecryption($_POST['userId']);
		
	 	$selectDM = $_POST["selectDM"];
	 	$fullNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["fullNameUser"]));    
        $addressUser = mysqli_real_escape_string($conn,$_POST["addressUser"]);
        $username = $function->dataEncryption($_POST["username"]);
        $passwordUser = $function->dataEncryption($_POST["passwordUser"]);
        $branchUser = $_POST['branchUser'];
        $emailIdUser = $_POST["emailIdUser"];
        $contactUser = $_POST["contactUser"];
        $altcontactUser = $_POST["alternatenoUser"]; 
        $onlinePayUser = $_POST['onlinePayUser'];

        $uploadFileName = $_FILES['profileImage']['name'];
		$uploadFileTmpName = $_FILES['profileImage']['tmp_name'];   

	   	if(isset($_POST['contactUser']) && $_POST['contactUser']!="")  
		{
			$update = mysqli_query($conn,"update user_maketing_table set parent_id='".$selectDM."',full_name='".$fullNameUser."',address='".$addressUser."',user_name='".$username."',password='".$passwordUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',alt_mobile='".$altcontactUser."',online_payment_number='".$onlinePayUser."',updated_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',updated_date_time='".date('Y-m-d H:i:s')."' where user_id='".$userId."'");
			if($update)
			{
				$updateQueryLogin = mysqli_query($conn,"update marketing_staff_login_details set user_name='".$username."',password='".$passwordUser."' where user_id='".$userId."'");
				
				if($uploadFileName!="")
				{
					$kaboom = explode(".",$uploadFileName); 
					$ext = end($kaboom);
					$ext = strtolower($ext);
					if($ext=="jpeg" || $ext=="jpg" || $ext=="png")  
					{
						$path = "../marketingUserImage/";
						$user = $userId;
						$newFileName = $user.".".$ext;
						
						$upload = move_uploaded_file($uploadFileTmpName,$path.$newFileName);  
						$target = $path.$newFileName;
						$h = 200;
						$w = 200;
						$resize = $function->img_resize($target, $newFileName, $w, $h, $ext);
						$update = mysqli_query($conn,"update user_maketing_table set image_file='".$newFileName."',updated_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',updated_date_time='".date('Y-m-d H:i:s')."' where user_id='".$userId."'");
					}
				}
				echo '<script>alert("User Updated Successfully.");location.href="../editMarketingStaff?value='.$_POST['userId'].'";</script>';			
			}
			else
			{
				echo '<script>alert("Error In User Update.");location.href="../editMarketingStaff?value='.$_POST['userId'].'";</script>';
			}
		}
		else
		{
			echo '<script>alert("Error In User Add. Please Add Contact Details.");location.href="../editMarketingStaff?value='.$_POST['userId'].'";</script>'; 
		}
	}
?>