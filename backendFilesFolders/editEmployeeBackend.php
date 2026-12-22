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
		$userId = $function->dataDecryption($_POST['userId']);
		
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
        $contactAltUser = $_POST["contactAltUser"]; 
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

	    if(isset($_POST['contactUser']) && $_POST['contactUser']!="") 
		{
		
			if($basicAmount!=Null)
			{
				$update = mysqli_query($conn,"update user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',gender='".$userGender."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',salary_status='".$selectSalaryBank."',basic_amount='".$basicAmount."',upi_id='".$upiIdUser."',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."' where user_id='".$userId."'");
			}
			else
			{
				$update = mysqli_query($conn,"update user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',gender='".$userGender."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',salary_status='".$selectSalaryBank."',basic_amount='0.00',upi_id='".$upiIdUser."',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."' where user_id='".$userId."'");
			}
			if($update)
			{
				$selectBankDetails = mysqli_query($conn,"select * from user_bank_details where user_id='".$userId."'");
				$selectBankDetailsNumRows = mysqli_num_rows($selectBankDetails);
				if($selectBankDetailsNumRows == 0)
				{
					$updateBankDetails = mysqli_query($conn,"insert into user_bank_details set user_id ='".$userId."',bank_name='".$bankName."',branch_name='".$branchName."',account_number='".$accountNumber."',ifsc_code='".$ifscCode."'");
				}
				else
				{
					$updateBankDetails = mysqli_query($conn,"update user_bank_details set bank_name='".$bankName."',branch_name='".$branchName."',account_number='".$accountNumber."',ifsc_code='".$ifscCode."' where user_id ='".$userId."'");
				}

				$uploadFileName = isset($_FILES['profileImage']['name']) ? $_FILES['profileImage']['name'] : "";
				$uploadFileTmpName = isset($_FILES['profileImage']['tmp_name']) ? $_FILES['profileImage']['tmp_name'] : "";  
				$isImageUpdated = false;
				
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
				$updatedBy = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Update Employee";
				$logDetails = "Employee Id: ".$userId." (".$firstNameUser." ".$middleNameUser." ".$lastNameUser.") - is updated by: ".$updatedBy;
				$logInsert = $function->insertLogDetails($updatedBy, $logType, $logDetails); 

				// $url = 'https://crm.chakkabazar.com/lenstaxUserUpdateInChakkabazarAPI';
			    // $data = array(
			    //     'userId' => $userId,
			    //     'fullName' => $fullName,
			    //     'branchUser' => $branchUser,
			    //     'contactUser' => $contactUser,
			    //     'emailIdUser' => $emailIdUser,
			    //     'address' => $address,
			    //     'pinCodeUser' => $pinCodeUser,
			    //     'dobUser' => $dobUser,
			    //    	'selectSalaryBank' => $selectSalaryBank,
			    //     'basicAmount' => $basicAmount,
			    //     'bankName' => $bankName,
			    //     'branchName' => $branchName,
			    //     'accountNumber' => $accountNumber,
			    //     'ifscCode' => $ifscCode,
			    //     'createdBy' => $_SESSION['userDataLenstaxCrm']['user_id'],
			    //     'cahkkabazarUsername' => $cahkkabazarUsername,
			    //     'cahkkabazarPasswordUser' => $cahkkabazarPasswordUser,
			    // );

			    // // Initialize cURL session
			    // $ch = curl_init($url);

			    // // Set cURL options
			    // curl_setopt($ch, CURLOPT_POST, 1);
				// curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
				// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
				// curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

			    // // Execute cURL session and get the response
			    // $response = curl_exec($ch);

			    // // Check for errors
			  	// if (curl_errno($ch)) 
			  	// {
			    //     echo 'Curl error: ' . curl_error($ch);
			    // }

			    // else 
			    // {
				//    // Decode the JSON response
				// 	$responseData = json_decode($response, true);

				// 	// Check if the response contains the query
				// 	if (isset($responseData['status']) && $responseData['status']=='success') {
				// 	    // Print the query that was executed on Server B
				// 	    // echo "Query executed on Server B: " . $responseData['status'];
				// 	    echo '<script>alert("User Updated Successfully in Chakkabazar Server.");location.href="../editEmployee?value='.$_POST['userId'].'";</script>';
				// 	}
				// 	else if(isset($responseData['status']) && $responseData['status'] === 'add') 
				//     {
				//         // Display an alert on success
				//         echo '<script>alert("User Added Successfully in Chakkabazar Server and Update Successfullty in Lenstax Server.");location.href="../editEmployee?value='.$_POST['userId'].'";</script>';
				//     }
				//     else 
				//     {
				//         // Display an alert on failure
				//         echo '<script>alert("Error In User Update in Chakkabazar Server but Update Successfully in Lenstax.");location.href="../editEmployee?value='.$_POST['userId'].'";</script>';
				//     }
				// }

			    // // Close cURL session
			    // curl_close($ch);
			}
		}
		mysqli_close($conn);
		/* CRM DATABASE CONNECTION END */
		
		/* AGENT DATABASE CONNECTION STARTS */
		include '../base/databaseConnectionAgentCRM.php';
		if(isset($_POST['contactUser']) && $_POST['contactUser']!="") 
		{
			$update = mysqli_query($conn1,"update user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."' where user_id='".$userId."'");
			if(isset($isImageUpdated) && $isImageUpdated)
			{
				$update = mysqli_query($conn1,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");					
			}
		}
		else
		{
			echo '<script>alert("Error In User Add. Please Add Contact Details.");location.href="../addEmployee";</script>'; 
		}
		mysqli_close($conn1);
		/* AGENT DATABASE CONNECTION END */

		/* Lead DATABASE CONNECTION STARTS */
		include '../base/databaseConnectionLeadCRM.php';
		if(isset($_POST['contactUser']) && $_POST['contactUser']!="") 
		{
			// echo "update user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."' where user_id='".$userId."'";
			$update = mysqli_query($conn3,"update user_table set first_name='".$firstNameUser."',middle_name='".$middleNameUser."',last_name='".$lastNameUser."',dob='".$dobUser."',address='".$addressUser."',pin_code='".$pinCodeUser."',username='".$username."',password='".$passwordUser."',user_roll='".$roleUser."',branch_id='".$branchUser."',email='".$emailIdUser."',mobile='".$contactUser."',designation='".$designationUser."',status='ACTIVE',created_on='".$whenadded."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',credit_limit='".$wallet."',description_User='".$descriptionUser."' where user_id='".$userId."'");
			if(isset($isImageUpdated) && $isImageUpdated)
			{
				$updateImg = mysqli_query($conn3,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");					
			}
			if($update || (isset($updateImg) && $updateImg))
			{
				echo '<script>alert("User Updated Successfully.");location.href="../editEmployee?value='.$_POST['userId'].'";</script>';
			}
			else
			{
				echo '<script>alert("Error In User Update.");location.href="../editEmployee?value='.$_POST['userId'].'";</script>';
			}
		}
		else
		{
			echo '<script>alert("Error In User Add. Please Add Contact Details.");location.href="../addEmployee";</script>';
		}
		mysqli_close($conn3);
		/* Lead DATABASE CONNECTION END */
	}
?>