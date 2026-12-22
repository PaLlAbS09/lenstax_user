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
			if($role=="getMarketingFilterDetails")
			{
				$userIdPendingFilter = $function->dataDecryption($_POST['userIdPendingFilter']);
				$statusIdPendingFilter = $_POST['statusIdPendingFilter'];
				$marketingEmployeeFilter = $_POST['marketingEmployeeFilter'];
				$where = "dm_id='".$userIdPendingFilter."' and dm_approval='1'";
				if($statusIdPendingFilter=="0")
				{
					$where = $where." and status='0'";
				}
				if($statusIdPendingFilter=="1")
				{
					$where = $where." and status='1'";
				}
				if($statusIdPendingFilter=="2")
				{
					$where = $where." and status='2'";
				}
				if($statusIdPendingFilter=="3")
				{
					$where = $where." and status='3'";
				}
				if($statusIdPendingFilter=="4")
				{
					$where = $where." and status='4'";
				}
				if($statusIdPendingFilter=="5")
				{
					$where = $where;
				}
				if($marketingEmployeeFilter!="")
				{
					$where = $where." and added_by='".$marketingEmployeeFilter."'";
				}
				if($where!="")
				{
					$result = mysqli_query($conn,"select * from marketing_details_data where ".$where);
					echo mysqli_num_rows($result);
				}
				else
				{
					echo "No Record Found";
				}
			}
			else if($role=="pendingLeadDetailsTransferPending")
			{
				$userIdPendingFilter = $function->dataDecryption($_POST['userIdPendingFilter']);
				$marketingEmployeeFilter = $_POST['marketingEmployeeFilter'];
				$assignTo = $_POST['transferToUserPendingFilter'];
				$numberLimit = $_POST['numberLimitPendingFilter'];
				$statusIdPendingFilter = $_POST['statusIdPendingFilter'];
				$where = "dm_id='".$userIdPendingFilter."' and dm_approval='1'";

				if($statusIdPendingFilter!="")
				{
					if($statusIdPendingFilter=="5")
					{
						$where = $where;
					}
					else
					{
						$where = $where." and status='".$statusIdPendingFilter."'";
					}
				}
				if($marketingEmployeeFilter!="")
				{
					$where = $where." and added_by='".$marketingEmployeeFilter."'";
				}
				if($assignTo!="")
				{
					$query = mysqli_query($conn,"select * from marketing_details_data where ".$where);
					// echo "select * from marketing_details_data where ".$where;
					if($numberLimit!="")
					{
						$numRows = mysqli_num_rows($query);
						if($numRows>=$numberLimit)
						{
							$query1 = mysqli_query($conn,"select * from marketing_details_data where ".$where." order by id asc limit 0,".$numberLimit);
						}
						while($row = mysqli_fetch_array($query1))
						{
							$update = mysqli_query($conn, "update marketing_details_data set dm_id='".$assignTo."' where id='".$row['id']."'");
						}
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
		}
		else
		{
			echo "<script>alert('You Dont Have Permission To Access This Page.');location.href='../index';</script>";
		}
	}
?> 