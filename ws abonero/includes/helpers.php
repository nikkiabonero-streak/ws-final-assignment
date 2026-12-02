<?php
// includes/helpers.php
function e(?string $value): string {
return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
function validate_registration(array $in): array {
$errors = [];
$username = trim($in['username'] ?? '');
$email = trim($in['email'] ?? '');
$password = $in['password'] ?? '';
$confirm = $in['confirm'] ?? '';
Module 7 Guided Activity: Build a Secure Notes App

Page 4 of 13

if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
$errors[] = 'Username must be 3-30 letters, numbers, or

underscores.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors[] = 'Enter a valid email address.';
}
if (strlen($password) < 8) {
$errors[] = 'Password must be at least 8 characters.';
}
if ($password !== $confirm) {
$errors[] = 'Passwords do not match.';
}
return $errors;
}