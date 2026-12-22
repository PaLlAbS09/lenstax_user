<?php
ob_start();
session_start();

// 1. Check if there is an admin session to switch back to
if (isset($_SESSION['admin_impersonation_data'])) {

    // 2. Restore the admin's session
    $_SESSION['userDataLenstaxCrm'] = $_SESSION['admin_impersonation_data'];

    // 3. Clean up the impersonation data
    unset($_SESSION['admin_impersonation_data']);

    // 4. Redirect back to the employee list
    header("Location: listEmployee.php");
    exit;

} else {
    // If somehow accessed directly without impersonating, just go to dashboard
    header("Location: dashboard.php");
    exit;
}
?>