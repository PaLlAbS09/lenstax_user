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
	        $department = mysqli_real_escape_string($conn, strip_tags($_POST["cat_id"]));
	        $sub_department = mysqli_real_escape_string($conn, strip_tags($_POST["sub_cat_id"])); 
	        $content_code = mysqli_real_escape_string($conn, strip_tags($_POST["sub_cat"]));
	        $blog_url = slug($title);
	        
	        
	        $body = $_POST["body"];
	        $ref = $_POST["ref"];
	        $blog_by = $_SESSION['userDataLenstaxCrm']['user_id'];
	        $date = date('Y-M-d H:i:s');

	        if ($ref != "") {
	            if ($insert == "blog") {
	                if ($title != "") {
	                    if ($desc != "") {
	                        if ($body != "") {
	                            $up_sql = "UPDATE blog_content SET blog_title = '$title', gtm_tag = '$gtm_tag', department = '$department', sub_department='$sub_department', content_code ='$content_code', blog_desc_short = '$desc', blog_content = '".$body."', blog_added_time = '$date', blog_by = '$blog_by', meta_tags = '$meta_tags', meta_desc = '$meta_desc', blog_url = '$blog_url', status = 'active' WHERE ref = '$ref'";
	                            if($up_sql)
								{
									$userId = $_SESSION['userDataLenstaxCrm']['user_id'];
									$logType = "Insert Blog";
									$logDetails = "Blog Title: ".$title." -added by: ".$userId;
									$logInsert = $function->insertLogDetails($userId, $logType, $logDetails);
								}
	                            if ( mysqli_query($conn, $up_sql) ) {
	                                http_response_code(200);
	                                echo json_encode(array('resp_code'=>200, 'message'=>'Blog Uploaded'));
	                            } else {
	                                http_response_code(200);
	                                echo json_encode(array('resp_code'=>400, 'message'=>'Something Happened. Try to Reload !'));
	                            }
	                        } else {
	                            http_response_code(200);
	                            echo json_encode(array('resp_code'=>400, 'message'=>'Blog Body can not be empty'));
	                        }
	                    } else {
	                        http_response_code(200);
	                        echo json_encode(array('resp_code'=>400, 'message'=>'Blog Short Description can not be empty'));
	                    }
	                } else {
	                    http_response_code(200);
	                    echo json_encode(array('resp_code'=>400, 'message'=>'Blog Title can not be empty')); 
	                }
	            } else {
	                http_response_code(200);
	                echo json_encode(array('resp_code'=>400, 'message'=>'Something Happened'));
	            }
	        } 
	        else {
	            http_response_code(200);
	            echo json_encode(array('resp_code'=>400, 'message'=>'Add Blog Image First')); 
	        }
		}
	}
?> 