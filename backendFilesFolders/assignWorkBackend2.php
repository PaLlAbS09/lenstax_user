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
            // Handle Employee Work Status/Slot Updates (New Functionality)
            if (isset($_POST['statusRole']) && ($_POST['statusRole'] == 'completeWork' || $_POST['statusRole'] == 'notCompleteWork')) {
                $valueId = $function->dataDecryption($_POST['valueId']);
                $platform = $_POST['platformName'];
                $workDetails = mysqli_real_escape_string($conn, $_POST['workDetails']);

                $tableName = '';
                switch($platform) {
                    case 'Lenstax':        $tableName = 'lenstax_work_details_table'; break;
                    case 'Lenspedia':      $tableName = 'lenspedia_work_details_table'; break;
                    case 'LenspediaMemes':
                    case 'Lenspediamemes': $tableName = 'lenspediamemes_work_details_table'; break;
                    case 'PurifyLooks':    $tableName = 'purifylooks_work_details_table'; break;
                    case 'Ticto':          $tableName = 'ticto_work_details_table'; break;
                    case 'Gaaoo':          $tableName = 'gaaoo_work_details_table'; break;
                    case 'Eveningdesk':    $tableName = 'eveningdesk_work_details_table'; break;
                    case 'RevoBin':         $tableName = 'revobin_work_details_table'; break;
                    case 'ChakraPlus':      $tableName = 'chakraplus_work_details_table'; break;
                    case 'FloorSathi':      $tableName = 'floorsathi_work_details_table'; break;
                    case 'SolarDharti':     $tableName = 'solardharti_work_details_table'; break;
                    case 'Wheelslap':
                    case 'wheelslap':       $tableName = 'wheelslap_work_details_table'; break;
                }

                if(empty($tableName)) { echo "Invalid Table Mapping".$tableName; exit(); }
                
                $s1 = mysqli_real_escape_string($conn, $_POST['work_slot_1'] ?? '');
                $s2 = mysqli_real_escape_string($conn, $_POST['work_slot_2'] ?? '');
                $s3 = mysqli_real_escape_string($conn, $_POST['work_slot_3'] ?? '');
                $s4 = mysqli_real_escape_string($conn, $_POST['work_slot_4'] ?? '');
                $s5 = mysqli_real_escape_string($conn, $_POST['work_slot_5'] ?? '');

                if ($_POST['statusRole'] == 'completeWork') {
                    $statusValue = (trim($workDetails) === '') ? '0' : '1';
                } else {
                    $statusValue = '2'; // notCompleteWork
                }

                $updateQuery = "UPDATE `$tableName` SET 
                                work_details_by_employee = '$workDetails',
                                work_slot_1 = '$s1',
                                work_slot_2 = '$s2',
                                work_slot_3 = '$s3',
                                work_slot_4 = '$s4',
                                work_slot_5 = '$s5',
                                work_status = '$statusValue',
                                work_status_change_date_time = NOW()
                                WHERE id = '$valueId'";

                if (mysqli_query($conn, $updateQuery)) {
                    echo "Work Updated Successfully.";
                } else {
                    echo "Error updating work: " . mysqli_error($conn);
                }
                exit();
            }

            // Handle Tomorrow's Schedule Plan Updates (Saving to today's record)
            if (isset($_POST['statusRole']) && $_POST['statusRole'] == 'submitTomorrowPlan') {
                $valueId = $function->dataDecryption($_POST['valueId']);
                $platform = $_POST['platformName'];
                $workDetails = mysqli_real_escape_string($conn, $_POST['workDetails']);

                $tableName = '';
                switch($platform) {
                    case 'Lenstax':        $tableName = 'lenstax_work_details_table'; break;
                    case 'Lenspedia':      $tableName = 'lenspedia_work_details_table'; break;
                    case 'Lenspediamemes': $tableName = 'lenspediamemes_work_details_table'; break;
                    case 'PurifyLooks':
                    case 'Purifylooks':    $tableName = 'purifylooks_work_details_table'; break;
                    case 'Ticto':          $tableName = 'ticto_work_details_table'; break;
                    case 'Gaaoo':          $tableName = 'gaaoo_work_details_table'; break;
                    case 'Eveningdesk':    $tableName = 'eveningdesk_work_details_table'; break;
                    case 'RevoBin':         $tableName = 'revobin_work_details_table'; break;
                    case 'ChakraPlus':      $tableName = 'chakraplus_work_details_table'; break;
                    case 'FloorSathi':      $tableName = 'floorsathi_work_details_table'; break;
                    case 'SolarDharti':     $tableName = 'solardharti_work_details_table'; break;
                    case 'Wheelslap':
                    case 'wheelslap':       $tableName = 'wheelslap_work_details_table'; break;
                }

                if(empty($tableName)) { echo "Invalid Table Mapping".$tableName; exit(); }

                $updateQuery = "UPDATE `$tableName` SET 
                                tomorrow_schedule = '$workDetails',
                                work_status_change_date_time = NOW()
                                WHERE id = '$valueId'";

                if (mysqli_query($conn, $updateQuery)) {
                    echo "Tomorrow's Schedule Plan Updated Successfully in Today's Record.";
                } else {
                    echo "Error updating schedule: " . mysqli_error($conn);
                }
                exit();
            }

            $globalDates = isset($_POST['global_dates']) ? $_POST['global_dates'] : [];
            
            if (empty($globalDates)) 
            {
                echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Error: No target dates were selected.'>";
                exit();
            }

            // Check if assignments array exists
            if (!isset($_POST['assignments']) || !is_array($_POST['assignments']) || empty($_POST['assignments'])) 
            {
                echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Error: No assignments were submitted.'>";
                exit();
            }

            $assignments = $_POST['assignments'];
            $globalInsertStatus = false;
            $customErrorMsg = [];

            foreach ($assignments as $assignment) 
            {
                $dates = $globalDates;
                
                // Extract work items for this assignment
                $assignForArray = [];
                $workDescriptionArray = [];
                $workNumberArray = [];
                
                if(isset($assignment['works']) && is_array($assignment['works'])) {
                    foreach($assignment['works'] as $work) {
                        $assignForArray[] = $work['platform'];
                        $workDescriptionArray[] = $work['description'];
                        $workNumberArray[] = isset($work['count']) ? $work['count'] : '';
                    }
                }

                $selectUserId = isset($assignment['selectUserId']) ? $assignment['selectUserId'] : [];

                if (empty($assignForArray) || empty($selectUserId) || empty($dates)) {
                    continue; // Skip if no work or no users for this card
                }
            
                $targetUsersForCard = [];
                $firstSelectedId = $selectUserId[0]; // Get the first element of the selected user ID array

                if ($firstSelectedId == "ALL") {
                    $userQuery = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('".$_SESSION['userDataLenstaxCrm']['user_id']."')");
                    while ($rowUser = mysqli_fetch_array($userQuery)) {
                        $targetUsersForCard[] = $rowUser['user_id'];
                    }
                } elseif (strpos($firstSelectedId, ',') !== false) { // Combined role like '14,18' or '8,9'
                    $userQuery = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_role IN ($firstSelectedId)");
                    while ($rowUser = mysqli_fetch_array($userQuery)) {
                        $targetUsersForCard[] = $rowUser['user_id'];
                    }
                } else { // Specific user IDs or single role ID
                    // If multiple specific users were selected, $selectUserId would already be an array of IDs
                    $targetUsersForCard = $selectUserId;
                }

                $aggregatedWork = [];
                for ($i = 0; $i < count($assignForArray); $i++) 
                {
                    $trimmedDescription = trim($workDescriptionArray[$i]);
                    $platform = $assignForArray[$i];
                    $workNumber = $workNumberArray[$i];

                    if (empty($platform) || empty($trimmedDescription)) 
                    {
                        continue;
                    }

                    // If workNumber is numeric and not an empty string, aggregate it
                    if (is_numeric($workNumber) && $workNumber !== '') 
                    {
                        $key = $platform . '|' . $trimmedDescription;
                        if (!isset($aggregatedWork[$key])) {
                            $aggregatedWork[$key] = 0;
                        }
                        $aggregatedWork[$key] += (int)$workNumber;
                    } else { // If not numeric, treat it as a unique entry
                        $uniqueKey = $platform . '|' . $trimmedDescription . '|' . uniqid();
                        $aggregatedWork[$uniqueKey] = $workNumber;
                    }
                }

                // Group aggregated work by platform
                $worksByPlatform = [];
                foreach ($aggregatedWork as $key => $workNumber) 
                {
                    $parts = explode('|', $key);
                    $assignFor = $parts[0];
                    $descriptionText = $parts[1];

                    $finalDescription = "<b>".$descriptionText."</b>";
                    if ($workNumber !== '') {
                        $finalDescription .= ': ' . $workNumber;
                    }
                    $worksByPlatform[$assignFor][] = $finalDescription;
                }

                foreach($dates as $date) {
                    if(empty($date)) continue;

                    $insertStatus = false;

                    foreach ($worksByPlatform as $assignFor => $descriptions) 
                    {
                        $tableName = '';
                        // Determine the table based on the current "Assign For" value
                        switch($assignFor) 
                        {
                            case 'Lenstax':        $tableName = 'lenstax_work_details_table'; break;
                            case 'Lenspedia':      $tableName = 'lenspedia_work_details_table'; break;
                            case 'LenspediaMemes': $tableName = 'lenspediamemes_work_details_table'; break;
                            case 'PurifyLooks':    $tableName = 'purifylooks_work_details_table'; break;
                            case 'Ticto':          $tableName = 'ticto_work_details_table'; break;
                            case 'Gaaoo':          $tableName = 'gaaoo_work_details_table'; break;
                            case 'Eveningdesk':          $tableName = 'eveningdesk_work_details_table'; break;
                            case 'RevoBin':         $tableName = 'revobin_work_details_table'; break;
                            case 'ChakraPlus':      $tableName = 'chakraplus_work_details_table'; break;
                            case 'FloorSathi':      $tableName = 'floorsathi_work_details_table'; break;
                            case 'SolarDharti':     $tableName = 'solardharti_work_details_table'; break;
                            case 'Wheelslap':
                            case 'wheelslap':       $tableName = 'wheelslap_work_details_table'; break;
                            default:
                                // If assignFor is empty or invalid, skip this iteration
                                continue 2; // continue the outer loop
                        }
            
                        foreach ($targetUsersForCard as $userId) 
                        {
                            // Check if a record already exists for this user and date
                            $checkQuery = mysqli_query($conn, "SELECT id, work_details_by_admin FROM ".$tableName." WHERE assign_to='".$userId."' AND target_date='".$date."'");
                            
                            if (mysqli_num_rows($checkQuery) > 0) 
                            {
                                $row = mysqli_fetch_assoc($checkQuery);
                                $existingDetails = $row['work_details_by_admin'];
                                $newDetails = [];
                                
                                foreach($descriptions as $desc) {
                                    $checkPart = $desc;
                                    // Extract <b>Description</b> to check existence ignoring the count
                                    if(preg_match('/<b>.*?<\/b>/', $desc, $matches)){
                                        $checkPart = $matches[0];
                                    }

                                    if(strpos($existingDetails, $checkPart) === false) {
                                        $newDetails[] = $desc;
                                    }
                                }
                                
                                if(!empty($newDetails)) {
                                    $appendDescription = mysqli_real_escape_string($conn, implode(',<br> ', $newDetails));
                                    $updateQuery = mysqli_query($conn, "UPDATE ".$tableName." SET work_details_by_admin=CONCAT(work_details_by_admin, ',<br> ', '".$appendDescription."') WHERE id='".$row['id']."'");
                                    if($updateQuery) {
                                        $insertStatus = true;
                                        $globalInsertStatus = true;
                                    }
                                } else {
                                    $customErrorMsg[] = "Already work assigned for ".$assignFor." in ".$date;
                                }
                            }
                            else 
                            {
                                $workDescription = mysqli_real_escape_string($conn, implode(',<br> ', $descriptions));
                                // If no data exists, insert a new record
                                $workDetails =  mysqli_query($conn,"INSERT INTO ".$tableName." SET 
                                    work_details_by_admin='".$workDescription."', 
                                    work_given_date='".date('Y-m-d')."', 
                                    target_date='".$date."', 
                                    assign_to='".$userId."', 
                                    assign_by='".$_SESSION['userDataLenstaxCrm']['user_id']."', 
                                    work_slot_1='', work_slot_2='', work_slot_3='', work_slot_4='', work_slot_5='',
                                    tomorrow_schedule=''");
                            
                                if ($workDetails) 
                                {
                                    $insertStatus = true;
                                    $globalInsertStatus = true;
                                }
                            }
                        }
                    }
                }
            } // End of assignments loop
    
            if (!empty($customErrorMsg))
            {
                $errorString = implode(', ', array_unique($customErrorMsg));
                if ($globalInsertStatus)
                {
                    $errorString .= " and Work Assigned Successfully for others.";
                }
                echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=".$errorString."'>";
            }
            else if ($globalInsertStatus) 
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
?>
