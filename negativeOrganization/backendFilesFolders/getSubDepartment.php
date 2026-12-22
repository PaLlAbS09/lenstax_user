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

		$role = $_POST['role'];
		if($role=="getSubDepartment")
		{
			$state = mysqli_query($conn,"select * from content_code where parent_name='".$_POST['categoryId']."'");
			if(mysqli_num_rows($state)>0)
			{
				echo "<option value=''>Select Department </option>";
				while($rowState = mysqli_fetch_array($state))
				{
					echo "<option value='".$rowState['id']."'>".$rowState['con_code_name']."</option>";
				}
			}
			else
			{
				echo "<option value=''>No Department Available</option>";
			}
		}  
		else if($role=="getBlogCategory")
		{
			$state = mysqli_query($conn,"select * from content_code where parent_name='".$_POST['subCategoryId']."'");
			if(mysqli_num_rows($state)>0)
			{
				echo "<option value=''>Select Blog Catagory </option>";
				while($rowState = mysqli_fetch_array($state))
				{
					echo "<option value='".$rowState['id']."'>".$rowState['con_code_name']."</option>";
				}
			}
			else
			{
				echo "<option value=''>No Blog Catagory Available</option>";
			}
		}
	}
?>