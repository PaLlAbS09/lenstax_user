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
		if(in_array(15, $user_roles))
		{
			if(isset($_POST['contactCustomer']) && $_POST['contactCustomer']!="")
			{
				$firstNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["firstNameCustomer"])); 
		        $middleNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["middleNameCustomer"]));
		        $lastNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["lastNameCustomer"]));
		        $addressCustomer = mysqli_real_escape_string($conn,$_POST["addressCustomer"]);
		        $subCityCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["subCityCustomer"])); 
		        $districtCustomer = $_POST["districtCustomer"];
		        $stateCustomer = $_POST["stateCustomer"];
		        $pinCodeCustomer = $_POST["pinCodeCustomer"];
		        $emailIdCustomer = $_POST["emailIdCustomer"];
		        $contactCustomer = $_POST["contactCustomer"];
		        $contactAltCustomer = $_POST["contactAltCustomer"];  
				$descriptionCustomer = mysqli_real_escape_string($conn,$_POST["descriptionCustomer"]);
				
				$insert = mysqli_query($conn,"insert into customer_master set first_name='".$firstNameCustomer."',middle_name='".$middleNameCustomer."',last_name='".$lastNameCustomer."',address='".$addressCustomer."',state='".$stateCustomer."',city='".$districtCustomer."',sub_city='".$subCityCustomer."',pin='".$pinCodeCustomer."',email='".$emailIdCustomer."',mobile='".$contactCustomer."',whatsapp='".$contactAltCustomer."',status='ACTIVE',block_status='Unblock',create_on='".$whenadded."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',wallet='0',description_customer='".$descriptionCustomer."'");
				$customer_id = mysqli_insert_id($conn);
				if($insert)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Insert Customer";
					$logDetails = "Customer Id: ".$customer_id." Customer name: ".$firstNameCustomer." ".$middleNameCustomer." ".$lastNameCustomer." -added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
 
					$securityPin = rand(100000,999999);
					$insertQueryLogin = mysqli_query($conn,"insert customer_login_details set security_pin='".$securityPin."',customer_id='".$customer_id."',user_name='".$function->dataEncryption($contactCustomer)."',password='".$function->dataEncryption("1234")."',login_date_time='".date("Y-m-d H:i:s")."'");
					if($insertQueryLogin)
					{
						echo "<script>alert('Customer Added Successfully.');location.href='../addCustomer';</script>";
					}
					else
					{
						$deleteQuery = mysqli_query($conn,"delete from customer_master where customer_id='".$customer_id."'");
						echo "<script>alert('Error In Customet Login Details Table.');location.href='../addCustomer';</script>";
					}
				}
				else
				{
					echo "<script>alert('Error In Customer Details Table.');location.href='../addCustomer';</script>";
				}	
			}
			else
			{
				echo '<script>alert("Error In Customer Add. Please Add Contact Details.");location.href="../addCustomer";</script>';
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?> 