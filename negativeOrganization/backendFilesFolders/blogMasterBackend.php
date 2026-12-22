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
		if(in_array(50, $user_roles))
		{
			$role = $_POST['role']; 
			
			if($role=="departmentAdd")
			{ 
				$departmentName = strtoupper($_POST['departmentName']);
				$departmentName = str_replace("~","&",$departmentName);
				$departmentName = mysqli_real_escape_string($conn,$departmentName);
				$numRows = mysqli_query($conn,"select * from content_code where con_code_name='".$departmentName."' and parent_name='0'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into content_code set con_code_name='".$departmentName."',parent_name='0',status='ACTIVE'");
					if($insert)
					{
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
			else if($role=="departmentUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$departmentName = strtoupper($_POST['departmentName']);
				$departmentName = str_replace("~","&",$departmentName);
				$departmentName = mysqli_real_escape_string($conn,$departmentName);
				$numRows = mysqli_query($conn,"select * from content_code where con_code_name='".$departmentName."' and id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$update = mysqli_query($conn,"update content_code set con_code_name='".$departmentName."' where id='".$valueId."'");
					if($update)
					{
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
			else if($role=="subDepartmentAdd")
			{
				$selectDepartment = $_POST['selectDepartment'];
				$subDepartmentName = strtoupper($_POST['subDepartmentName']);
				$subDepartmentName = str_replace("~","&",$subDepartmentName);
				$subDepartmentName = mysqli_real_escape_string($conn,$subDepartmentName);
				
				$numRows = mysqli_query($conn,"select * from content_code where parent_name='".$selectDepartment."' and con_code_name='".$subDepartmentName."'");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"insert into content_code set parent_name='".$selectDepartment."',con_code_name='".$subDepartmentName."',status='ACTIVE'");
					if($insert)
					{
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
			else if($role=="subDepartmentUpdate")
			{
				$valueId = $function->dataDecryption($_POST['valueId']);
				$selectDepartment = $_POST['selectDepartment'];
				$subDepartmentName = strtoupper($_POST['subDepartmentName']);
				$subDepartmentName = str_replace("~","&",$subDepartmentName);
				$subDepartmentName = mysqli_real_escape_string($conn,$subDepartmentName);

				$numRows = mysqli_query($conn,"select * from content_code where parent_name='".$selectDepartment."' and con_code_name='".$subDepartmentName."' and id not in ('".$valueId."')");
				if(mysqli_num_rows($numRows)==0)
				{
					$insert = mysqli_query($conn,"update content_code set parent_name='".$selectDepartment."',con_code_name='".$subDepartmentName."' where id='".$valueId."'");
					if($insert)
					{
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
		}
	}
?>  