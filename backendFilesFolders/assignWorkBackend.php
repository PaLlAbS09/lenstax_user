<?php
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/assignWorkBackend_errors.log');
ob_start();
session_start();
// Normalize only known platform identifiers; never use raw input as a table name.
if (!function_exists('assignWorkCanonicalPlatform')) {
    function assignWorkCanonicalPlatform($value) {
        if (!is_string($value)) return null;
        $key = strtolower(preg_replace('/[\s_-]+/u', '', trim($value)) ?? '');
        $platforms = [
            'lenstax' => 'Lenstax',
            'lenspedia' => 'Lenspedia',
            'lenspediamemes' => 'LenspediaMemes',
            'purifylooks' => 'PurifyLooks',
            'ticto' => 'Ticto',
            'gaaoo' => 'Gaaoo',
            'eveningdesk' => 'Eveningdesk',
            'stonechips' => 'Stonechips',
            'revobin' => 'RevoBin',
            'solardharti' => 'SolarDharti',
            'floorsathi' => 'FloorSathi',
            'chakraplus' => 'ChakraPlus',
            'wheelslap' => 'Wheelslap',
        ];
        return $platforms[$key] ?? null;
    }
}

if (!function_exists('assignWorkPlatformTable')) {
    function assignWorkPlatformTable($value) {
        $platform = assignWorkCanonicalPlatform($value);
        return $platform === null ? null : strtolower($platform) . '_work_details_table';
    }
}

if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
} else {
    /* CRM DATABASE CONNECTION STARTS */
    include 'databaseConnection.php';
    $conn = $GLOBALS['conn'] ?? null;
    /**
     * Legacy dashboard sends the five slot inputs as one formatted
     * workDetails string. Recover per-slot text for the new domains
     * if work_slot_N is not part of the AJAX request.
     */
    if (!function_exists('extractNewDomainWorkSlots')) {
        function extractNewDomainWorkSlots($details)
        {
            $slots = [1 => '', 2 => '', 3 => '', 4 => '', 5 => ''];
            if (!is_string($details) || trim($details) === '')
                return $slots;
            $re = '/(?:^|\s+\/\s+)(1st 2 Hours|2nd 2 Hours|3rd 2 Hours|4th 2 Hours|Final Summary):\s*/u';
            preg_match_all($re, $details, $matches, PREG_OFFSET_CAPTURE);
            if (empty($matches[0])) {
                $slots[1] = trim($details);
                return $slots;
            }
            $labelToSlot = [
                '1st 2 Hours' => 1,
                '2nd 2 Hours' => 2,
                '3rd 2 Hours' => 3,
                '4th 2 Hours' => 4,
                'Final Summary' => 5
            ];
            $numMatches = count($matches[0]);
            for ($i = 0; $i < $numMatches; $i++) {
                $label = $matches[1][$i][0];
                $start = $matches[0][$i][1] + strlen($matches[0][$i][0]);
                $end = ($i + 1 < $numMatches) ? $matches[0][$i + 1][1] : strlen($details);
                $slots[$labelToSlot[$label]] = trim(substr($details, $start, $end - $start));
            }
            return $slots;
        }
    }

    /**
     * Validate submitted organizations against organization_master.dedicated_manager.
     * Returns validated organization IDs, or false when any submitted ID is invalid.
     */
    if (!function_exists('validateAssignedOrganizations')) {
        function validateAssignedOrganizations($conn, $employeeId, $organizationIds, &$errorMessage = '')
        {
            $errorMessage = '';
            if (!is_array($organizationIds)) {
                $errorMessage = 'Invalid organization selection.';
                return false;
            }

            $cleanIds = [];
            foreach ($organizationIds as $organizationId) {
                if (!is_scalar($organizationId) || !ctype_digit((string)$organizationId) || (int)$organizationId <= 0) {
                    $errorMessage = 'Invalid organization ID submitted.';
                    return false;
                }
                $cleanIds[] = (int)$organizationId;
            }
            $cleanIds = array_values(array_unique($cleanIds));

            if (empty($cleanIds)) {
                return [];
            }

            $stmt = mysqli_prepare(
                $conn,
                "SELECT organization_id FROM organization_master
                 WHERE organization_id = ? AND TRIM(dedicated_manager) = ? LIMIT 1"
            );

            if (!$stmt) {
                $errorMessage = 'Could not validate organization selection.';
                return false;
            }

            $employeeIdString = (string)$employeeId;
            $validatedIds = [];

            foreach ($cleanIds as $organizationId) {
                mysqli_stmt_bind_param($stmt, "is", $organizationId, $employeeIdString);
                if (!mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    $errorMessage = 'Organization validation query failed.';
                    return false;
                }

                $result = mysqli_stmt_get_result($stmt);
                if (!$result || mysqli_num_rows($result) !== 1) {
                    mysqli_stmt_close($stmt);
                    $errorMessage = 'One or more selected organizations do not belong to employee ID ' . $employeeId . '.';
                    return false;
                }
                $validatedIds[] = $organizationId;
            }

            mysqli_stmt_close($stmt);
            return $validatedIds;
        }
    }

    /**
     * Save employee/work/organization links.
     * The unique key on the mapping table prevents duplicate mappings.
     */
    if (!function_exists('saveWorkOrganizationMappings')) {
        function saveWorkOrganizationMappings($conn, $workId, $employeeId, $organizationIds, $assignedBy, &$errorMessage = '')
        {
            $errorMessage = '';
            if (empty($organizationIds)) {
                return true;
            }

            $stmt = mysqli_prepare(
                $conn,
                "INSERT IGNORE INTO lenstax_work_organization_map
                 (work_id, employee_id, organization_id, assigned_by)
                 VALUES (?, ?, ?, ?)"
            );

            if (!$stmt) {
                $errorMessage = 'Could not prepare organization mapping save query. Please confirm the mapping table exists.';
                return false;
            }

            $workIdInt = (int)$workId;
            $employeeIdInt = (int)$employeeId;
            $assignedByInt = (int)$assignedBy;

            foreach ($organizationIds as $organizationId) {
                $organizationIdInt = (int)$organizationId;
                mysqli_stmt_bind_param(
                    $stmt,
                    "iiii",
                    $workIdInt,
                    $employeeIdInt,
                    $organizationIdInt,
                    $assignedByInt
                );

                if (!mysqli_stmt_execute($stmt)) {
                    $errorMessage = 'Failed to save organization mapping: ' . mysqli_stmt_error($stmt);
                    mysqli_stmt_close($stmt);
                    return false;
                }
            }

            mysqli_stmt_close($stmt);
            return true;
        }
    }

    /**
     * Check if an employee's out-time has been recorded in the system for a given date
     */
    if (!function_exists('isEmployeeOutTimeRecorded')) {
        function isEmployeeOutTimeRecorded($conn, $userId, $date)
        {
            if (empty($userId) || empty($date))
                return false;
            $userId = mysqli_real_escape_string($conn, $userId);
            $date = mysqli_real_escape_string($conn, $date);
            $fetchDate = date('d/m/Y', strtotime($date));

            // 1. Check user_attendence_table (actual_outtime or official_outtime)
            try {
                $q1 = mysqli_query($conn, "SELECT actual_outtime, official_outtime FROM user_attendence_table WHERE user_id = '$userId' AND attendence_date = '$date'");
                if ($q1 && mysqli_num_rows($q1) > 0) {
                    while ($r = mysqli_fetch_assoc($q1)) {
                        $actualOut = trim($r['actual_outtime'] ?? '');
                        $officialOut = trim($r['official_outtime'] ?? '');
                        if (
                            (!empty($actualOut) && $actualOut !== '-' && $actualOut !== '00:00:00') ||
                            (!empty($officialOut) && $officialOut !== '-' && $officialOut !== '00:00:00')
                        ) {
                            return true;
                        }
                    }
                }
            } catch (Throwable $e) {
            }

            // 2. Check hms_staff_attendance (out_time)
            try {
                $q2 = mysqli_query($conn, "SELECT out_time FROM hms_staff_attendance WHERE user_id = '$userId' AND attendance_date = '$date'");
                if ($q2 && mysqli_num_rows($q2) > 0) {
                    while ($r = mysqli_fetch_assoc($q2)) {
                        $outTime = trim($r['out_time'] ?? '');
                        if (!empty($outTime) && $outTime !== '-' && $outTime !== '00:00:00') {
                            return true;
                        }
                    }
                }
            } catch (Throwable $e) {
            }

            // 3. Check master_attendance_punch_details
            try {
                $q3 = mysqli_query($conn, "SELECT * FROM master_attendance_punch_details WHERE employee_id = '$userId' AND (fetched_date = '$fetchDate' OR fetched_date = '$date')");
                if ($q3 && mysqli_num_rows($q3) > 0) {
                    while ($r = mysqli_fetch_assoc($q3)) {
                        if (isset($r['out_time']) && !empty(trim($r['out_time'])) && trim($r['out_time']) !== '00:00:00' && trim($r['out_time']) !== '-') {
                            return true;
                        }
                        if (isset($r['actual_outtime']) && !empty(trim($r['actual_outtime'])) && trim($r['actual_outtime']) !== '00:00:00' && trim($r['actual_outtime']) !== '-') {
                            return true;
                        }
                    }
                }
            } catch (Throwable $e) {
            }

            return false;
        }
    }

    // AJAX endpoint: Check if selected employee(s) have out-time recorded for given target date(s)
    if (isset($_POST['action']) && $_POST['action'] === 'checkOutTime') {
        header('Content-Type: application/json');
        $userIds = isset($_POST['user_ids']) && is_array($_POST['user_ids']) ? $_POST['user_ids'] : [];
        $dates = isset($_POST['dates']) && is_array($_POST['dates']) ? $_POST['dates'] : [];

        $expandedUserIds = [];
        foreach ($userIds as $u) {
            if ($u == "ALL") {
                $uQ = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('" . $_SESSION['userDataLenstaxCrm']['user_id'] . "')");
                while ($uR = mysqli_fetch_array($uQ)) {
                    $expandedUserIds[] = $uR['user_id'];
                }
            } elseif (strpos($u, ',') !== false) {
                $uQ = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_role IN ($u)");
                while ($uR = mysqli_fetch_array($uQ)) {
                    $expandedUserIds[] = $uR['user_id'];
                }
            } else {
                $expandedUserIds[] = $u;
            }
        }
        $expandedUserIds = array_unique(array_filter($expandedUserIds));

        $blockedUsers = [];
        foreach ($expandedUserIds as $uId) {
            foreach ($dates as $d) {
                if (empty($d))
                    continue;
                if (isEmployeeOutTimeRecorded($conn, $uId, $d)) {
                    $empName = $uId;
                    $nameQ = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id='$uId'");
                    if ($nameRow = mysqli_fetch_assoc($nameQ)) {
                        $fullName = trim($nameRow['first_name'] . ' ' . $nameRow['middle_name'] . ' ' . $nameRow['last_name']);
                        if (!empty($fullName))
                            $empName = $fullName;
                    }
                    $blockedUsers[] = [
                        'user_id' => $uId,
                        'name' => $empName,
                        'date' => $d
                    ];
                }
            }
        }

        echo json_encode([
            'status' => 'success',
            'hasOutTime' => !empty($blockedUsers),
            'blockedUsers' => $blockedUsers
        ]);
        exit();
    }

    // Handle Employee Work Status/Slot Updates (New Functionality)
    if (isset($_POST['statusRole']) && ($_POST['statusRole'] == 'completeWork' || $_POST['statusRole'] == 'notCompleteWork')) {
        $valueId = $function->dataDecryption($_POST['valueId']);
        $platform = $_POST['platformName'] ?? null;
        $workDetails = mysqli_real_escape_string($conn, $_POST['workDetails']);

        $tableName = assignWorkPlatformTable($platform);

        if (empty($tableName)) {
            echo "Invalid Table Mapping" . $tableName;
            exit();
        }

        // All five new domains use the same slot storage rules as Lenstax.
        // The existing JS sometimes submits only the compiled workDetails.
        $newDomainTables = [
            'revobin_work_details_table',
            'wheelslap_work_details_table',
            'chakraplus_work_details_table',
            'solardharti_work_details_table',
            'floorsathi_work_details_table'
        ];
        $parsedSlots = in_array($tableName, $newDomainTables, true)
            ? extractNewDomainWorkSlots($_POST['workDetails'] ?? '') : [];
        $slotValues = [];
        for ($i = 1; $i <= 5; $i++) {
            $key = 'work_slot_' . $i;
            $posted = isset($_POST[$key]) && is_scalar($_POST[$key])
                ? (string) $_POST[$key] : '';
            // A missing/empty direct field should not erase text already
            // present in the correctly compiled workDetails string.
            if (trim($posted) === '' && !empty($parsedSlots[$i])) {
                $posted = $parsedSlots[$i];
            }
            $slotValues[$i] = mysqli_real_escape_string($conn, $posted);
        }
        $s1 = $slotValues[1];
        $s2 = $slotValues[2];
        $s3 = $slotValues[3];
        $s4 = $slotValues[4];
        $s5 = $slotValues[5];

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
        $platform = $_POST['platformName'] ?? null;
        $workDetails = mysqli_real_escape_string($conn, $_POST['workDetails']);

        $tableName = assignWorkPlatformTable($platform);

        if (empty($tableName)) {
            echo "Invalid Table Mapping" . $tableName;
            exit();
        }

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

    if (empty($globalDates)) {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Error: No target dates were selected.'>";
        exit();
    }

    // Check if assignments array exists
    if (!isset($_POST['assignments']) || !is_array($_POST['assignments']) || empty($_POST['assignments'])) {
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Error: No assignments were submitted.'>";
        exit();
    }

    $assignments = $_POST['assignments'];
    $globalInsertStatus = false;
    $customErrorMsg = [];

    // --- PDF Upload Helper ---
    $uploadDir = dirname(__DIR__) . '/uploads/work_pdfs/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    foreach ($assignments as $assignmentIdx => $assignment) {
        $dates = $globalDates;

        // Extract work items for this assignment
        $assignForArray = [];
        $workDescriptionArray = [];
        $workNumberArray = [];

        // Collect PDF files indexed by platform
        $pdfByPlatform = [];

        if (isset($assignment['works']) && is_array($assignment['works'])) {
            foreach ($assignment['works'] as $workIndex => $work) {
                $canonicalPlatform = assignWorkCanonicalPlatform($work['platform'] ?? null);
                if ($canonicalPlatform === null) {
                    $customErrorMsg[] = 'Invalid platform in assignment.';
                    continue;
                }
                $assignForArray[] = $canonicalPlatform;
                $workDescriptionArray[] = $work['description'];
                $workNumberArray[] = isset($work['count']) ? $work['count'] : '';

                // Handle PDF file upload for this work item
                $pdfFileKey = "assignments";
                if (isset($_FILES[$pdfFileKey]['name'][$assignmentIdx]['works'][$workIndex]['pdf'])
                    && $_FILES[$pdfFileKey]['error'][$assignmentIdx]['works'][$workIndex]['pdf'] === UPLOAD_ERR_OK) {
                    $tmpName = $_FILES[$pdfFileKey]['tmp_name'][$assignmentIdx]['works'][$workIndex]['pdf'];
                    $origName = $_FILES[$pdfFileKey]['name'][$assignmentIdx]['works'][$workIndex]['pdf'];
                    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                    if ($ext === 'pdf') {
                        $uniqueName = uniqid('workpdf_') . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '_', $origName);
                        if (move_uploaded_file($tmpName, $uploadDir . $uniqueName)) {
                            $platform = $canonicalPlatform;
                            $pdfByPlatform[$platform] = $uniqueName;
                        }
                    }
                }
            }
        }

        $selectUserId = isset($assignment['selectUserId']) ? $assignment['selectUserId'] : [];

        if (empty($assignForArray) || empty($selectUserId) || empty($dates)) {
            continue; // Skip if no work or no users for this card
        }

        $targetUsersForCard = [];
        $firstSelectedId = $selectUserId[0]; // Get the first element of the selected user ID array

        if ($firstSelectedId == "ALL") {
            $userQuery = mysqli_query($conn, "SELECT user_id FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('" . $_SESSION['userDataLenstaxCrm']['user_id'] . "')");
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
        for ($i = 0; $i < count($assignForArray); $i++) {
            $trimmedDescription = trim($workDescriptionArray[$i]);
            $platform = $assignForArray[$i];
            $workNumber = $workNumberArray[$i];

            if (empty($platform) || empty($trimmedDescription)) {
                continue;
            }

            // If workNumber is numeric and not an empty string, aggregate it
            if (is_numeric($workNumber) && $workNumber !== '') {
                $key = $platform . '|' . $trimmedDescription;
                if (!isset($aggregatedWork[$key])) {
                    $aggregatedWork[$key] = 0;
                }
                $aggregatedWork[$key] += (int) $workNumber;
            } else { // If not numeric, treat it as a unique entry
                $uniqueKey = $platform . '|' . $trimmedDescription . '|' . uniqid();
                $aggregatedWork[$uniqueKey] = $workNumber;
            }
        }

        // Group aggregated work by platform
        $worksByPlatform = [];
        foreach ($aggregatedWork as $key => $workNumber) {
            $parts = explode('|', $key);
            $assignFor = $parts[0];
            $descriptionText = $parts[1];

            $finalDescription = "<b>" . $descriptionText . "</b>";
            if ($workNumber !== '') {
                $finalDescription .= ': ' . $workNumber;
            }
            $worksByPlatform[$assignFor][] = $finalDescription;
        }

        // Organization selection is mandatory only when this assignment contains Lenstax work.
        $hasLenstaxWork = isset($worksByPlatform['Lenstax']);
        $validatedOrganizationsByUser = [];
        $invalidOrganizationUsers = [];

        foreach ($targetUsersForCard as $userId) {
            $submittedOrganizations = [];
            if (isset($assignment['organizations']) && is_array($assignment['organizations'])) {
                $submittedOrganizations = $assignment['organizations'][(string)$userId] ?? [];
            }

            if (!$hasLenstaxWork && empty($submittedOrganizations)) {
                $validatedOrganizationsByUser[(string)$userId] = [];
                continue;
            }

            $organizationError = '';
            $validatedIds = validateAssignedOrganizations(
                $conn,
                $userId,
                is_array($submittedOrganizations) ? $submittedOrganizations : [],
                $organizationError
            );

            if ($validatedIds === false || ($hasLenstaxWork && empty($validatedIds))) {
                $invalidOrganizationUsers[(string)$userId] = true;
                $customErrorMsg[] = $organizationError !== ''
                    ? $organizationError
                    : "Select at least one organization for employee ID " . $userId . " before assigning Lenstax work.";
                continue;
            }

            $validatedOrganizationsByUser[(string)$userId] = $validatedIds;
        }

        foreach ($dates as $date) {
            if (empty($date))
                continue;

            $insertStatus = false;

            foreach ($worksByPlatform as $assignFor => $descriptions) {
                $tableName = assignWorkPlatformTable($assignFor);
                if ($tableName === null) {
                    $customErrorMsg[] = "Invalid platform in assignment.";
                    continue;
                }

                foreach ($targetUsersForCard as $userId) {
                    if ($assignFor === 'Lenstax' && isset($invalidOrganizationUsers[(string)$userId])) {
                        continue;
                    }

                    // If an employee's out-time has been recorded in the system, no new tasks can be assigned for that day
                    if (isEmployeeOutTimeRecorded($conn, $userId, $date)) {
                        $nameQ = mysqli_query($conn, "SELECT first_name, middle_name, last_name FROM user_table WHERE user_id='$userId'");
                        $empName = $userId;
                        if ($nameRow = mysqli_fetch_assoc($nameQ)) {
                            $fullName = trim($nameRow['first_name'] . ' ' . $nameRow['middle_name'] . ' ' . $nameRow['last_name']);
                            if (!empty($fullName))
                                $empName = $fullName;
                        }
                        $customErrorMsg[] = "Out-time already recorded for <b>$empName</b> on $date. No new tasks can be assigned for that day.";
                        continue;
                    }

                    // Check if a record already exists for this user and date
                    $checkQuery = mysqli_query($conn, "SELECT id, work_details_by_admin FROM " . $tableName . " WHERE assign_to='" . $userId . "' AND target_date='" . $date . "'");

                    if (mysqli_num_rows($checkQuery) > 0) {
                        $row = mysqli_fetch_assoc($checkQuery);
                        $existingDetails = $row['work_details_by_admin'];
                        $newDetails = [];

                        foreach ($descriptions as $desc) {
                            $checkPart = $desc;
                            // Extract <b>Description</b> to check existence ignoring the count
                            if (preg_match('/<b>.*?<\/b>/', $desc, $matches)) {
                                $checkPart = $matches[0];
                            }

                            if (strpos($existingDetails, $checkPart) === false) {
                                $newDetails[] = $desc;
                            }
                        }

                        $currentWorkId = (int)$row['id'];

                        if (!empty($newDetails)) {
                            $appendDescription = mysqli_real_escape_string($conn, implode(',<br> ', $newDetails));
                            $pdfUpdateSql = '';
                            $pdfFile = isset($pdfByPlatform[$assignFor]) ? mysqli_real_escape_string($conn, $pdfByPlatform[$assignFor]) : '';
                            if (!empty($pdfFile)) {
                                $pdfUpdateSql = ", work_pdf='" . $pdfFile . "'";
                            }
                            $updateQuery = mysqli_query($conn, "UPDATE " . $tableName . " SET work_details_by_admin=CONCAT(work_details_by_admin, ',<br> ', '" . $appendDescription . "')" . $pdfUpdateSql . " WHERE id='" . $currentWorkId . "'");
                            if ($updateQuery) {
                                $insertStatus = true;
                                $globalInsertStatus = true;
                            }
                        } else {
                            $customErrorMsg[] = "Already work assigned for " . $assignFor . " in " . $date;
                        }

                        // Even if the work description already existed, link any newly selected
                        // organizations to this existing Lenstax work record.
                        if ($assignFor === 'Lenstax' && !empty($validatedOrganizationsByUser[(string)$userId])) {
                            $mappingError = '';
                            if (saveWorkOrganizationMappings(
                                $conn,
                                $currentWorkId,
                                $userId,
                                $validatedOrganizationsByUser[(string)$userId],
                                $_SESSION['userDataLenstaxCrm']['user_id'],
                                $mappingError
                            )) {
                                $globalInsertStatus = true;
                            } else {
                                $customErrorMsg[] = $mappingError;
                            }
                        }
                    } else {
                        $workDescription = mysqli_real_escape_string($conn, implode(',<br> ', $descriptions));
                        $pdfFile = isset($pdfByPlatform[$assignFor]) ? mysqli_real_escape_string($conn, $pdfByPlatform[$assignFor]) : '';
                        // If no data exists, insert a new record
                        $workDetails = mysqli_query($conn, "INSERT INTO " . $tableName . " SET 
                                    work_details_by_admin='" . $workDescription . "', 
                                    work_given_date='" . date('Y-m-d') . "', 
                                    target_date='" . $date . "', 
                                    assign_to='" . $userId . "', 
                                    assign_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', 
                                    work_pdf='" . $pdfFile . "',
                                    work_slot_1='', work_slot_2='', work_slot_3='', work_slot_4='', work_slot_5='',
                                    tomorrow_schedule=''");

                        if ($workDetails) {
                            $insertStatus = true;
                            $globalInsertStatus = true;

                            if ($assignFor === 'Lenstax' && !empty($validatedOrganizationsByUser[(string)$userId])) {
                                $newWorkId = (int)mysqli_insert_id($conn);
                                $mappingError = '';
                                if (!saveWorkOrganizationMappings(
                                    $conn,
                                    $newWorkId,
                                    $userId,
                                    $validatedOrganizationsByUser[(string)$userId],
                                    $_SESSION['userDataLenstaxCrm']['user_id'],
                                    $mappingError
                                )) {
                                    $customErrorMsg[] = $mappingError;
                                }
                            }
                        }
                    }
                }
            }
        }
    } // End of assignments loop

    if (!empty($customErrorMsg)) {
        $errorString = implode(', ', array_unique($customErrorMsg));
        if ($globalInsertStatus) {
            $errorString .= " and Work Assigned Successfully for others.";
        }
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=" . rawurlencode($errorString) . "'>";
    } else if ($globalInsertStatus) {
        // If successfully inserted, redirect with success message
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Work Assigned Successfully.'>";
    } else {
        // If error occurred, redirect with error message
        echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../assignWork?errMsg=Error In Assigning Work. Please check inputs.'>";
    }
}
?>