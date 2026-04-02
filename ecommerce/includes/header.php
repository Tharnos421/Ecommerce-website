<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>E-Commerce System</title>
</head>
<body>

<nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>

    <?php if(isset($_SESSION['user'])): ?>
        <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
</nav>
<hr>