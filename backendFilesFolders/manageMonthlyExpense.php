<?php
session_start();
include '../base/databaseConnection.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'An unknown error occurred.'];

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || empty($_POST['action'])) {
    $response['message'] = 'Unauthorized access or invalid action.';
    echo json_encode($response);
    exit;
}

$action = $_POST['action'];
$itemName = $_POST['itemName'] ?? '';
$itemAmount = $_POST['itemAmount'] ?? 0;
$itemId = $_POST['itemId'] ?? 0;

if (empty($itemName) || !is_numeric($itemAmount)) {
    $response['message'] = 'Invalid input provided.';
    echo json_encode($response);
    exit;
}

$itemName = mysqli_real_escape_string($conn, $itemName);
$itemAmount = floatval($itemAmount);

if ($action === 'add') {
    $sql = "INSERT INTO monthly_recurring_expance_item (item_name, item_amount, status) VALUES ('$itemName', '$itemAmount', 1)";
    if (mysqli_query($conn, $sql)) {
        $response['success'] = true;
        $response['message'] = 'Item added successfully!';
    } else {
        $response['message'] = 'Database error: ' . mysqli_error($conn);
    }
} elseif ($action === 'update') {
    if (empty($itemId) || !is_numeric($itemId)) {
        $response['message'] = 'Invalid item ID for update.';
        echo json_encode($response);
        exit;
    }
    $itemId = intval($itemId);
    $sql = "UPDATE monthly_recurring_expance_item SET item_name = '$itemName', item_amount = '$itemAmount' WHERE id = $itemId";
    if (mysqli_query($conn, $sql)) {
        if (mysqli_affected_rows($conn) > 0) {
            $response['success'] = true;
            $response['message'] = 'Item updated successfully!';
        } else {
            $response['success'] = true; // Not an error if no data changed
            $response['message'] = 'No changes were made to the item.';
        }
    } else {
        $response['message'] = 'Database error: ' . mysqli_error($conn);
    }
} elseif ($action === 'toggle_status') {
    $status = $_POST['status'] ?? null;
    if (empty($itemId) || !is_numeric($itemId) || !in_array($status, ['0', '1'])) {
        $response['message'] = 'Invalid input for status update.';
        echo json_encode($response);
        exit;
    }
    $itemId = intval($itemId);
    $status = intval($status);
    $sql = "UPDATE monthly_recurring_expance_item SET status = $status WHERE id = $itemId";
    if (mysqli_query($conn, $sql)) {
        $response['success'] = true;
        $response['message'] = 'Status updated successfully!';
    } else {
        $response['message'] = 'Database error: ' . mysqli_error($conn);
    }
} else {
    $response['message'] = 'Invalid action specified.';
}

echo json_encode($response);

?>
