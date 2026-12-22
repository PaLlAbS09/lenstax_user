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
		$user = $_SESSION['userDataLenstaxCrm']['user_id'];  
		
		$uploadFileName = $_FILES['profileImage']['name'];
		$uploadFileTmpName = $_FILES['profileImage']['tmp_name'];
		
		$prefix =  $_POST['prefix'];
		$firstName =  mysqli_real_escape_string($conn, strip_tags($_POST['firstName']));
		$middleName =  mysqli_real_escape_string($conn, strip_tags($_POST['middleName']));
		$lastName =  mysqli_real_escape_string($conn, strip_tags($_POST['lastName']));
		$address =  mysqli_real_escape_string($conn, strip_tags($_POST['address']));
		$username =  mysqli_real_escape_string($conn, strip_tags($_POST['username']));
		$password =  mysqli_real_escape_string($conn, strip_tags($_POST['password']));
		$username = $function->dataEncryption($username);
		$password = $function->dataEncryption($password);
		$upiIdUser = $_POST['upiIdUser'];
		$userPin = $_POST['userPin'];
		$dob = $_POST['dob'];
		$userContact = $_POST['userContact'];
		$altUserContact = $_POST['altUserContact'];  
		if($altUserContact=="")
		{
			$altUserContact = "0";
		}
		$emailId = $_POST['userEmailId']; 
		
		$update = mysqli_query($conn,"update user_table set name_prefix='".$prefix."',first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',address='".$address."',pin_code='".$userPin."',dob='".$dob."',username='".$username."',password='".$password."',email='".$emailId."',mobile='".$userContact."',alt_mobile='".$altUserContact."',upi_id='".$upiIdUser."' where user_id='".$user."'");
		
		if($uploadFileName!="")
		{
			$kaboom = explode(".",$uploadFileName);
			$ext = end($kaboom);
			$ext = strtolower($ext);
			if($ext=="jpeg" || $ext=="jpg" || $ext=="png")
			{
				$path = "../userImage/";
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
		if($update)
		{
			$userId = $user; 
			$logType = "Update Profile Details";
			$logDetails = "Details of User id: ".$userId."(".$firstName." ".$middleName." ".$lastName.") -is updated by: ".$userId;
			$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

			// echo "<script>alert('Details Updated Successfully...');location.href='../index';</script>";
		}
		// else
		// {
		// 	echo "<script>alert('Details Updated Successfully without Image...');location.href='../index';</script>";
		// }
		mysqli_close($conn);
		/* CRM DATABASE CONNECTION END */ 
		
		/* AGENT DATABASE CONNECTION STARTS */
		include '../base/databaseConnectionAgentCRM.php';
		$update = mysqli_query($conn1,"update user_table set name_prefix='".$prefix."',first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',address='".$address."',pin_code='".$userPin."',dob='".$dob."',username='".$username."',password='".$password."',email='".$emailId."',mobile='".$userContact."',alt_mobile='".$altUserContact."' where user_id='".$user."'");
		if($uploadFileName!="")
		{
			$update = mysqli_query($conn1,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");					
		}
		mysqli_close($conn1);
		/* AGENT DATABASE CONNECTION END */

		/* Lead DATABASE CONNECTION STARTS */
		include '../base/databaseConnectionLeadCRM.php';
		$update = mysqli_query($conn3,"update user_table set name_prefix='".$prefix."',first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',address='".$address."',pin_code='".$userPin."',dob='".$dob."',username='".$username."',password='".$password."',email='".$emailId."',mobile='".$userContact."',alt_mobile='".$altUserContact."' where user_id='".$user."'");
		if($uploadFileName!="")
		{
			$update = mysqli_query($conn3,"update user_table set image_file='".$user."-profile.".$ext."' where user_id='".$user."'");					
		}
		if($update)
		{
			 echo "<script>alert('Details Updated Successfully...');location.href='../index';</script>";
		}
		else
		{
		 	echo "<script>alert('Error In User Update...');location.href='../index';</script>";
		}
		mysqli_close($conn3);
		/* Lead DATABASE CONNECTION END */
	}
?> 
