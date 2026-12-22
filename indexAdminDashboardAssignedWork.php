<?php
session_start();
include 'base/databaseConnection.php';
include 'base/helpers.php'; // Assuming your dataEncryption function is here

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    echo '<p class="text-danger">Unauthorized access.</p>';
    exit;
}

$user_roles = isset($_SESSION['userDataLenstaxCrm']['user_role_array']) ? explode(",", $_SESSION['userDataLenstaxCrm']['user_role_array']) : [];

?>

<style>
    /* ===== BASE / ALL SCREEN STYLES ===== */
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .assigned-work-table {
        table-layout: fixed !important;
        width: 100% !important;
    }

    .assigned-work-table th,
    .assigned-work-table td {
        white-space: normal !important;
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
        word-break: break-word !important;
        vertical-align: top !important;
        padding: 6px 4px !important;
        font-size: 12px;
    }

    .assigned-work-table th {
        font-size: 11px !important;
        line-height: 1.2 !important;
        background-color: #f8fafc;
    }

    .work-approval-container {
        width: 100% !important;
        min-width: 0 !important;
    }

    .work-approval-container .rounded {
        padding: 6px !important;
        margin-bottom: 6px !important;
    }

    .assigned-work-table .badge {
        white-space: normal !important;
        text-align: left;
        display: inline-block;
        max-width: 100%;
        line-height: 1.2;
    }

    /* Color legend responsive wrap */
    .color-indicator p {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px;
    }

    /* ===== TABLET & MOBILE (<=992px): scrollable table, same as desktop ===== */
    @media screen and (max-width: 992px) {
        .assigned-work-table {
            table-layout: auto !important;
            min-width: 1200px;
        }
    }

    /* ===== MOBILE (<768px): keep table layout, just improve touch & readability ===== */
    @media screen and (max-width: 767.98px) {

        /* Table stays scrollable — same as desktop */
        .table-responsive {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        /* Keep table as table — min-width ensures it scrolls like desktop */
        .assigned-work-table {
            table-layout: auto !important;
            min-width: 1200px;
        }

        /* Slightly bigger touch targets for approve/reject buttons */
        .work-approval-container .btn.btn-icon.btn-sm.rounded-circle,
        .assigned-work-table .btn-icon.btn-sm {
            width: 30px !important;
            height: 30px !important;
            min-width: 30px !important;
            min-height: 30px !important;
        }

        .work-approval-container .btn-icon.btn-sm i,
        .assigned-work-table .btn-icon.btn-sm i {
            font-size: 13px !important;
        }

        /* Color legend: wrap badges nicely */
        .color-indicator {
            padding: 8px !important;
        }

        .color-indicator .badge {
            font-size: 10px !important;
            margin-bottom: 4px;
        }
    }
</style>

<section id="dashboard-ecommerce">
    <div class="row">
        <div class="col-12">
            <div class="card p-0">
                <div class="card-content">
                    <div class="table-responsive mt-1">
                        <div class="color-indicator indicat-color mb-2 p-1"
                            style="background: rgba(0,0,0,0.02); border-radius: 8px; border: 1px solid rgba(0,0,0,0.05);">
                            <p class="mb-0"><strong>Color Legend:</strong>
                                <span class="badge badge-pill badge-light-info ml-50">Lenstax</span>
                                <span class="badge badge-pill badge-light-warning ml-50">Lenspedia</span>
                                <span class="badge badge-pill badge-light-danger ml-50">Lenspediamemes</span>
                                <span class="badge badge-pill badge-light-success ml-50">Purifylooks</span>
                                <span class="badge badge-pill badge-light-primary ml-50">Ticto</span>
                                <span class="badge badge-pill badge-light-tanmoy ml-50"
                                    style="color: #aa00cc; background-color: #f6d0ff;">Gaaoo</span>
                                <span class="badge badge-pill badge-light-secondary ml-50">Eveningdesk</span>
                                <span class="badge badge-pill badge-light-info ml-50">Revobin</span>
                                <span class="badge badge-pill badge-light-light ml-50">Solardharti</span>
                                <span class="badge badge-pill badge-light-danger ml-50">Floorsathi</span>
                                <span class="badge badge-pill badge-light-success ml-50">Chakraplus</span>
                                <span class="badge badge-pill badge-light-primary ml-50">Wheelslap</span>
                            </p>
                        </div>
                        <table class="table assigned-work-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">Details</th>
                                    <th style="width: 5%;">Target Date</th>
                                    <th style="width: 6%;">Work Assign For</th>
                                    <th style="width: 11%;">Today's Schedule (Submitted Yesterday)</th>
                                    <th style="width: 15%;">Work Details (Given by Admin)</th>
                                    <th style="width: 12%;">Work Details (Updated by System)</th>
                                    <th style="width: 17%;">Work Details (Updated by Employee)</th>
                                    <th style="width: 13%;">Work Details for tomorrow (Updated by Employee)</th>
                                    <th style="width: 5%;">Status of the Work (Updated by User)</th>
                                    <th style="width: 6%;">Status change (by Employee) date</th>
                                </tr>
                            </thead>
                            <?php
                            $assignWorkCounter = 1;

                            if (!function_exists('parseWorkSlots')) {
                                function parseWorkSlots($row, $field = 'work_details_by_employee')
                                {
                                    $slots = ['slot1' => '', 'slot2' => '', 'slot3' => '', 'slot4' => '', 'slot5' => ''];

                                    if ($field == 'work_details_by_employee' && isset($row['work_slot_1']) && !empty($row['work_slot_1'])) {
                                        return [
                                            'slot1' => $row['work_slot_1'],
                                            'slot2' => $row['work_slot_2'],
                                            'slot3' => $row['work_slot_3'],
                                            'slot4' => $row['work_slot_4'],
                                            'slot5' => $row['work_slot_5']
                                        ];
                                    }

                                    $text = isset($row[$field]) ? $row[$field] : '';
                                    $text = trim($text);
                                    if (empty($text))
                                        return $slots;

                                    $s1 = "1st 2 Hours: ";
                                    $s2 = "2nd 2 Hours: ";
                                    $s3 = "3rd 2 Hours: ";
                                    $s4 = "4th 2 Hours: ";
                                    $s5 = "Final Summary: ";

                                    $pos1 = strpos($text, $s1);
                                    $pos2 = strpos($text, $s2);
                                    $pos3 = strpos($text, $s3);
                                    $pos4 = strpos($text, $s4);
                                    $pos5 = strpos($text, $s5);

                                    if ($pos1 === false && $pos2 === false && $pos3 === false && $pos4 === false && $pos5 === false) {
                                        $slots['slot1'] = $text;
                                        return $slots;
                                    }

                                    $getPart = function ($startStr, $nextPos, $text) {
                                        $startPos = strpos($text, $startStr);
                                        if ($startPos === false)
                                            return '';
                                        $startPos += strlen($startStr);
                                        $val = ($nextPos === false) ? substr($text, $startPos) : substr($text, $startPos, $nextPos - $startPos);
                                        return trim($val, " / \n\r\t");
                                    };

                                    $slots['slot1'] = $getPart($s1, $pos2 !== false ? $pos2 : ($pos3 !== false ? $pos3 : ($pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false))), $text);
                                    $slots['slot2'] = $getPart($s2, $pos3 !== false ? $pos3 : ($pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false)), $text);
                                    $slots['slot3'] = $getPart($s3, $pos4 !== false ? $pos4 : ($pos5 !== false ? $pos5 : false), $text);
                                    $slots['slot4'] = $getPart($s4, $pos5 !== false ? $pos5 : false, $text);
                                    $slots['slot5'] = $getPart($s5, false, $text);

                                    return $slots;
                                }
                            }

                            if (!function_exists('displayWorkSlotsWithApproval')) {
                                function displayWorkSlotsWithApproval($row, $platform, $encryptionFunc)
                                {
                                    if (!$row)
                                        return 'N/A';
                                    $slots = parseWorkSlots($row);
                                    $labels = ['1st 2 Hrs', '2nd 2 Hrs', '3rd 2 Hrs', '4th 2 Hrs', 'Summary'];
                                    $html = '<div class="work-approval-container" style="width: 100%;">';
                                    $hasContent = false;
                                    for ($i = 1; $i <= 5; $i++) {
                                        $text = $slots['slot' . $i];
                                        if (!empty($text)) {
                                            $hasContent = true;
                                            $approval = $row['work_slot_' . $i . '_approval'];
                                            $slotReason = isset($row['work_slot_' . $i . '_reason']) ? $row['work_slot_' . $i . '_reason'] : '';
                                            $statusBadge = '';
                                            if ($approval == 1) {
                                                $statusBadge = ' <span class="badge badge-sm badge-success">Approved</span>';
                                            } else if ($approval == 2) {
                                                $statusBadge = ' <span class="badge badge-sm badge-danger">Rejected</span>';
                                                if (!empty($slotReason))
                                                    $statusBadge .= '<div class="mt-25 text-danger" style="font-size:10px; text-align:right;">Reason: ' . htmlspecialchars($slotReason) . '</div>';
                                            } else {
                                                $statusBadge = ' <span class="badge badge-sm badge-warning">Pending</span>';
                                            }

                                            $buttons = '';
                                            if ($row['work_status_approval'] == 0) {
                                                if ($approval == 0) {
                                                    $statusBadge = '';
                                                    $encId = $encryptionFunc($row['id']);
                                                    $buttons = ' <div class="d-inline-flex ml-1">
                                                            <button type="button" class="btn btn-icon btn-sm btn-success rounded-circle waves-effect waves-light mr-50" onclick="updateSlotStatus(\'' . $platform . '\', \'' . $encId . '\', ' . $i . ', 1, this)" title="Approve Slot" style="width: 24px; height: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i class="feather icon-check" style="font-size: 12px;"></i></button>
                                                            <button type="button" class="btn btn-icon btn-sm btn-danger rounded-circle waves-effect waves-light" onclick="updateSlotStatus(\'' . $platform . '\', \'' . $encId . '\', ' . $i . ', 2, this)" title="Reject Slot" style="width: 24px; height: 24px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i class="feather icon-x" style="font-size: 12px;"></i></button>
                                                        </div>';
                                                }
                                            }

                                            $html .= '<div class="mb-50 p-50 rounded shadow-sm" style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 3px solid #6366f1;">
                                                            <div class="d-flex justify-content-between align-items-center mb-50" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 4px;">
                                                                <span class="text-primary font-weight-bolder" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">' . $labels[$i - 1] . '</span>
                                                                <div class="text-right">' . $statusBadge . $buttons . '</div>
                                                            </div>
                                                            <div class="text-dark mt-25" style="font-size: 12px; line-height: 1.4; white-space: pre-wrap; word-break: break-word; overflow-wrap: break-word;">' . htmlspecialchars($text) . '</div>
                                                          </div>';
                                        }
                                    }
                                    $html .= '</div>';
                                    return $hasContent ? $html : '<span class="text-mute">No details submitted</span>';
                                }
                            }

                            if (!function_exists('displayWorkSlotsReadOnly')) {
                                function displayWorkSlotsReadOnly($row, $field = 'tomorrow_schedule')
                                {
                                    if (!$row || empty($row[$field]))
                                        return '<span class="text-mute">No details submitted</span>';
                                    $slots = parseWorkSlots($row, $field);
                                    $labels = ['1st 2 Hrs', '2nd 2 Hrs', '3rd 2 Hrs', '4th 2 Hrs', 'Summary'];
                                    $html = '<div class="work-approval-container" style="width: 100%;">';
                                    $hasContent = false;
                                    for ($i = 1; $i <= 5; $i++) {
                                        $text = $slots['slot' . $i];
                                        if (!empty($text)) {
                                            $hasContent = true;
                                            $html .= '<div class="mb-50 p-50 rounded shadow-sm" style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 3px solid #6366f1;">
                                                            <div class="d-flex justify-content-between align-items-center mb-50" style="border-bottom: 1px solid #f1f5f9; padding-bottom: 4px;">
                                                                <span class="text-primary font-weight-bolder" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">' . $labels[$i - 1] . '</span>
                                                            </div>
                                                            <div class="text-dark mt-25" style="font-size: 12px; line-height: 1.4; white-space: pre-wrap; word-break: break-word; overflow-wrap: break-word;">' . htmlspecialchars($text) . '</div>
                                                          </div>';
                                        }
                                    }
                                    $html .= '</div>';
                                    return $hasContent ? $html : '<span class="text-mute">No details submitted</span>';
                                }
                            }

                            $date = date('Y-m-d');
                            $yesterday = date('Y-m-d', strtotime('-1 day'));
                            $selectuser = mysqli_query($conn, "SELECT * FROM user_table WHERE status='ACTIVE' AND user_id NOT IN ('1000001','1000029')");
                            $userList = [];
                            $userIds = [];
                            while ($rowUser = mysqli_fetch_array($selectuser)) {
                                $userList[] = $rowUser;
                                $userIds[] = $rowUser['user_id'];
                            }
                            $userIdsStr = count($userIds) > 0 ? "'" . implode("','", $userIds) . "'" : "''";

                            $todayAttendance = [];
                            $allWorkToday = [];
                            $allWorkYesterday = [];

                            if (count($userIds) > 0) {
                                $qAtt = mysqli_query($conn, "SELECT employee_id, COUNT(*) as cnt FROM master_attendance_punch_details WHERE employee_id IN ($userIdsStr) AND fetched_date = DATE_FORMAT(CURDATE(), '%d/%m/%Y') GROUP BY employee_id");
                                while ($r = mysqli_fetch_assoc($qAtt))
                                    $todayAttendance[$r['employee_id']] = $r['cnt'];

                                // Optimized query for today's work
                                $workQuery = "
                                    SELECT 'Lenstax' as platform, ld.* FROM lenstax_work_details_table ld WHERE ld.target_date='$date' AND ld.status='1' AND ld.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Lenspedia' as platform, lpd.* FROM lenspedia_work_details_table lpd WHERE lpd.target_date='$date' AND lpd.status='1' AND lpd.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Lenspediamemes' as platform, lpmd.* FROM lenspediamemes_work_details_table lpmd WHERE lpmd.target_date='$date' AND lpmd.status='1' AND lpmd.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Purifylooks' as platform, pld.* FROM purifylooks_work_details_table pld WHERE pld.target_date='$date' AND pld.status='1' AND pld.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Ticto' as platform, td.* FROM ticto_work_details_table td WHERE td.target_date='$date' AND td.status='1' AND td.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Gaaoo' as platform, gd.* FROM gaaoo_work_details_table gd WHERE gd.target_date='$date' AND gd.status='1' AND gd.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Eveningdesk' as platform, ed.* FROM eveningdesk_work_details_table ed WHERE ed.target_date='$date' AND ed.status='1' AND ed.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Revobin' as platform, rb.* FROM revobin_work_details_table rb WHERE rb.target_date='$date' AND rb.status='1' AND rb.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Solardharti' as platform, sd.* FROM solardharti_work_details_table sd WHERE sd.target_date='$date' AND sd.status='1' AND sd.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Floorsathi' as platform, fs.* FROM floorsathi_work_details_table fs WHERE fs.target_date='$date' AND fs.status='1' AND fs.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Chakraplus' as platform, cp.* FROM chakraplus_work_details_table cp WHERE cp.target_date='$date' AND cp.status='1' AND cp.assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Wheelslap' as platform, ws.* FROM wheelslap_work_details_table ws WHERE ws.target_date='$date' AND ws.status='1' AND ws.assign_to IN ($userIdsStr)
                                ";
                                $workResult = mysqli_query($conn, $workQuery);
                                while ($row = mysqli_fetch_assoc($workResult)) {
                                    $allWorkToday[$row['assign_to']][$row['platform']] = $row;
                                }

                                // Optimized query for yesterday's schedule
                                $yestQuery = "
                                    SELECT 'Lenstax' as platform, assign_to, tomorrow_schedule FROM lenstax_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Lenspedia' as platform, assign_to, tomorrow_schedule FROM lenspedia_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Lenspediamemes' as platform, assign_to, tomorrow_schedule FROM lenspediamemes_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Purifylooks' as platform, assign_to, tomorrow_schedule FROM purifylooks_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Ticto' as platform, assign_to, tomorrow_schedule FROM ticto_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Gaaoo' as platform, assign_to, tomorrow_schedule FROM gaaoo_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Eveningdesk' as platform, assign_to, tomorrow_schedule FROM eveningdesk_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Revobin' as platform, assign_to, tomorrow_schedule FROM revobin_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Solardharti' as platform, assign_to, tomorrow_schedule FROM solardharti_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Floorsathi' as platform, assign_to, tomorrow_schedule FROM floorsathi_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Chakraplus' as platform, assign_to, tomorrow_schedule FROM chakraplus_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr) UNION ALL
                                    SELECT 'Wheelslap' as platform, assign_to, tomorrow_schedule FROM wheelslap_work_details_table WHERE target_date = '$yesterday' AND status='1' AND assign_to IN ($userIdsStr)
                                ";
                                $yestResult = mysqli_query($conn, $yestQuery);
                                while ($row = mysqli_fetch_assoc($yestResult)) {
                                    $allWorkYesterday[$row['assign_to']][$row['platform']] = (string) $row['tomorrow_schedule'];
                                }
                            }

                            foreach ($userList as $rowUser) {
                                $userId = $rowUser['user_id'];
                                $userName = $rowUser['first_name'] . " " . $rowUser['middle_name'] . " " . $rowUser['last_name'];

                                $countAttendanceDetails = $todayAttendance[$userId] ?? 0;

                                $userWorkToday = $allWorkToday[$userId] ?? [];
                                $rowWorkAssignForLenstax = $userWorkToday['Lenstax'] ?? false;
                                $rowWorkAssignForLenspedia = $userWorkToday['Lenspedia'] ?? false;
                                $rowWorkAssignForLenspediamemes = $userWorkToday['Lenspediamemes'] ?? false;
                                $rowWorkAssignForPurifylooks = $userWorkToday['Purifylooks'] ?? false;
                                $rowWorkAssignForTicto = $userWorkToday['Ticto'] ?? false;
                                $rowWorkAssignForGaaoo = $userWorkToday['Gaaoo'] ?? false;
                                $rowWorkAssignForEveningdesk = $userWorkToday['Eveningdesk'] ?? false;
                                $rowWorkAssignForRevobin = $userWorkToday['Revobin'] ?? false;
                                $rowWorkAssignForSolardharti = $userWorkToday['Solardharti'] ?? false;
                                $rowWorkAssignForFloorsathi = $userWorkToday['Floorsathi'] ?? false;
                                $rowWorkAssignForChakraplus = $userWorkToday['Chakraplus'] ?? false;
                                $rowWorkAssignForWheelslap = $userWorkToday['Wheelslap'] ?? false;

                                if ($rowWorkAssignForLenstax || $rowWorkAssignForLenspedia || $rowWorkAssignForLenspediamemes || $rowWorkAssignForPurifylooks || $rowWorkAssignForTicto || $rowWorkAssignForGaaoo || $rowWorkAssignForEveningdesk || $rowWorkAssignForChakraplus || $rowWorkAssignForFloorsathi || $rowWorkAssignForSolardharti || $rowWorkAssignForRevobin || $rowWorkAssignForWheelslap) {
                                    ?>
                                    <tbody id="user-work-<?php echo $userId; ?>">
                                        <?php
                                        $workRecords = [
                                            'Lenstax' => $rowWorkAssignForLenstax,
                                            'Lenspedia' => $rowWorkAssignForLenspedia,
                                            'Lenspediamemes' => $rowWorkAssignForLenspediamemes,
                                            'Purifylooks' => $rowWorkAssignForPurifylooks,
                                            'Ticto' => $rowWorkAssignForTicto,
                                            'Gaaoo' => $rowWorkAssignForGaaoo,
                                            'Eveningdesk' => $rowWorkAssignForEveningdesk,
                                            'Revobin' => $rowWorkAssignForRevobin,
                                            'Solardharti' => $rowWorkAssignForSolardharti,
                                            'Floorsathi' => $rowWorkAssignForFloorsathi,
                                            'Chakraplus' => $rowWorkAssignForChakraplus,
                                            'Wheelslap' => $rowWorkAssignForWheelslap
                                        ];

                                        $statusGroups = [
                                            'Approved' => [],
                                            'Rejected' => [],
                                            'Pending Approval' => [],
                                            'Pending Submission' => [],
                                            'Absent' => false,
                                        ];

                                        if ($countAttendanceDetails < 1) {
                                            $statusGroups['Absent'] = true;
                                        }

                                        if (!$statusGroups['Absent']) {
                                            foreach ($workRecords as $platform => $record) {
                                                if ($record) {
                                                    switch ($record['work_status_approval']) {
                                                        case '1':
                                                            $statusGroups['Approved'][] = $platform;
                                                            break;
                                                        case '2':
                                                            $statusGroups['Rejected'][] = ['platform' => $platform, 'reason' => $record['reason'] ?? ''];
                                                            break;
                                                        default:
                                                            if ($record['work_status'] == '1') {
                                                                $statusGroups['Pending Approval'][] = $platform;
                                                            } else {
                                                                $statusGroups['Pending Submission'][] = $platform;
                                                            }
                                                            break;
                                                    }
                                                }
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td rowspan="12" class="user-info-cell">
                                                <?php
                                                echo "User ID: <b>" . $userId . "</b><br>User Name: <b>" . $userName . "</b><br>";

                                                $waMsg = "Work Report for " . date('d/m/Y') . " - " . $userName . "\n";
                                                foreach ($workRecords as $platform => $record) {
                                                    if ($record) {
                                                        $status = ($record['work_status'] == 1) ? "Completed" : "Pending";
                                                        $waMsg .= $platform . ": " . strip_tags($record['work_details_by_admin']) . " [" . $status . "]\n";
                                                    }
                                                }
                                                $waLink = "https://wa.me/91" . $rowUser['mobile'] . "?text=" . urlencode($waMsg);
                                                echo '<a href="' . $waLink . '" target="_blank" class="btn btn-icon btn-sm btn-success mb-1"><i class="fa-brands fa-whatsapp"></i></a><br><br>';

                                                if (!empty($statusGroups['Pending Submission'])) {
                                                    echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Submission: " . implode(', ', $statusGroups['Pending Submission']) . "</div><br>";
                                                }
                                                if (!empty($statusGroups['Approved'])) {
                                                    echo "<div class='badge badge-pill badge-success badge-md mr-1 mb-1'>Approved: " . implode(', ', $statusGroups['Approved']) . "</div><br>";
                                                }
                                                if (!empty($statusGroups['Rejected'])) {
                                                    $rejectedPlatforms = array_column($statusGroups['Rejected'], 'platform');
                                                    echo "<div class='badge badge-pill badge-danger badge-md mr-1 mb-1'>Rejected: " . implode(', ', $rejectedPlatforms) . "</div><br>";
                                                }
                                                if (!empty($statusGroups['Pending Approval'])) {
                                                    echo "<div class='badge badge-pill badge-warning badge-md mr-1 mb-1'>Pending Approval: " . implode(', ', $statusGroups['Pending Approval']) . "</div><br>";
                                                }
                                                if (!empty($statusGroups['Pending Submission']) && empty($statusGroups['Pending Approval'])) {
                                                    echo "<div class='badge badge-pill badge-info badge-md mr-1 mb-1'> No need to take action</div>";
                                                }
                                                if ($statusGroups['Absent']) {
                                                    echo "<div class='badge badge-pill badge-danger badge-md mr-1 mb-1'>Absent</div>";
                                                }
                                                ?>
                                            </td>
                                            <td rowspan="12" class="date-cell"><?php echo date('d/m/Y'); ?></td>

                                            <?php if ($rowWorkAssignForLenstax): ?>
                                                <td class="table-info" data-label="Platform">Lenstax</td>
                                                <td class="table-info" data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Lenstax'] ?? '')); ?>
                                                </td>
                                                <td class="table-info" data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForLenstax['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForLenstax['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenstax['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForLenstax['work_status'] == 1 || $rowWorkAssignForLenstax['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenstax['id']); ?>&platform=Lenstax"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td class="table-info" data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForLenstax['work_details_by_api']; ?>
                                                </td>
                                                <td class="table-info" data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenstax, 'Lenstax', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td class="table-info" data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenstax); ?>
                                                </td>
                                                <td class="table-info" data-label="Status">
                                                    <?php if ($rowWorkAssignForLenstax['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForLenstax['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td class="table-info" data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForLenstax['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-warning"><?php if ($rowWorkAssignForLenspedia): ?>
                                                <td data-label="Platform">Lenspedia</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Lenspedia'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForLenspedia['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForLenspedia['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspedia['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForLenspedia['work_status'] == 1 || $rowWorkAssignForLenspedia['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspedia['id']); ?>&platform=Lenspedia"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForLenspedia['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenspedia, 'Lenspedia', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenspedia); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForLenspedia['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForLenspedia['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForLenspedia['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-danger"><?php if ($rowWorkAssignForLenspediamemes): ?>
                                                <td data-label="Platform">Lenspediamemes</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Lenspediamemes'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForLenspediamemes['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForLenspediamemes['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForLenspediamemes['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForLenspediamemes['work_status'] == 1 || $rowWorkAssignForLenspediamemes['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForLenspediamemes['id']); ?>&platform=Lenspediamemes"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForLenspediamemes['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForLenspediamemes, 'Lenspediamemes', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForLenspediamemes); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForLenspediamemes['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForLenspediamemes['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForLenspediamemes['work_status_change_date_time']; ?>
                                                </td><?php endif; ?>
                                        </tr>
                                        <tr class="table-success"><?php if ($rowWorkAssignForPurifylooks): ?>
                                                <td data-label="Platform">PurifyLooks</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Purifylooks'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForPurifylooks['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForPurifylooks['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForPurifylooks['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForPurifylooks['work_status'] == 1 || $rowWorkAssignForPurifylooks['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForPurifylooks['id']); ?>&platform=PurifyLooks"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForPurifylooks['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForPurifylooks, 'Purifylooks', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForPurifylooks); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForPurifylooks['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForPurifylooks['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForPurifylooks['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-primary"><?php if ($rowWorkAssignForTicto): ?>
                                                <td data-label="Platform">Ticto</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Ticto'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForTicto['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForTicto['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForTicto['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForTicto['work_status'] == 1 || $rowWorkAssignForTicto['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForTicto['id']); ?>&platform=Ticto"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForTicto['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForTicto, 'Ticto', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForTicto); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForTicto['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForTicto['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForTicto['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-tanmoy"><?php if ($rowWorkAssignForGaaoo): ?>
                                                <td data-label="Platform">Gaaoo</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Gaaoo'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForGaaoo['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForGaaoo['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForGaaoo['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForGaaoo['work_status'] == 1 || $rowWorkAssignForGaaoo['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForGaaoo['id']); ?>&platform=Gaaoo"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForGaaoo['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForGaaoo, 'Gaaoo', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForGaaoo); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForGaaoo['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForGaaoo['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForGaaoo['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-secondary"><?php if ($rowWorkAssignForEveningdesk): ?>
                                                <td data-label="Platform">Eveningdesk</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Eveningdesk'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForEveningdesk['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForEveningdesk['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForEveningdesk['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForEveningdesk['work_status'] == 1 || $rowWorkAssignForEveningdesk['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForEveningdesk['id']); ?>&platform=Eveningdesk"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForEveningdesk['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForEveningdesk, 'Eveningdesk', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForEveningdesk); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForEveningdesk['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForEveningdesk['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForEveningdesk['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-info"><?php if ($rowWorkAssignForRevobin): ?>
                                                <td data-label="Platform">Revobin</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Revobin'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForRevobin['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForRevobin['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForRevobin['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForRevobin['work_status'] == 1 || $rowWorkAssignForRevobin['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForRevobin['id']); ?>&platform=Revobin"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForRevobin['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForRevobin, 'Revobin', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForRevobin); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForRevobin['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForRevobin['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForRevobin['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-tanmoy"><?php if ($rowWorkAssignForSolardharti): ?>
                                                <td data-label="Platform">Solardharti</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Solardharti'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForSolardharti['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForSolardharti['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForSolardharti['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForSolardharti['work_status'] == 1 || $rowWorkAssignForSolardharti['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForSolardharti['id']); ?>&platform=Solardharti"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForSolardharti['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForSolardharti, 'Solardharti', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForSolardharti); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForSolardharti['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForSolardharti['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForSolardharti['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-danger"><?php if ($rowWorkAssignForFloorsathi): ?>
                                                <td data-label="Platform">Floorsathi</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Floorsathi'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForFloorsathi['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForFloorsathi['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForFloorsathi['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForFloorsathi['work_status'] == 1 || $rowWorkAssignForFloorsathi['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForFloorsathi['id']); ?>&platform=Floorsathi"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForFloorsathi['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForFloorsathi, 'Floorsathi', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForFloorsathi); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForFloorsathi['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForFloorsathi['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForFloorsathi['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-success"><?php if ($rowWorkAssignForChakraplus): ?>
                                                <td data-label="Platform">Chakraplus</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Chakraplus'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForChakraplus['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForChakraplus['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForChakraplus['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForChakraplus['work_status'] == 1 || $rowWorkAssignForChakraplus['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForChakraplus['id']); ?>&platform=Chakraplus"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForChakraplus['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForChakraplus, 'Chakraplus', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForChakraplus); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForChakraplus['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForChakraplus['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForChakraplus['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                        <tr class="table-primary"><?php if ($rowWorkAssignForWheelslap): ?>
                                                <td data-label="Platform">Wheelslap</td>
                                                <td data-label="Yesterday's Schedule">
                                                    <?php echo nl2br(htmlspecialchars($allWorkYesterday[$userId]['Wheelslap'] ?? '')); ?>
                                                </td>
                                                <td data-label="Work Details (Admin)">
                                                    <?php echo $rowWorkAssignForWheelslap['work_details_by_admin']; ?>
                                                    <?php if (!empty($rowWorkAssignForWheelslap['work_pdf'])) { ?><br><a
                                                            href="uploads/work_pdfs/<?php echo htmlspecialchars($rowWorkAssignForWheelslap['work_pdf']); ?>"
                                                            target="_blank" class="btn btn-sm btn-outline-danger mt-50"
                                                            style="padding: 2px 6px; font-size: 11px;"><i class="fa fa-file-pdf"></i>
                                                            View
                                                            PDF</a><?php } ?><?php if (!($rowWorkAssignForWheelslap['work_status'] == 1 || $rowWorkAssignForWheelslap['work_status_approval'] == 1)) { ?><a
                                                            href="editAssignWork?id=<?php echo $function->dataEncryption($rowWorkAssignForWheelslap['id']); ?>&platform=Wheelslap"
                                                            target="_blank" class="btn btn-icon btn-sm btn-outline-primary ml-1"><i
                                                                class="feather icon-edit editIcon"></i></a><?php } ?>
                                                </td>
                                                <td data-label="Work Details (System)">
                                                    <?php echo $rowWorkAssignForWheelslap['work_details_by_api']; ?>
                                                </td>
                                                <td data-label="Work Details (Employee)">
                                                    <?php echo displayWorkSlotsWithApproval($rowWorkAssignForWheelslap, 'Wheelslap', array($function, 'dataEncryption')); ?>
                                                </td>
                                                <td data-label="Tomorrow's Schedule">
                                                    <?php echo displayWorkSlotsReadOnly($rowWorkAssignForWheelslap); ?>
                                                </td>
                                                <td data-label="Status">
                                                    <?php if ($rowWorkAssignForWheelslap['work_status'] == 0) {
                                                        echo '<div class="badge badge-pill badge-glow badge-warning mr-1 mb-1">Pending</div>';
                                                    } elseif ($rowWorkAssignForWheelslap['work_status'] == 1) {
                                                        echo '<div class="badge badge-pill badge-glow badge-success mr-1 mb-1">Complete</div>';
                                                    } else {
                                                        echo '<div class="badge badge-pill badge-glow badge-danger mr-1 mb-1">Not Completed</div>';
                                                    } ?>
                                                </td>
                                                <td data-label="Status Change Date">
                                                    <?php echo $rowWorkAssignForWheelslap['work_status_change_date_time']; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    </tbody>
                                    <?php
                                    $assignWorkCounter++;
                                }
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>