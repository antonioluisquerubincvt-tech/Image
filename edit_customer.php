<?php
require_once 'auth.php';
require_login();



$id = (int) ($_GET["customer_id"] ?? 0);

if ($id < 1) {
    header("Location: customers.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM customers WHERE customer_id = ? AND deleted_at IS NULL");
$stmt->execute([$id]);
$customer = $stmt->fetch();

if (!$customer) {
    header("Location: customers.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>
<div class="container">
    <header>
        <h1>Edit Customer</h1>
    </header>

    <nav>
        <a href="index.php">Home</a>
        <a href="customers.php">Customers</a>
        <a href="orders.php">Orders</a>
        <a href="recycle_bin.php">Recycle Bin</a>
        <a href="audit_logs.php">Activity Log</a>
        <a class="nav-logout" href="logout.php">Log Out</a>
    </nav>

    <section class="panel">
        <form method="post" action="update_customer.php" class="form-grid">
            <input type="hidden" name="customer_id" value="<?= h($customer["customer_id"]) ?>">

            <label>
                Customer name
                <input type="text" name="customer_name" maxlength="100" required value="<?= h($customer["customer_name"]) ?>">
            </label>

            <label>
                Email address
                <input type="email" name="email" maxlength="100" required value="<?= h($customer["email"]) ?>">
            </label>

            <div class="form-actions">
                <button type="submit">Save Changes</button>
                <a class="button" href="customers.php">Cancel</a>
            </div>
        </form>
    </section>
</div>
</body>
</html>
