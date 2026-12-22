<?php
	ob_start();
	session_start();
	if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")
	{
		echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
	}
	else
	{
		include '../base/databaseConnection.php';

		$userId = $function->dataDecryption($_POST['userId']);
		$selectUser = mysqli_query($conn,"select * from user_table where user_id='".$userId."'");
		$rowUser = mysqli_fetch_array($selectUser);

		$selectBankDetails = mysqli_query($conn,"select * from user_bank_details where user_id='".$userId."'");
		$rowBankDetails = mysqli_fetch_array($selectBankDetails);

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
        $basicAmount = $rowUser['bsic_amount'];
        $bankName = $rowBankDetails['bank_name'];
        $branchName = $rowBankDetails['branch_name'];
        $accountNumber = $rowBankDetails['account_number'];
        $ifscCode = $rowBankDetails['ifsc_code'];

        $fullName = preg_replace('/\s+/', ' ', trim($firstNameUser . " " . $middleNameUser . " " . $lastNameUser));
        $address = $addressUser;

        $cahkkabazarUsername = $function->dataEncryption($contactUser);
        $cahkkabazarPasswordUser = $function->dataEncryption("123456");

		$url = 'https://crm.chakkabazar.com/lenstaxUserInChakkabazarAPI';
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
	        'cahkkabazarUsername' => $cahkkabazarUsername,
	        'cahkkabazarPasswordUser' => $cahkkabazarPasswordUser,
	    );

	    // Initialize cURL session
	    $ch = curl_init($url);

	    // Set cURL options
	    curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

	    // Execute cURL session and get the response
	    $response = curl_exec($ch);

	    // Check for errors
	    if (curl_errno($ch)) {
	        echo 'Curl error: ' . curl_error($ch);
	    }

	    // Close cURL session
	    curl_close($ch);

	    // echo "Response from Server B: " . $response;

	    $response = json_decode($response, true);

	    if($response && isset($response['status']) && $response['status'] === 'success') 
	    {
	        // Display an alert on success
	        echo '1';
	        // echo '<script>alert("User Added Successfully in Chakkabazar Server.");location.href="../listEmployee";</script>';
	    } 
	    else if($response && isset($response['status']) && $response['status'] === 'Employee Already Added')
	    {
	    	// Display an alert on Employee Already Added
	        echo '2';
	        // echo '<script>alert("User Already Added in Chakkabazar Server.");location.href="../listEmployee";</script>';
	    }
	    else 
	    {
	        // Display an alert on failure
	        echo '3';
	        // echo '<script>alert("Error In User Add in Chakkabazar Server.");location.href="../listEmployee";</script>';
	    }
	}
?>