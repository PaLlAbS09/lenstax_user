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
				$fullName = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["fullName"]));
		        $emailIdUser = $_POST["emailIdUser"];
		        $contactUser = $_POST["contactUser"];
		        $addressUser = mysqli_real_escape_string($conn,$_POST["addressUser"]);
		        $pinCodeUser = $_POST["pinCodeUser"];
		        $username = $function->dataEncryption($_POST['contactUser']);
		        $passwordUser = $function->dataEncryption("LT1234");
				
				$uploadFileName = $_FILES['profileImage']['name'];
				$uploadFileTmpName = $_FILES['profileImage']['tmp_name']; 

				$selectQuery = mysqli_query($conn,"select * from counter where id='1'");
				$fetchValue = mysqli_fetch_array($selectQuery);
				$freelancerId = $fetchValue['freelancer_id'];
				$freelancerId++;
				
				$zero="";
				if($freelancerId<10){$zero="0000";}
				else if($freelancerId<100 && $freelancerId>9){$zero="000";} 
				else if($freelancerId<1000 && $freelancerId>99){$zero="00";}
				else if($freelancerId<10000 && $freelancerId>999){$zero="0";}
				else if($freelancerId<100000 && $freelancerId>9999){$zero="";}
				
				$freelancer_id = "1".$zero.$freelancerId;
				
				$insert = mysqli_query($conn,"insert into freelancer_details set freelancer_id='".$freelancer_id."',freelancer_full_name='".$fullName."',address_details='".$addressUser."',pin_code='".$pinCodeUser."',contact='".$contactUser."',email_id='".$emailIdUser."',user_name='".$username."',password='".$passwordUser."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date='".date("Y-m-d")."',status='1'");
				if($insert)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Insert Freelancer";
					$logDetails = "Freelancer Id: ".$freelancer_id." Freelancer name: ".$fullName." -added by: ".$userId; 
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails); 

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
					$update = mysqli_query($conn,"update counter set freelancer_id='".$freelancerId."' where id='1'");
					echo '<script>alert("Freelancer Details Uploaded Successfully.");location.href="../addFreelancer";</script>';
				}
				else
				{
					echo '<script>alert("Error In Freelancer Details Table.");location.href="../addFreelancer";</script>';
				}
			}
			else
			{
				echo '<script>alert("Error In User Add. Please Add Contact Details.");location.href="../addFreelancer";</script>';
			}
		}
	}
?>