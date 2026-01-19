<?php
require_once '../includes/db.php';

try {
    $sql = file_get_contents('update_orders.sql');
    $pdo->exec($sql);
    echo "Order tables created successfully.";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage();
    exit(1);
}
?>
