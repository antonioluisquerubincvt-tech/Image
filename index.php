<?php
require_once 'auth.php';
require_login();
$customerCount = (int)$pdo->query('SELECT COUNT(*) FROM customers WHERE deleted_at IS NULL')->fetchColumn();
$orderCount = (int)$pdo->query('SELECT COUNT(*) FROM orders o JOIN customers c ON c.customer_id=o.customer_id WHERE o.deleted_at IS NULL AND c.deleted_at IS NULL')->fetchColumn();
$recentLogs = $pdo->query('SELECT a.*, COALESCE(CONCAT(u.first_name, " ", u.last_name), "Deleted account") AS actor FROM audit_logs a LEFT JOIN users u ON u.user_id=a.user_id ORDER BY a.created_at DESC, a.log_id DESC LIMIT 8')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Damitan | Home</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>
<body>
<div class="container">
    <header>
        <h1>Damitan</h1>
        <p>Business ni Tonton · Clothing Store Manager</p>
        <p class="signed-in">Logged in as <strong><?= h(current_user_name()) ?></strong> (User ID: <?= (int)$_SESSION['user_id'] ?> · <?= !empty($_SESSION['is_admin']) ? 'Admin' : 'User' ?>)</p>
    </header>

    <nav>
        <a class="active" href="index.php">Home</a>
        <a href="customers.php">Customers</a>
        <a href="orders.php">Orders</a>
        <a href="recycle_bin.php">Recycle Bin</a>
        <a href="audit_logs.php">Activity Log</a>
        <a class="nav-logout" href="logout.php">Log Out</a>
    </nav>

    <section class="welcome">
        <p>Damit na pang malakasan</p>
        <h2>Musta ka bro? <?= h(current_user_name()) ?>.</h2>
        <p>This is where i can check sutomer info and orders hehe</p>
        <a class="button" href="customers.php">Go to customers</a>
    </section>

    <section>
        <h2>Damit para pumogi ka</h2>
        <p>Records</p>
        <div class="cards">
            <div class="card">
                <h2>Customers</h2>
                <p class="number"><?= $customerCount ?></p>
                <p>People connected to your shop</p>
                <a class="button" href="customers.php">View customers</a>
            </div>
            <div class="card">
                <h2>Orders</h2>
                <p class="number"><?= $orderCount ?></p>
                <p>Clothing orders on your books</p>
                <a class="button" href="orders.php">View orders</a>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>Ganto siya bro</h2>
        <p>Orders belong to customers, so every purchase stays easy to trace.</p>
        <div class="relationship">
            <div class="relationship-item">
                <strong>Customers</strong>
                <span>Your people and their contact details</span>
            </div>
            <span aria-hidden="true">&rarr;</span>
            <div class="relationship-item">
                <strong>Orders</strong>
                <span>What they chose and when</span>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>Recent activity</h2>
        <?php if (!$recentLogs): ?>
            <p>No activity recorded yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Date and time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>Record ID</th>
                        <th>Details</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentLogs as $log): ?>
                        <tr>
                            <td><?= h($log['created_at']) ?></td>
                            <td><?= h($log['actor']) ?></td>
                            <td><?= h(strtoupper($log['action'])) ?></td>
                            <td><?= h($log['entity']) ?></td>
                            <td><?= (int)$log['record_id'] ?></td>
                            <td><?= h($log['details']) ?></td>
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
