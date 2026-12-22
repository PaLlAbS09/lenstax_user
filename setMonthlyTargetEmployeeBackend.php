<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{
		include 'base/databaseConnection.php';

		$today = date("Y-m-d");
		$presentYear = date("Y");
		$presentMonth = date("m");

		$organizationId = $_POST['organizationId'];
		$targetAmountEmployee = $_POST['targetAmountEmployee'];
		$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
		$targetAmountForUpcomingOrganization = $_POST['targetAmountForUpcomingOrganization'];  
		$targetAmountForAgents = $_POST['targetAmountForAgents'];
		$targetAmountForOrganization = 0;

		$countLoop = count($targetAmountEmployee);
		$temp = 0;
		while($temp<$countLoop) 
		{
			if($targetAmountEmployee[$temp]>0)
			{
				$targetAmountForOrganization = $targetAmountForOrganization+$targetAmountEmployee[$temp];
				$organizationIdDecrpted = $function->dataDecryption($organizationId[$temp]);
				$chkStatusOrganization = mysqli_query($conn,"select * from set_monthly_target_for_organization where user_id='".$userId."' and target_year='".$presentYear."' and target_month='".$presentMonth."' and organization_id='".$organizationIdDecrpted."'");
				if(mysqli_num_rows($chkStatusOrganization)>0)
				{
					$executeQuery = mysqli_query($conn,"update set_monthly_target_for_organization set target_amount='".$targetAmountEmployee[$temp]."' where user_id='".$userId."' and target_year='".$presentYear."' and target_month='".$presentMonth."' and organization_id='".$organizationIdDecrpted."'");
				}
				else
				{
					$executeQuery = mysqli_query($conn,"insert into set_monthly_target_for_organization set user_id='".$userId."',target_year='".$presentYear."',target_month='".$presentMonth."',organization_id='".$organizationIdDecrpted."',target_amount='".$targetAmountEmployee[$temp]."',target_for_date='".$today."'");
				}
			}
			$temp++;
		} 

		$chkStatus = mysqli_query($conn,"select * from set_monthly_target where user_id='".$userId."' and target_year='".$presentYear."' and target_month='".$presentMonth."'");
		if(mysqli_num_rows($chkStatus)>0)
		{
			$executeQuery = mysqli_query($conn,"update set_monthly_target set target_amount_by_user_org='".$targetAmountForOrganization."',target_amount_by_user_upcoming_org='".$targetAmountForUpcomingOrganization."',target_amount_by_user_agent='".$targetAmountForAgents."',last_modify_by_user='".$today."' where user_id='".$userId."' and target_year='".$presentYear."' and target_month='".$presentMonth."'");
		}
		else
		{
			$executeQuery = mysqli_query($conn,"insert into set_monthly_target set user_id='".$userId."',target_year='".$presentYear."',target_month='".$presentMonth."',target_amount_by_user_org='".$targetAmountForOrganization."',target_amount_by_user_upcoming_org='".$targetAmountForUpcomingOrganization."',target_amount_by_user_agent='".$targetAmountForAgents."',last_modify_by_user='".$today."',target_for_date='".$today."'");
		}

		if($executeQuery)
		{
			$actionById = $userId; 
			$logType = "Set Monthly Target By Employee";
			$logDetails = "Target for ".$presentMonth."/".$presentYear." for the Organization Id: ".$organizationId." -is set by: ".$actionById;
			$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);

			echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=setMonthlyTargetEmployee?errMsg=Target Updated Successfully.'>";
		}
		else
		{
			echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=setMonthlyTargetEmployee?errMsg=Error In Target Update.'>";
		}
	}
?>