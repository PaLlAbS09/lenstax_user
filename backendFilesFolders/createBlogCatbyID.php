<?php
 	session_start();
    if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
    }
    else
    {
        include 'databaseConnection.php';
        $id = $_POST['parent_id'];
		$categoryTitle = $_POST['categoryTitle'];
        echo "INSERT INTO content_code set con_code_name='".$categoryTitle."',parent_name='".$id."',status='ACTIVE'";
		/*
		$insert = mysqli_query($conn,"INSERT INTO content_code set con_code_name='".$categoryTitle."',parent_name='".$id."',status='ACTIVE'");
		if($insert)
		{
			echo "1";
		}
		else
		{
			echo "0";
		}*/
	}
?> 
