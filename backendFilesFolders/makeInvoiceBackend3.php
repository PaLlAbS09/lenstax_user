<?php
session_start();
include '../base/databaseConnection.php';

$role = $_POST['role'];

if ($role === "fetchCustomer") {
    $customerPhone = $_POST['customerPhone'];
    $query = "SELECT full_name FROM masterCustomerDetailsTbl WHERE mobile = '$customerPhone'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    echo json_encode(["customerName" => $data['full_name'] ?? ""]);
}

if ($role === "finalizeInvoice") {
    $invoiceData = json_decode($_POST['invoiceData'], true);

    foreach ($invoiceData as $item) {
        $productName = $item['productName'];
        $numberOfPlates = $item['numberOfPlates'];
        $finalPrice = $item['finalPrice'];

        $query = "INSERT INTO invoiceDetailsTbl (product_name, units, final_price) VALUES ('$productName', '$numberOfPlates', '$finalPrice')";
        mysqli_query($conn, $query);
    }

    echo "1";
}
?>
