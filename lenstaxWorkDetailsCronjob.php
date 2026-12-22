<?php
    $dbhost = 'localhost';
    $dbuser = 'lenstaxuser_lead_crm_user';
    $dbpass = 'Q%QU[$gRiyGV@#$%^(*&^%)';    
    $dbname = 'lenstaxuser_leadcrm_db';

    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname); 
    date_default_timezone_set('Asia/Kolkata'); // Set timezone to India Standard Time
    
    // Initialize the items array
    $items = [];

    // Select the users
    $selectUserLenstaxId = mysqli_query($conn,"SELECT * FROM user_table WHERE status='ACTIVE' and user_id not in ('1000001','1000029')");
    
    while ($rowUserLenstaxId = mysqli_fetch_array($selectUserLenstaxId)) 
    { 
        $userId = $rowUserLenstaxId['user_id'];
        $userName = $rowUserLenstaxId['first_name']." ".$rowUserLenstaxId['middle_name']." ".$rowUserLenstaxId['last_name'];
        
        $fromDateLead = date("Y-m-d");
        $date = strtotime("+1 day", strtotime($fromDateLead));
        $toDateLead = date("Y-m-d", $date);

        $firstdate = (new DateTime())->setTime(0, 0, 0)->format('Y-m-d H:i:s');
        $lastdate = (new DateTime())->setTime(23, 59, 59)->format('Y-m-d H:i:s');
        
        // Count today's follow-up leads for the user
        $todaysFollowUpCount = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM new_lead_call_record WHERE upload_date BETWEEN '".$fromDateLead."' AND '".$toDateLead."' AND upload_by='".$userId."'"));
        $todaysPositiveLeadCount = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM lead_activity_log WHERE log_date_time BETWEEN '".$firstdate."' AND '".$lastdate."' AND user_id='".$userId."' AND status='Positive'"));

        // Store message if there are any leads today
        // if($todaysFollowUpCount > 0) 
        // {
            // Check if user already exists in $items array
            if(isset($items[$userId])) 
            {
                // Append the new message with "and"
                $items[$userId]['message'] .= "and <b>Lead Call: </b>" . (int)$todaysFollowUpCount . " and <br> <b>Positive Lead: </b>" . (int)$todaysPositiveLeadCount . "<br> ";
            } 
            else 
            {
                // Add new user with the initial message
                $items[$userId] = [
                    'user_id' => $userId,
                    'user_name' => $userName,
                    'lenstax_user_id' => $userId,
                    'message' => "<b>Upload details on </b>" . date('Y-m-d') . ":<br> <b>Lead Call: </b>" . (int)$todaysFollowUpCount . " and <br> <b>Positive Lead: </b>" . (int)$todaysPositiveLeadCount . "<br> "
                ];
            }
        // }
    }

    mysqli_close($conn);

    // Now for the second database connection (for organizations)

    $dbhost = 'localhost';
    $dbuser = 'lenstaxuser_testcrm_user';  
    $dbpass = 'DF%^&*&^%$dfg75QWE';    
    $dbname = 'lenstaxuser_testcrm_db'; 
    
    $conn2 = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname); 

    // Define the date range (first and last date of the day)
    $firstdate = (new DateTime())->setTime(0, 0, 0)->format('Y-m-d H:i:s');
    $lastdate = (new DateTime())->setTime(23, 59, 59)->format('Y-m-d H:i:s');

    // Select the users again for the second database
    $selectUserLenstaxId2 = mysqli_query($conn2,"SELECT * FROM user_table WHERE status='ACTIVE' and user_id not in ('1000001','1000029')");
    
    while ($rowUserLenstaxId2 = mysqli_fetch_array($selectUserLenstaxId2)) 
    { 
        $userId2 = $rowUserLenstaxId2['user_id'];
        $userName2 = $rowUserLenstaxId2['first_name']." ".$rowUserLenstaxId2['middle_name']." ".$rowUserLenstaxId2['last_name'];
        
        // Query to get organization data
        $selectOrganization = mysqli_query($conn2,"SELECT * FROM organization_master WHERE create_on BETWEEN '".$firstdate."' AND '".$lastdate."' AND create_by='".$userId2."' and status='1'");

        $numOfOrganization = mysqli_num_rows($selectOrganization);

        $totalIncome = 0;
        // Use the second connection ($conn2) and the correct date variables ($firstdate, $lastdate)
        $selectIncomeExpense = mysqli_query($conn2,"select * from income_expense_details where transaction_date between '".$firstdate."' and '".$lastdate."' and added_by='".$userId2."'");
        while($rowIncomeExpense = mysqli_fetch_array($selectIncomeExpense)) 
        {
            $totalIncome = $totalIncome+$rowIncomeExpense['credit_amount'];
        }

        // Store the organization message if there's at least one new organization
        // if($numOfOrganization > 0) 
        // {
            // Check if user already exists in $items array
            if(isset($items[$userId2])) 
            {
                // Append the new message with "and"
                $items[$userId2]['message'] .= "<b>Add New Organization: </b>" . (int)$numOfOrganization . " and <br> 
                                                <b>Payment Collection: </b>" . number_format($totalIncome,2) . " ";
            } 
            else 
            {
                // Add new user with the initial message
                $items[$userId2] = [
                    'user_id' => $userId2,
                    'user_name' => $userName2,
                    'lenstax_user_id' => $userId2,
                    'message' => "<b>Upload details on </b>" . date('Y-m-d') . ":<br> <b>Add New Organization: </b>" . (int)$numOfOrganization . " and <br> 
                                                                                    <b>Payment Collection: </b>" . number_format($totalIncome,2) . " "
                ];
            }
        // }
    }

    // Merge all items into one array
    $mergedItems = array_values($items);

    // Print the merged result
    // print_r($mergedItems);
    foreach ($mergedItems as $data) 
    {
        $user_id = $data['user_id'];
        $user_name = $data['user_name'];
        $lenstax_user_id = $data['lenstax_user_id'];
        $message = $data['message'];

        $chkdata = mysqli_num_rows(mysqli_query($conn2,"select * from lenstax_work_details_table where assign_to = '".$user_id."' and target_date = '".date('Y-m-d')."'"));
        if($chkdata == 1)
        {
            $updateIntoLenstaxWorkDetailsTable = mysqli_query($conn2, "UPDATE lenstax_work_details_table set work_details_by_api = '".$message."' where assign_to = '".$user_id."' and target_date = '".date('Y-m-d')."'");
           // echo  "UPDATE lenstax_work_details_table set work_details_by_api = '".$message."' where assign_to = '".$user_id."' and target_date = '".date('Y-m-d')."'<br>";
            
        }
    }
    mysqli_close($conn2);
?>
