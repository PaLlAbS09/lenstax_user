<?php
    // ob_start();
    // session_start();
    // if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="") 
    // {
    //     echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
    // }
    // else
    // { 
    //     /* CRM DATABASE CONNECTION STARTS */
    //     include '../base/databaseConnection.php';
    //     $userId = $function->dataDecryption($_POST['userId']);
        
    //     $firstNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["firstNameUser"]));
    //     $middleNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["middleNameUser"]));
    //     $lastNameUser = mysqli_real_escape_string($conn,str_replace("~","&",$_POST["lastNameUser"])); 
    //     $dobUser = $_POST["dobUser"];
    //     $addressUser = mysqli_real_escape_string($conn,$_POST["addressUser"]); 
    //     $pinCodeUser = $_POST["pinCodeUser"];
    //     $username = $function->dataEncryption($_POST["username"]);
    //     $passwordUser = $function->dataEncryption($_POST["passwordUser"]);
    //     $roleUser = $_POST['roleUser'];
    //     $branchUser = $_POST['branchUser'];
    //     $emailIdUser = $_POST["emailIdUser"];
    //     $contactUser = $_POST["contactUser"];
    //     $designationUser = $_POST["designationUser"];
    //     $contactAltUser = $_POST["contactAltUser"]; 
    //     $descriptionUser = mysqli_real_escape_string($conn,$_POST["descriptionUser"]);  
    //     $wallet = $_POST['walletUser'];
    //     $selectSalaryBank = $_POST["selectSalaryBank"]; 
    //     $basicAmount = $_POST["basicAmount"];
    //     $bankName = $_POST["bankName"];
    //     $branchName = $_POST["branchName"];
    //     $accountNumber = $_POST["accountNumber"];
    //     $ifscCode = $_POST["ifscCode"];

    //     $fullName = $firstNameUser." ".$middleNameUser." ".$lastNameUser;
    //     $address = $addressUser." ".$pinCodeUser;

    //     $cahkkabazarUsername = $function->dataEncryption($contactUser);
    //     $cahkkabazarPasswordUser = $function->dataEncryption("123456");


        $url = "https://crm.chakkabazar.com/testWhatsappApi"; // Replace with the actual URL of server_b.php
        $data = array(
                'userId' => $userId,
                'fullName' => $fullName,
                'branchUser' => $branchUser,
                'contactUser' => $contactUser,
                'emailIdUser' => $emailIdUser,
                'address' => $address,
                'dobUser' => $dobUser,
                'selectSalaryBank' => $selectSalaryBank,
                'basicAmount' => $basicAmount,
                'bankName' => $bankName,
                'branchName' => $branchName,
                'accountNumber' => $accountNumber,
                'ifscCode' => $ifscCode,
                'createdBy' => $_SESSION['userDataLenstaxCrm']['user_id'],
                'cahkkabazarUsername' => $cahkkabazarUsername,
                'cahkkabazarPasswordUser' => $cahkkabazarPasswordUser,
            );

        // Use cURL to send data to Server B
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        // Decode the JSON response
        $responseData = json_decode($response, true);

        // Check if there is a result
        if (isset($responseData['result'])) 
        {
            echo "The value of c is: " . $responseData['result'];
        } 
        else 
        {
            echo "Error: " . $responseData['error'];
        }
    // }
?>