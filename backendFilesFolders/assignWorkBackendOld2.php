<?php
    ob_start();
    session_start();
    if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") 
    {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
    } 
    else 
    {
        /* CRM DATABASE CONNECTION STARTS */
        include 'databaseConnection.php'; 
        if (in_array(130, $user_roles)) 
        {
            $date = $_POST['date'];
            $assignForArray = $_POST['assignFor']; // Correctly get the array of "Assign For" values
            $workDescriptionArray = $_POST['workDescriptiom']; // Correctly get the array of descriptions
            $selectUserId = $_POST['selectUserId']; // Array of selected user ids
            
            $insertStatus = false;
            $allUsers = [];
            
            // Loop through each work assignment submitted from the form
            for ($i = 0; $i < count($assignForArray); $i++) 
            {
                $assignFor = $assignForArray[$i];
                $workDescription = mysqli_real_escape_string($conn, $workDescriptionArray[$i]);
                $tableName = '';
    
                // Determine the table based on the current "Assign For" value
                switch($assignFor) 
                {
                    case 'Lenstax':        $tableName = 'lenstax_work_details_table'; break;
                    case 'Lenspedia':      $tableName = 'lenspedia_work_details_table'; break;
                    case 'LenspediaMemes': $tableName = 'lenspediamemes_work_details_table'; break;
                    case 'PurifyLooks':    $tableName = 'purifylooks_work_details_table'; break;
                    case 'Ticto':          $tableName = 'ticto_work_details_table'; break;
                    default:
                        // If assignFor is empty or invalid, skip this iteration
                        continue 2; // continue the outer loop
                }
    
                // Logic for assigning to ALL users
                if ($selectUserId[0] == "ALL") 
                {
                    // Fetch all users only once to avoid multiple DB calls
                    if (empty($allUsers)) 
                    {
                        $selectUserQuery = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('".$_SESSION['userDataLenstaxCrm']['user_id']."')");
                        while ($rowUser = mysqli_fetch_array($selectUserQuery)) 
                        {
                            $allUsers[] = $rowUser['user_id'];
                        }
                    }
    
                    foreach ($allUsers as $userId) 
                    {
                        // Check if a record already exists for this user and date
                        $checkQuery = mysqli_query($conn, "SELECT id FROM ".$tableName." WHERE assign_to='".$userId."' AND target_date='".$date."'");
                        
                        if (mysqli_num_rows($checkQuery) > 0) 
                        {
                            // If data exists, update the work_details_by_admin
                            $workDetails = mysqli_query($conn, "UPDATE ".$tableName." SET work_details_by_admin=CONCAT(work_details_by_admin, ', ', '".$workDescription."') WHERE assign_to='".$userId."' AND target_date='".$date."'");
                        } 
                        else 
                        {
                            // If no data exists, insert a new record
                            $workDetails = mysqli_query($conn,"INSERT INTO ".$tableName." SET work_details_by_admin='".$workDescription."', work_given_date='".date('Y-m-d')."', target_date='".$date."', assign_to='".$userId."', assign_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                        }

                        if ($workDetails) 
                        {
                            $insertStatus = true;
                        }
                    }
                } 
                else 
                { // Logic for assigning to specific selected users
                    foreach ($selectUserId as $userId) 
                    {
                        // Check if a record already exists for this user and date
                        $checkQuery = mysqli_query($conn, "SELECT id FROM ".$tableName." WHERE assign_to='".$userId."' AND target_date='".$date."'");

                        if (mysqli_num_rows($checkQuery) > 0) 
                        {
                            // If data exists, update the work_details_by_admin by appending the new description
                            $workDetails = mysqli_query($conn, "UPDATE ".$tableName." SET work_details_by_admin=CONCAT(work_details_by_admin, ', ', '".$workDescription."') WHERE assign_to='".$userId."' AND target_date='".$date."'");
                        } 
                        else 
                        {
                            // If no data exists, insert a new record
                            $workDetails =  mysqli_query($conn,"INSERT INTO ".$tableName." SET work_details_by_admin='".$workDescription."', work_given_date='".date('Y-m-d')."', target_date='".$date."', assign_to='".$userId."', assign_by='".$_SESSION['userDataLenstaxCrm']['user_id']."'");
                        }

                        if ($workDetails) 
                        {
                            $insertStatus = true;
                        }
                    }
                }
            }
    
            if ($insertStatus) 
            {
                // If successfully inserted, redirect with success message
                 echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Work Assigned Successfully.'>";
            } 
            else 
            {
                // If error occurred, redirect with error message
                 echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Error In Assigning Work. Please check inputs.'>";
            }
        } 
        else 
        {
             echo "<script>alert('You Don\'t Have Permission To Access This Module.');location.href='../index';</script>";
        }
    }
?>
