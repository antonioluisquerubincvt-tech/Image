<?php
require_once 'auth.php';
require_login();



$id = (int) ($_GET["order_id"] ?? 0);

if ($id < 1) {
    header("Location: orders.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ? AND deleted_at IS NULL");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: orders.php");
    exit;
}

$customers = $pdo->query("SELECT customer_id, customer_name FROM customers ORDER BY customer_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>
<div class="container">
    <header>
        <h1>Edit Order</h1>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="customers.php">Customers</a>
        <a href="orders.php">Orders</a>
        <a href="recycle_bin.php">Recycle Bin</a>
        <a href="audit_logs.php">Activity Log</a>
        <a class="nav-logout" href="logout.php">Log Out</a>
    </nav>

    <?php if (($_GET['message'] ?? '') === 'image_error' && isset($_SESSION['order_error'])): ?>
        <div class="alert"><?= h($_SESSION['order_error']) ?></div>
        <?php unset($_SESSION['order_error']); ?>
    <?php endif; ?>

    <section class="panel">
        <form method="post" action="update_order.php" enctype="multipart/form-data" class="form-grid">
            <input type="hidden" name="order_id" value="<?= h($order["order_id"]) ?>">

            <label>
                Customer
                <select name="customer_id" required>
                    <option value="">Select customer</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= h($customer["customer_id"]) ?>" <?= (int)$order["customer_id"] === (int)$customer["customer_id"] ? "selected" : "" ?>>
                            <?= h($customer["customer_name"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Clothing item
                <input type="text" name="clothing_item" maxlength="100" required value="<?= h($order["clothing_item"]) ?>">
            </label>

            <label>
                Quantity
                <input type="number" name="quantity" min="1" required value="<?= h($order["quantity"]) ?>">
            </label>

            <label>
                Price per item (₱)
                <input type="number" name="price" min="0" step="0.01" required value="<?= h($order["price"]) ?>">
            </label>

            <label>
                <?= $order['image_path'] ? 'Replace order image (optional, max 5 MB)' : 'Order image (required, max 5 MB)' ?>
                <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" <?= $order['image_path'] ? '' : 'required' ?>>
            </label>

            <?php if ($order['image_path']): ?>
                <div>
                    <p>Current image</p>
                    <img class="order-image" src="<?= h($order['image_path']) ?>" alt="Current image for order <?= (int)$order['order_id'] ?>">
                </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit">Save Changes</button>
                <a class="button" href="orders.php">Cancel</a>
            </div>
        </form>
    </section>
</div>
</body>
</html>
