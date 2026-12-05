<?php
require_once 'auth.php'; require_login(); require_post();
$name = trim($_POST['customer_name'] ?? ''); $email = trim($_POST['email'] ?? '');
if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { header('Location: customers.php?message=error'); exit; }
$stmt = $pdo->prepare('INSERT INTO customers (customer_name, email, added_by, last_updated_by) VALUES (?, ?, ?, ?)');
$stmt->execute([$name, $email, (int)$_SESSION['user_id'], (int)$_SESSION['user_id']]);
$id = (int)$pdo->lastInsertId(); audit($pdo, 'insert', 'customer', $id, 'Added customer: '.$name);
header('Location: customers.php?message=added'); exit;
