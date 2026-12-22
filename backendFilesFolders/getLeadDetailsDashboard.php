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
		if($_SESSION['userDataLenstaxCrm']['user_role']==1 || $_SESSION['userDataLenstaxCrm']['user_role']==7 || $_SESSION['userDataLenstaxCrm']['user_role']==11)
		{
			$role = $_POST['role'];
			if($role=="getUnassignedLeadDetailsFilter")
			{
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdUnassignedFilter = $_POST['subLocationIdUnassignedFilter'];
				$leadSourceIdUnassignedFilter = $_POST['leadSourceIdUnassignedFilter'];
				$where = "assign_to=''";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdUnassignedFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdUnassignedFilter."'";
				}
				if($leadSourceIdUnassignedFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdUnassignedFilter."'";
				}
				
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from new_lead where ".$where);
					echo mysqli_num_rows($result);
				}
				else
				{
					echo "No Record Found";
				}
			}
			else if($role=="unassignedLeadDetailsTransfer")
			{
				$assignTo = $_POST['transferToUserUnassignedFilter'];
				$numberLimit = $_POST['numberLimitUnassignedFilter'];
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdUnassignedFilter = $_POST['subLocationIdUnassignedFilter'];
				$leadSourceIdUnassignedFilter = $_POST['leadSourceIdUnassignedFilter'];
				$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
				$where = "assign_to=''";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdUnassignedFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdUnassignedFilter."'";
				}
				if($leadSourceIdUnassignedFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdUnassignedFilter."'";
				}
				
				if($assignTo!="")
				{
					$query = mysqli_query($conn,"select * from new_lead where ".$where);
					if($numberLimit!="")
					{
						$numRows = mysqli_num_rows($query);
						if($numRows>=$numberLimit)
						{
							$query1 = mysqli_query($conn,"select * from new_lead where ".$where." order by id asc limit 0,".$numberLimit);
						}
					}
					
					while($row = mysqli_fetch_array($query1))
					{
						$update = mysqli_query($conn,"update new_lead set assign_to='".$assignTo."' where lead_id='".$row['lead_id']."'");
						$acitvityDetails = "Lead ID ".$row['lead_id']." is Assigned To ".$assignTo." By ".$assignBy;
						$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$row['lead_id']."',acitvity_details='".$acitvityDetails."'");
					}
					if($update)
					{
						echo '1';
					}
					else
					{
						echo '0';
					}
				}
				else
				{
					echo '2';
				}
			}
			else if($role=="getPendingLeadDetailsFilter")
			{
				$userIdPendingFilter = $function->dataDecryption($_POST['userIdPendingFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdPendingFilter = $_POST['subLocationIdPendingFilter'];
				$leadSourceIdPendingFilter = $_POST['leadSourceIdPendingFilter'];
				$where = "assign_to='".$userIdPendingFilter."' and status='Pending'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdPendingFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdPendingFilter."'";
				}
				if($leadSourceIdPendingFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdPendingFilter."'";
				}
				
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from new_lead where ".$where);
					echo mysqli_num_rows($result);
				}
				else
				{
					echo "No Record Found";
				}
			}
			else if($role=="pendingLeadDetailsTransferUnassign")
			{
				$userIdPendingFilter = $function->dataDecryption($_POST['userIdPendingFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdPendingFilter = $_POST['subLocationIdPendingFilter'];
				$leadSourceIdPendingFilter = $_POST['leadSourceIdPendingFilter'];
				$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
				$where = "assign_to='".$userIdPendingFilter."' and status='Pending'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdPendingFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdPendingFilter."'";
				}
				if($leadSourceIdPendingFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdPendingFilter."'";
				}
				
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from new_lead where ".$where);
					if(mysqli_num_rows($result)>0)
					{
						while($row = mysqli_fetch_array($result))
						{
							$update = mysqli_query($conn,"update new_lead set assign_to='' where lead_id='".$row['lead_id']."'");
							$acitvityDetails = "Lead ID ".$row['lead_id']." is Removed From ".$userIdPendingFilter." By ".$assignBy;
							$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$row['lead_id']."',acitvity_details='".$acitvityDetails."'");
						}
						if($update)
						{
							echo '1';
						}
						else
						{
							echo '0';
						}
					}
					else
					{
						echo '2';
					}
				}
				else
				{
					echo "No Record Found";
				}
			} 
			else if($role=="pendingLeadDetailsTransferPending")
			{
				$userIdPendingFilter = $function->dataDecryption($_POST['userIdPendingFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdPendingFilter = $_POST['subLocationIdPendingFilter'];
				$leadSourceIdPendingFilter = $_POST['leadSourceIdPendingFilter'];
				$assignTo = $_POST['transferToUserPendingFilter'];
				$numberLimit = $_POST['numberLimitPendingFilter'];
				$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
				$createdDate = date("Y-m-d")." ".date("H:i:s"); 
				
				$where = "assign_to='".$userIdPendingFilter."' and status='Pending'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdPendingFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdPendingFilter."'";
				}
				if($leadSourceIdPendingFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdPendingFilter."'";
				}

				if($assignTo!="")
				{
					$query = mysqli_query($conn,"select * from new_lead where ".$where);
					if($numberLimit!="")
					{
						$numRows = mysqli_num_rows($query);
						if($numRows>=$numberLimit)
						{
							$query1 = mysqli_query($conn,"select * from new_lead where ".$where." order by id asc limit 0,".$numberLimit);
						}
					}
					
					while($row = mysqli_fetch_array($query1))
					{
						$update = mysqli_query($conn,"update new_lead set assign_to='".$assignTo."',status='Pending' where lead_id='".$row['lead_id']."'");
						$acitvityDetails = "Lead ID ".$row['lead_id']." is Assigned To ".$assignTo." By ".$assignBy;
						$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$row['lead_id']."',acitvity_details='".$acitvityDetails."'");
					}
					if($update)
					{
						echo '1';
					}
					else
					{
						echo '0';
					}
				}
				else
				{
					echo '2';
				}
			}
			else if($role=="getProcessLeadDetailsFilter")
			{
				$userIdProcessFilter = $function->dataDecryption($_POST['userIdProcessFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdProcessFilter = $_POST['subLocationIdProcessFilter'];
				$leadSourceIdProcessFilter = $_POST['leadSourceIdProcessFilter'];
				$where = "assign_to='".$userIdProcessFilter."' and status='Process'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdProcessFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdProcessFilter."'";
				}
				if($leadSourceIdProcessFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdProcessFilter."'";
				}
				
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from new_lead where ".$where);
					echo mysqli_num_rows($result);
				}
				else
				{
					echo "No Record Found";
				}
			}
			else if($role=="processLeadDetailsTransfer")
			{
				$userIdProcessFilter = $function->dataDecryption($_POST['userIdProcessFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdPendingFilter = $_POST['subLocationIdProcessFilter'];
				$leadSourceIdPendingFilter = $_POST['leadSourceIdProcessFilter'];
				$assignTo = $_POST['transferToUserProcessFilter'];
				$numberLimit = $_POST['numberLimitProcessFilter'];
				$assignBy = $_SESSION['userDataLenstaxCrm']['user_id'];
				$createdDate = date("Y-m-d")." ".date("H:i:s"); 
				
				$where = "assign_to='".$userIdProcessFilter."' and status='Process'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdPendingFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdPendingFilter."'";
				}
				if($leadSourceIdPendingFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdPendingFilter."'";
				}

				if($assignTo!="")
				{
					$query = mysqli_query($conn,"select * from new_lead where ".$where);
					if($numberLimit!="")
					{
						$numRows = mysqli_num_rows($query);
						if($numRows>=$numberLimit)
						{
							$query1 = mysqli_query($conn,"select * from new_lead where ".$where." order by id asc limit 0,".$numberLimit);
						}
					}
					
					while($row = mysqli_fetch_array($query1))
					{
						$update = mysqli_query($conn,"update new_lead set assign_to='".$assignTo."' where lead_id='".$row['lead_id']."'");
						$acitvityDetails = "Lead ID ".$row['lead_id']." is Assigned To ".$assignTo." By ".$assignBy;
						$insertAcivity = mysqli_query($conn,"insert into lead_activity_log set user_id='".$assignBy."',lead_id='".$row['lead_id']."',acitvity_details='".$acitvityDetails."'");
					}
					if($update)
					{
						echo '1';
					}
					else
					{
						echo '0';
					}
				}
				else
				{
					echo '2';
				}
			}
			else if($role=="getPositiveLeadDetailsFilter")
			{
				$userIdPositiveFilter = $function->dataDecryption($_POST['userIdPositiveFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdPositiveFilter = $_POST['subLocationIdPositiveFilter'];
				$leadSourceIdPositiveFilter = $_POST['leadSourceIdPositiveFilter'];
				$where = "assign_to='".$userIdPositiveFilter."' and status='Positive'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdPositiveFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdPositiveFilter."'";
				}
				if($leadSourceIdPositiveFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdPositiveFilter."'";
				}
				
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from new_lead where ".$where);
					echo mysqli_num_rows($result);
				}
				else
				{
					echo "No Record Found";
				}
			}
			else if($role=="getWrongLeadLeadDetailsFilter")
			{
				$userIdWrongLeadFilter = $function->dataDecryption($_POST['userIdWrongLeadFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdWrongLeadFilter = $_POST['subLocationIdWrongLeadFilter'];
				$leadSourceIdWrongLeadFilter = $_POST['leadSourceIdWrongLeadFilter'];
				$where = "assign_to='".$userIdPositiveFilter."' and status='Wrong Lead'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdWrongLeadFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdWrongLeadFilter."'";
				}
				if($leadSourceIdWrongLeadFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdWrongLeadFilter."'";
				}
				
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from new_lead where ".$where);
					echo mysqli_num_rows($result);
				}
				else
				{
					echo "No Record Found";
				}
			}
			else if($role=="getNegetiveLeadDetailsFilter")
			{
				$userIdNegetiveFilter = $function->dataDecryption($_POST['userIdNegetiveFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdNegetiveFilter = $_POST['subLocationIdNegetiveFilter'];
				$leadSourceIdNegetiveFilter = $_POST['leadSourceIdNegetiveFilter'];
				$where = "assign_to='".$userIdNegetiveFilter."' and status='Negetive'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdNegetiveFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdNegetiveFilter."'";
				}
				if($leadSourceIdNegetiveFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdNegetiveFilter."'";
				}
				
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from new_lead where ".$where);
					echo mysqli_num_rows($result);
				}
				else
				{
					echo "No Record Found";
				}
			}
			else if($role=="deleteNegetiveLeadUser")
			{
				$userIdNegetive = $function->dataDecryption($_POST['userIdNegetive']);

				$result = mysqli_query($conn,"delete from new_lead where assign_to='".$userIdNegetive."' and status='Negetive'");
				if($result)
				{
					echo "1";
				}
				else
				{
					echo "0";
				}
			}
			else if($role=="getClosedLeadDetailsFilter")
			{
				$userIdClosedFilter = $function->dataDecryption($_POST['userIdClosedFilter']);
				$districtCondition = $_POST['districtCondition'];
				$natureOfBusiness = $_POST['natureOfBusiness'];
				$subLocationIdClosedFilter = $_POST['subLocationIdClosedFilter'];
				$leadSourceIdClosedFilter = $_POST['leadSourceIdClosedFilter'];
				$where = "assign_to='".$userIdClosedFilter."' and status='Proceed To Customer'";
				if($districtCondition!="")
				{
					$where = $where." and district_id='".$districtCondition."'";
				}
				if($natureOfBusiness!="")
				{
					$where = $where." and occupation_details='".$natureOfBusiness."'";
				}
				if($subLocationIdClosedFilter!="")
				{
					$where = $where." and sub_location_id='".$subLocationIdClosedFilter."'";
				}
				if($leadSourceIdClosedFilter!="")
				{
					$where = $where." and lead_source_id='".$leadSourceIdClosedFilter."'";
				}
				
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from new_lead where ".$where);
					echo mysqli_num_rows($result);
				}
				else
				{
					echo "No Record Found";
				}
			}
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?> 