<?php
    // Disable output buffering and any unnecessary output
    ob_clean();  // Clean the output buffer to prevent any extra data from being sent

    // Assuming this is the API endpoint that Server A is connecting to
    $apiEndpoint = '/wheelslapUserWorkDetailsAPI';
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

        // Determine table name: wheelslap_work_details_table or ticto_work_details_table
        $targetTable = 'wheelslap_work_details_table';
        $chkTable = mysqli_query($conn, "SHOW TABLES LIKE 'wheelslap_work_details_table'");
        if (!$chkTable || mysqli_num_rows($chkTable) == 0) {
            $chkTableTicto = mysqli_query($conn, "SHOW TABLES LIKE 'ticto_work_details_table'");
            if ($chkTableTicto && mysqli_num_rows($chkTableTicto) > 0) {
                $targetTable = 'ticto_work_details_table';
            }
        }

        $successOperation = false;

        // Process the valid data here (e.g., save to the database, etc.)
        if (!empty($data['details']) && is_array($data['details'])) 
        {
            foreach ($data['details'] as $userDetails) 
            {
                // Extract individual values
                $user_id = mysqli_real_escape_string($conn, (string)($userDetails['lenstax_user_id'] ?? ''));
                $user_name = mysqli_real_escape_string($conn, (string)($userDetails['user_name'] ?? ''));
                $message = mysqli_real_escape_string($conn, (string)($userDetails['message'] ?? ''));
                $today = date('Y-m-d');
                $now = date('Y-m-d H:i:s');

                if (empty($user_id)) {
                    continue;
                }

                $chkdata = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM {$targetTable} WHERE assign_to = '{$user_id}' AND target_date = '{$today}'"));
                
                if ($chkdata == 0) 
                {
                    $insertQuery = "INSERT INTO {$targetTable} SET work_details_by_api = '{$message}', work_details_by_employee = '{$message}', work_given_date = '{$today}', target_date = '{$today}', assign_to = '{$user_id}', assign_by = '1000001', work_status = '1', work_status_change_by = '{$user_id}', work_status_change_date_time = '{$now}'";
                    $insertRes = mysqli_query($conn, $insertQuery);
                    if (!$insertRes) {
                        $insertQueryFallback = "INSERT INTO {$targetTable} SET work_details_by_employee = '{$message}', work_given_date = '{$today}', target_date = '{$today}', assign_to = '{$user_id}', assign_by = '1000001', work_status = '1', work_status_change_by = '{$user_id}', work_status_change_date_time = '{$now}'";
                        $insertRes = mysqli_query($conn, $insertQueryFallback);
                    }
                    if ($insertRes) {
                        $successOperation = true;
                    }
                } 
                else 
                {
                    $updateQuery = "UPDATE {$targetTable} SET work_details_by_api = '{$message}' WHERE assign_to = '{$user_id}' AND target_date = '{$today}'";
                    $updateRes = mysqli_query($conn, $updateQuery);
                    if (!$updateRes) {
                        $updateQueryFallback = "UPDATE {$targetTable} SET work_details_by_employee = '{$message}' WHERE assign_to = '{$user_id}' AND target_date = '{$today}'";
                        $updateRes = mysqli_query($conn, $updateQueryFallback);
                    }
                    if ($updateRes) {
                        $successOperation = true;
                    }
                }
            }
        }

        // Send a success response
        if ($successOperation || empty($data['details'])) 
        {
            $responseData = ['status' => 'Success'];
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