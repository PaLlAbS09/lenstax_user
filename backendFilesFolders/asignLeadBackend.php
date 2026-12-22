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
		$user = $_SESSION['userDataLenstaxCrm']['user_id']; 
		 
		$firstName = "";
		$middleName = "";
		$lastName = ""; 
		
		$assignTo = $_POST['assignTo'];
		$remarksAsignee = mysqli_real_escape_string($conn,str_replace("~","&",$_POST['remarksAsignee']));
		$id = $_POST['valueId'];
		
		$select = mysqli_query($conn,"select * from lead where id='".$id."'");
		$row = mysqli_fetch_array($select);
		
		$name = $row['lead_name'];
		$explode = explode(" ",$name);
		$count = count($explode);
		
		if($count>=3)
		{
			$firstName =  $explode[0];
			$lastName =  $explode[2];
			$middleName =  $explode[1];
		}
		else if($count==2)
		{
			$firstName =  $explode[0];
			$lastName =  $explode[1];
		}
		else if($count==1)
		{
			$firstName =  $row['lead_name'];
		}
		
		$insert = mysqli_query($conn,"insert into new_lead set first_name='".$firstName."',middle_name='".$middleName."',last_name='".$lastName."',address='".$row['lead_location']."',contact='".$row['lead_number']."',email_id='".$row['lead_email']."',assign_to='".$assignTo."',assign_by='".$user."',remarks='".$remarksAsignee."',created_on='".date("Y-m-d")."',status='Pending'");
		$acitvityDetails = "Lead ID ".$row['id']." is Assigned To ".$assignTo." By ".$user;
		$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$user."',acitvity_details='".$acitvityDetails."'");
		if($insert)
		{
			$update = mysqli_query($conn,"update lead set lead_status='Process Lead' where id='".$id."'");
			echo "Details Inserted Successfully...";
		}
		else
		{
			echo "Error In Database...";
		}
	}
?> 