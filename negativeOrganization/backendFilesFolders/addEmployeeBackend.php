<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{ 
		/* CRM DATABASE CONNECTION STARTS */
		$conn1 = mysqli_connect('localhost', 'lenstaxuser_testcrm_user', 'Q1w2e3r4@04231', 'lenstaxuser_testcrm_db');

		/* USER ROLE ARRAY */
	    $res = mysqli_query($conn1,"SELECT * FROM user_roles WHERE `role_id`='".$_SESSION['userDataLenstaxCrm']['user_role']."'");
	    $user_roles=array();
	    if($res)
	    {
	        while ($us_roles = mysqli_fetch_object($res))
	        {   
	            array_push($user_roles, $us_roles->module_id);
	        }
	    } 
	    $selectWalletHeader = mysqli_query($conn1,"select * from user_table where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
	    $rowWalletHeader = mysqli_fetch_array($selectWalletHeader);
	    /* USER ROLE ARRAY */ 

	    include "functionAnkush.php";
    	$function = new commonFunctionAnkush;

		if(in_array(12, $user_roles))
		{
			if(isset($_POST['contactUser']) && $_POST['contactUser']!="") 
			{
				$firstNameUser = mysqli_real_escape_string($conn1,str_replace("~","&",$_POST["firstNameUser"]));
		        $middleNameUser = mysqli_real_escape_string($conn1,str_replace("~","&",$_POST["middleNameUser"]));
		        $lastNameUser = mysqli_real_escape_string($conn1,str_replace("~","&",$_POST["lastNameUser"]));
		        $dobUser = $_POST["dobUser"];
		        $addressUser = mysqli_real_escape_string($conn1,$_POST["addressUser"]);
		        $pinCodeUser = $_POST["pinCodeUser"];
		        $username = $function->dataEncryption($_POST["username"]);
		        $passwordUser = $function->dataEncryption($_POST["passwordUser"]); 
		        $roleUser = $_POST['roleUser'];
		        $branchUser = $_POST['branchUser'];
		        $emailIdUser = $_POST["emailIdUser"];
		        $contactUser = $_POST["contactUser"];
		        $designationUser = $_POST["designationUser"]; 
				$descriptionUser = mysqli_real_escape_string($conn1,$_POST["descriptionUser"]);  
				$wallet = $_POST['walletUser'];
				
				$uploadFileName = $_FILES['profileImage']['name'];
				$uploadFileTmpName = $_FILES['profileImage']['tmp_name'];
				
				$insert = mysqli_query($conn1,"insert into user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."'");
				$customer_id = mysqli_insert_id($conn1);
				if($insert)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Add Employee";
					$logDetails = "Employee Id:".$customer_id." Employee name: ".$firstNameUser." ".$middleNameUser." ".$lastNameUser. "-added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
				}
				if($uploadFileName!="")
				{
					$kaboom = explode(".",$uploadFileName); 
					$ext = end($kaboom);
					$ext = strtolower($ext);
					if($ext=="jpeg" || $ext=="jpg" || $ext=="png") 
					{
						$path = "../userImage/";
						$user = $customer_id;
						$newFileName = $user.".".$ext;
						
						$upload = move_uploaded_file($uploadFileTmpName,$path.$newFileName);
						$target = $path.$newFileName;
						$newcopy = $path.$user."-profile.".$ext;
						$h = 200;
						$w = 200;
						$resize = $function->img_resize($target, $newcopy, $w, $h, $ext);
						$update = mysqli_query($conn1,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");
					}
				}
				if($customer_id>0)
				{
					$username = 'LT'.$customer_id; 
					$rand_password = mt_rand();
					
					$update = mysqli_query($conn1,"update agent_master set agent_user_id='".$username."',password='".$rand_password."' where agent_id='".$customer_id."'");
					$result = mysqli_query($conn1,"INSERT INTO `login_master`(`customer_id`, `username`, `password`,`status`) VALUES ('$customer_id','$username','$rand_password','ACTIVE')");

					// if($result)
					// {
					// 	echo '<script>alert("User Added Successfully.");location.href="../addEmployee";</script>';
					// }
					// else
					// {
					// 	echo '<script>alert("User Added But Error In Login Details.");location.href="../addEmployee";</script>';
					// }
				}
				// else
				// {
				// 	// echo '<script>alert("Error In User Add.");location.href="../addEmployee";</script>'; 
				// }
			}
			// else
			// {
			// 	// echo '<script>alert("Error In User Add. Please Add Contact Details.");location.href="../addEmployee";</script>';
			// }
		}
		mysqli_close($conn1);
		/* CRM DATABASE CONNECTION END */
		/* AGENT DATABASE CONNECTION STARTS */
		$conn2 = mysqli_connect('localhost', 'lenstaxuser_agent_crm_user', 'Q1w2e3r4@04231#34', 'lenstaxuser_agent_crm'); 

		if(in_array(12, $user_roles))
		{
			if(isset($_POST['contactUser']) && $_POST['contactUser']!="") 
			{
				$insert = mysqli_query($conn2,"insert into user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."'");
				if($uploadFileName!="")
				{
					$update = mysqli_query($conn2,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");					
				}
				if($customer_id>0)
				{
					$update = mysqli_query($conn2,"update agent_master set agent_user_id='".$username."',password='".$rand_password."' where agent_id='".$customer_id."'");
					$result = mysqli_query($conn2,"INSERT INTO `login_master`(`customer_id`, `username`, `password`,`status`) VALUES ('$customer_id','$username','$rand_password','ACTIVE')");

					if($result)
					{
						echo '<script>alert("User Added Successfully.");location.href="../addEmployee";</script>';
					}
					else
					{
						echo '<script>alert("User Added But Error In Login Details.");location.href="../addEmployee";</script>';
					}
				}
				else
				{
					echo '<script>alert("Error In User Add.");location.href="../addEmployee";</script>'; 
				}
			}
			else
			{
				echo '<script>alert("Error In User Add. Please Add Contact Details.");location.href="../addEmployee";</script>';
			}
		}
		mysqli_close($conn2);
		/* AGENT DATABASE CONNECTION END */
	}
?>