<?php
ob_start();
session_start();
include 'base/databaseConnection.php';

// Include mail helper
if (file_exists(__DIR__ . '/mailSender.php')) {
    include_once __DIR__ . '/mailSender.php';
} elseif (file_exists(__DIR__ . '/base/mailSender.php')) {
    include_once __DIR__ . '/base/mailSender.php';
}

$username = $function->dataEncryption($_POST['username']);
$password = $function->dataEncryption($_POST['password']);

$link = mysqli_query($conn, "SELECT * FROM `user_table` WHERE `username` = '$username' AND `password` = '$password'");
if (mysqli_num_rows($link) > 0) {
    $row = mysqli_fetch_array($link);
    if ($row['status'] == "ACTIVE") {
        // Check if OTP verification is required for this user
        // Primarily 1 (OTP needed); if 0, OTP is not needed
        $otpAccessible = isset($row['otp_accessable']) ? (int) $row['otp_accessable'] : 1;

        if ($otpAccessible === 0) {
            // OTP not needed: log in directly
            $_SESSION['userDataLenstaxCrm'] = array();
            $_SESSION['userDataLenstaxCrm']['user_id'] = $row['user_id'];
            $_SESSION['userDataLenstaxCrm']['user_full_name'] = $row['first_name'] . " " . $row['last_name'];
            $_SESSION['userDataLenstaxCrm']['user_role'] = $row['user_roll'];
            $_SESSION['userDataLenstaxCrm']['email'] = $row['email'];
            $_SESSION['userDataLenstaxCrm']['mobile'] = $row['mobile'];

            echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=index'>";
            exit();
        }

        $userEmail = trim($row['email'] ?? '');
        if (empty($userEmail)) {
            echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login?errMsg=No registered email address found for this user. Please contact your admin.'>";
            exit();
        }

        // Generate 6-digit OTP (valid for 2 minutes)
        $otp = (string) random_int(100000, 999999);
        $otpExpiry = date('Y-m-d H:i:s', strtotime('+2 minutes'));
        $userId = $row['user_id'];
        $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));

        // Save OTP and expiration into user_table
        $updateOtpQuery = "UPDATE `user_table` SET `login_otp` = '$otp', `otp_expiry` = '$otpExpiry' WHERE `user_id` = '$userId'";
        mysqli_query($conn, $updateOtpQuery);

        // Send OTP email
        $mailError = null;
        $mailSent = sendLenstaxOtpEmail($userEmail, $fullName, $otp, $mailError);

        if ($mailSent) {
            // Store temporary user data in session for verification step
            $_SESSION['tempOtpUser'] = array(
                'user_id' => $row['user_id'],
                'email' => $userEmail,
                'name' => $fullName
            );

            echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=verifyOtp'>";
            exit();
        } else {
            $errMsg = !empty($mailError) ? "Failed to send OTP email: $mailError" : "Failed to send OTP email. Please try again.";
            echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login?errMsg=" . urlencode($errMsg) . "'>";
            exit();
        }
    } else {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login?errMsg=Your User ID Is Inactive. Please Contact With Your Admin.'>";
        exit();
    }
} else {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login?errMsg=Incorrect User Id And Password.'>";
    exit();
}
?>