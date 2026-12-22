<?php
session_start();
include 'databaseConnection.php';
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=logout'>";
} else {
    $role = $_POST['role'];
    if ($role == "adminAction") {
        $statusDetails = $_POST['statusDetails'];
        $assignToId = mysqli_real_escape_string($conn, $function->dataDecryption($_POST['userId']));
        $date = mysqli_real_escape_string($conn, $_POST['date']);

        if (empty($date)) {
            echo "0";
            exit;
        }
        $reason = isset($_POST['reason']) ? $_POST['reason'] : '';
        $reasonClause = "";

        if ($statusDetails == 'approveWork') {
            $workApprovalByAdmin = '1';
        } else if ($statusDetails == 'declineWork') {
            $workApprovalByAdmin = '2';
            if (!empty($reason)) {
                $reasonClause = ", reason='" . mysqli_real_escape_string($conn, $reason) . "'";
            }
        }

        $updateWorkStatusByAdminLenstax = mysqli_query($conn, "update lenstax_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminLenspedia = mysqli_query($conn, "update lenspedia_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminLenspediamemes = mysqli_query($conn, "update lenspediamemes_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminPurifyLooks = mysqli_query($conn, "update purifylooks_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminTicto = mysqli_query($conn, "update ticto_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminGaaoo = mysqli_query($conn, "update gaaoo_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminEveningdesk = mysqli_query($conn, "update eveningdesk_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminStonechips = mysqli_query($conn, "update stonechips_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminRevobin = mysqli_query($conn, "update revobin_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminSolardharti = mysqli_query($conn, "update solardharti_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminFloorsathi = mysqli_query($conn, "update floorsathi_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminChakraplus = mysqli_query($conn, "update chakraplus_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminWheelslap = mysqli_query($conn, "update wheelslap_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");

        if ($updateWorkStatusByAdminLenstax || $updateWorkStatusByAdminLenspedia || $updateWorkStatusByAdminLenspediamemes || $updateWorkStatusByAdminPurifyLooks || $updateWorkStatusByAdminTicto || $updateWorkStatusByAdminGaaoo || $updateWorkStatusByAdminEveningdesk || $updateWorkStatusByAdminStonechips || $updateWorkStatusByAdminRevobin || $updateWorkStatusByAdminSolardharti || $updateWorkStatusByAdminFloorsathi || $updateWorkStatusByAdminChakraplus || $updateWorkStatusByAdminWheelslap) {
            echo "1";
        } else {
            echo "2";
        }

    } else if ($role == "adminActionForUser") {
        $statusDetails = $_POST['statusDetails'];
        $assignToId = $function->dataDecryption($_POST['userId']);
        $date = $_POST['date'];
        $reason = isset($_POST['reason']) ? $_POST['reason'] : '';
        $reasonUpdateString = "";

        if ($statusDetails == 'approveWork') {
            $workApprovalByAdmin = '1';
        } else if ($statusDetails == 'declineWork') {
            $workApprovalByAdmin = '2';
            if (!empty($reason)) {
                $escapedReason = mysqli_real_escape_string($conn, $reason);
                $reasonUpdateString = ", reason = '{$escapedReason}'";
            }
        }

        $updateWorkStatusByAdminLenstax = mysqli_query($conn, "update lenstax_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminLenspedia = mysqli_query($conn, "update lenspedia_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminLenspediamemes = mysqli_query($conn, "update lenspediamemes_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminPurifyLooks = mysqli_query($conn, "update purifylooks_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminTicto = mysqli_query($conn, "update ticto_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminGaaoo = mysqli_query($conn, "update gaaoo_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminEveningdesk = mysqli_query($conn, "update eveningdesk_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminStonechips = mysqli_query($conn, "update stonechips_work_details_table set work_status_approval='" . $workApprovalByAdmin . "',approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "'" . $reasonClause . " where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='0'");
        $updateWorkStatusByAdminRevobin = mysqli_query($conn, "update revobin_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminSolardharti = mysqli_query($conn, "update solardharti_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminFloorsathi = mysqli_query($conn, "update floorsathi_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminChakraplus = mysqli_query($conn, "update chakraplus_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");
        $updateWorkStatusByAdminWheelslap = mysqli_query($conn, "update wheelslap_work_details_table set work_status ='1', work_status_approval='" . $workApprovalByAdmin . "',work_status_change_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', work_status_change_date_time = '" . date('Y-m-d H:i:s') . "', approve_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',approval_date_time='" . date('Y-m-d H:i:s') . "' {$reasonUpdateString} where target_date='" . $date . "' and assign_to='" . $assignToId . "' and work_status!='1'");

        if ($updateWorkStatusByAdminLenstax || $updateWorkStatusByAdminLenspedia || $updateWorkStatusByAdminLenspediamemes || $updateWorkStatusByAdminPurifyLooks || $updateWorkStatusByAdminTicto || $updateWorkStatusByAdminGaaoo || $updateWorkStatusByAdminEveningdesk || $updateWorkStatusByAdminStonechips || $updateWorkStatusByAdminRevobin || $updateWorkStatusByAdminSolardharti || $updateWorkStatusByAdminFloorsathi || $updateWorkStatusByAdminChakraplus || $updateWorkStatusByAdminWheelslap) {
            echo "1";
        } else {
            echo "2";
        }

    } else if ($role == "updateSlotStatus") {
        $platform = $_POST['platformName'];
        $rowId = $function->dataDecryption($_POST['rowId']);
        $slotNumber = (int) $_POST['slotNumber'];
        $status = (int) $_POST['status'];
        $reason = isset($_POST['reason']) ? mysqli_real_escape_string($conn, $_POST['reason']) : '';

        $tableName = '';
        if ($platform == 'Lenstax' || $platform == 'lenstax')
            $tableName = 'lenstax_work_details_table';
        else if ($platform == 'Lenspedia' || $platform == 'lenspedia')
            $tableName = 'lenspedia_work_details_table';
        else if ($platform == 'Lenspediamemes' || $platform == 'lenspediamemes')
            $tableName = 'lenspediamemes_work_details_table';
        else if ($platform == 'PurifyLooks' || $platform == 'purifylooks' || $platform == 'Purifylooks')
            $tableName = 'purifylooks_work_details_table';
        else if ($platform == 'Ticto' || $platform == 'ticto')
            $tableName = 'ticto_work_details_table';
        else if ($platform == 'Gaaoo' || $platform == 'gaaoo')
            $tableName = 'gaaoo_work_details_table';
        else if ($platform == 'Eveningdesk' || $platform == 'eveningdesk')
            $tableName = 'eveningdesk_work_details_table';
        else if ($platform == 'Stonechips' || $platform == 'stonechips')
            $tableName = 'stonechips_work_details_table';
        else if ($platform == 'Revobin' || $platform == 'revobin')
            $tableName = 'revobin_work_details_table';
        else if ($platform == 'Solardharti' || $platform == 'solardharti')
            $tableName = 'solardharti_work_details_table';
        else if ($platform == 'Floorsathi' || $platform == 'floorsathi')
            $tableName = 'floorsathi_work_details_table';
        else if ($platform == 'Chakraplus' || $platform == 'chakraplus')
            $tableName = 'chakraplus_work_details_table';
        else if ($platform == 'Wheelslap' || $platform == 'wheelslap')
            $tableName = 'wheelslap_work_details_table';

        if (empty($tableName)) {
            echo "Error: Invalid Platform";
            exit;
        }

        // Update individual slot approval
        $reasonClauseSlot = "";
        if ($status == 2 && !empty($reason)) {
            $reasonClauseSlot = ", work_slot_{$slotNumber}_reason='$reason'";
        } else if ($status == 1) {
            $reasonClauseSlot = ", work_slot_{$slotNumber}_reason=NULL";
        }
        $updateSlot = mysqli_query($conn, "UPDATE $tableName SET work_slot_{$slotNumber}_approval = '$status' $reasonClauseSlot WHERE id = '$rowId'");

        if ($slotNumber == 5 && $status == 1) {
            $fetchSlots = mysqli_query($conn, "SELECT work_slot_1, work_slot_2, work_slot_3, work_slot_4 FROM $tableName WHERE id = '$rowId'");
            $slotsData = mysqli_fetch_assoc($fetchSlots);

            $slotUpdates = "";
            if (!empty($slotsData['work_slot_1']) && trim($slotsData['work_slot_1']) !== '')
                $slotUpdates .= "work_slot_1_approval = '1', ";
            if (!empty($slotsData['work_slot_2']) && trim($slotsData['work_slot_2']) !== '')
                $slotUpdates .= "work_slot_2_approval = '1', ";
            if (!empty($slotsData['work_slot_3']) && trim($slotsData['work_slot_3']) !== '')
                $slotUpdates .= "work_slot_3_approval = '1', ";
            if (!empty($slotsData['work_slot_4']) && trim($slotsData['work_slot_4']) !== '')
                $slotUpdates .= "work_slot_4_approval = '1', ";

            mysqli_query($conn, "UPDATE $tableName SET $slotUpdates work_status_approval = '1', approval_date_time = '" . date('Y-m-d H:i:s') . "', approve_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', reason=NULL WHERE id = '$rowId'");
        } else if ($status == 2) {
            $reasonClause = "";
            if (!empty($reason)) {
                $reasonClause = ", reason='$reason'";
            }
            mysqli_query($conn, "UPDATE $tableName SET work_status_approval = '2', approval_date_time = '" . date('Y-m-d H:i:s') . "', approve_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "'$reasonClause WHERE id = '$rowId'");
        } else if ($status == 1) {
            // If a non-slot-5 slot is approved, check if all submitted slots in this row are now approved
            $fetchRow = mysqli_query($conn, "SELECT * FROM $tableName WHERE id = '$rowId'");
            if ($rowD = mysqli_fetch_assoc($fetchRow)) {
                $allApproved = true;
                for ($s = 1; $s <= 5; $s++) {
                    $val = trim($rowD['work_slot_' . $s]);
                    if (!empty($val)) {
                        if ($rowD['work_slot_' . $s . '_approval'] != '1') {
                            $allApproved = false;
                            break;
                        }
                    }
                }
                if ($allApproved) {
                    mysqli_query($conn, "UPDATE $tableName SET work_status_approval = '1', approval_date_time = '" . date('Y-m-d H:i:s') . "', approve_by = '" . $_SESSION['userDataLenstaxCrm']['user_id'] . "', reason=NULL WHERE id = '$rowId'");
                }
            }
        }

        if ($updateSlot)
            echo "1";
        else
            echo "0";
        exit;
    } else if ($role == "approveOverallWork" || $role == "rejectToApprove") {
        $rawUserId = isset($_POST['userId']) ? trim($_POST['userId']) : '';
        if (is_numeric($rawUserId)) {
            $userId = $rawUserId;
        } else {
            $decryptedUserId = $function->dataDecryption($rawUserId);
            $userId = !empty($decryptedUserId) ? $decryptedUserId : $rawUserId;
        }
        $userId = mysqli_real_escape_string($conn, $userId);
        $date = mysqli_real_escape_string($conn, $_POST['date']);
        $approverId = $_SESSION['userDataLenstaxCrm']['user_id'];
        $approvalDateTime = date('Y-m-d H:i:s');

        if (empty($userId) || empty($date)) {
            echo "0";
            exit;
        }

        $tables = ['lenstax_work_details_table', 'lenspedia_work_details_table', 'lenspediamemes_work_details_table', 'purifylooks_work_details_table', 'ticto_work_details_table', 'gaaoo_work_details_table', 'eveningdesk_work_details_table', 'stonechips_work_details_table', 'revobin_work_details_table', 'solardharti_work_details_table', 'floorsathi_work_details_table', 'chakraplus_work_details_table', 'wheelslap_work_details_table'];

        $success = false;
        foreach ($tables as $table) {
            $updateQuery = "UPDATE $table SET work_slot_1_approval='1', work_slot_2_approval='1', work_slot_3_approval='1', work_slot_4_approval='1', work_slot_5_approval='1', work_slot_1_reason='', work_slot_2_reason='', work_slot_3_reason='', work_slot_4_reason='', work_slot_5_reason='', work_status_approval='1', approve_by='$approverId', approval_date_time='$approvalDateTime', reason='' WHERE assign_to='$userId' AND target_date='$date'";
            if (mysqli_query($conn, $updateQuery)) {
                $success = true;
            }
        }

        if ($success) {
            echo "1";
        } else {
            echo "0";
        }
        exit;
    } else if ($role == "rejectOverallWork" || $role == "approveToReject") {
        $rawUserId = isset($_POST['userId']) ? trim($_POST['userId']) : '';
        if (is_numeric($rawUserId)) {
            $userId = $rawUserId;
        } else {
            $decryptedUserId = $function->dataDecryption($rawUserId);
            $userId = !empty($decryptedUserId) ? $decryptedUserId : $rawUserId;
        }
        $userId = mysqli_real_escape_string($conn, $userId);
        $date = mysqli_real_escape_string($conn, $_POST['date']);
        $reason = isset($_POST['reason']) ? mysqli_real_escape_string($conn, $_POST['reason']) : '';
        $approverId = $_SESSION['userDataLenstaxCrm']['user_id'];
        $approvalDateTime = date('Y-m-d H:i:s');

        if (empty($userId) || empty($date)) {
            echo "0";
            exit;
        }

        $tables = ['lenstax_work_details_table', 'lenspedia_work_details_table', 'lenspediamemes_work_details_table', 'purifylooks_work_details_table', 'ticto_work_details_table', 'gaaoo_work_details_table', 'eveningdesk_work_details_table', 'stonechips_work_details_table', 'revobin_work_details_table', 'solardharti_work_details_table', 'floorsathi_work_details_table', 'chakraplus_work_details_table', 'wheelslap_work_details_table'];

        $success = false;
        foreach ($tables as $table) {
            $updateQuery = "UPDATE $table SET work_slot_1_approval='2', work_slot_2_approval='2', work_slot_3_approval='2', work_slot_4_approval='2', work_slot_5_approval='2', work_slot_1_reason='$reason', work_slot_2_reason='$reason', work_slot_3_reason='$reason', work_slot_4_reason='$reason', work_slot_5_reason='$reason', work_status_approval='2', approve_by='$approverId', approval_date_time='$approvalDateTime', reason='$reason' WHERE assign_to='$userId' AND target_date='$date'";
            if (mysqli_query($conn, $updateQuery)) {
                $success = true;
            }
        }

        if ($success) {
            echo "1";
        } else {
            echo "0";
        }
        exit;
    } else if ($role == "updateStatus") {
        $statusDetails = $_POST['statusDetails'];
        $pagename = $_POST['pageName'];
        $workDetailsByEmployee = $_POST['workDetailsByEmployee'];
        $workAssignId = $function->dataDecryption($_POST['workAssignId']);
        $assignToId = $function->dataDecryption($_POST['userId']);

        if ($pagename == 'Lenstax' || $pagename == 'lenstax') {
            $tableName = 'lenstax_work_details_table';
        } else if ($pagename == 'Lenspedia' || $pagename == 'lenspedia') {
            $tableName = 'lenspedia_work_details_table';
        } else if ($pagename == 'Lenspediamemes' || $pagename == 'lenspediamemes') {
            $tableName = 'lenspediamemes_work_details_table';
        } else if ($pagename == 'PurifyLooks' || $pagename == 'purifylooks') {
            $tableName = 'purifylooks_work_details_table';
        } else if ($pagename == 'Ticto' || $pagename == 'ticto') {
            $tableName = 'ticto_work_details_table';
        } else if ($pagename == 'Gaaoo' || $pagename == 'gaaoo') {
            $tableName = 'gaaoo_work_details_table';
        } else if ($pagename == 'Eveningdesk' || $pagename == 'eveningdesk') {
            $tableName = 'eveningdesk_work_details_table';
        } else if ($pagename == 'Revobin' || $pagename == 'revobin') {
            $tableName = 'revobin_work_details_table';
        } else if ($pagename == 'Solardharti' || $pagename == 'solardharti') {
            $tableName = 'solardharti_work_details_table';
        } else if ($pagename == 'Floorsathi' || $pagename == 'floorsathi') {
            $tableName = 'floorsathi_work_details_table';
        } else if ($pagename == 'Chakraplus' || $pagename == 'chakraplus') {
            $tableName = 'chakraplus_work_details_table';
        } else if ($pagename == 'Wheelslap' || $pagename == 'wheelslap') {
            $tableName = 'wheelslap_work_details_table';
        }

        if ($statusDetails == 'completeWork') {
            $workStatusByEmployee = '1';
        } else if ($statusDetails == 'notCompleteWork') {
            $workStatusByEmployee = '2';
        }

        $update = mysqli_query($conn, "update " . $tableName . " set work_details_by_employee='" . $workDetailsByEmployee . "',work_status='" . $workStatusByEmployee . "',work_status_change_by='" . $_SESSION['userDataLenstaxCrm']['user_id'] . "',work_status_change_date_time='" . date('Y-m-d H:i:s') . "' where id='" . $workAssignId . "' and assign_to='" . $assignToId . "'");
        if ($update) {
            echo "1";
        } else {
            echo "2";
        }
    } else {
        echo '0';
    }

}
?>