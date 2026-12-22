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
    	if(in_array(48, $user_roles))
		{
			$scheduleDetails = $_SESSION['scheduleDetails'];
			$submittedBy = $_SESSION['userDataLenstaxCrm']['user_id'];
			$scheduleDate = $_POST['dateSchedule'];
			$scheduleDateTime = date("Y-m-d H:i:s");
			$scheduleRemarks = mysqli_real_escape_string($conn,$_POST['remarksSchedule']); 

			$count = count($scheduleDetails);
			if($count>0 && isset($scheduleDetails) && $scheduleDetails!="")
			{
				$insertScheduleDetails = mysqli_query($conn,"insert into schedule_details set schedule_date='".$scheduleDate."',schedule_remarks='".$scheduleRemarks."',schedule_submit_date_time='".$scheduleDateTime."',user_id='".$submittedBy."'");
				$insertScheduleDetailsInsertId = mysqli_insert_id($conn);
				if($insertScheduleDetailsInsertId>0)
				{
					for($row=0;$row<$count;$row++)
					{
						if($scheduleDetails[$row]['organizationId']!="")
						{
							$organizationId = $scheduleDetails[$row]['organizationId'];
							$description = mysqli_real_escape_string($conn,$scheduleDetails[$row]['description']);

							$insertScheduleRowDetails = mysqli_query($conn,"insert into schedule_row_details set schedule_id='".$insertScheduleDetailsInsertId."',schedule_row_organization='".$organizationId."',schedule_row_description='".$description."',schedule_date_time='".$scheduleDateTime."',user_id='".$submittedBy."'");
						}
					}

					if($insertScheduleRowDetails)
					{
						$userId = $submittedBy;
						$logType = "Add New Schedule";
						$logDetails = "New Schedule Id: ".$insertScheduleDetailsInsertId." - is added by: ".$userId; 
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						$_SESSION['scheduleDetails'] = "";
						echo "<script>alert('Schedule Submitted Successfully.');location.href='../addSchedule';</script>";
					}
					else
					{
						$delete = mysqli_query($conn,"delete from schedule_details where id='".$insertScheduleDetailsInsertId."'");
						echo "<script>alert('Error In Schedule Details Table.');location.href='../addSchedule';</script>";
					}
				}
				else
				{
					echo "<script>alert('Error In Schedule Main Table.');location.href='../addSchedule';</script>";
				}
			}
			else
			{
				echo "<script>alert('Please Add Some Schedule Befor Submit.');location.href='../addSchedule';</script>";
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../addSchedule';</script>";
		}
	}
?> 