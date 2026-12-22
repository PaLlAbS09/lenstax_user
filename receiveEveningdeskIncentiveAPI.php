<?php
    // API Endpoint to receive incentive data from Eveningdesk
    // This file should be placed on the Lenstax server

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // 1. Get Data
        $rawData = file_get_contents('php://input');
        $data = json_decode($rawData, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['status' => 'Error', 'message' => 'Invalid JSON']);
            exit;
        }

        // 2. Connect to Database (Lenstax)
        include 'base/databaseConnection.php'; 

        // 3. Extract Variables
        $lenstaxUserId     = isset($data['lenstaxUserId']) ? $data['lenstaxUserId'] : 0;
        $eveningdeskUserId = isset($data['eveningdeskUserId']) ? $data['eveningdeskUserId'] : 0;
        $invoiceNumber     = isset($data['invoiceNumber']) ? $data['invoiceNumber'] : '';
        $incentiveAmount   = isset($data['incentiveAmount']) ? $data['incentiveAmount'] : 0.00;
        $createdDateTime   = isset($data['createdDateTime']) ? $data['createdDateTime'] : date('Y-m-d H:i:s');

        if ($lenstaxUserId > 0) {
            // 4. Insert Data
            $stmt = $conn->prepare("INSERT INTO user_eveningdesk_incentive (user_id, eveningdesk_userId, invoice_number, incentive_amount, created_date_time) VALUES (?, ?, ?, ?, ?)");
            
            // Types: i=integer, s=string, d=double
            $stmt->bind_param("sssds", $lenstaxUserId, $eveningdeskUserId, $invoiceNumber, $incentiveAmount, $createdDateTime);
            
            if ($stmt->execute()) {
                echo json_encode(['status' => 'Success']);
            } else {
                // Log error if needed
                echo json_encode(['status' => 'Error', 'message' => 'Database Error: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['status' => 'Error', 'message' => 'Invalid User ID']);
        }
        
    } else {
        http_response_code(405);
        echo json_encode(['status' => 'Error', 'message' => 'Method not allowed']);
    }
?>