<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $productId = $input['product_id'] ?? null;

    if ($productId) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]++;
        } else {
            $_SESSION['cart'][$productId] = 1;
        }

        // Calculate Cart Totals 
        $count = array_sum($_SESSION['cart']);
        $cartHtml = '';
        $total = 0;
        
        $ids = implode(',', array_keys($_SESSION['cart']));
        if ($ids) {
            $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
            $products = $stmt->fetchAll();
            
            foreach ($products as $p) {
                $qty = $_SESSION['cart'][$p['id']];
                $subtotal = $p['price'] * $qty;
                $total += $subtotal;
                $cartHtml .= '<div class="cart-preview-item">
                                <span>' . htmlspecialchars($p['name']) . ' x ' . $qty . '</span>
                                <span>$' . number_format($subtotal, 2) . '</span>
                              </div>';
            }
        }
        $cartHtml .= '<div style="text-align:right; font-weight:bold; margin-top:10px;">Total: $' . number_format($total, 2) . '</div>';

        echo json_encode([
            'status' => 'success', 
            'count' => $count, 
            'html' => $cartHtml
        ]);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header('Location: cart.php');
    exit;
}
?>
