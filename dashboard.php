<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include "../php/config.php";

$totalOrders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
)['total'];

$totalRevenue = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total_amount) AS revenue FROM orders")
)['revenue'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="admin-style.css">
</head>
<body>

<div class="admin-container">

    <aside class="sidebar">
        <h2>RR Admin</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="orders.php">Orders</a>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="content">
        <h1>Dashboard</h1>

        <div class="stats">
            <div class="card">
                <h3>Total Orders</h3>
                <p><?= $totalOrders ?></p>
            </div>

            <div class="card">
                <h3>Total Revenue</h3>
                <p>₹<?= $totalRevenue ?? 0 ?></p>
            </div>
        </div>
    </main>

</div>

</body>
</html>
