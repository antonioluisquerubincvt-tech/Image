<?php
require_once 'auth.php'; require_login(); require_post();
require_once 'order_images.php';
$customerId=(int)($_POST['customer_id']??0); $item=trim($_POST['clothing_item']??''); $quantity=(int)($_POST['quantity']??0); $price=(float)($_POST['price']??-1);
if($customerId<1 || $item==='' || $quantity<1 || $price<0){header('Location: orders.php?message=error');exit;}
$customer=$pdo->prepare('SELECT customer_id FROM customers WHERE customer_id=? AND deleted_at IS NULL');$customer->execute([$customerId]);if(!$customer->fetch()){header('Location: orders.php?message=error');exit;}
try {
    $imagePath = save_order_image($_FILES['image'] ?? [], true);
} catch (RuntimeException $exception) {
    $_SESSION['order_error'] = $exception->getMessage();
    header('Location: orders.php?message=image_error');
    exit;
}
$stmt=$pdo->prepare('INSERT INTO orders (customer_id, clothing_item, quantity, price, image_path, added_by, last_updated_by) VALUES (?, ?, ?, ?, ?, ?, ?)');$stmt->execute([$customerId,$item,$quantity,$price,$imagePath,(int)$_SESSION['user_id'],(int)$_SESSION['user_id']]);$id=(int)$pdo->lastInsertId();audit($pdo,'insert','order',$id,'Added order: '.$item.' (quantity '.$quantity.')');header('Location: orders.php?message=added');exit;
