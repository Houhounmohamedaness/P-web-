<?php
include 'includes/header.php';
require_once 'includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($first_name) || empty($last_name) || empty($email) || empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "Username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, username, password_hash) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$first_name, $last_name, $email, $username, $hashed_password])) {
                $_SESSION['user'] = $username;
                echo "<script>window.location.href='index.php';</script>";
                exit;
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<div class="login-page" style="min-height: 80vh; display: flex;">
    <div class="login-container">
        <h2>Sign Up</h2>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form action="signup.php" method="POST">
            <input type="text" name="first_name" placeholder="First Name" required style="width: 100%; padding: 10px; margin: 5px 0;">
            <input type="text" name="last_name" placeholder="Last Name" required style="width: 100%; padding: 10px; margin: 5px 0;">
            <input type="email" name="email" placeholder="Email" required style="width: 100%; padding: 10px; margin: 5px 0;">
            <input type="text" name="username" placeholder="Username" required style="width: 100%; padding: 10px; margin: 5px 0;">
            <input type="password" name="password" placeholder="Password" required style="width: 100%; padding: 10px; margin: 5px 0;">
            <button type="submit" class="btn" style="margin-top: 10px;">Sign Up</button>
        </form>
        <p style="margin-top: 15px;">Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
