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
		if(in_array(12, $user_roles))
		{
			if(isset($_POST['contactUser']) && $_POST['contactUser']!="") 
			{
				$freelancer_id = $function->dataDecryption($_POST["value"]);
				$fullName = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["fullName"]));
		        $emailIdUser = $_POST["emailIdUser"];
		        $contactUser = $_POST["contactUser"];
		        $addressUser = mysqli_real_escape_string($conn,$_POST["addressUser"]);
		        $pinCodeUser = $_POST["pinCodeUser"];
		        $username = $function->dataEncryption($_POST['contactUser']);
				
				$uploadFileName = $_FILES['profileImage']['name'];
				$uploadFileTmpName = $_FILES['profileImage']['tmp_name'];
				
				$update = mysqli_query($conn,"update freelancer_details set freelancer_full_name='".$fullName."',address_details='".$addressUser."',pin_code='".$pinCodeUser."',contact='".$contactUser."',email_id='".$emailIdUser."',user_name='".$username."' where freelancer_id='".$freelancer_id."'");
				if($update)
				{
					if($uploadFileName!="")
					{
						$kaboom = explode(".",$uploadFileName);
						$ext = end($kaboom);
						$ext = strtolower($ext);
						if($ext=="jpeg" || $ext=="jpg" || $ext=="png") 
						{
							$path = "../freelancerImage/";
							$user = $freelancer_id;
							$newFileName = $user.".".$ext;
							
							$upload = move_uploaded_file($uploadFileTmpName,$path.$newFileName);
							$target = $path.$newFileName;
							$newcopy = $path.$user."-profile.".$ext;
							$h = 200;
							$w = 200;
							$resize = $function->img_resize($target, $newcopy, $w, $h, $ext);
							$update = mysqli_query($conn,"update freelancer_details set profile_image='".$user."-profile.".$ext."' where freelancer_id='".$freelancer_id."'");
						}
					}
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Update Freelancer";
					$logDetails = "Freelancer Id: ".$freelancer_id." (".$fullName.") - is updated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo '<script>alert("Freelancer Details Updated Successfully.");location.href="../editFreelancer?value='.$_POST["value"].'";</script>';
				}
				else
				{
					echo '<script>alert("Error In Freelancer Details Table.");location.href="../editFreelancer?value='.$_POST["value"].'";</script>';
				}
			}
			else
			{
				echo '<script>alert("Error In User Update. Please Enter Correct Contact Details.");location.href="../editFreelancer?value='.$_POST["value"].'";</script>';
			}
		}
	}
?> 