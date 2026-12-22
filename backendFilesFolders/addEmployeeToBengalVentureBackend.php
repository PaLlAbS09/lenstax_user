<?php
    ob_start();
    session_start();

    // Check if the user is logged in
    if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") 
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
    } 
    else 
    {
        include '../base/databaseConnection.php';

        // Decrypt the userId from POST data
        $userId = $function->dataDecryption($_POST['userId']);

        // Fetch user data from the database
        $selectUser = mysqli_query($conn, "SELECT * FROM user_table WHERE user_id='" . $userId . "'");
        $rowUser = mysqli_fetch_array($selectUser);

        // Fetch bank details
        $selectBankDetails = mysqli_query($conn, "SELECT * FROM user_bank_details WHERE user_id='" . $userId . "'");
        $rowBankDetails = mysqli_fetch_array($selectBankDetails);

        // Get user data
        $firstNameUser = $rowUser['first_name'];
        $middleNameUser = $rowUser['middle_name'];
        $lastNameUser = $rowUser['last_name'];
        $dobUser = $rowUser['dob'];
        $addressUser = $rowUser['address'];
        $pinCodeUser = $rowUser['pin_code'];
        $username = $rowUser['username'];
        $passwordUser = $rowUser['password'];
        $roleUser = $rowUser['user_roll'];
        $branchUser = $rowUser['branch_id'];
        $emailIdUser = $rowUser['email'];
        $contactUser = $rowUser['mobile'];
        $designationUser = $rowUser['designation'];
        $descriptionUser = $rowUser['description_user'];
        $wallet = $rowUser['wallet'];
        $selectSalaryBank = $rowUser['salary_status'];
        $basicAmount = $rowUser['basic_amount'];
        $bankName = $rowBankDetails['bank_name'];
        $branchName = $rowBankDetails['branch_name'];
        $accountNumber = $rowBankDetails['account_number'];
        $ifscCode = $rowBankDetails['ifsc_code'];

        // Prepare the full name
        $fullName = preg_replace('/\s+/', ' ', trim($firstNameUser . " " . $middleNameUser . " " . $lastNameUser));
        $address = $addressUser;
        $password = "123@" . ucfirst($firstNameUser). ucfirst($middleNameUser). ucfirst($lastNameUser);

        // Encrypt the username and password for Lenspedia
        $lenspediaUserName = $function->dataEncryption($rowUser['first_name']."".$rowUser['middle_name']."".$rowUser['last_name']);
        $lenspediaPasswordUser = $function->dataEncryption($password);

        // Prepare the data to send to Bengal Venture (Server B)
        $data = array(
            'userId'                => $userId,
            'lenstaxuser_id'        => $userId,
            'fullName'              => $fullName,
            'branchUser'            => $branchUser,
            'contactUser'           => $contactUser,
            'emailIdUser'           => $emailIdUser,
            'address'               => $address,
            'pinCodeUser'           => $pinCodeUser,
            'dobUser'               => $dobUser,
            'gender'                => $rowUser['gender'] ?? 'Male',
            'selectSalaryBank'      => $selectSalaryBank,
            'basicAmount'           => $basicAmount,
            'bankName'              => $bankName,
            'branchName'            => $branchName,
            'accountNumber'         => $accountNumber,
            'ifscCode'              => $ifscCode,
            'designationUser'       => 3, // Employee designation ID 3 across all 5 domains
            'createdBy'             => $_SESSION['userDataLenstaxCrm']['user_id'] ?? 'Lenstax',
            'lenspediaUserName'     => $lenspediaUserName,
            'lenspediaPasswordUser' => $lenspediaPasswordUser,
            'passwordUser'          => $lenspediaPasswordUser,
            'rawPassword'           => $password
        );

        // Log the request data before sending it
        file_put_contents('debug_request_data.txt', json_encode($data) . "\n", FILE_APPEND);

        // API Endpoint Candidates for Bengal Venture
        $targetUrls = array(
            'https://wheelslap.com/maincrm/bengalVentureUserfromLenstaxAPI'
        );

        $response = false;
        $lastErr  = '';

        foreach ($targetUrls as $url) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Accept: application/json'
            ));

            $execResponse = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);

            if ($execResponse !== false && ($httpCode === 200 || $httpCode === 201)) {
                $testDecoded = json_decode($execResponse, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($testDecoded['status'])) {
                    $response = $execResponse;
                    break;
                }
            }
            if (!empty($err)) {
                $lastErr = $err;
            }
        }

        if ($response === false) {
            file_put_contents('debug_raw_response.txt', "cURL Error connecting to Bengal Venture: " . $lastErr . "\n", FILE_APPEND);
            echo '2';
        } else {
            // Log raw response
            file_put_contents('debug_raw_response.txt', "Response from Bengal Venture: " . $response . "\n", FILE_APPEND);

            // Decode response
            $decodedResponse = json_decode($response, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                if (isset($decodedResponse['status'])) {
                    if (strcasecmp($decodedResponse['status'], 'Success') === 0) {
                        echo '1';
                    } else {
                        echo '2';
                    }
                } else {
                    echo '0';
                }
            } else {
                file_put_contents('debug_json_error.txt', 'JSON Error: ' . json_last_error_msg() . "\n", FILE_APPEND);
                echo '2';
            }
        }
    }
?>
