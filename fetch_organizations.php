<?php
session_start();
include 'base/databaseConnection.php';
include 'config/database.php'; // Assuming this establishes $conn

header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => 'Unauthorized access or invalid request.',
    'data' => [],
    'whatsapp_recipient_mobile' => ''
];

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo json_encode($response);
    exit();
}

// You might want to add role-based access control here as well for this AJAX endpoint
// if (!in_array(32, $user_roles)) {
//     $response['message'] = 'Permission denied.';
//     echo json_encode($response);
//     exit();
// }

$selected_manager_id = isset($_GET['dedicated_manager_id']) ? $_GET['dedicated_manager_id'] : '';

// SQL query to fetch organization data, joining with customer_master for phone and address,
// and user_table for dedicated manager's name.
$sql = "SELECT om.organization_name, cm.mobile AS phone_number, cm.address, om.dedicated_manager, ut.first_name AS manager_first_name, ut.last_name AS manager_last_name
        FROM organization_master om
        LEFT JOIN user_table ut ON om.dedicated_manager = ut.user_id
        LEFT JOIN customer_master cm ON om.customer_id = cm.customer_id
        WHERE om.status='1'";

if (!empty($selected_manager_id)) {
    $sql .= " AND om.dedicated_manager = ?";
}

$sql .= " ORDER BY om.organization_name ASC";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    if (!empty($selected_manager_id)) {
        mysqli_stmt_bind_param($stmt, "i", $selected_manager_id); // Assuming user_id is an integer
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $organizations_data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $organizations_data[] = $row;
        }
        $response['status'] = 'success';
        $response['message'] = 'Organizations fetched successfully.';
        $response['data'] = $organizations_data;
    } else {
        $response['message'] = 'Error fetching data: ' . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
} else {
    $response['message'] = 'Error preparing statement: ' . mysqli_error($conn);
}

echo json_encode($response);
?>