<?php
require 'config.php'; visitor_only();
if ((int)$db->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) { http_response_code(403); exit('Admin already created. Delete setup_admin.php from the server.'); }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf(); $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
  if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $u) || strlen($p) < 8) $err = 'Username 3–30 letters/numbers; password at least 8 characters.';
  else { $db->prepare('INSERT INTO admins (username,password_hash) VALUES (?,?)')->execute([$u, password_hash($p, PASSWORD_DEFAULT)]); go('admin_login.php'); }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create admin</title><link rel="stylesheet" href="assets/style.css"></head><body class="a login"><form method="post" class="card"><h1>Create admin</h1><p class="sub">One-time setup. Delete this file afterwards.</p>
<?php if ($err) echo '<p class="err">' . h($err) . '</p>'; ?><?= csrf_field() ?>
<input type="text" name="username" placeholder="Admin username" required><input type="password" name="password" placeholder="Password (min 8)" required><button class="btn">Create admin</button></form></body></html>
