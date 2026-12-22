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
		if(in_array(16, $user_roles))
		{
			$customerId = $function->dataDecryption($_POST['customerId']);
			if(isset($_POST['contactCustomer']) && $_POST['contactCustomer']!="") 
			{
				$firstNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["firstNameCustomer"]));
		        $middleNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["middleNameCustomer"]));
		        $lastNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["lastNameCustomer"]));
		        $addressCustomer = mysqli_real_escape_string($conn,$_POST["addressCustomer"]);
		        $subCityCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["subCityCustomer"]));
		        $passwordCustomer = $function->dataEncryption($_POST["passwordCustomer"]);
		        $districtCustomer = $_POST["districtCustomer"];
		        $stateCustomer = $_POST["stateCustomer"];
		        $pinCodeCustomer = $_POST["pinCodeCustomer"];
		        $emailIdCustomer = $_POST["emailIdCustomer"];
		        $contactCustomer = $_POST["contactCustomer"];
		        $contactAltCustomer = $_POST["contactAltCustomer"];
				$descriptionCustomer = mysqli_real_escape_string($conn,$_POST["descriptionCustomer"]); 
				
				$update = mysqli_query($conn,"update customer_master set first_name='".$firstNameCustomer."',middle_name='".$middleNameCustomer."',last_name='".$lastNameCustomer."',address='".$addressCustomer."',state='".$stateCustomer."',city='".$districtCustomer."',sub_city='".$subCityCustomer."',pin='".$pinCodeCustomer."',email='".$emailIdCustomer."',mobile='".$contactCustomer."',whatsapp='".$contactAltCustomer."',description_customer='".$descriptionCustomer."' where customer_id='".$customerId."'");
				$updateLoginDetails = mysqli_query($conn,"update customer_login_details set password='".$passwordCustomer."' where customer_id='".$customerId."'");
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
							$path = "../customerImage/";
							$user = $customerId;
							$newFileName = $user.".".$ext;
							
							$upload = move_uploaded_file($uploadFileTmpName,$path.$newFileName);
							$target = $path.$newFileName;
							$newcopy = $path.$user."-profile.".$ext;
							$h = 200;
							$w = 200;
							$resize = $function->img_resize($target, $newcopy, $w, $h, $ext);
							$update = mysqli_query($conn,"update customer_master set avatar_path='".$user."-profile.".$ext."' where customer_id='".$user."'");
						}
					}
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Update Customer";
					$logDetails = "Customer Id: ".$customerId." (".$firstNameCustomer." ".$middleNameCustomer." ".$lastNameCustomer.") - is updated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo '<script>alert("Customer Updated Successfully.");location.href="../editCustomer?value='.$_POST['customerId'].'";</script>';
				}
				else
				{
					echo '<script>alert("Error In Customer Update.");location.href="../editCustomer?value='.$_POST['customerId'].'";</script>';
				}
			}
			else
			{
				echo '<script>alert("Error In Customer Update. Contact Cannot leave blank.");location.href="../editCustomer?value='.$_POST['customerId'].'";</script>';
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}
	}
?>