<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

// 1. Security Check: Only admins (role '1') can switch users.
if (!isset($_SESSION['userDataLenstaxCrm']['user_role']) || $_SESSION['userDataLenstaxCrm']['user_role'] != '1') {
    echo "<script>alert('You do not have permission to perform this action.'); window.location.href='dashboard.php';</script>";
    exit;
}

// 2. Check if we are already impersonating someone. If so, prevent switching again.
if (isset($_SESSION['admin_impersonation_data'])) {
    echo "<script>alert('You are already impersonating a user. Please switch back first.'); window.history.back();</script>";
    exit;
}

if (isset($_GET['user_id']) && !empty($_GET['user_id'])) {
    $targetUserId = $function->dataDecryption($_GET['user_id']);

    // 3. Fetch the target user's data
    $query = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id = '$targetUserId'");
    if (mysqli_num_rows($query) > 0) {
        $targetUserData = mysqli_fetch_assoc($query);

        // 4. Store the admin's current session
        $_SESSION['admin_impersonation_data'] = $_SESSION['userDataLenstaxCrm'];

        // 5. Unset current session and set the new one for the target user
        unset($_SESSION['userDataLenstaxCrm']);

        $_SESSION['userDataLenstaxCrm']['user_id'] = $targetUserData['user_id'];
        $_SESSION['userDataLenstaxCrm']['user_full_name'] = trim($targetUserData['first_name'] . ' ' . $targetUserData['middle_name'] . ' ' . $targetUserData['last_name']);
        $_SESSION['userDataLenstaxCrm']['user_contact'] = $targetUserData['mobile'];
        $_SESSION['userDataLenstaxCrm']['user_role'] = $targetUserData['user_role'];

        // 6. Redirect to the dashboard
        header("Location: dashboard.php");
        exit;

    } else {
        echo "<script>alert('Target user not found.'); window.location.href='listEmployee.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('No user specified.'); window.location.href='listEmployee.php';</script>";
    exit;
}
?>