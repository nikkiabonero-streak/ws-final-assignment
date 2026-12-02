<?php
require '../config/db.php';
require '../includes/auth.php';
require '../includes/csrf.php';
require '../includes/helpers.php';
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
verify_csrf();
$errors = validate_registration($_POST);
if (!$errors) {
$username = trim($_POST['username']);
$email = trim($_POST['email']);
// Check for duplicates
$stmt = $pdo->prepare(
'SELECT id FROM users WHERE username = :u OR email = :e'
);
$stmt->execute([':u' => $username, ':e' => $email]);
if ($stmt->fetch()) {
$errors[] = 'Username or email is already registered.';
} else {
// Hash the password, then insert
$hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
$ins = $pdo->prepare(
'INSERT INTO users (username, email, password_hash)
VALUES (:u, :e, :p)'
);
$ins->execute([':u' => $username, ':e' => $email, ':p' =>

$hash]);

$success = true;
}

Module 7 Guided Activity: Build a Secure Notes App

Page 6 of 13

}
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
<h2>Create Account</h2>
<?php foreach ($errors as $err): ?>
<p style="color:red"><?= e($err) ?></p>
<?php endforeach; ?>
<?php if ($success): ?>
<p style="color:green">Registered! <a href="login.php">Log in</a></p>
<?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<input name="username" placeholder="Username" value="<?=
e($_POST['username'] ?? '') ?>" required>
<input name="email" type="email" placeholder="Email" value="<?=
e($_POST['email'] ?? '') ?>" required>
<input name="password" type="password" placeholder="Password" required>
<input name="confirm" type="password" placeholder="Confirm password"
required>
<button type="submit">Register</button>
</form>
</body>
</html>