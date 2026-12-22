<?php
// Include your database connection file for Lenstax CRM
include 'base/databaseConnection.php';

header('Content-Type: application/json');

// Read the JSON payload from the incoming request
$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true);

if (isset($data['total_amount'])) {
    // Sanitize the input to a float to prevent SQL injection or type errors
    $totalAmount = floatval($data['total_amount']);
    
    // Prepare the update query
    // Note: If your table has multiple rows and you only want to update a specific one, 
    // you should append a WHERE clause to this query (e.g., " WHERE id = 1").
    $query = "UPDATE admin_dashboard_purpose SET eveningdesk_amount = ?";
    
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "d", $totalAmount);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['status' => 'success', 'message' => 'eveningdesk_amount successfully updated.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
        }
        
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Query preparation failed.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data received. total_amount is missing.']);
}
?>