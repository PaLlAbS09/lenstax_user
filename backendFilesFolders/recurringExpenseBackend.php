<?php
session_start();
include '../base/databaseConnection.php';

if (!isset($_SESSION['userDataLenstaxCrm']['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'submit_recurring_payment') {
    $itemId = $_POST['itemId'];
    $amountPaid = (float)$_POST['amountToPay'];
    $paymentMethod = $_POST['paymentMethod'];
    $notes = $_POST['paymentNotes'];
    $userId = $_SESSION['userDataLenstaxCrm']['user_id'];

    $currentYear = date('Y');
    $currentMonth = date('m');

    // Basic validation
    if (empty($itemId) || $amountPaid <= 0 || empty($paymentMethod)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
        exit;
    }

    // Handle file upload
    $imagePath = null;
    if ($paymentMethod == 'Online' && isset($_FILES['paymentProof']) && $_FILES['paymentProof']['error'] == 0) {
        $targetDir = "../recurring_proofs/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $fileName = time() . '_' . basename($_FILES["paymentProof"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["paymentProof"]["tmp_name"], $targetFile)) {
            $imagePath = "recurring_proofs/" . $fileName;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to upload payment proof.']);
            exit;
        }
    } elseif ($paymentMethod == 'Online' && empty($imagePath)) {
        echo json_encode(['status' => 'error', 'message' => 'Payment proof is required for online payments.']);
        exit;
    }

    // Get base amount and calculate total due
    $itemQuery = mysqli_query($conn, "SELECT item_amount FROM monthly_recurring_expance_item WHERE id = '$itemId'");
    $itemData = mysqli_fetch_assoc($itemQuery);
    $baseAmount = (float)$itemData['item_amount'];

    $carryOverQuery = "SELECT SUM(amount_due - amount_paid) as balance FROM monthly_recurring_expense_payments WHERE item_id = '$itemId' AND (payment_year < '$currentYear' OR (payment_year = '$currentYear' AND payment_month < '$currentMonth'))";
    $carryOverResult = mysqli_query($conn, $carryOverQuery);
    $carryOverRow = mysqli_fetch_assoc($carryOverResult);
    $carriedOverBalance = (float)($carryOverRow['balance'] ?? 0);

    // The amount_due for a specific month's record should just be the base amount.
    $totalDueForThisMonthRecord = $baseAmount;

    // Check if a record for the current month already exists
    $checkQuery = "SELECT id, amount_paid FROM monthly_recurring_expense_payments WHERE item_id = '$itemId' AND payment_year = '$currentYear' AND payment_month = '$currentMonth'";
    $checkResult = mysqli_query($conn, $checkQuery);
    
    if (mysqli_num_rows($checkResult) > 0) {
        // Update existing record
        $existingPayment = mysqli_fetch_assoc($checkResult);
        $newAmountPaid = (float)$existingPayment['amount_paid'] + $amountPaid;
        $paymentId = $existingPayment['id'];
        
        $stmt = $conn->prepare("UPDATE monthly_recurring_expense_payments SET amount_paid = ?, payment_date = NOW(), payment_method = ?, payment_proof_image = COALESCE(?, payment_proof_image), paid_by_user_id = ?, notes = ? WHERE id = ?");
        $stmt->bind_param("dssssi", $newAmountPaid, $paymentMethod, $imagePath, $userId, $notes, $paymentId);
    } else {
        // Insert new record
        $stmt = $conn->prepare("INSERT INTO monthly_recurring_expense_payments (item_id, payment_year, payment_month, amount_due, amount_paid, payment_date, payment_method, payment_proof_image, paid_by_user_id, notes) VALUES (?, ?, ?, ?, ?, NOW(), ?, ?, ?, ?)");
        $stmt->bind_param("iiiddssss", $itemId, $currentYear, $currentMonth, $totalDueForThisMonthRecord, $amountPaid, $paymentMethod, $imagePath, $userId, $notes);
    }

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Payment recorded successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
    }
    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == 'get_payment_history') {
    header('Content-Type: application/json');
    $itemId = $_POST['itemId'] ?? 0;

    if (empty($itemId)) {
        echo json_encode(['status' => 'error', 'message' => 'Item ID is missing.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT DATE_FORMAT(payment_date, '%d-%m-%Y %h:%i %p') as payment_date, amount_paid, notes, payment_proof_image FROM monthly_recurring_expense_payments WHERE item_id = ? ORDER BY payment_date DESC");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }

    echo json_encode(['status' => 'success', 'data' => $history]);
    $stmt->close();
    $conn->close();
    exit;
}
?>
