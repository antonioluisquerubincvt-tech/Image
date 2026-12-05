<?php
require_once 'auth.php'; require_login(); require_post();
$id=(int)($_POST['order_id']??0);if($id>0){$stmt=$pdo->prepare('SELECT o.clothing_item FROM orders o JOIN customers c ON c.customer_id=o.customer_id WHERE o.order_id=? AND o.deleted_at IS NULL AND c.deleted_at IS NULL');$stmt->execute([$id]);$row=$stmt->fetch();if($row){$del=$pdo->prepare('UPDATE orders SET deleted_at=CURRENT_TIMESTAMP, deleted_by=? WHERE order_id=? AND deleted_at IS NULL');$del->execute([(int)$_SESSION['user_id'],$id]);if($del->rowCount()>0){audit($pdo,'delete','order',$id,'Deleted order: '.$row['clothing_item']);}}}
header('Location: orders.php?message=deleted');exit;
