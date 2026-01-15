<?php
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);

$name    = $data['name'];
$phone   = $data['phone'];
$email   = $data['email'];
$address = $data['address'];
$total   = $data['total'];
$items   = json_encode($data['products']);

$sql = "INSERT INTO orders 
(name, phone, email, address, products, total_amount)
VALUES (?,?,?,?,?,?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "sssssi",
    $name,
    $phone,
    $email,
    $address,
    $items,
    $total
);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "order_id" => mysqli_insert_id($conn)
    ]);
} else {
    echo json_encode(["status" => "error"]);
}
