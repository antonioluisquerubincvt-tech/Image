<?php
require_once 'auth.php'; require_login(); require_post();
require_once 'order_images.php';
$id=(int)($_POST['order_id']??0);$customerId=(int)($_POST['customer_id']??0);$item=trim($_POST['clothing_item']??'');$quantity=(int)($_POST['quantity']??0);$price=(float)($_POST['price']??-1);
if($id<1||$customerId<1||$item===''||$quantity<1||$price<0){header('Location: orders.php?message=error');exit;}
$current=$pdo->prepare('SELECT image_path FROM orders WHERE order_id=? AND deleted_at IS NULL');$current->execute([$id]);$existing=$current->fetch();
if(!$existing){header('Location: orders.php?message=error');exit;}
try {
    $newImagePath = save_order_image($_FILES['image'] ?? [], $existing['image_path'] === null);
} catch (RuntimeException $exception) {
    $_SESSION['order_error'] = $exception->getMessage();
    header('Location: edit_order.php?order_id='.$id.'&message=image_error');
    exit;
}
$imagePath = $newImagePath ?? $existing['image_path'];
$stmt=$pdo->prepare('UPDATE orders SET customer_id=?, clothing_item=?, quantity=?, price=?, image_path=?, last_updated_by=?, last_updated=CURRENT_TIMESTAMP WHERE order_id=? AND deleted_at IS NULL');$stmt->execute([$customerId,$item,$quantity,$price,$imagePath,(int)$_SESSION['user_id'],$id]);
if($newImagePath !== null){remove_order_image($existing['image_path']);}
audit($pdo,'update','order',$id,'Updated order: '.$item.' (quantity '.$quantity.')');header('Location: orders.php?message=updated');exit;
