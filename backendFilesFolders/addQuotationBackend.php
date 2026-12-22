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
		if(in_array(44, $user_roles))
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
			$subject = $_POST["subject"]; 
			$description = $_POST["description"]; 
			$customerName = $_POST["customerName"]; 
			$contact = $_POST["contact"]; 
	        $body = $_POST["body"];
	        if ($insert == "quotation") 
	        {
	            if ($body != "") 
	            {
	                $insert = mysqli_query($conn, "insert into quotation_details set quotation_subject='".$subject."',quotation_description='".$description."',customer_name='".$customerName."',customer_contact='".$contact."',quotation_body='".$body."',create_date='".date('Y-m-d')."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='1'");
	                // echo "insert into quotation_details set quotation_subject='".$subject."',quotation_description='".$description."',customer_name='".$customerName."',customer_contact='".$contact."',quotation_body='".$body."',create_date='".date('Y-m-d')."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='1'";
	                $quotationId = $function->dataEncryption(mysqli_insert_id($conn));
	                $test = "insert into quotation_details set quotation_subject='".$subject."',quotation_description='".$description."',customer_name='".$customerName."',customer_contact='".$contact."',quotation_body='".$body."',create_date='".date('Y-m-d')."',created_by='".$_SESSION['userDataLenstaxCrm']['user_id']."',status='1'";
	                if ($insert) 
	                {
	                    http_response_code(200);
	                    echo json_encode(array('resp_code'=>200, 'message'=>'Quotation Uploaded', 'quoTationId'=>$quotationId));
	                }
                 	else 
                 	{
	                    http_response_code(200);
	                    echo json_encode(array('resp_code'=>400, 'message'=>'Something Happened. Try to Reload !', 'Test'=>$test));
	                }
	            }
	         	else 
	         	{
	                http_response_code(200);
	                echo json_encode(array('resp_code'=>400, 'message'=>'Quotation Body can not be empty'));
	            }
	        }
	        else 
	        {
                http_response_code(200);
                echo json_encode(array('resp_code'=>400, 'message'=>'Something Happened'));
            }
		}
	}
?> 