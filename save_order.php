<?php
header("Content-Type: application/json");
include "config.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status" => "error"]);
    exit;
}

$name     = mysqli_real_escape_string($conn, $data['name']);
$phone    = mysqli_real_escape_string($conn, $data['phone']);
$email    = mysqli_real_escape_string($conn, $data['email']);
$address  = mysqli_real_escape_string($conn, $data['address']);
$products = mysqli_real_escape_string($conn, json_encode($data['products']));
$total    = intval($data['total']);

$sql = "INSERT INTO orders 
(customer_name, phone, email, address, products, total_amount, payment_method)
VALUES 
('$name', '$phone', '$email', '$address', '$products', '$total', 'COD')";

if (mysqli_query($conn, $sql)) {
    $orderId = mysqli_insert_id($conn);

    echo json_encode([
        "status"   => "success",
        "order_id" => $orderId
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "msg" => mysqli_error($conn)
    ]);
}
