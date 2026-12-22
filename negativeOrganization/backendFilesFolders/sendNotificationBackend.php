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

		$notificationTitle = mysqli_real_escape_string($conn,$_POST['notificationTitle']);  
		$notificationDescription = mysqli_real_escape_string($conn,$_POST['notificationDescription']);
		$selectUserId = $_POST['selectUserId'];
		$imageFileName = $_FILES['imageFile']['name'];
		$imageFileTmpName = $_FILES['imageFile']['tmp_name'];
		$filepath = "../notificationFile/";

		$temp = 0;
		$insertNotificationDetails = mysqli_query($conn,"insert into push_notification_details set notification_date_time='".date("Y-m-d H:i:s")."',notification_title='".$notificationTitle."',notification_details='".$notificationDescription."',submitted_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		if($insertNotificationDetails)
		{
			$notificationId = mysqli_insert_id($conn);
			if($imageFileName!="")
			{
				$kaboom = explode(".",$imageFileName);
				$ext = end($kaboom);
				$ext = strtolower($ext);
				if($ext=="jpeg" || $ext=="jpg" || $ext=="png" || $ext=="pdf" || $ext=="docx" || $ext=="csv" || $ext=="xlsx" || $ext=="xls")
				{
					$newFileName = $notificationId.".".$ext;
					
					$upload = move_uploaded_file($imageFileTmpName,$filepath.$newFileName);
					if($upload)
					{
						mysqli_query($conn,"update push_notification_details set notification_file_name='".$newFileName."' where notification_id='".$notificationId."'");
					}
				}
			}
			if($notificationId>0) 
			{
				if($selectUserId[0]=="ALL")
				{
					$selectUser = mysqli_query($conn,"select user_id from user_table where status='ACTIVE'");
					while($rowUser = mysqli_fetch_array($selectUser))
					{
						$insertNotificationUserDetails = mysqli_query($conn,"insert into push_notification_user_status set notify_to='".$rowUser['user_id']."',notification_id='".$notificationId."'");
					}			
				}
				else
				{
					$arrayCount = count($selectUserId);
					while($temp<$arrayCount)
					{
						$insertNotificationUserDetails = mysqli_query($conn,"insert into push_notification_user_status set notify_to='".$selectUserId[$temp]."',notification_id='".$notificationId."'");

						$temp++;
					}
				}

				if($insertNotificationUserDetails)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Add New Notification";
					$logDetails = "Notification id: ".$notificationId." Notification Title: ".$notificationTitle." -is added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../addNotification?errMsg=Notification Submitted Successfully.'>";
				}
				else
				{
					echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../addNotification?errMsg=Error In Notification User Details Table.'>";
				}
			}
			else
			{
				echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../addNotification?errMsg=Error In Notification Details Table.'>";
			}
		}
		else
		{
			echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../addNotification?errMsg=Error In Notification Details Table.'>";
		}
	}
?>