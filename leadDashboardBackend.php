<?php 
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else
	{
		include 'base/databaseConnection.php';
	
		$returnJson = array();
		$data = array();
		
		if($_SESSION['userDataLenstaxCrm']['user_role']=="1" || $_SESSION['userDataLenstaxCrm']['user_role']=="7") 
		{
			$select = mysqli_query($conn,"select * from user_table where status='ACTIVE' order by first_name asc");
		}
		else
		{
			$select = mysqli_query($conn,"select * from user_table where status='ACTIVE' and user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."' order by first_name asc");
		}
		
		while($row = mysqli_fetch_array($select))
		{	
			$leadPending = 0;
			$leadProcess = 0;
			$leadWrong = 0;
			$leadPositive = 0;
			$leadNegative = 0;
			$leadProceedToCustomer = 0;
			$leadActionTaken = 0;	
			
			$selectLeadDetails = mysqli_query($conn,"select * from new_lead where assign_to='".$row['user_id']."'");
			while($rowLeadDetails = mysqli_fetch_array($selectLeadDetails))
			{
				if($rowLeadDetails['status']=="Pending")
				{
					$leadPending = $leadPending+1;
				}
				else if($rowLeadDetails['status']=="Process")
				{
					$leadProcess = $leadProcess+1;
				}
				else if($rowLeadDetails['status']=="Positive")
				{
					$leadPositive = $leadPositive+1;
				}
				else if($rowLeadDetails['status']=="Wrong Lead")
				{
					$leadWrong = $leadWrong+1;
				}
				else if($rowLeadDetails['status']=="Negetive")
				{
					$leadNegative = $leadNegative+1;
				}
				else if($rowLeadDetails['status']=="Proceed To Customer")
				{
					$leadProceedToCustomer = $leadProceedToCustomer+1;
				}
				$selectActionTaken = mysqli_query($conn,"select * from lead_activity_log where user_id='".$row['user_id']."' and lead_id='".$rowLeadDetails['lead_id']."'");
				if(mysqli_num_rows($selectActionTaken)>1)
				{
					$leadActionTaken = $leadActionTaken+1;
				}
			} 
			
			if(mysqli_num_rows($selectLeadDetails)>0)
			{
				$data['user_full_name'] = $row['first_name']." ".$row['middle_name']." ".$row['last_name'];
				$data['Pending'] = $leadPending;
				$data['Process'] = $leadProcess;
				$data['Positive'] = $leadPositive;
				$data['WrongLead'] = $leadWrong;
				$data['Negetive'] = $leadNegative;
				$data['ProceedToCustomer'] = $leadProceedToCustomer;
				$data['ActionTaken'] = $leadActionTaken;
			
				$returnJson[] = $data;
			}
		}
		echo json_encode($returnJson);
	}
?> 