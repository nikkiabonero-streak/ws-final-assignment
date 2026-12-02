<?php
require '../config/db.php';
require '../includes/auth.php';
require '../includes/csrf.php';
require '../includes/helpers.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
verify_csrf();
Module 7 Guided Activity: Build a Secure Notes App

Page 7 of 13

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = $pdo->prepare('SELECT * FROM users WHERE username = :u');
$stmt->execute([':u' => $username]);
$user = $stmt->fetch();
if ($user && password_verify($password, $user['password_hash'])) {
login_user($user);
header('Location: notes.php');
exit;
}
$error = 'Invalid username or password.'; // same message for both cases
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<input name="username" placeholder="Username" required>
<input name="password" type="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<a href="register.php">Create an account</a>
</body>
</html>