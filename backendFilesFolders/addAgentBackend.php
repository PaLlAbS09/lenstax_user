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
    	if(in_array(52, $user_roles)) 
		{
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
				$selectNumRows = mysqli_query($conn,"select * from agent_details where contact='".$userContact."' or adhaar_number='".$userAdhaar."'");
				if(mysqli_num_rows($selectNumRows)==0)
				{
					$selectQuery = mysqli_query($conn,"select * from counter where id='1'");
					$fetchValue = mysqli_fetch_array($selectQuery);
					$agentId = $fetchValue['agent_id'];
					$agentId++; 
					
					$zero="";
					if($agentId<10){$zero="0000000";}
					else if($agentId<100 && $agentId>9){$zero="000000";}
					else if($agentId<1000 && $agentId>99){$zero="00000";}
					else if($agentId<10000 && $agentId>999){$zero="0000";}
					else if($agentId<100000 && $agentId>9999){$zero="000";}
					else if($agentId<1000000 && $agentId>99999){$zero="00";}
					else if($agentId<10000000 && $agentId>999999){$zero="0";}
					else if($agentId<100000000 && $agentId>9999999){$zero="";}
					
					$agentIdVal = "LTA".$zero.$agentId; 

					$insertQuery = mysqli_query($conn,"insert agent_details set agent_id='".$agentIdVal."',agent_type='".$userType."',parent_id='1000001',full_name='".$userName."',contact='".$userContact."',email='".$userEmailId."',adhaar_number='".$userAdhaar."',adhaar_image='NA',pan_nuber='".$userPan."',pan_image='NA',bank_account_number='".$userBankAccountNumber."',ifsc='".$userIFSC."',bank_name='".$userBankName."',branch_name='".$userBranchName."',profile_image='NA',passbook_image='NA',commission_percent='".$userCommissionPercent."',added_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',added_date='".date("Y-m-d")."'");
					if($insertQuery)
					{
						$insertQueryLogin = mysqli_query($conn,"insert agent_login_details set agent_id='".$agentIdVal."',user_name='".$function->dataEncryption($userContact)."',password='".$function->dataEncryption("1234")."',login_date_time='".date("Y-m-d H:i:s")."'");
						if($insertQueryLogin)
						{
							$user = $agentIdVal;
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
									$update1 = mysqli_query($conn,"update agent_details set adhaar_image='".$newFileName1."' where agent_id='".$agentIdVal."'");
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
									$update2 = mysqli_query($conn,"update agent_details set pan_image='".$newFileName2."' where agent_id='".$agentIdVal."'");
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
									$update3 = mysqli_query($conn,"update agent_details set passbook_image='".$newFileName3."' where agent_id='".$agentIdVal."'");
								}
							}

							if($upload1) 
							{
								$updateQuery = mysqli_query($conn,"update counter set agent_id='".$agentId."' where id='1'");
								echo "<script>alert('Agent Added Successfully.');location.href='../addAgent';</script>";
							}
							else
							{
								$deleteQuery = mysqli_query($conn,"delete from agent_details where agent_id='".$agentIdVal."'");
								$deleteQuery = mysqli_query($conn,"delete from agent_login_details where agent_id='".$agentIdVal."'");
								echo "<script>alert('Error In Aadhar Image Upload.');location.href='../addAgent';</script>";
							}
						}
						else
						{
							$deleteQuery = mysqli_query($conn,"delete from agent_details where agent_id='".$agentIdVal."'");
							echo "<script>alert('Error In Agent Login Details Table.');location.href='../addAgent';</script>";
						}
					}
					else
					{
						echo "<script>alert('Error In Agent Details Table.');location.href='../addAgent';</script>";
					}
				}
			}
		}
	}
?> 
