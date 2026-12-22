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
			$chkVal = mysqli_query($conn,"select * from blog_content where blog_id='".$function->dataDecryption($_POST['blogId'])."'");
			if(mysqli_num_rows($chkVal)>0)
			{
				if($role=="activeBlog")
				{
					$update = mysqli_query($conn,"update blog_content set status='active' where blog_id='".$function->dataDecryption($_POST['blogId'])."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Activation of Blog";
						$logDetails = "Blog id: ".$function->dataDecryption($_POST['blogId'])." -is activated by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else if($role=="inactiveBlog")
				{
					$update = mysqli_query($conn,"update blog_content set status='inactive' where blog_id='".$function->dataDecryption($_POST['blogId'])."'");
					if($update)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Deactivation of Blog";
						$logDetails = "Blog id: ".$function->dataDecryption($_POST['blogId'])." -is deactivated by: ".$userId;
						$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);

						echo "1";
					}
					else
					{
						echo "0";
					}
				}
				else if($role=="deleteBlog")
				{
					$delete = mysqli_query($conn,"delete from blog_content where blog_id='".$function->dataDecryption($_POST['blogId'])."'");
					if($delete)
					{
						$userId = $_SESSION['userDataLenstaxCrm']['user_id']; 
						$logType = "Deletion of Blog";
						$logDetails = "Blog id: ".$function->dataDecryption($_POST['blogId'])." -is deleted by: ".$userId;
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
					echo "3";
				}
			}
			else
			{
				echo "4";
			}
		} 
	}
?>