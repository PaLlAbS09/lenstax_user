<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")  
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else
	{
		include '../base/databaseConnection.php';

		$presentMonthLastDate = date('t', strtotime(date('Y-m-d')."-0 month"));  
		$presentMonth = date('m', strtotime(date('Y-m-d')."-0 month"));
		$presentMonthLetter = date('F', strtotime(date('Y-m-d')."-0 month"));
		$previousYear = date('Y', strtotime(date('Y-m-d')."-0 month"));
		$previousMonthLastDate = date('t', strtotime(date('Y-m-d')."-1 month"));

		$salaryStatus = $_POST['status']; 
		$userId = $_POST['userId']; 
		$basicSalary = $_POST['basicSalary'];  
		$incentive = $_POST['incentive'];
		$tictoIncentive = $_POST['tictoIncentive'];
		$eveningdeskIncentive = $_POST['eveningdeskIncentive'];
		$grossSalary = $_POST['grossSalary']; 
		$advanceAmount = $_POST['advanceAmount']; 
		$extraAllowance = $_POST['extraAllowance']; 
		$netSalary = $_POST['netSalary']; 
		$salaryMonth = $_POST['month']; 
		$salaryYear = $_POST['year']; 
		
		if($salaryStatus=="lockSalary")
		{
			$insertSalary = mysqli_query($conn,"insert into ems_salary_details set user_id='".$userId."',basic_salary='".$basicSalary."',total_incentive='".$incentive."',ticto_incentive='".$tictoIncentive."',eveningdesk_incentive='".$eveningdeskIncentive."',gross_salary='".$grossSalary."',advance_amount='".$advanceAmount."',extra_allowance='".$extraAllowance."',net_salary='".$netSalary."',salary_month='".$presentMonth."',salary_year='".$previousYear."',upload_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',upload_date_time='".date('Y-m-d H:i:s')."',status='1'");
			
			if($pendingIncentive!=0.00)
			{
				mysqli_query($conn, "update user_incentive_table set incentive_taken='1',incentive_taken_date='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0' and admin_approve='1'"); 
			}
			if($advanceAmount!=0.00 && $advanceAmount!="")
			{
				$deductionLeft = $advanceAmount;
				$resAdv = mysqli_query($conn, "SELECT advance_amount, adjusted_amount, created_on FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' ORDER BY created_on ASC");
				if($resAdv) {
					while ($rowAdv = mysqli_fetch_array($resAdv)) {
						if ($deductionLeft <= 0) break;
						
						$currentAdvance = $rowAdv['advance_amount'] ? $rowAdv['advance_amount'] : 0;
						$currentAdjusted = $rowAdv['adjusted_amount'] ? $rowAdv['adjusted_amount'] : 0;
						$remainingOnThis = $currentAdvance - $currentAdjusted;
						
						if ($remainingOnThis > 0) {
							if ($deductionLeft >= $remainingOnThis) {
								$deductNow = $remainingOnThis;
								$newAdjusted = $currentAdjusted + $deductNow;
								$newAdvanceTaken = '1';
							} else {
								$deductNow = $deductionLeft;
								$newAdjusted = $currentAdjusted + $deductNow;
								$newAdvanceTaken = '0';
							}
							
							$updateQuery = "UPDATE user_advance_table SET adjusted_amount='$newAdjusted', advance_taken='$newAdvanceTaken', remarks='Adjusted from Salary'";
							if ($newAdvanceTaken == '1') {
								$updateQuery .= ", advance_taken_date='".date('Y-m-d H:i:s')."'";
							}
							$updateQuery .= " WHERE user_id='$userId' AND advance_amount='{$rowAdv['advance_amount']}' AND created_on='{$rowAdv['created_on']}' AND advance_taken='0' LIMIT 1";
							
							mysqli_query($conn, $updateQuery);
							$deductionLeft -= $deductNow;
						}
					}
				}
			}
			if($tictoIncentive!=0.00)
			{
				$updateTictoIncentiveStatus = mysqli_query($conn, "update user_ticto_incentive set incentive_taken='1',incentive_lock_date_time='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0'"); 
				if ($updateTictoIncentiveStatus)
                {
                    $encryptedId = $function->dataEncryption($userId);
                    $_GET['value'] = $encryptedId;

                    ob_start();
                    include 'tictoIncentiveBackend.php';
                    ob_end_clean();
                }
			}
			if($eveningdeskIncentive!=0.00)
			{
				$updateEveningdeskIncentiveStatus = mysqli_query($conn, "update user_eveningdesk_incentive set incentive_taken='1',incentive_lock_date_time='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0'");
				if ($updateEveningdeskIncentiveStatus)
                {
					$_GET["value"] = $userId;
					ob_start();
					include 'eveningdeskIncentiveBackend.php';
					ob_end_clean();
					
				}

			}
			if($insertSalary)
			{
				echo "1";
			}
			else
			{
				echo "0";
			}				
		}
		else
		{
			echo "3";
		}
	}
?>