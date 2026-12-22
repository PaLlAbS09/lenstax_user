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
        $password = "123@" . ucfirst($firstNameUser);

        // Encrypt the username and password for Lenspedia
        $lenspediaUserName = $rowUser['mobile'];
        $lenspediaPasswordUser = $function->dataEncryption($password);

        // Prepare the data to send to Server B
        $url = 'https://system.lenspedia.co.in/lenspediaUserfromLenstaxAPI';
        $data = array(
            'userId' => $userId,
            'fullName' => $fullName,
            'branchUser' => $branchUser,
            'contactUser' => $contactUser,
            'emailIdUser' => $emailIdUser,
            'address' => $address,
            'pinCodeUser' => $pinCodeUser,
            'dobUser' => $dobUser,
            'selectSalaryBank' => $selectSalaryBank,
            'basicAmount' => $basicAmount,
            'bankName' => $bankName,
            'branchName' => $branchName,
            'accountNumber' => $accountNumber,
            'ifscCode' => $ifscCode,
            'createdBy' => $_SESSION['userDataLenstaxCrm']['user_id'],
            'lenspediaUsername' => $lenspediaUserName,
            'lenspediaPasswordUser' => $lenspediaPasswordUser,
        );

        // Log the request data before sending it to Server B
        file_put_contents('debug_request_data.txt', json_encode($data) . "\n", FILE_APPEND);

        // Initialize cURL session
        $ch = curl_init($url);

        // Set cURL options
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

        // Execute cURL session and get the response
        $response = curl_exec($ch);

        // Check for cURL errors
        if ($response === false) {
            echo 'cURL Error: ' . curl_error($ch);
        } else {
            // Log the raw response for debugging
            file_put_contents('debug_raw_response.txt', "Response from Server B: " . $response . "\n", FILE_APPEND);

            // Decode the response from Server B
            $decodedResponse = json_decode($response, true);

            // Check if the response is a valid JSON and contains the 'status' field
            if (json_last_error() === JSON_ERROR_NONE) 
            {
                if (isset($decodedResponse['status']))
                {
                    if($decodedResponse['status'] == 'Success') 
                    {
                        echo '1';
                        if(isset($decodedResponse['query']))
                        {
                            echo $decodedResponse['query'];
                        }
                    } 
                    else if($decodedResponse['status'] == 'Error') 
                    {
                        echo '2';
                        if(isset($decodedResponse['query']))
                        {
                            echo $decodedResponse['query'];
                        }
                    }
                }
                else 
                {
                    echo '0';
                }
            } else {
                echo 'Invalid JSON response from Server B. Response: ' . $response;
                file_put_contents('debug_json_error.txt', 'JSON Error: ' . json_last_error_msg() . "\n", FILE_APPEND);
            }
        }

        // Close the cURL session
        curl_close($ch);
    }
?>
