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
			$data = $_POST["image"];
			$image_array_1 = explode(";", $data);
	        $image_array_2 = explode(",", $image_array_1[1]);
	        $data = base64_decode($image_array_2[1]);
	        $reference = mt_rand().'_'.time();
	        $imageName = $reference.'.jpg';
	        file_put_contents('../websiteImage/'.$imageName, $data);
	        $image_file = addslashes(file_get_contents('../websiteImage/'.$imageName));
	        $imgPath = '../websiteImage/'.$imageName;
	        $imgPath3 = 'https://lenstax.com/testcrm/websiteImage/'.$imageName;/* Need To Update On The Time of live */
	        function compress($source, $destination, $quality) {
	            $info = getimagesize($source);

	            if ($info['mime'] == 'image/jpeg') 
	                $image = imagecreatefromjpeg($source);

	            elseif ($info['mime'] == 'image/gif') 
	                $image = imagecreatefromgif($source);

	            elseif ($info['mime'] == 'image/png') 
	                $image = imagecreatefrompng($source);

	            imagejpeg($image, $destination, $quality);
	            return $destination;
	        } 
	        $destination_img = '../websiteImage/'.$imageName;
	        $d = compress($imgPath, $destination_img, 50);

	        $query = "INSERT INTO website_content (content_image, content_image_path, ref, status, content_added_time) VALUES ('$imageName', '$imgPath3', '$reference', 'pause', '$date')";
	        $statement = $conn->prepare($query);

	        if($statement->execute()) {
	            http_response_code(200);
	            echo json_encode(array('resp_code'=>200, 'message'=>'Image saved successfully', 'path'=>$imgPath3, 'ref'=>$reference));
	        }
		}
	}
?> 