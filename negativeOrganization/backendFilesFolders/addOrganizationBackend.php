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
    	if(in_array(18, $user_roles))
		{
			if(isset($_POST["nameOrganization"]) && isset($_POST["customerID"]) && $_POST["nameOrganization"]!="" && $_POST["customerID"]!="")
			{
		        $customerID = $_POST["customerID"];
		        $nameOrganization = mysqli_real_escape_string($conn, str_replace("~","&",$_POST["nameOrganization"]));
		        $addressOrganization = mysqli_real_escape_string($conn, str_replace("~","&",$_POST["addressOrganization"]));
		        $aboutOrganization = mysqli_real_escape_string($conn, str_replace("~","&",$_POST["aboutOrganization"]));
		        $villTown = mysqli_real_escape_string($conn, str_replace("~","&",$_POST["villTown"]));
		        $panNumber = mysqli_real_escape_string($conn, $_POST["panNumber"]);
		        $typeOrganization = $_POST["typeOrganization"];
		        $natureOrganization = $_POST["natureOrganization"];
				$gstTypeOrganization = $_POST["gstTypeOrganization"];
				$auditStatusOrganization = $_POST["auditStatusOrganization"];
				$stateOrganization = $_POST["stateOrganization"];
				$districtOrganization = $_POST["districtOrganization"];
				$positivityStatusOrganization = $_POST["positivityStatusOrganization"];
				$leadStatusOrganization = $_POST["leadStatusOrganization"];
				$dedicatedManager = $_POST["dedicatedManager"];
				$registrationDate = $_POST["registrationDate"];
				$approxTurnover = $_POST["approxTurnover"];
				
		        $pro_run = mysqli_query($conn, "insert into organization_master set customer_id='".$customerID."',organization_name='".$nameOrganization."',organization_address='".$addressOrganization."',organization_vill_town='".$villTown."',organization_district='".$districtOrganization."',organization_state='".$stateOrganization."',organization_pan='".$panNumber."',organization_type='".$typeOrganization."',organization_nature='".$natureOrganization."',organization_gst_type='".$gstTypeOrganization."',organization_registration_date='".$registrationDate."',organization_turn_over='".$approxTurnover."',is_gst_audited='".$auditStatusOrganization."',create_on='".date("Y-m-d H:i:s")."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',based_on_positivity='".$positivityStatusOrganization."',based_on_lead='".$leadStatusOrganization."',dedicated_manager='".$dedicatedManager."',organization_remarks='".$aboutOrganization."'");
				$organisationId = mysqli_insert_id($conn); 
				if($pro_run) 
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Add New Organization";
					$logDetails = "New Organization Id: ".$organisationId." Organization Name: ".$nameOrganization." - is added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo $pro_run;
				}
		    }
		}
	}
?> 