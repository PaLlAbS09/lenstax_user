<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") 
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
	}
	else
	{ 
		include 'databaseConnection.php';
	
		$jobRole = $_POST['jobRole'];
		$todoTitleId = $function->dataDecryption($_POST['todoTitleId']);
	    
	    if($jobRole=='UpdateInfoButton')
		{
			$statusCode = 0;

			$select = mysqli_query($conn,"select * from push_notification_user_status where important_status='1' and notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			if(mysqli_num_rows($select)>0)
			{
				$statusCode = 0;
				$updatePushNotificationUserStatus = mysqli_query($conn,"update push_notification_user_status set important_status='0' where notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		    else
		    {
		    	$statusCode = 1;
		    	$updatePushNotificationUserStatus = mysqli_query($conn,"update push_notification_user_status set important_status='1' where notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		    }
		    echo $statusCode;
		}
		else if($jobRole=='UpdateFavoriteButton')
		{
			$statusCode = 0;

			$select = mysqli_query($conn,"select * from push_notification_user_status where starred_status='1' and notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			if(mysqli_num_rows($select)>0)
			{
				$statusCode = 0;
				$updatePushNotificationUserStatus = mysqli_query($conn,"update push_notification_user_status set starred_status='0' where notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		    else
		    {
		    	$statusCode = 1;
		    	$updatePushNotificationUserStatus = mysqli_query($conn,"update push_notification_user_status set starred_status='1' where notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		    }
		    echo $statusCode;
		}
		else if($jobRole=='UpdateDeleteButton')
		{
			$statusCode = 0;

			$select = mysqli_query($conn,"select * from push_notification_user_status where status='1' and notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			if(mysqli_num_rows($select)>0)
			{
				$statusCode = 0;
				$updatePushNotificationUserStatus = mysqli_query($conn,"update push_notification_user_status set status='0' where notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
			}
		    else
		    {
		    	$statusCode = 1;
		    	$updatePushNotificationUserStatus = mysqli_query($conn,"update push_notification_user_status set status='1' where notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		    }
		    echo $statusCode;
		}
		else if($jobRole=='UpdateReadButton')
		{
			$updatePushNotificationUserStatus = mysqli_query($conn,"update push_notification_user_status set read_status='1' where notification_id='".$todoTitleId."' and notify_to='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		    echo $updatePushNotificationUserStatus;
		}
		else
		{
			echo "3";
		}
	}
?>  