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

		$selectDM = $_POST["selectDM"];
		$fullNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["fullNameUser"])); 
		$addressUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["addressUser"]));  
		$emailIdUser = $_POST['emailIdUser'];
		$contactUser = $_POST['contactUser'];
		$altcontactUser = $_POST['altcontactUser'];
		$onlinePayUser = $_POST['onlinePayUser'];
		$username = $function->dataEncryption($_POST["username"]);
		$passwordUser = $function->dataEncryption($_POST["passwordUser"]); 
		$branchUser = $_POST['branchUser'];
		
		$uploadFileName = $_FILES['profileImage']['name'];
		$uploadFileTmpName = $_FILES['profileImage']['tmp_name'];

		$selectCounter = mysqli_query($conn,"select * from counter where id='1'");  
        $rowCounter = mysqli_fetch_array($selectCounter);
        $marketCounter = $rowCounter['marketing_user_id'];
        $marketCounter++;
        $marketingUserPrefix = $rowCounter['marketing_user_name']; 

		$zero="";
		if($marketCounter<10){$zero="0000";}
		else if($marketCounter<100 && $marketCounter>9){$zero="000";} 
		else if($marketCounter<1000 && $marketCounter>99){$zero="00";}
		else if($marketCounter<10000 && $marketCounter>999){$zero="0";}
		else if($marketCounter<100000 && $marketCounter>9999){$zero="";} 

		$marketingStaffUser = $marketingUserPrefix.$zero.$marketCounter;

		if(isset($_POST['contactUser']) && $_POST['contactUser']!="")    
		{
			$insert = mysqli_query($conn,"insert into user_maketing_table set user_id='".$marketingStaffUser."',parent_id ='".$selectDM."',full_name='".$fullNameUser."',address='".$addressUser."',email='".$emailIdUser."',mobile='".$contactUser."',alt_mobile='".$altcontactUser."',online_payment_number='".$onlinePayUser."',branch_id='".$branchUser."',user_name='".$username."',password='".$passwordUser."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date_time='".date('Y-m-d H:i:s')."'");
			
			if($insert)
			{
				$securityPin = rand(100000,999999);
				$insertQueryLogin = mysqli_query($conn,"insert marketing_staff_login_details set security_pin='".$securityPin."',user_id='".$marketingStaffUser."',user_name='".$username."',password='".$passwordUser."',login_date_time='".date("Y-m-d H:i:s")."'");
				if($uploadFileName!="")
				{
					$kaboom = explode(".",$uploadFileName); 
					$ext = end($kaboom);
					$ext = strtolower($ext);
					if($ext=="jpeg" || $ext=="jpg" || $ext=="png")   
					{
						$path = "../marketingUserImage/";
						$user = $marketingStaffUser;
						$newFileName = $user.".".$ext;
						
						$upload = move_uploaded_file($uploadFileTmpName,$path.$newFileName); 
						$target = $path.$newFileName;
						$update = mysqli_query($conn,"update user_table set image_file='".$newFileName."' where user_id='".$user."'");

					}
				}
				
				$update = mysqli_query($conn,"update counter set marketing_user_id='".$marketCounter."' where id='1'");

				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Add Marketing Staff";
				$logDetails = "Marketing Id:".$marketing_staff_id." Marketing Staff name: ".$fullNameUser." -added by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails); 
			}
			
			if($update)
			{
				echo '<script>alert("Marketing Staff Added Successfully.");location.href="../addMarketingStaff";</script>';
			}
			else
			{
				echo '<script>alert("Error In Marketing Staff Add.");location.href="../addMarketingStaff";</script>';
			}
		}
		else
		{
			echo '<script>alert("Error In Marketing Staff Add. Please Add Contact Details.");location.href="../addMarketingStaff";</script>';
		}
	}
?>