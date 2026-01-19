<?php
require_once 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<div class="layout">
    <div class="admin-container">
        <h2 class="section-title">My Orders</h2>

        <?php if (empty($orders)): ?>
            <p>You haven't placed any orders yet.</p>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="admin-card" style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px;">
                        <div>
                            <strong>Order #<?= $order['id'] ?></strong><br>
                            <span style="color: #777; font-size: 0.9rem;"><?= $order['created_at'] ?></span>
                        </div>
                        <div style="text-align: right;">
                            <span class="product-price" style="font-size: 1.2rem;">$<?= number_format($order['total_price'], 2) ?></span><br>
                            <span style="color: green; font-weight: bold;"><?= htmlspecialchars($order['status']) ?></span>
                        </div>
                    </div>
                    
                    <?php
                    // Fetch items for this order
                    $stmt_items = $pdo->prepare("
                        SELECT oi.*, p.name, p.image 
                        FROM order_items oi 
                        JOIN products p ON oi.product_id = p.id 
                        WHERE oi.order_id = ?
                    ");
                    $stmt_items->execute([$order['id']]);
                    $items = $stmt_items->fetchAll();
                    ?>
                    
                    <div class="order-items">
                        <?php foreach ($items as $item): ?>
                            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 10px;">
                                <img src="<?= htmlspecialchars($item['image']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                <div>
                                    <div><?= htmlspecialchars($item['name']) ?></div>
                                    <div style="font-size: 0.9rem; color: #555;">
                                        Qty: <?= $item['quantity'] ?> x $<?= number_format($item['price'], 2) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
