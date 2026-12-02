<?php
// includes/csrf.php
function csrf_token(): string {
if (empty($_SESSION['csrf'])) {
$_SESSION['csrf'] = bin2hex(random_bytes(32));
}
return $_SESSION['csrf'];
}
function csrf_field(): string {
return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function verify_csrf(): void {
$sent = $_POST['csrf'] ?? '';
if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
http_response_code(403);
exit('Invalid request (CSRF check failed).');
}
}