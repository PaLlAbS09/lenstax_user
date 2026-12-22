<?php
/**
 * This script runs on the Lenstax CRM server.
 * It receives data from the Purifylooks CRM and updates the dashboard table.
 */

// Note: Ensure this path correctly points to your database connection file.
include 'base/databaseConnection.php';

header('Content-Type: application/json');

$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true);

if (isset($data['total_amount']) && isset($data['total_employee'])) {
    // Sanitize the input
    $totalAmount = floatval($data['total_amount']);
    $totalEmployee = intval($data['total_employee']);
    $todayAttendance = isset($data['today_attendance']) ? intval($data['today_attendance']) : 0;
    
    // Prepare the update query.
    // This assumes your table has columns 'purifylooks_amount' and 'purifylooks_employee_count'
    // and you are updating a single summary row (e.g., WHERE id = 1).
    $query = "UPDATE admin_dashboard_purpose SET purifylooks_revenew = ?, purifylooks_employee = ?, purifylooks_attendance_count = ? WHERE id = 1";
    
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "dii", $totalAmount, $totalEmployee, $todayAttendance);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['status' => 'success', 'message' => 'Purifylooks data successfully updated.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Query preparation failed.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data received. total_amount or total_employee is missing.']);
}
?>