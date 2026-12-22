<?php
	// Assuming this is the API endpoint that Server A is connecting to
	$apiEndpoint = '/agentcrmorganizationinmaincrmAPI';

	// Check if the request method is POST
	if ($_SERVER['REQUEST_METHOD'] === 'POST') 
	{
	    // Get the data sent by Server A
	    $data = json_decode(file_get_contents('php://input'), true);
	    
	    // Access individual values
	    //ORGANIZATION DETAILS
	    $organization_name = $data['organization_name'];
		$organization_address = $data['organization_address'];
		$organization_vill_town = $data['organization_vill_town'];
		$organization_district = $data['organization_district'];
		$organization_state = $data['organization_state'];
		$organization_cin = $data['organization_cin'];
		$organization_pan = $data['organization_pan'];
		$organization_gst = $data['organization_gst'];
		$organization_tan = $data['organization_tan'];
		$organization_pfr = $data['organization_pfr'];
		$organization_esicr = $data['organization_esicr'];
		$organization_ptax = $data['organization_ptax'];
		$startup_reg = $data['startup_reg'];
		$organization_type = $data['organization_type'];
		$organization_nature = $data['organization_nature'];
		$organization_group = $data['organization_group'];
		$organization_gst_type = $data['organization_gst_type'];
		$is_gst_audited = $data['is_gst_audited'];
		$is_company_audited = $data['is_company_audited'];
		$is_incometax_audited = $data['is_incometax_audited'];
		$organization_remarks = $data['organization_remarks'];
		$create_on = $data['create_on'];
		$create_by = $data['create_by'];
		$dedicated_manager = $data['dedicated_manager'];
		$based_on_positivity = $data['based_on_positivity'];
		$based_on_lead = $data['based_on_lead'];
		$previous_dues = $data['previous_dues'];
		$opening_balance = $data['opening_balance'];
		$deducted_amount = $data['deducted_amount'];
		$opening_balance = str_replace(',', '', $opening_balance);

		//CUSTOMER DETAILS
		$full_name = $data['full_name'];
		$address = $data['address'];
		$contact_number = $data['contact_number'];
		$whatsapp_number = $data['whatsapp_number'];
		$email = $data['email'];
		$adhaar_number = $data['adhaar_number'];
		$adhaar_image_file = $data['adhaar_image_file'];
		$pan_number = $data['pan_number'];
		$pan_image_file = $data['pan_image_file'];
		$added_by = $data['added_by'];
		$added_date_time = $data['added_date_time'];
		$description = $data['description']."PAN: ".$pan_number."ADHAAR: ".$adhaar_number;
		$remarks = $data['remarks'];

		// Process the data
	    // For example, print the received data

	    function splitFullName($full_name) 
	    {
		    $name_parts = preg_split('/\s+/', trim($full_name)); // Split by spaces and trim extra spaces
		    $name_count = count($name_parts);

		    if ($name_count === 1) 
		    {
		        return [
		            'first_name' => $name_parts[0],
		            'middle_name' => '',
		            'last_name' => ''
		        ];
		    } 
		    elseif ($name_count === 2) 
		    {
		        return [
		            'first_name' => $name_parts[0],
		            'middle_name' => '',
		            'last_name' => $name_parts[1]
		        ];
		    }
		    else 
		    {
		        return [
		            'first_name' => $name_parts[0],
		            'middle_name' => implode(' ', array_slice($name_parts, 1, -1)),
		            'last_name' => $name_parts[$name_count - 1]
		        ];
		    }
		}

		// Call the function and get the result
		$name_parts = splitFullName($full_name);
		$first_name = $name_parts['first_name'];
		$middle_name = $name_parts['middle_name'];
		$last_name = $name_parts['last_name'];
	    
	    if (isset($data['organization_name'])) 
	    {
	    	$dbhost = 'localhost';
		    $dbuser = 'lenstaxuser_testcrm_user';  
		    $dbpass = '@*Ncxcx@LCy^';    
		    $dbname = 'lenstaxuser_testcrm_db'; 

		    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname); 

		    $chkCustomer = mysqli_num_rows(mysqli_query($conn,"select * from customer_master where mobile='".$contact_number."'"));
		    $error = "select * from customer_master where mobile='".$contact_number."'";
		    if($chkCustomer == 0)
		    {
			    $insertCustomer = mysqli_query($conn,"insert into customer_master set first_name='".$first_name."',middle_name='".$middle_name."',last_name='".$last_name."',address='".$address."',email='".$email."',mobile='".$contact_number."',whatsapp='".$whatsapp_number."',status='ACTIVE',block_status='Unblock',create_on='".$added_date_time."',create_by='".$added_by."',wallet='0',description_customer='".$description."'");
			    $customer_id = mysqli_insert_id($conn);
			    if($insertCustomer)
			    {
					$insertOrganization = mysqli_query($conn,"insert into organization_master set customer_id='".$customer_id."',branch_id='1',organization_name='".$organization_name."',organization_address='".$organization_address."',organization_vill_town='".$organization_vill_town."',organization_district='".$organization_district."',organization_state='".$organization_state."',organization_pan='".$organization_pan."',organization_type='".$organization_type."',organization_nature='".$organization_nature."',organization_gst_type='".$organization_gst_type."',organization_registration_date='',organization_turn_over='0.00',is_gst_audited='".$is_gst_audited."',create_on='".$create_on."',create_by='".$create_by."',based_on_positivity='".$based_on_positivity."',based_on_lead='".$based_on_lead."',dedicated_manager='".$dedicated_manager."',relationship_manager='1000001',organization_remarks='".$organization_remarks."',opening_balance='".$opening_balance."',status='2'");
			    	$aegers = "insert into organization_master set customer_id='".$customer_id."',branch_id='1',organization_name='".$organization_name."',organization_address='".$organization_address."',organization_vill_town='".$organization_vill_town."',organization_district='".$organization_district."',organization_state='".$organization_state."',organization_pan='".$organization_pan."',organization_type='".$organization_type."',organization_nature='".$organization_nature."',organization_gst_type='".$organization_gst_type."',organization_registration_date='',organization_turn_over='0.00',is_gst_audited='".$is_gst_audited."',create_on='".$create_on."',create_by='".$create_by."',based_on_positivity='".$based_on_positivity."',based_on_lead='".$based_on_lead."',dedicated_manager='".$dedicated_manager."',relationship_manager='1000001',organization_remarks='".$organization_remarks."',opening_balance='".$opening_balance."',status='2'";
			        if ($insertOrganization) 
			        {
			            echo json_encode(['status' => 'success']);
			        } 
			        else 
			        {
			            echo json_encode(['status' => $aegers]);
			        }		    	
			    }
			    else
			    {
			    	echo json_encode(['status' => 'Error in Customer Addition']);
			    }
			}
			else
			{
				echo json_encode(['status' => 'Customer already Added']);
			}
	    } 
	    else 
	    {
	        echo json_encode(['status' => 'Organization name not available']);
	    }
	}
	else 
	{
	    // Handle other HTTP methods or return an error
	    http_response_code(405); // Method Not Allowed
	    echo json_encode(['status' => 'Method not allowed']);
	}
?> 