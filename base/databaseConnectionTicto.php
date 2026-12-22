<?php
	$dbhost = 'localhost';
    $dbuser = 'tictoinfrauser_db_user';   
    $dbpass = '1Ls9u&sm(*&^%k$%^&*345';
    $dbname = 'tictoinfrauser_db'; 

	date_default_timezone_set('Asia/Kolkata');
	$currentDateTimeConnection = date('Y-m-d H:i:s');  
	$ipAddressUser = $_SERVER['REMOTE_ADDR'];
	
	//make a connection to mysql here
	$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);   
    mysqli_set_charset($conn, "utf8mb4");
    
    include "databaseTables.php";
    include "functionAnkush.php";
    $function = new commonFunctionAnkush;
	
	$selectOrganizationDetails = mysqli_query($conn,"select * from ".$masterCounterTbl." where id='1'");
	$rowOrganizationDetails = mysqli_fetch_array($selectOrganizationDetails);
	$counterSessionName = $rowOrganizationDetails['session_name'];

	$res = mysqli_query($conn,"select * from user_roles where role_id='".$_SESSION[$counterSessionName]['user_role']."'");
    $user_roles=array();
    if($res)
    {
        while ($us_roles = mysqli_fetch_object($res))
        {   
            array_push($user_roles, $us_roles->module_id);
        }
    } 
?> 