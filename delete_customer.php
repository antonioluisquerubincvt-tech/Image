<?php
require_once 'auth.php'; require_login(); require_post();
$id=(int)($_POST['customer_id']??0);
if($id>0){$stmt=$pdo->prepare('SELECT customer_name FROM customers WHERE customer_id=? AND deleted_at IS NULL');$stmt->execute([$id]);$row=$stmt->fetch();if($row){$del=$pdo->prepare('UPDATE customers SET deleted_at=CURRENT_TIMESTAMP, deleted_by=? WHERE customer_id=? AND deleted_at IS NULL');$del->execute([(int)$_SESSION['user_id'],$id]);if($del->rowCount()>0){audit($pdo,'delete','customer',$id,'Moved customer to recycle bin: '.$row['customer_name']);}}}
header('Location: customers.php?message=deleted'); exit;
