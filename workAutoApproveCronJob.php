<?php
    // Include your database connection file
    // include 'base/databaseConnection.php';

    /**
     * Parses a work details string into an associative array.
     * Example: "<b>Lead Call</b>: 45,<br> <b>Positive Lead</b>: 2"
     * Becomes: ['Lead Call' => 45, 'Positive Lead' => 2]
     * @param string $detailsString The string from the database.
     * @return array An associative array of tasks and their values.
     */
    function parseWorkDetails($detailsString) {
        $details = [];
        
        // 1. Clean up HTML, entities, and whitespace first
        // Replace <br> and &nbsp; to ensure clean text
        $cleanedString = str_ireplace(['<br>', '<br/>', '<br />', '&nbsp;'], ["\n", "\n", "\n", " "], $detailsString);
        $cleanedString = strip_tags($cleanedString);
        $cleanedString = trim($cleanedString);

        // 2. Remove the date prefix that might appear in API details
        $cleanedString = preg_replace('/^Upload details on \d{4}-\d{2}-\d{2}:\s*/i', '', $cleanedString);

        // 3. Standardize separators: replace " and " and newlines with commas
        $cleanedString = str_ireplace(' and ', ',', $cleanedString);
        $cleanedString = str_replace(["\r\n", "\r", "\n"], ',', $cleanedString);
        
        // Split into individual task entries
        $pairs = explode(',', $cleanedString);
        
        foreach ($pairs as $pair) {
            // Split each entry into a key and a value by the colon
            $parts = explode(':', $pair, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                // Also trim trailing periods from the value for cleaner parsing
                $value = trim($parts[1], " \t\n\r\0\x0B.");

                // If the key already exists, only overwrite it if the new value is numeric.
                if (!isset($details[$key]) || is_numeric($value)) {
                    $details[$key] = $value;
                }
            } elseif (!empty(trim($pair))) {
                // If there's no colon, treat the whole string as a non-quantifiable task
                $details[trim($pair)] = null;
            }
        }
        return $details;
    }

    // --- Define parameters for the query ---
    $targetDate = date('Y-m-d'); // Automatically use the current date

    // --- SQL query to fetch data from both tables using UNION ALL ---
    // It now fetches 'assign_to' and filters only by 'target_date' to get all users for today.
    $sql = "SELECT assign_to, work_details_by_admin, work_details_by_api, 'ticto_work_details_table' as source_table
            FROM ticto_work_details_table
            WHERE target_date = ?
            UNION ALL
            SELECT assign_to, work_details_by_admin, work_details_by_api, 'lenstax_work_details_table' as source_table
            FROM lenstax_work_details_table
            WHERE target_date = ?
            UNION ALL
            SELECT assign_to, work_details_by_admin, work_details_by_api, 'lenspedia_work_details_table' as source_table
            FROM lenspedia_work_details_table
            WHERE target_date = ?
            UNION ALL
            SELECT assign_to, work_details_by_admin, work_details_by_api, 'lenspediamemes_work_details_table' as source_table
            FROM lenspediamemes_work_details_table
            WHERE target_date = ?
            UNION ALL
            SELECT assign_to, work_details_by_admin, work_details_by_api, 'gaaoo_work_details_table' as source_table
            FROM gaaoo_work_details_table
            WHERE target_date = ?
            UNION ALL
            SELECT assign_to, work_details_by_admin, work_details_by_api, 'eveningdesk_work_details_table' as source_table
            FROM eveningdesk_work_details_table
            WHERE target_date = ?";

    // --- Prepare, bind, and execute the statement ---
    if ($stmt = mysqli_prepare($conn, $sql)) 
    {
        // Bind the target date parameter for each part of the UNION query. "s" means String.
        mysqli_stmt_bind_param($stmt, "ssssss", $targetDate, $targetDate, $targetDate, $targetDate, $targetDate, $targetDate);

        // Execute the query
        mysqli_stmt_execute($stmt);

        // Get the result set
        $result = mysqli_stmt_get_result($stmt);

        // echo "<h3>Processing All Work Details for: {$targetDate}</h3>";

        if (mysqli_num_rows($result) > 0) 
        {
            while ($row = mysqli_fetch_assoc($result)) 
            {
                // Parse the string data into arrays
                $adminTasks = parseWorkDetails($row['work_details_by_admin']);
                $apiTasks = parseWorkDetails($row['work_details_by_api']);

                // Get the user ID for the current record
                $currentAssignee = $row['assign_to'];

                // --- Comparison Logic ---
                $status = 'Approved'; // Assume approved until a mismatch is found
                $mismatchedTasks = [];

                foreach ($adminTasks as $taskName => $taskValue) 
                {
                    // Case 1: Task is non-quantifiable (no value) or is explicitly "Miscellaneous".
                    // This requires manual review.
                    if ($taskValue === null || !is_numeric($taskValue) || strcasecmp($taskName, 'Miscellaneous') === 0) 
                    {
                        $status = 'Pending';
                        $mismatchedTasks[] = "$taskName (Cannot be auto-verified)";
                        continue;
                    }

                    // Case 2: Quantifiable task is not found in the API report or value is insufficient.
                    if (!isset($apiTasks[$taskName]) || (int)$apiTasks[$taskName] < (int)$taskValue) 
                    {
                        $status = 'Pending';
                        $mismatchedTasks[] = "$taskName (Expected: $taskValue, Found: " . ($apiTasks[$taskName] ?? 'Not Found') . ")";
                    }
                }

                // --- If Approved, Update the Database ---
                if ($status === 'Approved') 
                {
                    // Whitelist the table name to prevent SQL injection
                    $allowedTables = ['ticto_work_details_table', 'lenstax_work_details_table', 'lenspedia_work_details_table', 'lenspediamemes_work_details_table', 'gaaoo_work_details_table', 'eveningdesk_work_details_table'];
                    $tableName = $row['source_table'];

                    if (in_array($tableName, $allowedTables)) 
                    {
                        $updateSql = "UPDATE {$tableName} SET
                                        work_status = '1',
                                        work_status_change_by = ?,
                                        work_status_change_date_time = ?,
                                        work_status_approval = '1',
                                        approve_by = ?,
                                        approval_date_time = ?
                                      WHERE assign_to = ? AND target_date = ?";

                        if ($updateStmt = mysqli_prepare($conn, $updateSql)) 
                        {
                            $approverId = '1000001'; // System/Auto-approver ID
                            $currentDateTime = date('Y-m-d H:i:s');
                            
                            // Bind parameters: ssssss (string, string, string, string, string, string)
                            // work_status_change_by is set to the system approver ID.
                            mysqli_stmt_bind_param($updateStmt, "ssssss", $approverId, $currentDateTime, $approverId, $currentDateTime, $currentAssignee, $targetDate);
                            
                            if (mysqli_stmt_execute($updateStmt)) 
                            {
                                // echo "<b>System Message:</b> Record successfully approved and updated in the database.<br>";
                            }
                            mysqli_stmt_close($updateStmt);
                        }
                    }
                }

                // echo "<b>Assignee ID:</b> " . htmlspecialchars($currentAssignee) . "<br>";
                // echo "<b>Source Table:</b> " . htmlspecialchars($row['source_table']) . "<br>";
                // echo "<b>Work Details by Admin:</b> " . $row['work_details_by_admin'] . "<br>";
                // echo "<b>Work Details by API:</b> " . $row['work_details_by_api'] . "<br>";
                // echo "<b>Status: <span style='color:" . ($status === 'Approved' ? 'green' : 'orange') . ";'>{$status}</span></b><br>";
                // if (!empty($mismatchedTasks)) 
                // {
                //     echo "<b>Reason:</b> " . implode(', ', $mismatchedTasks) . "<br>";
                // }
                // echo "<hr>";
            }
        } 
        else 
        {
            // echo "No work details found for the specified criteria.";
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } 
    else 
    {
        // Error handling for statement preparation
        // echo "Error preparing statement: " . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
?>