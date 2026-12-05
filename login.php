<?php
require_once 'auth.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$error = '';
$message = $_GET['message'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if (!is_string($password)) {
        $password = '';
    }
    $stmt = $pdo->prepare('SELECT user_id, first_name, last_name, email, password_hash, is_admin FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['is_admin'] = (bool)$user['is_admin'];
        header('Location: index.php'); exit;
    }
    $error = 'Incorrect email or password.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | Damitan</title><link rel="stylesheet" href="style.css?v=4"></head><body><div class="container auth-container"><header><h1>Damitan</h1><p>Sign in to manage customers and clothing orders</p></header>
<?php if ($message === 'registered'): ?><div class="alert">Registration successful. You can now log in.</div><?php endif; ?>
<?php if ($message === 'required'): ?><div class="alert">Please log in to access the system.</div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="panel form-grid"><label class="full-width">Email address<input type="email" name="email" required autocomplete="username" value="<?= h($_POST['email'] ?? '') ?>"></label><label class="full-width">Password<input type="password" name="password" required autocomplete="current-password"></label><div class="form-actions"><button type="submit">Log In</button><a class="button" href="register.php">Create Account</a></div></form></div></body></html>
