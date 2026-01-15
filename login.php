<?php
session_start();
include "../php/config.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $q = mysqli_query($conn,
        "SELECT * FROM admin WHERE username='$u' AND password='$p'"
    );

    if(mysqli_num_rows($q) > 0){
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login details";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="admin-style.css">
</head>
<body class="login-body">

<form method="POST" class="login-box">
    <h2>Admin Login</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <button name="login">Login</button>
</form>

</body>
</html>
