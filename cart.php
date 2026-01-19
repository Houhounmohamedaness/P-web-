<?php
require_once 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$products = [];
$total = 0;

if (!empty($cart)) {
    $ids = implode(',', array_keys($cart));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();
}
?>

<div class="main-content" style="max-width: 1200px; margin: 40px auto; min-height: 50vh;">
    <h2 class="section-title">Your Shopping Basket</h2>
    <?php if (empty($products)): ?>
        <p style="text-align: center; font-size: 1.2rem;">Your basket is empty. <a href="shop.php">Go Shopping</a></p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <?php 
                        $qty = $cart[$product['id']];
                        $subtotal = $product['price'] * $qty;
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td>$<?= number_format($product['price'], 2) ?></td>
                        <td><?= $qty ?></td>
                        <td>$<?= number_format($subtotal, 2) ?></td>
                        <td>
                            <a href="cart_action.php?action=remove&id=<?= $product['id'] ?>" class="btn-remove">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="cart-total">
            Grand Total: $<?= number_format($total, 2) ?>
        </div>
        <div style="text-align: right; margin-top: 20px;">
            <a href="checkout.php" class="btn" style="width: auto;">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
