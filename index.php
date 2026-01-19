<?php
require_once 'includes/db.php';

// Fetch Featured Products (Random 3) for Slider
$stmt = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 3");
$featured = $stmt->fetchAll();

// Fetch Categories
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();

// Fetch Recent Products (Last 4)
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
$recent = $stmt->fetchAll();

include 'includes/header.php';
?>

<!-- Hero Slider -->
<div class="hero-slider">
    <?php foreach ($featured as $index => $prod): ?>
        <div class="slide <?= $index === 0 ? 'active' : '' ?>" style="background-image: url('<?= htmlspecialchars($prod['image']) ?>');">
            <div class="slide-content">
                <h2><?= htmlspecialchars($prod['name']) ?></h2>
                <p><?= htmlspecialchars($prod['description']) ?></p>
                <a href="product.php?id=<?= $prod['id'] ?>" class="btn">View Details</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Shop by Category -->
<section>
    <h2 class="section-title">Shop by Category</h2>
    <div class="category-grid">
        <?php foreach ($categories as $cat): ?>
            <a href="shop.php?category_id=<?= $cat['id'] ?>" class="category-card">
                <?= htmlspecialchars($cat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Recent Products -->
<section>
    <h2 class="section-title">New Arrivals</h2>
    <div class="layout">
        <div class="product-grid" style="width: 100%;">
            <?php foreach ($recent as $product): ?>
                <div class="product-card">
                    <a href="product.php?id=<?= $product['id'] ?>" style="text-decoration: none; color: inherit;">
                        <?php if ($product['image']): ?>
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-img">
                        <?php endif; ?>
                        <div class="product-info">
                            <h3><?= htmlspecialchars($product['name']) ?></h3>
                            <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
                        </div>
                    </a>
                    <button class="btn" onclick="addToCart(<?= $product['id'] ?>)">Add to Basket</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
