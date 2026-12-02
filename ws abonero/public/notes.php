<?php
require '../config/db.php';
require '../includes/auth.php';
require '../includes/csrf.php';
require '../includes/helpers.php';
require_login();
$uid = (int)$_SESSION['user_id'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
verify_csrf();
$action = $_POST['action'] ?? '';
$id = (int)($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$body = trim($_POST['body'] ?? '');
if (in_array($action, ['create', 'update'], true)) {
if ($title === '' || mb_strlen($title) > 100) $errors[] = 'Title is

required (max 100 characters).';

if ($body === '') $errors[] = 'Body is

required.';
}
if (!$errors) {
if ($action === 'create') {
$pdo->prepare('INSERT INTO notes (user_id, title, body) VALUES

(:uid, :t, :b)')

->execute([':uid' => $uid, ':t' => $title, ':b' => $body]);

} elseif ($action === 'update') {
// AND user_id = :uid enforces ownership
$pdo->prepare('UPDATE notes SET title = :t, body = :b WHERE id =

:id AND user_id = :uid')

->execute([':t' => $title, ':b' => $body, ':id' => $id,

':uid' => $uid]);
} elseif ($action === 'delete') {
$pdo->prepare('DELETE FROM notes WHERE id = :id AND user_id =

:uid')
Module 7 Guided Activity: Build a Secure Notes App

Page 9 of 13

->execute([':id' => $id, ':uid' => $uid]);

}
if ($action) { header('Location: notes.php'); exit; }
}
}
// Editing mode: load a note only if it belongs to this user
$editing = null;
if (isset($_GET['edit'])) {
$s = $pdo->prepare('SELECT * FROM notes WHERE id = :id AND user_id =
:uid');
$s->execute([':id' => (int)$_GET['edit'], ':uid' => $uid]);
$editing = $s->fetch() ?: null;
}
$s = $pdo->prepare('SELECT * FROM notes WHERE user_id = :uid ORDER BY
created_at DESC');
$s->execute([':uid' => $uid]);
$notes = $s->fetchAll();
?>
<h2>My Notes</h2>
<?php foreach ($errors as $err): ?><p style="color:red"><?= e($err) ?></p><?
php endforeach; ?>
<form method="post">
<?= csrf_field() ?>
<input type="hidden" name="action" value="<?= $editing ? 'update' :
'create' ?>">
<input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>">
<input name="title" placeholder="Title" value="<?= e($editing['title'] ??
'') ?>" required><br>
<textarea name="body" placeholder="Write something..." required><?=
e($editing['body'] ?? '') ?></textarea><br>
<button><?= $editing ? 'Update Note' : 'Add Note' ?></button>
</form>
<?php foreach ($notes as $n): ?>
<div style="border:1px solid #ccc; margin:8px 0; padding:8px">
<strong><?= e($n['title']) ?></strong>
<p><?= nl2br(e($n['body'])) ?></p>
<a href="?edit=<?= (int)$n['id'] ?>">Edit</a>
<form method="post" style="display:inline" onsubmit="return
Module 7 Guided Activity: Build a Secure Notes App

Page 10 of 13

confirm('Delete?')">
<?= csrf_field() ?>
<input type="hidden" name="action" value="delete">
<input type="hidden" name="id" value="<?= (int)$n['id'] ?>">
<button>Delete</button>
</form>
</div>
<?php endforeach; ?>
<a href="logout.php">Logout</a>