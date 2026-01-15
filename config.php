<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "rr_enterprises"; // 👈 phpMyAdmin me database ka exact naam

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
