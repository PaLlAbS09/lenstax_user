<?php
	include 'base/session.php';
    include "config/database.php";
	if(isset($_POST["nameOrganization"]) && isset($_POST["customerID"]) && $_POST["nameOrganization"]!="" && $_POST["customerID"]!="")
	{
        $customerID = $_POST["customerID"];
        $nameOrganization = str_replace("~","&",$_POST["nameOrganization"]);
        $addressOrganization = str_replace("~","&",$_POST["addressOrganization"]);
        $villTown = str_replace("~","&",$_POST["villTown"]);
        $panNumber = $_POST["panNumber"];
        $typeOrganization = $_POST["typeOrganization"];
        $natureOrganization = $_POST["natureOrganization"];
		$gstTypeOrganization = $_POST["gstTypeOrganization"];
		$auditStatusOrganization = $_POST["auditStatusOrganization"];
		$stateOrganization = $_POST["stateOrganization"];
		$districtOrganization = $_POST["districtOrganization"];
		$positivityStatusOrganization = $_POST["positivityStatusOrganization"];
		$leadStatusOrganization = $_POST["leadStatusOrganization"];
		$dedicatedManager = $_POST["dedicatedManager"];
		
        $pro_run = mysqli_query($conn, "insert into organization_master set customer_id='".$customerID."',organization_name='".$nameOrganization."',organization_address='".$addressOrganization."',organization_vill_town='".$villTown."',organization_district='".$districtOrganization."',organization_state='".$stateOrganization."',organization_pan='".$panNumber."',organization_type='".$typeOrganization."',organization_nature='".$natureOrganization."',organization_gst_type='".$gstTypeOrganization."',is_gst_audited='".$auditStatusOrganization."',create_on='".date("Y-m-d H:i:s")."',create_by='".$_SESSION['user_id']."',based_on_positivity='".$positivityStatusOrganization."',based_on_lead='".$leadStatusOrganization."',dedicated_manager='".$dedicatedManager."'");
		echo $pro_run;
    }
?>