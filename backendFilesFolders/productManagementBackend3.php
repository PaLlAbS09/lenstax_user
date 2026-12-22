<?php
session_start();
include '../base/databaseConnection.php';

$role = $_POST['role'];

if ($role === "getProductDetails") {
    $selectProduct = $_POST['selectProduct'];
    $query = "SELECT item_name, item_price FROM masterMenuDetailsTbl WHERE item_id = '$selectProduct'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    echo "{$data['item_name']}|{$data['item_price']}";
}
?>
