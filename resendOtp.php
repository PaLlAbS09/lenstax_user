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

if (!isset($_SESSION['tempOtpUser']['user_id']) || empty($_SESSION['tempOtpUser']['user_id'])) {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
    exit();
}

$userId = $_SESSION['tempOtpUser']['user_id'];

$link = mysqli_query($conn, "SELECT * FROM `user_table` WHERE `user_id` = '$userId'");
if (mysqli_num_rows($link) > 0) {
    $row = mysqli_fetch_array($link);

    // If OTP is not required for this user, redirect to login
    if (isset($row['otp_accessable']) && (int) $row['otp_accessable'] === 0) {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
        exit();
    }

    $userEmail = trim($row['email'] ?? '');
    $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));

    if (empty($userEmail)) {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=verifyOtp?errMsg=" . urlencode("No registered email found for this user account.") . "'>";
        exit();
    }

    // Generate fresh 6-digit OTP (valid for 2 minutes)
    $otp = (string) random_int(100000, 999999);
    $otpExpiry = date('Y-m-d H:i:s', strtotime('+2 minutes'));

    // Update database
    mysqli_query($conn, "UPDATE `user_table` SET `login_otp` = '$otp', `otp_expiry` = '$otpExpiry' WHERE `user_id` = '$userId'");

    // Send email
    $mailError = null;
    $mailSent = sendLenstaxOtpEmail($userEmail, $fullName, $otp, $mailError);

    if ($mailSent) {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=verifyOtp?successMsg=" . urlencode("A new 6-digit OTP has been sent to your email.") . "'>";
        exit();
    } else {
        $msg = !empty($mailError) ? "Failed to send email: $mailError" : "Failed to send OTP email.";
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=verifyOtp?errMsg=" . urlencode($msg) . "'>";
        exit();
    }
} else {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
    exit();
}
?>