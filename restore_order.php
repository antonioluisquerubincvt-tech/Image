<?php
require_once 'auth.php';
require_login();
require_post();

$id = (int)($_POST['order_id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT clothing_item FROM orders WHERE order_id = ? AND deleted_at IS NOT NULL');
    $stmt->execute([$id]);
    $order = $stmt->fetch();
    if ($order) {
        $restore = $pdo->prepare('UPDATE orders SET deleted_at = NULL, deleted_by = NULL, last_updated_by = ?, last_updated = CURRENT_TIMESTAMP WHERE order_id = ? AND deleted_at IS NOT NULL');
        $restore->execute([(int)$_SESSION['user_id'], $id]);
        if ($restore->rowCount() > 0) {
            audit($pdo, 'restore', 'order', $id, 'Restored order: ' . $order['clothing_item']);
        }
    }
}

header('Location: orders.php?message=restored');
exit;
