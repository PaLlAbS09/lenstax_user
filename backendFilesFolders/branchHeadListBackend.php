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
		if(in_array(108, $user_roles) || in_array(109, $user_roles))
		{
			$role = $_POST['role'];
			
			if($role=="branchHeadAdd")
			{
				$selectBranch = strtoupper($_POST['selectBranch']);
				$selectBranch = str_replace("~","&",$selectBranch);
				$selectBranch = mysqli_real_escape_string($conn,$selectBranch);
				$selectBranchHeadName = $_POST['selectBranchHeadName'];

				$numRows = mysqli_query($conn,"select * from branch_head_details where branch_id='".$selectBranch."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into branch_head_details set branch_id='".$selectBranch."',branch_head_id='".$selectBranchHeadName."',parent_id='1000001'");
					$id = mysqli_insert_id($conn);
					if($insert)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Add New Branch Head";
						$logDetails = "Branch id: ".$selectBranch." Branch Head Id: ".$selectBranchHeadName." -is added by: ".$userId; 
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else
				{
					echo "2";
				}
			} 
			else if($role=="updateBranchDetails")
			{
				$valueIdBranchHead = $function->dataDecryption($_POST['valueId']);
				$selectBranchHeadName = $_POST['selectBranchHeadName'];
				
				$update = mysqli_query($conn,"update branch_head_details set branch_head_id='".$selectBranchHeadName."' where id='".$valueIdBranchHead."'"); 
				if($update)
				{
					$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
					$logType = "Update State";
					$logDetails = "State id: ".$valueIdBranchHead." State Name: ".$stateName." -is updated by: ".$userId;
					$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

					echo "1";
				}
				else
				{
					echo "0";
				}
						
			}
		}
	}
?> 