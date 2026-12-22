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
	
		if($_SESSION['userDataLenstaxCrm']['user_id']=="1000001" || $_SESSION['userDataLenstaxCrm']['user_id']=="1000027")
		{
			$select = mysqli_query($conn,"select * from new_lead");
		}
		else
		{
			$select = mysqli_query($conn,"select * from new_lead where user_id='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
		}
		
		$leadPending = 0;
		$leadProcess = 0;
		$leadPositive = 0;
		$leadNegative = 0;
		$leadProceedToCustomer = 0;
		$totalLead = 0;
		
		while($row = mysqli_fetch_array($select))
		{
			if($row['status']=="Pending")
			{
				$leadPending = $leadPending+1;
			}
			else if($row['status']=="Process")
			{
				$leadProcess = $leadProcess+1;
			}
			else if($row['status']=="Positive")
			{
				$leadPositive = $leadPositive+1;
			}
			else if($row['status']=="Wrong Lead")
			{
				$leadNegative = $leadNegative+1;
			}
			else if($row['status']=="Negetive")
			{
				$leadNegative = $leadNegative+1;
			}
			else if($row['status']=="Proceed To Customer")
			{
				$leadProceedToCustomer = $leadProceedToCustomer+1;
			}
		}
		$totalLead = $leadPending+$leadProcess+$leadPositive+$leadNegative+$leadProceedToCustomer;
		echo $totalLead."~".$leadPending."~".$leadProcess."~".$leadPositive."~".$leadNegative."~".$leadProceedToCustomer
	}
?>