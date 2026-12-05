<?php
require_once 'auth.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$message = $_GET['message'] ?? '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $address = trim($_POST['address'] ?? '');
    $ageRaw = trim($_POST['age'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!is_string($password)) {
        $password = '';
    }
    if ($first === '' || $last === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Complete all required fields and enter a valid email address.';
    } elseif (!password_meets_policy($password)) {
        $error = 'Password must be at least 8 characters and include a number, an uppercase letter, and a lowercase letter.';
    } elseif ($ageRaw !== '' && (!ctype_digit($ageRaw) || (int)$ageRaw > 120 || (int)$ageRaw < 1)) {
        $error = 'Enter a valid age between 1 and 120.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (first_name, last_name, email, password_hash, address, age) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$first, $last, $email, password_hash($password, PASSWORD_DEFAULT), $address ?: null, $ageRaw === '' ? null : (int)$ageRaw]);
            header('Location: login.php?message=registered'); exit;
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000' ? 'That email is already registered.' : 'Registration failed. Please check the database setup.';
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Register | Damitan</title><link rel="stylesheet" href="style.css?v=4"></head><body><div class="container auth-container"><header><h1>Create an Account</h1><p>Register to access Damitan Clothing Store Manager</p></header>
<?php if ($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="panel form-grid" autocomplete="on">
<label>First name *<input name="first_name" maxlength="80" required value="<?= h($_POST['first_name'] ?? '') ?>"></label>
<label>Last name *<input name="last_name" maxlength="80" required value="<?= h($_POST['last_name'] ?? '') ?>"></label>
<label>Email address *<input type="email" name="email" maxlength="150" required value="<?= h($_POST['email'] ?? '') ?>"></label>
<label>Password * (8+ characters, uppercase, lowercase, and number)<input type="password" name="password" minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}" title="Use at least 8 characters, including an uppercase letter, a lowercase letter, and a number." required autocomplete="new-password"></label>
<label>Age<input type="number" name="age" min="1" max="120" value="<?= h($_POST['age'] ?? '') ?>"></label>
<label class="full-width">Address<input name="address" maxlength="255" value="<?= h($_POST['address'] ?? '') ?>"></label>
<div class="form-actions"><button type="submit">Register</button><a class="button" href="login.php">I already have an account</a></div>
</form></div></body></html>
