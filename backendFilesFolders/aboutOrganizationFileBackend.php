<?php
session_start();
if (!isset($_SESSION['userDataLenstaxCrm']['user_id']) || $_SESSION['userDataLenstaxCrm']['user_id'] == "") {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../logout'>";
    exit;
}
include '../base/databaseConnection.php';

if (isset($_POST['submitUpdateRemark'])) {
    $organization_id = mysqli_real_escape_string($conn, $_POST['organization_id']);
    $organization_remarks = mysqli_real_escape_string($conn, $_POST['organization_remarks']);
    $remark_modify_on = date('Y-m-d');
    
    $client_profession = isset($_POST['client_profession']) ? mysqli_real_escape_string($conn, $_POST['client_profession']) : '';
    $client_future_target = isset($_POST['client_future_target']) ? mysqli_real_escape_string($conn, $_POST['client_future_target']) : '';
    $client_needs_loan = isset($_POST['client_needs_loan']) ? mysqli_real_escape_string($conn, $_POST['client_needs_loan']) : '';
    $client_direct_call = isset($_POST['client_direct_call']) ? mysqli_real_escape_string($conn, $_POST['client_direct_call']) : '';

    $updateQuery = "UPDATE organization_master SET organization_remarks='$organization_remarks', remark_modify_on='$remark_modify_on', client_profession='$client_profession', client_future_target='$client_future_target', client_needs_loan='$client_needs_loan', client_direct_call='$client_direct_call' WHERE organization_id='$organization_id'";
    
    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('Remark updated successfully!'); window.location.href='../aboutOrganizationFile';</script>";
    } else {
        echo "<script>alert('Failed to update remark!'); window.location.href='../aboutOrganizationFile';</script>";
    }
} else {
    echo "<META HTTP-EQUIV='Refresh' CONTENT='0;URL=../aboutOrganizationFile'>";
}
?>