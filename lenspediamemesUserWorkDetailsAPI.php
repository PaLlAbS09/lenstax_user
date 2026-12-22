<?php
    // Disable output buffering and any unnecessary output
    ob_clean();  // Clean the output buffer to prevent any extra data from being sent

    // Assuming this is the API endpoint that Server A is connecting to
    $apiEndpoint = '/lenspediamemesUserWorkDetailsAPI';
    include 'base/databaseConnection.php';

    // Check if the request method is POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        // Get the data sent by Server A
        $rawData = file_get_contents('php://input');

        // Log the incoming raw data for debugging purposes
        file_put_contents('debug_incoming_data.txt', $rawData . "\n", FILE_APPEND);

        // Now decode and process the data
        $data = json_decode($rawData, true);

        // Check if JSON decoding was successful
        if (json_last_error() !== JSON_ERROR_NONE) 
        {
            file_put_contents('debug_json_error.txt', 'Received invalid JSON: ' . json_last_error_msg() . "\n", FILE_APPEND);
            echo json_encode(['status' => 'error', 'message' => 'Invalid JSON received']);
            exit;
        }
        // Process the valid data here (e.g., save to the database, etc.)
        foreach ($data['details'] as $userDetails) 
        {
            // Extract individual values
            $user_id = $userDetails['lenstax_user_id'];
            $user_name = $userDetails['user_name'];
            $lenstax_user_id = $userDetails['lenstax_user_id'];
            $message = $userDetails['message'];
            $chkdata = mysqli_num_rows(mysqli_query($conn,"select * from lenspediamemes_work_details_table where assign_to = '".$user_id."' and target_date = '".date('Y-m-d')."'"));
            // if($chkdata == 0)
            // {
            //     $insertIntoTictoWorkDetailsTable = mysqli_query($conn, "INSERT INTO ticto_work_details_table set work_details_by_employee = '".$message."',work_given_date = '".date('Y-m-d')."',target_date = '".date('Y-m-d')."',assign_to = '".$user_id."',assign_by = '1000001',work_status = '1',work_status_change_by = '".$user_id."',work_status_change_date_time = '".date('Y-m-d H:i:s')."'");
            // }
            // else
            // {
            //     $updateIntoTictoWorkDetailsTable = mysqli_query($conn, "UPDATE ticto_work_details_table set work_details_by_employee = '".$message."',work_status = '1',work_status_change_by = '".$user_id."',work_status_change_date_time = '".date('Y-m-d H:i:s')."' where assign_to = '".$user_id."' and work_given_date = '".date('Y-m-d')."' and target_date = '".date('Y-m-d')."'");
            // }
            if($chkdata == 1)
            {
                $updateIntoLenspediamemesWorkDetailsTable = mysqli_query($conn, "UPDATE lenspediamemes_work_details_table set work_details_by_api = '".$message."' where assign_to = '".$user_id."' and target_date = '".date('Y-m-d')."'");
            }
        }
        // $query = "UPDATE gaaoo_work_details_table set work_details_by_api = '".$message."' where assign_to = '".$user_id."' and target_date = '".date('Y-m-d')."'";
        // Send a success response
        if($updateIntoLenspediamemesWorkDetailsTable)
        {
            $responseData = ['status' => 'Success'];
            // $responseData = ['status' => $query];
        }
        else
        {
            $responseData = ['status' => 'Error'];
        }
        echo json_encode($responseData);  // This must be the last thing sent
        exit;
    } 
    else 
    {
        // Handle other HTTP methods or return an error
        http_response_code(405); // Method Not Allowed
        echo json_encode(['error' => 'Method not allowed']);
    }
?>