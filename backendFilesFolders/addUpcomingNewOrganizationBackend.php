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
            $isNewCustomer = isset($_POST['isNewCustomer']) && $_POST['isNewCustomer'] == '1';
            $customerID = 0;

            // Handle Customer Logic
            if($isNewCustomer) {
                $firstNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["firstNameCustomer"])); 
		        $middleNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["middleNameCustomer"]));
		        $lastNameCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["lastNameCustomer"]));
		        $addressCustomer = mysqli_real_escape_string($conn,$_POST["addressCustomer"]);
		        $subCityCustomer = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["subCityCustomer"])); 
		        $districtCustomer = isset($_POST["districtCustomer"]) ? $_POST["districtCustomer"] : '';
		        $stateCustomer = isset($_POST["stateCustomer"]) ? $_POST["stateCustomer"] : '';
		        $pinCodeCustomer = $_POST["pinCodeCustomer"];
		        $emailIdCustomer = $_POST["emailIdCustomer"];
		        $contactCustomer = $_POST["contactCustomer"];
		        $contactAltCustomer = $_POST["contactAltCustomer"];  
				$descriptionCustomer = mysqli_real_escape_string($conn,$_POST["descriptionCustomer"]);

                $insertCust = mysqli_query($conn,"insert into customer_master set first_name='".$firstNameCustomer."',middle_name='".$middleNameCustomer."',last_name='".$lastNameCustomer."',address='".$addressCustomer."',state='".$stateCustomer."',city='".$districtCustomer."',sub_city='".$subCityCustomer."',pin='".$pinCodeCustomer."',email='".$emailIdCustomer."',mobile='".$contactCustomer."',whatsapp='".$contactAltCustomer."',status='ACTIVE',block_status='Unblock',create_on='".date('Y-m-d H:i:s')."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',wallet='0',description_customer='".$descriptionCustomer."'");
                
                if($insertCust) {
                    $customerID = mysqli_insert_id($conn);
                    
                    // Create Login
                    $securityPin = rand(100000,999999);
                    $encUser = $function->dataEncryption($contactCustomer);
                    $encPass = $function->dataEncryption("1234");
                    mysqli_query($conn,"insert customer_login_details set security_pin='".$securityPin."',customer_id='".$customerID."',user_name='".$encUser."',password='".$encPass."',login_date_time='".date("Y-m-d H:i:s")."'");
                }
            } else {
                $customerID = isset($_POST["customerId"]) ? $_POST["customerId"] : 0;
            }

            // Handle Organization
	        $branchID = (isset($_POST["branchId"]) && $_POST["branchId"] != "") ? $_POST["branchId"] : 0;
	        $nameOrganization = mysqli_real_escape_string($conn, str_replace("~","&",$_POST["nameOrganization"]));
	        $addressOrganization = mysqli_real_escape_string($conn, str_replace("~","&",$_POST["addressOrganization"])); 
	        $aboutOrganization = mysqli_real_escape_string($conn, str_replace("~","&",$_POST["aboutOrganization"]));
	        $villTown = mysqli_real_escape_string($conn, str_replace("~","&",$_POST["villTown"]));
	        $panNumber = mysqli_real_escape_string($conn, $_POST["panNumber"]);
	        $typeOrganization = $_POST["typeOrganization"];
	        $natureOrganization = $_POST["natureOrganization"];
			$gstTypeOrganization = $_POST["gstTypeOrganization"];
			$auditStatusOrganization = $_POST["auditStatusOrganization"]; 
			$stateOrganization = (isset($_POST["stateOrganization"]) && $_POST["stateOrganization"] != "") ? $_POST["stateOrganization"] : 0;
			$districtOrganization = (isset($_POST["districtOrganization"]) && $_POST["districtOrganization"] != "") ? $_POST["districtOrganization"] : 0;
			$positivityStatusOrganization = ''; // Not present in provided form for this new page, or assume same as original
            // The user removed logic for leadStatusOrganization in prompt, forcing "Upcoming New"
			$leadStatusOrganization = "Upcoming New"; 
			$registrationDate = $_POST["registrationDate"];
			$approxTurnover = $_POST["approxTurnover"];
            $dedicatedManager = (isset($_POST["dedicatedManager"]) && $_POST["dedicatedManager"] != "") ? $_POST["dedicatedManager"] : 0;
            $relationshipManager = 1000001; // Default fallback

			if($dedicatedManager != 0) {
                $selectUserBranch = mysqli_query($conn,"select * from user_table where user_id='".$dedicatedManager."'");
                if($rowUserBranch = mysqli_fetch_array($selectUserBranch)) {
                    if($rowUserBranch['branch_id']!='1') {
                        $selectDM = mysqli_query($conn,"select * from branch_head_details where branch_id='".$rowUserBranch['branch_id']."'");
                        if($rowDM = mysqli_fetch_array($selectDM)) {
                            if($dedicatedManager == '1000189' || $dedicatedManager == '1000186') {		
                                $relationshipManager = $dedicatedManager;
                                $dedicatedManager = $rowDM['branch_head_id'];
                            } else {										
                                $relationshipManager = $rowDM['branch_head_id'];
                            }
                        }
                    }
                }
            }
			
            $query = "insert into organization_master set customer_id='".$customerID."',branch_id='".$branchID."',organization_name='".$nameOrganization."',organization_address='".$addressOrganization."',organization_vill_town='".$villTown."',organization_district='".$districtOrganization."',organization_state='".$stateOrganization."',organization_pan='".$panNumber."',organization_type='".$typeOrganization."',organization_nature='".$natureOrganization."',organization_gst_type='".$gstTypeOrganization."',organization_registration_date='".$registrationDate."',organization_turn_over='".$approxTurnover."',is_gst_audited='".$auditStatusOrganization."',create_on='".date("Y-m-d H:i:s")."',create_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',based_on_positivity='".$positivityStatusOrganization."',based_on_lead='".$leadStatusOrganization."',dedicated_manager='".$dedicatedManager."',relationship_manager='".$relationshipManager."',organization_remarks='".$aboutOrganization."',status='1'";
			
            $pro_run = mysqli_query($conn, $query);
	        $organisationId = mysqli_insert_id($conn); 
			if($pro_run) 
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Add New Organization (Upcoming New)";
				$logDetails = "New Organization Id: ".$organisationId." Organization Name: ".$nameOrganization." - is added by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails); 
				echo "1";
			} else {
                echo mysqli_error($conn);
            }
		}
	}
?>