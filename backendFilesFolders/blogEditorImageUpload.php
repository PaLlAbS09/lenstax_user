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

		if ( isset($_FILES['upload']['name']) )
		{
	        $file = $_FILES['upload']['tmp_name'];
	        $file_name = $_FILES['upload']['name'];
	        $file_name_array = explode(".", $file_name);
	        $extension = end($file_name_array);
	        $extension = strtolower($extension);
	        $new_image_name = date("Ymdhis").mt_rand(100,999).'-editor.' . $extension;
	        
	        $allowed_extension = array("jpg","jpeg", "gif", "png");
	        if(in_array($extension, $allowed_extension))
			{
	            move_uploaded_file($file, '../blogImage/editorImage/'.$new_image_name);
	            $function_number = $_GET['CKEditorFuncNum'];
	            $url = 'https://lenstax.com/testcrm/blogImage/editorImage/'.$new_image_name;
	            $message = '';
	            echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($function_number, '$url', '$message');</script>";
	        }
	    }
	}
?> 