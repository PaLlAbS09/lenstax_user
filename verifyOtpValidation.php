<?php 
	ob_start();
    session_start();
    include 'base/databaseConnection.php';
	
    if (!isset($_SESSION['tempOtpUser']['user_id']) || empty($_SESSION['tempOtpUser']['user_id'])) {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login'>";
        exit();
    }

    $userId = $_SESSION['tempOtpUser']['user_id'];
    $enteredOtp = trim($_POST['otp'] ?? '');

    if (empty($enteredOtp) || strlen($enteredOtp) != 6 || !is_numeric($enteredOtp)) {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=verifyOtp?errMsg=" . urlencode("Please enter a valid 6-digit OTP.") . "'>";
        exit();
    }

    // Query user record from user_table
    $link = mysqli_query($conn, "SELECT * FROM `user_table` WHERE `user_id` = '$userId'");
    if(mysqli_num_rows($link) > 0)
    {
        $row = mysqli_fetch_array($link);
        $savedOtp = $row['login_otp'] ?? '';
        $otpExpiry = $row['otp_expiry'] ?? '';
        $currentTime = date('Y-m-d H:i:s');

        // Check if OTP matches
        if ($savedOtp !== $enteredOtp) {
            echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=verifyOtp?errMsg=" . urlencode("Incorrect OTP. Please enter the 6-digit code sent to your email.") . "'>";
            exit();
        }

        // Check if OTP has expired
        if (!empty($otpExpiry) && strtotime($currentTime) > strtotime($otpExpiry)) {
            echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=verifyOtp?errMsg=" . urlencode("OTP has expired. Please click 'Resend Code' to receive a new one.") . "'>";
            exit();
        }

        // OTP is valid! Clear OTP fields in database to prevent reuse
        mysqli_query($conn, "UPDATE `user_table` SET `login_otp` = NULL, `otp_expiry` = NULL WHERE `user_id` = '$userId'");

        // Initialize full CRM session
        $_SESSION['userDataLenstaxCrm'] = array();
        $_SESSION['userDataLenstaxCrm']['user_id'] = $row['user_id'];
        $_SESSION['userDataLenstaxCrm']['user_full_name'] = $row['first_name']." ".$row['last_name']; 
        $_SESSION['userDataLenstaxCrm']['user_role'] = $row['user_roll'];
        $_SESSION['userDataLenstaxCrm']['email'] = $row['email'];
        $_SESSION['userDataLenstaxCrm']['mobile'] = $row['mobile'];

        // Clean up temporary OTP session
        unset($_SESSION['tempOtpUser']);

        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=index'>"; 
        exit();
    }
    else
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=login?errMsg=" . urlencode("User session expired. Please log in again.") . "'>";
        exit();
    }
?>