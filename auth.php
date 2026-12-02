<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
session_set_cookie_params([
'lifetime' => 0,
'path' => '/',
'httponly' => true,
'samesite' => 'Lax',
]);
session_start();
}
Module 7 Guided Activity: Build a Secure Notes App

Page 3 of 13

function require_login(): void {
if (!isset($_SESSION['user_id'])) {
header('Location: login.php');
exit;
}
}
function login_user(array $user): void {
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];
}
function logout_user(): void {
$_SESSION = [];
if (ini_get('session.use_cookies')) {
$p = session_get_cookie_params();
setcookie(session_name(), '', time() - 42000,
$p['path'], $p['domain'], $p['secure'], $p['httponly']);

}
session_destroy();
}