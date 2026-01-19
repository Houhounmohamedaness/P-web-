<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Fetch Categories
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll();

// Fetch Products
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;
$sql = "SELECT * FROM products";
$params = [];

if ($category_id) {
    $sql .= " WHERE category_id = ?";
    $params[] = $category_id;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="layout">
    <aside class="sidebar">
        <h3>Categories</h3>
        <ul>
            <li><a href="shop.php" class="<?= !$category_id ? 'active' : '' ?>">All Products</a></li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="shop.php?category_id=<?= $cat['id'] ?>" class="<?= $category_id == $cat['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </aside>
    <main class="main-content">
        <h2 class="section-title" style="text-align: left; margin-top: 0;">Shop Products</h2>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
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
    </main>
</div>

<?php include 'includes/footer.php'; ?>
