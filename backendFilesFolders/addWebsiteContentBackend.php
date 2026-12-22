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
			function slug($text)
			{ 
				// replace non letter or digits by -
				$text = preg_replace('~[^\\pL\d]+~u', '-', $text);
				// trim
				$text = trim($text, '-');
				// transliterate
				$text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
				// lowercase
				$text = strtolower($text);
				// remove unwanted characters
				$text = preg_replace('~[^-\w]+~', '', $text);
				if (empty($text))
				{
					return 'n-a';
				}
				return $text;
			}
			
			$insert = $_POST["insert"]; 
	        $title = mysqli_real_escape_string($conn, strip_tags($_POST["title"]));
	        $desc = mysqli_real_escape_string($conn, strip_tags($_POST["desc"]));
	        $meta_tags = mysqli_real_escape_string($conn, strip_tags($_POST["meta_tags"]));
	        $meta_desc = mysqli_real_escape_string($conn, strip_tags($_POST["meta_desc"]));
	        $gtm_tag = mysqli_real_escape_string($conn, strip_tags($_POST["gtm_tag"]));
	        $content_code = $_POST["cat_id"];
	        $content_url = slug($title);
	        
	        
	        $body = $_POST["body"];
	        $ref = $_POST["ref"];
	        $content_by = $_SESSION['userDataLenstaxCrm']['user_id'];
	        $date = date('Y-M-d H:i:s');

	        if ($ref != "") {
	            if ($insert == "content") {
	                if ($title != "") {
                        if ($body != "") {
                            $up_sql = "UPDATE website_content SET title = '".$title."', gtm_tag = '".$gtm_tag."', content_code ='".$content_code."', content = '".$body."', content_added_time = '".$date."', content_by = '".$content_by."', meta_tags = '".$meta_tags."', meta_desc = '".$meta_desc."', content_url = '".$content_url."', status = 'active' WHERE ref = '".$ref."'";
                            if ( mysqli_query($conn, $up_sql) ) {
                                http_response_code(200);
                                echo json_encode(array('resp_code'=>200, 'message'=>'Content Uploaded'));
                            } else {
                                http_response_code(200);
                                echo json_encode(array('resp_code'=>400, 'message'=>'Something Happened. Try to Reload !'));
                            }
                        } else {
                            http_response_code(200);
                            echo json_encode(array('resp_code'=>400, 'message'=>'Content Body can not be empty'));
                        }
	                } else {
	                    http_response_code(200);
	                    echo json_encode(array('resp_code'=>400, 'message'=>'Content Title can not be empty')); 
	                }
	            } else {
	                http_response_code(200);
	                echo json_encode(array('resp_code'=>400, 'message'=>'Something Happened'));
	            }
	        } 
	        else {
	            http_response_code(200);
	            echo json_encode(array('resp_code'=>400, 'message'=>'Add Content Image First')); 
	        }
		}
	}
?> 