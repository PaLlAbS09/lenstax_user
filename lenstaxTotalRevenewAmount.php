<?php
ob_start(); 
session_start();
include 'base/databaseConnection.php';
$totalRevenue = 0;
$walletQuery = mysqli_query($conn, "SELECT transaction_id FROM wallet_details WHERE admin_approve_status='1'");
if ($walletQuery) {
    while ($walletRow = mysqli_fetch_assoc($walletQuery)) {
        $transaction_id = mysqli_real_escape_string($conn, trim($walletRow['transaction_id']));
        if (!empty($transaction_id)) {
            $invoiceQuery = mysqli_query($conn, "SELECT payment_id FROM invoice_details WHERE invoice_id='$transaction_id'");
            if ($invoiceQuery) {
                while ($invoiceRow = mysqli_fetch_assoc($invoiceQuery)) {
                    $payment_id = mysqli_real_escape_string($conn, trim($invoiceRow['payment_id']));
                    if (!empty($payment_id)) {
                        $paymentQuery = mysqli_query($conn, "SELECT professional_fees FROM payment_details WHERE id='$payment_id'");
                        if ($paymentQuery) {
                            while ($paymentRow = mysqli_fetch_assoc($paymentQuery)) {
                                $totalRevenue += (float)$paymentRow['professional_fees'];
                            }
                        }
                    }
                }
            }
        }
    }
}
$update = mysqli_query($conn, "UPDATE admin_dashboard_purpose SET lenstax_revenew='$totalRevenue' WHERE id='1'");
?>