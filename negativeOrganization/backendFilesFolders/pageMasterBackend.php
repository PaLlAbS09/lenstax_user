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
		$role = $_POST['role']; 
		
		
		if($role=="productUpdate")
		{
			$valueIdProduct = $function->dataDecryption($_POST['valueIdProduct']);
			$productName = $_POST['productName'];
			$professionalFees = $_POST['professionalFees'];

			$insert = mysqli_query($conn,"update page_content set price='".$professionalFees."' where page_id='".$valueIdProduct."'");
			if($insert)
			{
				echo "1";
			}
			else
			{
				echo "0";
			}
		}
	}
?> 