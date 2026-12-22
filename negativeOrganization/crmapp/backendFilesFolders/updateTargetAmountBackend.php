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
    	$role = $_POST['role'];
		if($role=="updateTargetAmount")
		{
			$today = date("Y-m-d");
			$nextMonthDate = date("Y-m-d");
			/*$nextMonthDate = date("Y-m-d",strtotime('+1 month'));*/
			//$nextMonthDate = $today;
			$nextMonthDateArr = explode("-",$nextMonthDate);
			$presentYear = $nextMonthDateArr[0];
			$presentMonth = $nextMonthDateArr[1];

    		$userId = $function->dataDecryption($_POST['userId']);
    		$targetAmountForOrganization = $_POST['targetAmountForOrganization'];
    		$targetAmountForUpcomingOrganization = $_POST['targetAmountForUpcomingOrganization']; 
    		$targetAmountForAgents = $_POST['targetAmountForAgents'];

    		$chkStatus = mysqli_query($conn,"select * from set_monthly_target where user_id='".$userId."' and target_year='".$presentYear."' and target_month='".$presentMonth."'");
			if(mysqli_num_rows($chkStatus)>0)
			{
				$executeQuery = mysqli_query($conn,"update set_monthly_target set target_amount_by_admin_org='".$targetAmountForOrganization."',target_amount_by_admin_upcoming_org='".$targetAmountForUpcomingOrganization."',target_amount_by_admin_agent='".$targetAmountForAgents."',last_modify_by_admin='".$today."' where user_id='".$userId."' and target_year='".$presentYear."' and target_month='".$presentMonth."'");
			}
			else
			{
				$executeQuery = mysqli_query($conn,"insert into set_monthly_target set user_id='".$userId."',target_year='".$presentYear."',target_month='".$presentMonth."',target_amount_by_admin_org='".$targetAmountForOrganization."',target_amount_by_admin_upcoming_org='".$targetAmountForUpcomingOrganization."',target_amount_by_admin_agent='".$targetAmountForAgents."',last_modify_by_admin='".$today."',target_for_date='".$today."'");
			}

			if($executeQuery)
			{
				$actionById = $_SESSION['userDataLenstaxCrm']['user_id']; 
				$logType = "Update Target Amount By Admin";
				$logDetails = "Target amount for User Id: ".$userId."(For ".$presentMonth."/".$presentYear.") -is updated by: ".$actionById;
				$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);

				echo "1";
			}
			else
			{
				echo "0";
			}
		} 
		else if($role=="updateTargetAmountEmployee") 
		{
			$today = date("Y-m-d");
			$presentYear = date("Y");
			$presentMonth = date("m");

			$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
    		$targetAmountForOrganization = $_POST['targetAmountForOrganization'];
    		$targetAmountForUpcomingOrganization = $_POST['targetAmountForUpcomingOrganization']; 
    		$targetAmountForAgents = $_POST['targetAmountForAgents'];
    		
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
				$logType = "Update Target Amount By Employee";
				$logDetails = "Target amount for ".$presentMonth."/".$presentYear." -is updated by: ".$actionById;
				$logInsert = $function->insertLogDetails($actionById, $logType, $logDetails);

				echo "1";
			}
			else
			{
				echo "0";
			}
		}
		else
		{
			echo "2";
		}
	}
?> 