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
    	if(in_array(13, $user_roles))
		{
			$id = $function->dataDecryption($_POST['selectUser']);
			$selectuser = mysqli_query($conn, "select * from user_table where user_id='".$id."'"); 
			$rowuser = mysqli_fetch_array($selectuser);
			$fullName = $rowuser['first_name']." ".$rowuser['middle_name']." ".$rowuser['last_name'];

			$cate = mysqli_query($conn,"update user_table set status='Delete' where user_id='".$id."'");
			if($cate=="1")
			{
				$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
				$logType = "Delete User";
				$logDetails = "User Id: ".$id."(".$fullName.") - is deleted by: ".$userId;
				$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

				echo "Deleted Successfully.";
			}
			else
			{
				echo "Database Error.";
			}	
		}
	}	
?> 