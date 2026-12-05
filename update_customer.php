<?php
require_once 'auth.php'; require_login(); require_post();
$id=(int)($_POST['customer_id']??0); $name=trim($_POST['customer_name']??''); $email=trim($_POST['email']??'');
if($id<1 || $name==='' || $email==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)){header('Location: customers.php?message=error');exit;}
$stmt=$pdo->prepare('UPDATE customers SET customer_name=?, email=?, last_updated_by=?, last_updated=CURRENT_TIMESTAMP WHERE customer_id=? AND deleted_at IS NULL'); $stmt->execute([$name,$email,(int)$_SESSION['user_id'],$id]);
if($stmt->rowCount()>0){audit($pdo,'update','customer',$id,'Updated customer: '.$name);} header('Location: customers.php?message=updated'); exit;
