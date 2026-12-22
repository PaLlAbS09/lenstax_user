<?php
	// Assuming this is the API endpoint that Server A is connecting to
	$apiEndpoint = '/chakkabazarIncentiveAPI';

	// Check if the request method is POST
	if ($_SERVER['REQUEST_METHOD'] === 'POST') 
	{
	    // Get the data sent by Server A
	    $data = json_decode(file_get_contents('php://input'), true);
	    /*echo "Received data from Server A:\n";
	    print_r($data);*/
	    
	    // Access individual values
	    $incentive = $data['incentive'];
	    $userId = $data['userId'];
	    $createdBy = $data['createdBy'];
	    $createdDateTime = $data['createdDateTime'];
	    $salaryMonth = $data['salaryMonth'];
	    $salaryYear = $data['salaryYear'];

	    // Process the data
	    // For example, print the received data
	    if (isset($data['incentive']) && isset($data['userId']) && isset($data['createdBy']) && isset($data['createdDateTime']) && isset($data['salaryMonth']) && isset($data['salaryYear'])) 
	    {
	    	$dbhost = 'localhost';
		    $dbuser = 'lenstaxuser_testcrm_user';  
		    $dbpass = '@*Ncxcx@LCy^';    
		    $dbname = 'lenstaxuser_testcrm_db'; 

		    // make a connection to mysql here
		    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);  
		    $selectUserChakkabazarIncentive = mysqli_num_rows(mysqli_query($conn,"select * from user_chakkabazar_incentive where incentive_month='".$salaryMonth."' and incentive_year='".$salaryYear."' and user_id='".$userId."'"));
		    if($selectUserChakkabazarIncentive==0)
		    {
		        $insert = mysqli_query($conn,"insert into user_chakkabazar_incentive set user_id='".$userId."',incentive_amount='".$incentive."',created_by='".$createdBy."',created_date_time='".$createdDateTime."',incentive_month='".$salaryMonth."',incentive_year='".$salaryYear."'");
		        if ($insert) 
		        {
		            echo json_encode(['status' => 'success']);
		        } 
		        else 
		        {
		            echo json_encode(['error' => $conn->error]);
		        }		    	
		    }
		    else
		    {
		    	echo json_encode(['status' => 'Incentive Added']);
		    }
	    } 
	    else 
	    {
	        echo "Value of 'Incentive' not found in the received data.";
	    }
	}
	else 
	{
	    // Handle other HTTP methods or return an error
	    http_response_code(405); // Method Not Allowed
	    echo json_encode(['error' => 'Method not allowed']);
	}
?>