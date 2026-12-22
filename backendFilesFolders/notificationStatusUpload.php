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

		$dmUploadStatus = $_POST['statusSelect'];
		$notificationId = $_POST['notificationStatusUpload'];
		$leadRemarks = $_POST['leadRemarks'];

		if($_POST['orgNumber'] == "")
		{
			$orgNumber = 'N/A';
		}
		else
		{
			$orgNumber = $_POST['orgNumber'];
		}

		$insertActivityLog = mysqli_query($conn,"insert into push_notification_dm_activity_log set notification_id='".$notificationId."',remarks='".$leadRemarks."',dm_given_status='".$dmUploadStatus."',organization_id='".$orgNumber."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',created_date_time='".date('Y-m-d H:i:s')."'");
		if($insertActivityLog)
		{
			$updateNotification = mysqli_query($conn,"update push_notification_details set dm_given_status='".$dmUploadStatus."' where notification_id='".$notificationId."'");
			if($updateNotification)
			{
				echo "<script>alert('Successfully Submitted !!!');location.href='../listNotification'</script>";
			}
			else
			{
				echo "<script>alert('Error in Updating !!!');location.href='../listNotification'</script>";
			}            
        }
        else
        {
            echo "<script>alert('Error !!!');location.href='../listNotification'</script>";
        }
	}
?>