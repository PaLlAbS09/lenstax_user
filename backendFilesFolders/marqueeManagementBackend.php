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
    	if(in_array(95, $user_roles) || in_array(96, $user_roles))
		{
	    	$role = $_POST['role'];
				
			if($role=="marqueeAdd")
			{ 
				$marqueeName = strtoupper($_POST['marqueeName']);
				$marqueeName = str_replace("~","&",$marqueeName);
				$marqueeName = mysqli_real_escape_string($conn,$marqueeName);
				$insert = mysqli_query($conn,"insert into marquee_master set marquee_name='".$marqueeName."'");
				$id = mysqli_insert_id($conn);
				if($insert)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Add Marquee";
					$logDetails = "Marquee Id: ".$id." - is added by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			} 
			else if($role=="marqueeUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$marqueeName = strtoupper($_POST['marqueeName']);
				$marqueeName = str_replace("~","&",$marqueeName);
				$marqueeName = mysqli_real_escape_string($conn,$marqueeName);
				$update = mysqli_query($conn,"update marquee_master set marquee_name='".$marqueeName."' where id='".$valueId."'");
				if($update)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Update Marquee";
					$logDetails = "Marquee Id: ".$valueId." - is updated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			}
			else if($role=="inactiveMarquee") 
			{
				$marquee_id = $_POST['marquee_id'];
				$updateStatus1 = mysqli_query($conn,"update marquee_master set status='0' where id='".$marquee_id."'");
				if($updateStatus1)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Inactivation of Marquee";
					$logDetails = "Marquee Id: ".$marquee_id." - is inactivated by: ".$userId; 
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			}
			else if($role=="activeMarquee")
			{
				$marquee_id = $_POST['marquee_id'];
				$updateStatus2 = mysqli_query($conn,"update marquee_master set status='1' where id='".$marquee_id."'");
				if($updateStatus2)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
					$logType = "Activation of Marquee";
					$logDetails = "Marquee Id: ".$marquee_id." - is activated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='index';</script>";
		}	
	}
?>