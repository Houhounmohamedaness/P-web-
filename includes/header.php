<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern E-Shop</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="main-header">
        <div class="logo">
            <a href="index.php"><h1>E-Shop</h1></a>
        </div>
        <div class="nav-menu">
            <a href="index.php" class="nav-link">Home</a>
            <a href="shop.php" class="nav-link">Shop</a>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin.php" class="nav-link">Admin</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="nav-link">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-link">Login</a>
                <a href="signup.php" class="nav-link">Sign Up</a>
            <?php endif; ?>
        </div>
        <div class="header-actions">
            <div class="cart-wrapper">
                <a href="cart.php" class="cart-icon">
                    <i class="fas fa-shopping-basket"></i>
                    <span id="cart-count" class="cart-count"><?= $cartCount ?></span>
                </a>
                <div class="cart-dropdown" id="cart-dropdown">
                    <div class="cart-preview-content">
                        <!-- Loaded via AJAX -->
                        <p class="empty-msg">Your basket is empty</p>
                    </div>
                    <a href="cart.php" class="btn-checkout">Go to Basket</a>
                </div>
            </div>
        </div>
    </header>
