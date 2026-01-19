<?php
include 'includes/header.php';
$error = isset($_GET['error']) ? "Invalid credentials" : "";
?>

<div class="login-page" style="min-height: 80vh; display: flex;">
    <div class="login-container">
        <h2>Login</h2>
        <?php if ($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>
        <form action="auth.php" method="POST">
            <input type="text" name="username" placeholder="Username" required style="width: 100%; padding: 10px; margin: 10px 0;">
            <input type="password" name="password" placeholder="Password" required style="width: 100%; padding: 10px; margin: 10px 0;">
            <button type="submit" class="btn">Login</button>
        </form>
        <p style="margin-top: 15px;">Don't have an account? <a href="signup.php">Sign Up</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
