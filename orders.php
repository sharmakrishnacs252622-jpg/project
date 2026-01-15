<!-- <?php
include "../php/config.php";

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<h2>All Orders</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Products</th>
    <th>Total</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['customer_name'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['address'] ?></td>
    <td><?= $row['products'] ?></td>
    <td>₹<?= $row['total_amount'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>
</table> -->

<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include "../php/config.php";

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
<link rel="stylesheet" href="admin-style.css">
</head>
<body>

<div class="admin-container">

<aside class="sidebar">
    <h2>RR Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="orders.php" class="active">Orders</a>
    <a href="logout.php">Logout</a>
</aside>

<main class="content">
<h1>Orders</h1>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Total</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['customer_name'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['address'] ?></td>
    <td>₹<?= $row['total_amount'] ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php } ?>

</table>
</main>

</div>
</body>
</html>

