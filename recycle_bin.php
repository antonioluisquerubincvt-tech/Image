<?php
require_once 'auth.php';
require_login();

$customers = $pdo->query('SELECT c.customer_id, c.customer_name, c.email, c.deleted_at, CONCAT(u.first_name, " ", u.last_name) AS deleted_by_name FROM customers c LEFT JOIN users u ON u.user_id=c.deleted_by WHERE c.deleted_at IS NOT NULL ORDER BY c.deleted_at DESC, c.customer_id DESC')->fetchAll();
$orders = $pdo->query('SELECT o.order_id, o.clothing_item, o.quantity, o.price, o.deleted_at, c.customer_name, CONCAT(u.first_name, " ", u.last_name) AS deleted_by_name FROM orders o JOIN customers c ON c.customer_id=o.customer_id LEFT JOIN users u ON u.user_id=o.deleted_by WHERE o.deleted_at IS NOT NULL ORDER BY o.deleted_at DESC, o.order_id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recycle Bin | Damitan</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>
<div class="container">
    <header>
        <h1>Recycle Bin</h1>
        <p>Deleted customers and orders · Logged in as <?= h(current_user_name()) ?></p>
    </header>
    <nav>
        <a href="index.php">Home</a>
        <a href="customers.php">Customers</a>
        <a href="orders.php">Orders</a>
        <a class="active" href="recycle_bin.php">Recycle Bin</a>
        <a href="audit_logs.php">Activity Log</a>
        <a class="nav-logout" href="logout.php">Log Out</a>
    </nav>
    <p><a class="button" href="customers.php">Back to Customers</a></p>

    <section class="panel">
        <h2>Deleted Customers</h2>
        <?php if (!$customers): ?>
            <p>No deleted customers.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Deleted by</th>
                        <th>Date and time deleted</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= (int)$customer['customer_id'] ?></td>
                            <td><?= h($customer['customer_name']) ?></td>
                            <td><?= h($customer['email']) ?></td>
                            <td><?= h($customer['deleted_by_name'] ?? 'Unknown user') ?></td>
                            <td><?= h($customer['deleted_at']) ?></td>
                            <td>
                                <form method="post" action="restore_customer.php" onsubmit="return confirm('Restore this customer and show their non-deleted orders again?');">
                                    <input type="hidden" name="customer_id" value="<?= (int)$customer['customer_id'] ?>">
                                    <button class="small" type="submit">Restore</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Deleted Orders</h2>
        <?php if (!$orders): ?>
            <p>No deleted orders.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Order</th>
                        <th>Deleted by</th>
                        <th>Date and time deleted</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= (int)$order['order_id'] ?></td>
                            <td><?= h($order['customer_name']) ?></td>
                            <td><?= h($order['clothing_item']) ?><br><span class="hint">Qty <?= (int)$order['quantity'] ?> · ₱<?= number_format((float)$order['price'], 2) ?> each</span></td>
                            <td><?= h($order['deleted_by_name'] ?? 'Unknown user') ?></td>
                            <td><?= h($order['deleted_at']) ?></td>
                            <td>
                                <form method="post" action="restore_order.php" onsubmit="return confirm('Restore this order?');">
                                    <input type="hidden" name="order_id" value="<?= (int)$order['order_id'] ?>">
                                    <button class="small" type="submit">Restore</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
</body>
</html>
