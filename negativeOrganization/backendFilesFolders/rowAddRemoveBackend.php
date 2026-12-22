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
			$role = $_POST['role'];

			if($role=="addNewRow")
			{
				$organizationId = $_POST['organizationId'];
				$description = str_replace("~","&",$_POST['description']);
				
				if($organizationId!="" && $description!="")
				{
					$baseArray = array("organizationId"=>$organizationId,"description"=>$description);
					if(isset($_SESSION['scheduleDetails']) && $_SESSION['scheduleDetails']!="")
					{
						array_push($_SESSION['scheduleDetails'],$baseArray);
					}
					else
					{
						$_SESSION['scheduleDetails'] = array($baseArray);
					}
				}
 
 				$count = count($_SESSION['scheduleDetails']);
				if($count>0 && isset($_SESSION['scheduleDetails']) && $_SESSION['scheduleDetails']!="")
				{
					$scheduleDetails = $_SESSION['scheduleDetails'];
					for($row=0;$row<$count;$row++)
					{
						if($scheduleDetails[$row]['organizationId']!="")
						{
							if($scheduleDetails[$row]['organizationId']==0)
							{
								echo "<tr><td>".$scheduleDetails[$row]['organizationId']."</td><td>Others</td><td>".$scheduleDetails[$row]['description']."</td><td><input type='button' value='Remove' class='btn btn-danger btn-sm' onclick='removeRow(".$row.")'></td></tr>";
							}
							else
							{
								$selectOrganization = mysqli_query($conn,"select organization_name from organization_master where organization_id='".$scheduleDetails[$row]['organizationId']."'");
								$rowOrganization = mysqli_fetch_array($selectOrganization);
								echo "<tr><td>".$scheduleDetails[$row]['organizationId']."</td><td>".$rowOrganization['organization_name']."</td><td>".$scheduleDetails[$row]['description']."</td><td><input type='button' value='Remove' class='btn btn-danger btn-sm' onclick='removeRow(".$row.")'></td></tr>";
							}
						}
					}
				}
			}
			else if($role=="removeRow")
			{
				$key = $_POST['rowIdVal'];
				$scheduleDetails = $_SESSION['scheduleDetails']; 
				$scheduleDetails[$key]["organizationId"] = "";
				$scheduleDetails[$key]["description"] = "";
				$_SESSION['scheduleDetails'] = $scheduleDetails;
				
				$count = count($_SESSION['scheduleDetails']);
				if($count>0 && isset($_SESSION['scheduleDetails']) && $_SESSION['scheduleDetails']!="")
				{
					$scheduleDetails = $_SESSION['scheduleDetails'];
					for($row=0;$row<$count;$row++)
					{
						if($scheduleDetails[$row]['organizationId']!="")
						{
							if($scheduleDetails[$row]['organizationId']==0)
							{
								echo "<tr><td>".$scheduleDetails[$row]['organizationId']."</td><td>Others</td><td>".$scheduleDetails[$row]['description']."</td><td><input type='button' value='Remove' class='btn btn-danger btn-sm' onclick='removeRow(".$row.")'></td></tr>";
							}
							else
							{
								$selectOrganization = mysqli_query($conn,"select organization_name from organization_master where organization_id='".$scheduleDetails[$row]['organizationId']."'");
								$rowOrganization = mysqli_fetch_array($selectOrganization);
								echo "<tr><td>".$scheduleDetails[$row]['organizationId']."</td><td>".$rowOrganization['organization_name']."</td><td>".$scheduleDetails[$row]['description']."</td><td><input type='button' value='Remove' class='btn btn-danger btn-sm' onclick='removeRow(".$row.")'></td></tr>";
							}
						}
					}
				}
			}
		}
	}
?>  