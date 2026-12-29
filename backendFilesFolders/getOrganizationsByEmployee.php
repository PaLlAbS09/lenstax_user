
<?php
ob_start();
session_start();

header('Content-Type: application/json; charset=utf-8');

function sendJsonError($message, $code = 500) {
    http_response_code($code);
    echo json_encode([
        'status' => 'error',
        'message' => $message
    ]);
    exit;
}

if (
    !isset($_SESSION['userDataLenstaxCrm']['user_id']) ||
    empty($_SESSION['userDataLenstaxCrm']['user_id'])
) {
    sendJsonError('Unauthorized access', 401);
}

try {

    // Use the SAME database connection as getUsersByRole.php
    require_once __DIR__ . '/../base/databaseConnection.php';

    if (!($conn instanceof mysqli)) {
        throw new RuntimeException('Database connection unavailable');
    }

    $employeeId = filter_input(INPUT_POST, 'employee_id', FILTER_VALIDATE_INT);

    if (!$employeeId || $employeeId <= 0) {
        sendJsonError('Invalid employee ID', 400);
    }

    $sql = "
        SELECT organization_id, organization_name
        FROM organization_master
        WHERE TRIM(dedicated_manager) = ?
        ORDER BY organization_name ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        throw new RuntimeException(mysqli_error($conn));
    }

    $employeeIdString = (string)$employeeId;

    mysqli_stmt_bind_param($stmt, "s", $employeeIdString);

    if (!mysqli_stmt_execute($stmt)) {
        throw new RuntimeException(mysqli_stmt_error($stmt));
    }

    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        throw new RuntimeException('Unable to fetch organizations');
    }

    $organizations = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $organizations[] = [
            'id' => (int)$row['organization_id'],
            'name' => $row['organization_name']
        ];
    }

    mysqli_stmt_close($stmt);

    echo json_encode([
        'status' => 'success',
        'organizations' => $organizations
    ]);

} catch (Throwable $e) {

    error_log(
        'Organization API Error: ' . $e->getMessage()
    );

    sendJsonError('Server error while loading organizations.');
}
?>
