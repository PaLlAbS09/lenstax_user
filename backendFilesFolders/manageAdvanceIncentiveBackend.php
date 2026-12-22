<?php
    if (session_status() === PHP_SESSION_NONE) {
        ob_start();
        session_start();
    }
    if(!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id']=="")  
    {
        echo "0";
        exit;
    }
    
    include_once '../base/databaseConnection.php';

    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if($action == "submitData") {
        $userId = $_POST['userId'];
        $advanceAmount = $_POST['advanceAmount'];
        $advRemarks = isset($_POST['advRemarks']) ? mysqli_real_escape_string($conn, $_POST['advRemarks']) : '';
        $advDeduction = isset($_POST['advDeduction']) ? $_POST['advDeduction'] : '';
        $remarks = isset($_POST['remarks']) ? mysqli_real_escape_string($conn, $_POST['remarks']) : '';
        $incentiveAmount = $_POST['incentiveAmount'];
        $tictoIncentiveAmount = isset($_POST['tictoIncentiveAmount']) ? $_POST['tictoIncentiveAmount'] : '';
        $eveningdeskIncentiveAmount = isset($_POST['eveningdeskIncentiveAmount']) ? $_POST['eveningdeskIncentiveAmount'] : '';
        $createdBy = $_SESSION['userDataLenstaxCrm']['user_id'];
        $createdOn = date('Y-m-d H:i:s');
        
        $success = false;

/* Blocked Advance Deduction Code
        if(!empty($advDeduction) && $advDeduction > 0) {
            $deductionLeft = $advDeduction;
            $res = mysqli_query($conn, "SELECT advance_amount, adjusted_amount, created_on FROM user_advance_table WHERE user_id='$userId' AND advance_taken='0' ORDER BY created_on ASC");
            if($res) {
                while ($row = mysqli_fetch_array($res)) {
                    if ($deductionLeft <= 0) break;
                    
                    $currentAdvance = $row['advance_amount'] ? $row['advance_amount'] : 0;
                    $currentAdjusted = $row['adjusted_amount'] ? $row['adjusted_amount'] : 0;
                    $remainingOnThis = $currentAdvance - $currentAdjusted;
                    
                    if ($remainingOnThis > 0) {
                        if ($deductionLeft >= $remainingOnThis) {
                            $deductNow = $remainingOnThis;
                            $newAdjusted = $currentAdvance;
                            $newAdvanceTaken = '1';
                        } else {
                            $deductNow = $deductionLeft;
                            $newAdjusted = $currentAdjusted + $deductNow;
                            $newAdvanceTaken = '0';
                        }
                        
                        $updateQuery = "UPDATE user_advance_table SET adjusted_amount='$newAdjusted', advance_taken='$newAdvanceTaken'";
                        if ($newAdvanceTaken == '1') {
                            $updateQuery .= ", advance_taken_date='$createdOn'";
                        }
                        $updateQuery .= " WHERE user_id='$userId' AND advance_amount='{$row['advance_amount']}' AND created_on='{$row['created_on']}' AND advance_taken='0' LIMIT 1";
                        
                        mysqli_query($conn, $updateQuery);
                        $deductionLeft -= $deductNow;
                    }
                }
                // Insert a log record for tracking this specific adjustment transaction
                mysqli_query($conn, "INSERT INTO user_advance_table SET user_id='$userId', advance_amount='0', adjusted_amount='$advDeduction', advance_taken='1', advance_taken_date='$createdOn', created_on='$createdOn', created_by='$createdBy', status='ACTIVE', remarks='$remarks'");
                $success = true;
            }
        }
*/

        if(!empty($advanceAmount) && $advanceAmount > 0) {
            $query = "INSERT INTO user_advance_table SET user_id='$userId', advance_amount='$advanceAmount', advance_taken='0', created_on='$createdOn', created_by='$createdBy', status='ACTIVE', remarks='$remarks', advance_remarks='$advRemarks'";
            if(mysqli_query($conn, $query)) { $success = true; }
        }
        if(!empty($incentiveAmount) && $incentiveAmount > 0) {
            if(mysqli_query($conn, "update user_incentive_table set incentive_taken='1',incentive_taken_date='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0' and admin_approve='1'")) { $success = true; }
        }
        if(!empty($tictoIncentiveAmount) && $tictoIncentiveAmount > 0) {
            if(mysqli_query($conn, "update user_ticto_incentive set incentive_taken='1',incentive_lock_date_time='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0'")) { $success = true; }
        }
        if(!empty($eveningdeskIncentiveAmount) && $eveningdeskIncentiveAmount > 0) {
            if(mysqli_query($conn, "update user_eveningdesk_incentive set incentive_taken='1',incentive_lock_date_time='".date('Y-m-d H:i:s')."' where user_id='".$userId."' and incentive_taken='0'")) { $success = true; }
        }

        if($success) { echo "1"; } 
        else { echo "2"; }
    }
?>