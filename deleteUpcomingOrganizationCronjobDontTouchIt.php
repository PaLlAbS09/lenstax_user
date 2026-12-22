<?php
    $dbhost = 'localhost';
    $dbuser = 'lenstaxuser_testcrm_user';  
    $dbpass = '@*Ncxcx@LCy^';    
    $dbname = 'lenstaxuser_testcrm_db';

    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname); 
    date_default_timezone_set('Asia/Kolkata'); // Set timezone to India Standard Time

    $fetchCreatedDateTimeQuery = "SELECT organization_id, create_on FROM organization_master WHERE based_on_lead = 'Upcoming New'";
    $result = mysqli_query($conn, $fetchCreatedDateTimeQuery);
    if (mysqli_num_rows($result) > 0) 
    {
        while ($row = mysqli_fetch_assoc($result)) 
        {
            $organizationId = $row['organization_id'];
            $createdDateTime = $row['create_on'];

            // Calculate the difference in months between the current time and the created time
            $currentDateTime = new DateTime();
            $createdDateTimeObj = new DateTime($createdDateTime);
            $interval = $currentDateTime->diff($createdDateTimeObj);
            $monthsDifference = ($interval->y * 12) + $interval->m;

            // If the difference is greater than or equal to 6 months, delete the record
            if ($monthsDifference >= 6) 
            {
                $deleteQuery = "update organization_master set status = '3' WHERE organization_id = '$organizationId'";
                mysqli_query($conn, $deleteQuery);
            }
        }
    }
?>