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
		include '../base/databaseConnection.php';

    	$firstNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["firstNameUser"])); 
        $middleNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["middleNameUser"]));
        $lastNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["lastNameUser"]));
        $dobUser = $_POST["dobUser"];
        $addressUser = mysqli_real_escape_string($conn,$_POST["addressUser"]);
        $pinCodeUser = $_POST["pinCodeUser"];
        $username = $function->dataEncryption($_POST["username"]);
        $passwordUser = $function->dataEncryption($_POST["passwordUser"]); 
		$upiIdUser = $_POST['upiIdUser'];
        $roleUser = $_POST['roleUser'];
        $branchUser = $_POST['branchUser'];
        $emailIdUser = $_POST["emailIdUser"];
        $contactUser = $_POST["contactUser"];
        $designationUser = $_POST["designationUser"]; 
		$descriptionUser = mysqli_real_escape_string($conn,$_POST["descriptionUser"]);
		$wallet = $_POST['walletUser'];
	 	$selectSalaryBank = $_POST["selectSalaryBank"];
        $basicAmount = $_POST["basicAmount"];
        $bankName = $_POST["bankName"];
        $branchName = $_POST["branchName"];
        $accountNumber = $_POST["accountNumber"];
        $ifscCode = $_POST["ifscCode"];
        $userGender = $_POST["userGender"];

        $fullName = $firstNameUser." ".$middleNameUser." ".$lastNameUser;
        $address = $addressUser." ".$pinCodeUser;

        $cahkkabazarUsername = $function->dataEncryption($contactUser);
        $cahkkabazarPasswordUser = $function->dataEncryption("123456");
		
		$uploadFileName = isset($_FILES['profileImage']['name']) ? $_FILES['profileImage']['name'] : "";
		$uploadFileTmpName = isset($_FILES['profileImage']['tmp_name']) ? $_FILES['profileImage']['tmp_name'] : "";
		$isImageUpdated = false;

		if(isset($_POST['contactUser']) && $_POST['contactUser']!="")
		{
			if($basicAmount!=Null)
			{
				$insert = mysqli_query($conn,"insert into user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',gender='".$userGender."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',salary_status='".$selectSalaryBank."',basic_amount='".$basicAmount."',upi_id='".$upiIdUser."',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."'");
			}
			else
			{
				$insert = mysqli_query($conn,"insert into user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',gender='".$userGender."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',salary_status='".$selectSalaryBank."',basic_amount='0.00',upi_id='".$upiIdUser."',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."'");
			}
			$customer_id = mysqli_insert_id($conn);
			if($insert)
			{
				$insertBankDetails = mysqli_query($conn,"insert into user_bank_details set user_id ='".$customer_id."',bank_name='".$bankName."',branch_name='".$branchName."',account_number='".$accountNumber."',ifsc_code='".$ifscCode."'");
				if($insertBankDetails)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Add Employee";
					$logDetails = "Employee Id:".$customer_id." Employee name: ".$firstNameUser." ".$middleNameUser." ".$lastNameUser. "-added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails); 
				}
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
					
					if (move_uploaded_file($uploadFileTmpName, $path.$newFileName)) {
						$target = $path.$newFileName;
						$newcopy = $path.$user."-profile.".$ext;
						$h = 200;
						$w = 200;
						$resize = $function->img_resize($target, $newcopy, $w, $h, $ext);
						$update = mysqli_query($conn,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");
						$isImageUpdated = true;
					}
				}
			} 
		}
		mysqli_close($conn);
		/* CRM DATABASE CONNECTION END */

		/* AGENT DATABASE CONNECTION STARTS */ 
		include '../base/databaseConnectionAgentCRM.php';
		
		$insert = mysqli_query($conn1,"insert into user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."'");
		if(isset($isImageUpdated) && $isImageUpdated)
		{
			$update = mysqli_query($conn1,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'"); 					
		}
		
		mysqli_close($conn1);
		/* AGENT DATABASE CONNECTION END */

		/* Lead CRM DATABASE CONNECTION STARTS */
		include '../base/databaseConnectionLeadCRM.php';

		if(isset($_POST['contactUser']) && $_POST['contactUser']!="") 
		{
			$insert = mysqli_query($conn3,"insert into user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."'");
			if(isset($isImageUpdated) && $isImageUpdated)
			{
				$update = mysqli_query($conn3,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");					
			}
			if($insert)
			{
				echo '<script>alert("User Added Successfully.");location.href="../addEmployee";</script>';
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
		mysqli_close($conn3);
		/* Lead CRM DATABASE CONNECTION END */
	}
?>