<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Access Denied. Admins only.'); window.location.href='index.php';</script>";
    exit;
}

$message = "";
$edit_category = null;
$edit_product = null;
    
// --- Handle Deletion ---
if (isset($_GET['delete_category'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    if ($stmt->execute([$_GET['delete_category']])) {
        $message = "Category deleted.";
    } else {
        $message = "Error deleting category (check if products are linked).";
    }
}
if (isset($_GET['delete_product'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$_GET['delete_product']])) {
        $message = "Product deleted.";
    } else {
        $message = "Error deleting product.";
    }
}

// --- Handle Input Fetching for Edit ---
if (isset($_GET['edit_category'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$_GET['edit_category']]);
    $edit_category = $stmt->fetch();
}
if (isset($_GET['edit_product'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit_product']]);
    $edit_product = $stmt->fetch();
}

// --- Handle Form Submissions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CATEGORY: ADD or UPDATE
    if (isset($_POST['save_category'])) {
        $name = $_POST['cat_name'];
        $image = $_POST['cat_image'];
        $id = $_POST['cat_id'] ?? null;

        if ($id) {
            $stmt = $pdo->prepare("UPDATE categories SET name = ?, image = ? WHERE id = ?");
            if ($stmt->execute([$name, $image, $id])) $message = "Category updated!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name, image) VALUES (?, ?)");
            if ($stmt->execute([$name, $image])) $message = "Category added!";
        }
        echo "<script>window.location.href='admin.php';</script>"; 
    }
    // PRODUCT: ADD or UPDATE
    elseif (isset($_POST['save_product'])) {
        $name = $_POST['prod_name'];
        $desc = $_POST['prod_desc'];
        $price = $_POST['prod_price'];
        $image = $_POST['prod_image'];
        $cat_id = $_POST['prod_category'];
        $stock = $_POST['prod_stock'];
        $specs = $_POST['prod_specs'];
        $id = $_POST['prod_id'] ?? null;

        if ($id) {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ?, category_id = ?, stock = ?, specifications = ? WHERE id = ?");
            if ($stmt->execute([$name, $desc, $price, $image, $cat_id, $stock, $specs, $id])) $message = "Product updated!";
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category_id, stock, specifications) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $desc, $price, $image, $cat_id, $stock, $specs])) $message = "Product added!";
        }
        echo "<script>window.location.href='admin.php';</script>";
    }
}

// --- Fetch All Data for Lists ---
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC")->fetchAll();
?>

<div class="layout">
    <div class="admin-container">
        <h1>Admin Dashboard</h1>
        
        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- TABS -->
        <div class="admin-tabs">
            <button class="tab-btn active" onclick="openTab('categories')">Manage Categories</button>
            <button class="tab-btn" onclick="openTab('products')">Manage Products</button>
        </div>

        <!-- CATEGORIES TAB -->
        <div id="categories" class="tab-content active">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Categories</h2>
                <button class="btn" onclick="openModal('categoryModal')">+ Add Category</button>
            </div>

            <!-- Category List -->
            <div class="admin-card" style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Img</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><img src="<?= htmlspecialchars($cat['image']) ?>" style="width: 50px; height: 50px; object-fit: cover;"></td>
                                <td><?= htmlspecialchars($cat['name']) ?></td>
                                <td>
                                    <a href="admin.php?edit_category=<?= $cat['id'] ?>" class="action-link edit">Edit</a>
                                    <a href="admin.php?delete_category=<?= $cat['id'] ?>" class="action-link delete" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PRODUCTS TAB -->
        <div id="products" class="tab-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>Products</h2>
                <button class="btn" onclick="openModal('productModal')">+ Add Product</button>
            </div>

            <!-- Product List -->
            <div class="admin-card" style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Img</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Category</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $prod): ?>
                            <tr>
                                <td><img src="<?= htmlspecialchars($prod['image']) ?>" style="width: 50px; height: 50px; object-fit: cover;"></td>
                                <td><?= htmlspecialchars($prod['name']) ?></td>
                                <td>$<?= number_format($prod['price'], 2) ?></td>
                                <td><?= htmlspecialchars($prod['stock'] ?? '0') ?></td>
                                <td><?= htmlspecialchars($prod['category_name'] ?? 'Uncategorized') ?></td>
                                <td>
                                    <a href="admin.php?edit_product=<?= $prod['id'] ?>" class="action-link edit">Edit</a>
                                    <a href="admin.php?delete_product=<?= $prod['id'] ?>" class="action-link delete" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- CATEGORY MODAL -->
<div id="categoryModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal('categoryModal')">&times;</span>
        <h2><?= $edit_category ? 'Edit' : 'Add' ?> Category</h2>
        <form method="POST" action="admin.php">
            <?php if ($edit_category): ?>
                <input type="hidden" name="cat_id" value="<?= $edit_category['id'] ?>">
            <?php endif; ?>
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="cat_name" value="<?= htmlspecialchars($edit_category['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Image URL</label>
                <input type="text" name="cat_image" value="<?= htmlspecialchars($edit_category['image'] ?? '') ?>" required>
            </div>
            <button type="submit" name="save_category" class="btn"><?= $edit_category ? 'Update' : 'Add' ?> Category</button>
        </form>
    </div>
</div>

<!-- PRODUCT MODAL -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal('productModal')">&times;</span>
        <h2><?= $edit_product ? 'Edit' : 'Add' ?> Product</h2>
        <form method="POST" action="admin.php">
            <?php if ($edit_product): ?>
                <input type="hidden" name="prod_id" value="<?= $edit_product['id'] ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="prod_name" value="<?= htmlspecialchars($edit_product['name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="prod_desc" required><?= htmlspecialchars($edit_product['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Price</label>
                <input type="number" step="0.01" name="prod_price" value="<?= htmlspecialchars($edit_product['price'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Image URL</label>
                <input type="text" name="prod_image" value="<?= htmlspecialchars($edit_product['image'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="prod_category">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (isset($edit_product) && $edit_product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="prod_stock" value="<?= htmlspecialchars($edit_product['stock'] ?? '10') ?>">
            </div>
            <div class="form-group">
                <label>Specifications</label>
                <textarea name="prod_specs" placeholder="One per line..."><?= htmlspecialchars($edit_product['specifications'] ?? '') ?></textarea>
            </div>
            <button type="submit" name="save_product" class="btn"><?= $edit_product ? 'Update' : 'Add' ?> Product</button>
        </form>
    </div>
</div>

<script>
// Tab Switching
function openTab(tabName) {
    var i, tabContent, tabBtns;
    
    // Hide all tab content
    tabContent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabContent.length; i++) {
        tabContent[i].style.display = "none";
    }
    
    
    tabBtns = document.getElementsByClassName("tab-btn");
    for (i = 0; i < tabBtns.length; i++) {
        tabBtns[i].className = tabBtns[i].className.replace(" active", "");
    }
    
    // Show current tab and add active class to button
    document.getElementById(tabName).style.display = "block";
    event.currentTarget.className += " active";
}

// Modal Logic
function openModal(modalId) {
    document.getElementById(modalId).style.display = "block";
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = "none";
   
}

// Close modal if clicking outside of it
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
}

<?php if ($edit_category): ?>
    openModal('categoryModal');
    
<?php endif; ?>

<?php if ($edit_product): ?>
    openModal('productModal');
    document.querySelector("button[onclick=\"openTab('products')\"]").click(); 
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
