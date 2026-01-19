<?php
require_once 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;

if (empty($cart)) {
    echo "<div class='layout'><p>Your cart is empty.</p></div>";
    include 'includes/footer.php';
    exit;
}

// Calculate Total
$ids = implode(',', array_keys($cart));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll();

foreach ($products as $product) {
    $total += $product['price'] * $cart[$product['id']];
}

// Handle Order Placement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zip = $_POST['zip'];
    $user_id = $_SESSION['user_id'];

    try {
        $pdo->beginTransaction();

        // 1. Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, address, city, zip, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
        $stmt->execute([$user_id, $total, $address, $city, $zip]);
        $order_id = $pdo->lastInsertId();

        // 2. Insert Order Items & Update Stock
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

        foreach ($products as $product) {
            $qty = $cart[$product['id']];
            $stmt_item->execute([$order_id, $product['id'], $qty, $product['price']]);
            $stmt_stock->execute([$qty, $product['id']]);
        }

        // 3. Clear Cart
        unset($_SESSION['cart']);

        $pdo->commit();
        echo "<script>alert('Order Placed Successfully!'); window.location.href='orders.php';</script>";
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Order failed: " . $e->getMessage();
    }
}
?>

<div class="layout" style="max-width: 600px; margin: 40px auto;">
    <h2 class="section-title">Checkout</h2>
    
    <div class="admin-card">
        <h3>Order Summary</h3>
        <p><strong>Total Amount:</strong> $<?= number_format($total, 2) ?></p>
        
        <?php if (isset($error)): ?>
            <div class="alert" style="background: #f8d7da; color: #721c24; border-color: #f5c6cb;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="address" required placeholder="123 Main St"></textarea>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" required placeholder="New York">
            </div>
            <div class="form-group">
                <label>Zip Code</label>
                <input type="text" name="zip" required placeholder="10001">
            </div>
            
            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
            
            <h3>Payment Details</h3>
            <div class="form-group">
                <label>Card Number (Mock)</label>
                <input type="text" placeholder="1234 5678 9012 3456" disabled style="background: #f8f9fa;">
                <small style="color: #777;">Only Mock Payment Required</small>
            </div>

            <button type="submit" class="btn" style="width: 100%;">Place Order ($<?= number_format($total, 2) ?>)</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
