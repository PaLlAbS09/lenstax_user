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
	
		$tableDetails = '<div class="table-responsive"><table class="table"><thead><tr><th>Service Name</th><th>Service Fees</th><th>Service Cycle</th></tr></thead>';
		$select = mysqli_query($conn,"select * from service_subscribe where organization_id='".$_POST['organizationId']."'");
		if(mysqli_num_rows($select)>0)
		{
			$tableDetails = $tableDetails.'<tbody>';
			while($row = mysqli_fetch_array($select))
			{
				$selectService = mysqli_query($conn,"select * from service_master where id='".$row['service_id']."'");
				$rowService = mysqli_fetch_array($selectService);
				$serviceName = $rowService['service_name'];
				
				$tableDetails = $tableDetails.'<tr><td>'.$serviceName.'</td><td>'.$row['service_charge'].'</td><td>'.$row['service_charge_cycle'].'</td></tr>';
			}
			$tableDetails = $tableDetails.'</tbody></table></div>';
		}
		else
		{
			$tableDetails = $tableDetails.'<tbody><tr><td>No Data Found</td></tr></tbody></table></div>';
		}
		echo $tableDetails; 
	}
?> 