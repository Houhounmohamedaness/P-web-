<?php
require_once 'includes/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    echo "<script>window.location.href='shop.php';</script>";
    exit;
}

// Fetch Product Details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "Product not found.";
    include 'includes/footer.php';
    exit;
}

// Fetch Related Products (Same category, excluding current)
$stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY RAND() LIMIT 4");
$stmt->execute([$product['category_id'], $id]);
$related = $stmt->fetchAll();
?>

<div class="layout product-detail-layout">
    <div class="product-gallery">
        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>
    <div class="product-info-detail">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p class="product-price-large">$<?= number_format($product['price'], 2) ?></p>
        
        <div class="stock-status">
            <?php if ($product['stock'] > 0): ?>
                <span class="in-stock">In Stock (<?= $product['stock'] ?> available)</span>
            <?php else: ?>
                <span class="out-of-stock">Out of Stock</span>
            <?php endif; ?>
        </div>

        <p class="product-description"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

        <?php if ($product['specifications']): ?>
            <div class="product-specs">
                <h3>Specifications</h3>
                <p><?= nl2br(htmlspecialchars($product['specifications'])) ?></p>
            </div>
        <?php endif; ?>

        <button class="btn btn-large" onclick="addToCart(<?= $product['id'] ?>)">Add to Basket</button>
    </div>
</div>

<section class="related-products">
    <h2 class="section-title">Related Products</h2>
    <div class="product-grid" style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <?php foreach ($related as $rel): ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($rel['image']) ?>" alt="<?= htmlspecialchars($rel['name']) ?>" class="product-img">
                <div class="product-info">
                    <h3><?= htmlspecialchars($rel['name']) ?></h3>
                    <div class="product-price">$<?= number_format($rel['price'], 2) ?></div>
                    <a href="product.php?id=<?= $rel['id'] ?>" class="btn">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
