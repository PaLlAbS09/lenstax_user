<?php
	$conn1 = mysqli_connect('localhost', 'lenstaxuser_testcrm_user', 'DF%^&*&^%$dfg75QWE', 'lenstaxuser_testcrm_db');
	date_default_timezone_set('Asia/Kolkata');
    $whenadded=$datetime=date('Y-m-d H:i:s');

	$selectIncentivePercent = mysqli_query($conn1,"select * from master_incentive_percent where id='1'");
	$rowIncentivePercent = mysqli_fetch_array($selectIncentivePercent);

	$previousNewOrganizationIncentive = $rowIncentivePercent['new_organization_incentive'];
	$previouslenstaxOrganizationIncentive = $rowIncentivePercent['lenstax_organization_incentive'];
	$previousrmIncentive = $rowIncentivePercent['rm_incentive'];

	$newOrganizationIncentive = 50;
	$lenstaxOrganizationIncentive = 10;
	$rmIncentive = 10;

	$updateCounter = mysqli_query($conn1, "update master_incentive_percent set new_organization_incentive='".$newOrganizationIncentive."',lenstax_organization_incentive='".$lenstaxOrganizationIncentive."',rm_incentive='".$rmIncentive."' where id='1'"); 
	if($updateCounter)
	{
		$activityLog1 = "Incentive percent for New Organization is set to ".$newOrganizationIncentive." from ".$previousNewOrganizationIncentive." from ".date('Y-m-d H:i:s');
		$activityLog2 = "Incentive percent for Lenstax Organization is set to ".$lenstaxOrganizationIncentive." from ".$previouslenstaxOrganizationIncentive." from ".date('Y-m-d H:i:s');
		$activityLog3 = "Incentive percent for RM is set to ".$rmIncentive." from ".$previousrmIncentive." from ".date('Y-m-d H:i:s')." ".$whenadded;

		$insertIncentiveActivityLog1 = mysqli_query($conn1, "insert into incentive_percent_log set log_activity='".$activityLog1."', created_by='1000001', created_date_time='".date('Y-m-d H:i:s')."'");
		$insertIncentiveActivityLog2 = mysqli_query($conn1, "insert into incentive_percent_log set log_activity='".$activityLog2."', created_by='1000001', created_date_time='".date('Y-m-d H:i:s')."'");
		$insertIncentiveActivityLog3 = mysqli_query($conn1, "insert into incentive_percent_log set log_activity='".$activityLog3."', created_by='1000001', created_date_time='".date('Y-m-d H:i:s')."'");
	}
	mysqli_close($conn1);
?>