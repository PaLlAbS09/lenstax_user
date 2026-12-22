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
		
		$cate = mysqli_query($conn,"SELECT * FROM content_code WHERE parent_name='$id'");
		echo '<option disabled="" selected="">Select Item</option>';
		while($option = mysqli_fetch_assoc($cate))
		{
			echo '<option value="'.$option['id'].'">'.$option['con_code_name'].'</option>';
		}
	}
?> 