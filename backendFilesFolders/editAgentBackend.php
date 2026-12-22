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
    	if(in_array(53, $user_roles))
		{
			$agentid = $function->dataDecryption($_POST['agentid']);
			$userName = $_POST['userName'];
			$userContact = $_POST['userContact'];
			$userEmailId = $_POST['userEmailId'];
			$userType = $_POST['userType'];
			$userCommissionPercent = $_POST['userCommissionPercent'];
			$userAdhaar = $_POST['userAdhaar'];
			$userPan = $_POST['userPan'];
			$userBankAccountNumber = $_POST['userBankAccountNumber'];
			$userIFSC = $_POST['userIFSC'];
			$userBankName = $_POST['userBankName'];
			$userBranchName = $_POST['userBranchName'];

			//Adhaar Image
			$adhaarImageName=$_FILES['adhaarImage']['name'];
			$adhaarImageTempName=$_FILES['adhaarImage']['tmp_name'];

			//PAN Image
			$panImage=$_FILES['panImage']['name'];
			$panImageTempName=$_FILES['panImage']['tmp_name'];

			//Passbook Image
			$passbookImage=$_FILES['passbookImage']['name'];
			$passbookTempname=$_FILES['passbookImage']['tmp_name'];

			$userContactLength = strlen($userContact);

			if($userContactLength==10 && is_numeric($userContact))
			{
				$updateQuery = mysqli_query($conn,"update agent_details set agent_type='".$userType."',parent_id='".$_SESSION['userDataLenstaxCrm']['user_id']."',full_name='".$userName."',contact='".$userContact."',email='".$userEmailId."',adhaar_number='".$userAdhaar."',pan_nuber='".$userPan."',bank_account_number='".$userBankAccountNumber."',ifsc='".$userIFSC."',bank_name='".$userBankName."',branch_name='".$userBranchName."',profile_image='NA',commission_percent='".$userCommissionPercent."',added_date='".date("Y-m-d")."' where agent_id='".$agentid."'");
				if($updateQuery)
				{
					$updateQueryLogin = mysqli_query($conn,"update agent_login_details set user_name='".$function->dataEncryption($userContact)."',password='".$function->dataEncryption("1234")."',login_date_time='".date("Y-m-d H:i:s")."' where agent_id='".$agentid."'");
					if($updateQueryLogin)
					{
						$user = $agentid;
						if($adhaarImageName!="")
						{
							$kaboom1 = explode(".",$adhaarImageName);
							$ext1 = end($kaboom1);
							$ext1 = strtolower($ext1);
							if($ext1=="jpeg" || $ext1=="jpg" || $ext1=="png")
							{
								$path1 = "../agentImage/Adhaar/";
								$newFileName1 = $user.".".$ext1;
								
								$upload1 = move_uploaded_file($adhaarImageTempName,$path1.$newFileName1);
								$update1 = mysqli_query($conn,"update agent_details set adhaar_image='".$newFileName1."' where agent_id='".$agentid."'");
							}
						}
						if($panImage!="")
						{
							$kaboom2 = explode(".",$panImage);
							$ext2 = end($kaboom2);
							$ext2 = strtolower($ext2);
							if($ext2=="jpeg" || $ext2=="jpg" || $ext2=="png")
							{
								$path2 = "../agentImage/PAN/";
								$newFileName2 = $user.".".$ext2;
								
								$upload2 = move_uploaded_file($panImageTempName,$path2.$newFileName2);
								$update2 = mysqli_query($conn,"update agent_details set pan_image='".$newFileName2."' where agent_id='".$agentid."'");
							}
						} 
						if($passbookImage!="")
						{
							$kaboom3 = explode(".",$passbookImage);
							$ext3 = end($kaboom3);
							$ext3 = strtolower($ext3);
							if($ext3=="jpeg" || $ext3=="jpg" || $ext3=="png")
							{
								$path3 = "../agentImage/Passbook/";
								$newFileName3 = $user.".".$ext3;
								
								$upload3 = move_uploaded_file($passbookTempname,$path3.$newFileName3);
								$update3 = mysqli_query($conn,"update agent_details set passbook_image='".$newFileName3."' where agent_id='".$agentid."'");
							}
						}	
						echo "<script>alert('Agent Updated Successfully.');location.href='../listAgent';</script>";		
					}
					else
					{
						echo "<script>alert('Error In Agent Login Details Table.');location.href='../listAgent';</script>";
					}
				}
				else
				{
					echo "<script>alert('Error In Agent Details Table.');location.href='../listAgent';</script>";
				}
			}
		}
	}
?>