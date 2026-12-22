<?php
// This script should be run by a cron job at the end of each month.
// Example cron command:
// 0 23 L * * /usr/bin/php /path/to/your/project/cron/monthly_recurring_carryover.php
// This runs at 23:00 (11 PM) on the last day of every month.

include __DIR__ . '/base/databaseConnection.php';

echo "Cron job started at " . date('Y-m-d H:i:s') . "\n";

$currentYear = date('Y');
$currentMonth = date('m');

// Get all active recurring expense items
$itemsQuery = mysqli_query($conn, "SELECT id, item_amount FROM monthly_recurring_expance_item WHERE status = '1'");

if (!$itemsQuery) {
    die("Failed to query recurring items: " . mysqli_error($conn));
}

$itemsProcessed = 0;

while ($item = mysqli_fetch_assoc($itemsQuery)) {
    $itemId = $item['id'];
    $baseAmount = (float)$item['item_amount'];

    // Check if a payment record already exists for this item for the current month
    $checkQuery = "SELECT id FROM monthly_recurring_expense_payments WHERE item_id = ? AND payment_year = ? AND payment_month = ?";
    $stmtCheck = $conn->prepare($checkQuery);
    $stmtCheck->bind_param("iii", $itemId, $currentYear, $currentMonth);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    // If no record exists, create one to ensure the balance carries over
    if ($stmtCheck->num_rows === 0) {
        $insertQuery = "INSERT INTO monthly_recurring_expense_payments (item_id, payment_year, payment_month, amount_due, amount_paid, notes) VALUES (?, ?, ?, ?, 0.00, 'Auto-generated for carry-over')";
        $stmtInsert = $conn->prepare($insertQuery);
        $stmtInsert->bind_param("iiid", $itemId, $currentYear, $currentMonth, $baseAmount);
        $stmtInsert->execute();
        $stmtInsert->close();
        $itemsProcessed++;
        echo "Created carry-over record for item ID: $itemId\n";
    }
    $stmtCheck->close();
}

echo "Cron job finished. Processed $itemsProcessed items.\n";
mysqli_close($conn);