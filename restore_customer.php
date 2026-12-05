<?php
require_once 'auth.php';
require_login();
require_post();

$id = (int)($_POST['customer_id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT customer_name FROM customers WHERE customer_id = ? AND deleted_at IS NOT NULL');
    $stmt->execute([$id]);
    $customer = $stmt->fetch();
    if ($customer) {
        $restore = $pdo->prepare('UPDATE customers SET deleted_at = NULL, deleted_by = NULL, last_updated_by = ?, last_updated = CURRENT_TIMESTAMP WHERE customer_id = ? AND deleted_at IS NOT NULL');
        $restore->execute([(int)$_SESSION['user_id'], $id]);
        if ($restore->rowCount() > 0) {
            audit($pdo, 'restore', 'customer', $id, 'Restored customer: ' . $customer['customer_name']);
        }
    }
}

header('Location: recycle_bin.php');
exit;
