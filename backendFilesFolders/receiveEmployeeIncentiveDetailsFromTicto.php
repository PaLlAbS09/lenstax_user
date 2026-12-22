<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        // 1. Get and Log Data
        $rawData = file_get_contents('php://input');
        file_put_contents('debug_incentive_incoming.txt', $rawData . "\n", FILE_APPEND);

        $data = json_decode($rawData, true);

        if (json_last_error() !== JSON_ERROR_NONE) 
        {
            file_put_contents('debug_incentive_error.txt', 'Invalid JSON: ' . json_last_error_msg() . "\n", FILE_APPEND);
            echo json_encode(['status' => 'Error', 'message' => 'Invalid JSON']);
            exit;
        }

        // 2. Setup
        include '../base/databaseConnection.php'; 
        date_default_timezone_set('Asia/Kolkata');
        $currentDateTime = date('Y-m-d H:i:s');

        // 3. Extract Variables
        $encryptedLenstaxId = isset($data['lenstaxuser_id']) ? $data['lenstaxuser_id'] : '';
        $tictoLeadId        = isset($data['lead_id']) ? $data['lead_id'] : '';
        $tictoUserId        = isset($data['user_id']) ? $data['user_id'] : ''; 
        $incentiveAmount    = isset($data['incentive_amount']) ? $data['incentive_amount'] : '0.00';
        $incentiveTaken     = isset($data['incentive_taken']) ? $data['incentive_taken'] : '0';
        $generatedDateTime  = isset($data['incentive_generated_date_time']) ? $data['incentive_generated_date_time'] : $currentDateTime;
        // NEW: Extract Expert User ID
        $expertUserId       = isset($data['expertUserId']) ? $data['expertUserId'] : 'SYSTEM'; 
        $status             = isset($data['status']) ? $data['status'] : '0';

        // 4. Decrypt ID
        if(isset($function)) {
            $decryptedLenstaxUserId = $function->dataDecryption($encryptedLenstaxId);
        } else {
            // Fallback if function not loaded
            $decryptedLenstaxUserId = $encryptedLenstaxId; 
        }

        // 5. Insert Logic
        if ($decryptedLenstaxUserId != "") 
        {
            $tblName = "user_ticto_incentive"; 
            
            // Sanitize
            $u_id            = mysqli_real_escape_string($conn, $decryptedLenstaxUserId);
            $t_user_id       = mysqli_real_escape_string($conn, $tictoUserId);
            $t_lead_id       = mysqli_real_escape_string($conn, $tictoLeadId);
            $inc_amount      = mysqli_real_escape_string($conn, $incentiveAmount);
            $inc_taken       = mysqli_real_escape_string($conn, $incentiveTaken);
            $created_dt      = mysqli_real_escape_string($conn, $generatedDateTime);
            $created_by      = mysqli_real_escape_string($conn, $expertUserId);
            $stat            = mysqli_real_escape_string($conn, $status);

            // FIX: Removed single quotes around table name
            $insertQuery = mysqli_query($conn, "INSERT INTO $tblName SET 
                user_id = '$u_id', 
                ticto_user_id = '$t_user_id', 
                ticto_lead_id = '$t_lead_id', 
                incentive_amount = '$inc_amount', 
                incentive_taken = '$inc_taken', 
                created_by = '$created_by', 
                created_date_time = '$created_dt', 
                status = '$stat'");

            if ($insertQuery) 
            {
                $responseData = ['status' => 'Success'];
            } 
            else 
            {
                file_put_contents('debug_incentive_db_error.txt', "DB Error: " . mysqli_error($conn) . "\n", FILE_APPEND);
                $responseData = ['status' => 'Error'];
            }
        } 
        else 
        {
            $responseData = ['status' => 'Error', 'message' => 'Invalid User ID'];
        }

        // 6. Send Response
        $jsonResponse = json_encode($responseData);
        file_put_contents('debug_incentive_response.txt', "Response sent: " . $jsonResponse . "\n", FILE_APPEND);
        echo $jsonResponse;
        exit;
    } 
    else 
    {
        http_response_code(405);
        echo json_encode(['status' => 'Error', 'message' => 'Method not allowed']);
    }
?>