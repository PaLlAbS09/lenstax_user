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
		if(in_array(13, $user_roles))
		{
			$userId = $function->dataDecryption($_POST['userId']);
			if(isset($_POST['contactUser']) && $_POST['contactUser']!="") 
			{
				$firstNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["firstNameUser"]));
		        $middleNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["middleNameUser"]));
		        $lastNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["lastNameUser"]));
		        $dobUser = $_POST["dobUser"];
		        $addressUser = mysqli_real_escape_string($conn,$_POST["addressUser"]);
		        $pinCodeUser = $_POST["pinCodeUser"];
		        $username = $function->dataEncryption($_POST["username"]);
		        $passwordUser = $function->dataEncryption($_POST["passwordUser"]);
		        $roleUser = $_POST['roleUser'];
		        $branchUser = $_POST['branchUser'];
		        $emailIdUser = $_POST["emailIdUser"];
		        $contactUser = $_POST["contactUser"];
		        $designationUser = $_POST["designationUser"];
		        $contactAltUser = $_POST["contactAltUser"]; 
				$descriptionUser = mysqli_real_escape_string($conn,$_POST["descriptionUser"]);
				$wallet = $_POST['walletUser'];
				
				$update = mysqli_query($conn,"update user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."' where user_id='".$userId."'");
				if($update)
				{
					$uploadFileName = $_FILES['profileImage']['name'];
					$uploadFileTmpName = $_FILES['profileImage']['tmp_name']; 
					
					if($uploadFileName!="")
					{
						$kaboom = explode(".",$uploadFileName);
						$ext = end($kaboom);
						$ext = strtolower($ext);
						if($ext=="jpeg" || $ext=="jpg" || $ext=="png")
						{
							$path = "../userImage/";
							$user = $userId;
							$newFileName = $user.".".$ext;
							
							$upload = move_uploaded_file($uploadFileTmpName,$path.$newFileName);
							$target = $path.$newFileName;
							$newcopy = $path.$user."-profile.".$ext;
							$h = 200;
							$w = 200;
							$resize = $function->img_resize($target, $newcopy, $w, $h, $ext);
							$update = mysqli_query($conn,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");
						}
					}
					$updatedBy = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Update Employee";
					$logDetails = "Employee Id: ".$userId." (".$firstNameUser." ".$middleNameUser." ".$lastNameUser.") - is updated by: ".$updatedBy;
					$logInsert = $function->insertLogDetails($updatedBy, $logType, $logDetails);

					echo '<script>alert("User Updated Successfully.");location.href="../editEmployee?value='.$_POST['userId'].'";</script>';
				}
				else
				{
					echo '<script>alert("Error In User Update.");location.href="../editEmployee?value='.$_POST['userId'].'";</script>';
				}
			}
			else
			{
				echo '<script>alert("Error In User Update. Contact Cannot leave blank.");location.href="../editEmployee?value='.$_POST['userId'].'";</script>';
			}
		}
	}
?>