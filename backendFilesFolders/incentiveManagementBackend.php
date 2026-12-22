<?php
	ob_start();
	session_start(); 
	include '../base/databaseConnection.php';
	if(isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")   
    { 
    	$selectData = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM master_incentive_percent WHERE id='1'"));
    	if($selectData == 0)
    	{
    		$previousNewOrganizationIncentive = 0;
    		$previousLenstaxOrganizationIncentive = 0; 
    		$previousRMIncentive = 0;

    		$insertData = mysqli_query($conn, "INSERT INTO master_incentive_percent set ".$_POST['value']."='".$_POST['data']."', created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."', created_date_time='".date('Y-m-d H:i:s')."'");

    		if($insertData)
        	{
        		if($_POST['value'] == 'new_organization_incentive')
        		{
        			$activityLog = "Incentive percent for New Organization is set to ".$_POST['data']." from ".$previousNewOrganizationIncentive." from ".date('Y-m-d H:i:s');
        		}
        		else if($_POST['value'] == 'lenstax_organization_incentive')
        		{
        			$activityLog = "Incentive percent for Lenstax Organization is set to ".$_POST['data']." from ".$previousLenstaxOrganizationIncentive." from ".date('Y-m-d H:i:s');
        		}
        		else if($_POST['value'] == 'rm_incentive')
        		{
        			$activityLog = "Incentive percent for RM is set to ".$_POST['data']." from ".$previousRMIncentive." from ".date('Y-m-d H:i:s');
        		}
        		
        		$insertIncentiveActivityLog = mysqli_query($conn, "insert into incentive_percent_log set log_activity='".$activityLog."', created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."', created_date_time='".date('Y-m-d H:i:s')."'");
        		
        		echo "2";
        	}
        	else
        	{
        		echo "3";
        	}
    	}
    	else
    	{
    		$selectPreviousData = mysqli_query($conn, "SELECT * FROM master_incentive_percent WHERE id='1'");
    		$rowPreviousData = mysqli_fetch_array($selectPreviousData);

    		$previousNewOrganizationIncentive = $rowPreviousData['new_organization_incentive'];
    		$previousLenstaxOrganizationIncentive = $rowPreviousData['lenstax_organization_incentive']; 
    		$previousRMIncentive = $rowPreviousData['rm_incentive'];

    		$update = mysqli_query($conn,"update master_incentive_percent set ".$_POST['value']."='".$_POST['data']."',modified_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',modified_date_time='".date('Y-m-d H:i:s')."' where id='".$_POST['valueId']."'");
        
        	if($update)
        	{
        		if($_POST['value'] == 'new_organization_incentive')
        		{
        			$activityLog = "Incentive percent for New Organization is set to ".$_POST['data']." from ".$previousNewOrganizationIncentive." from ".date('Y-m-d H:i:s');
        		}
        		else if($_POST['value'] == 'lenstax_organization_incentive')
        		{
        			$activityLog = "Incentive percent for Lenstax Organization is set to ".$_POST['data']." from ".$previousLenstaxOrganizationIncentive." from ".date('Y-m-d H:i:s');
        		}
        		else if($_POST['value'] == 'rm_incentive')
        		{
        			$activityLog = "Incentive percent for RM is set to ".$_POST['data']." from ".$previousRMIncentive." from ".date('Y-m-d H:i:s');
        		}
        		
        		$insertIncentiveActivityLog = mysqli_query($conn, "insert into incentive_percent_log set log_activity='".$activityLog."', created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."', created_date_time='".date('Y-m-d H:i:s')."'");

        		echo "1";
        	}
        	else
        	{
        		echo "0";
        	}
    	}
    }
?>